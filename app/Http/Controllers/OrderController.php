<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Category;
use App\Models\Product;
use Exception;
use Illuminate\Support\Facades\DB;
use Midtrans\Snap;
use Midtrans\Config;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Daftar Transaksi';
        return view('order.index', compact('title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $products = Product::with('category')->orderBy('id')->get();
        return view('order.create', compact('categories', 'products'));
    }

    /**
     * Handle Midtrans Notification Webhook.
     */
    public function notification(Request $request)
    {
        $order = Order::where('order_code', $request->order_id)->first();

        if (!$order) {
            return response()->json([
                'message' => 'Order not found'
            ], 404);
        }

        $transactionStatus = $request->transaction_status;
        $fraudStatus = $request->fraud_status;

        // Logika Pengecekan Status Transaksi Midtrans
        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'challenge') {
                $order->update(['status' => 1]); // Pending / Challenge
            } else {
                $order->update(['status' => 2]); // Success / Settled
            }
        } elseif ($transactionStatus === 'settlement') {
            $order->update(['status' => 2]); // Success
        } elseif ($transactionStatus === 'pending') {
            $order->update(['status' => 1]); // Pending
        } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
            $order->update(['status' => 0]); // Failed / Canceled
        }

        return response()->json([
            'message' => 'Notification processed successfully'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:products,id',
            'items.*.qty' => 'required|integer|min:1',
            'payment_method' => 'nullable|string',
            'customer_name' => 'nullable|string',
        ]);

        try {
            return DB::transaction(function () use ($request) {
                $subtotal = 0;
                $itemsData = [];

                // Hitung total & cek ketersediaan produk
                foreach ($request->items as $item) {
                    $product = Product::find($item['id']);

                    if ($product->qty < $item['qty']) {
                        throw new Exception("Stok produk '{$product->name}' tidak mencukupi.");
                    }

                    $itemSubtotal = $product->price * $item['qty'];
                    $subtotal += $itemSubtotal;

                    $itemsData[] = [
                        'product'  => $product,
                        'qty'      => $item['qty'],
                        'price'    => $product->price,
                        'subtotal' => $itemSubtotal
                    ];
                }

                $tax = $subtotal * 0.1;
                $total = $subtotal + $tax;
                $orderCode = 'ORD-' . date('Ymd') . '-' . rand(1000, 9999);
                $paymentMethod = $request->payment_method ?? 'cash';

                // Simpan Data Order
                $orderAmount = $request->input('order_amount', $total);
                $cashPaid = $request->input('cash_paid', 0);
                $orderChange = $cashPaid > $orderAmount ? ($cashPaid - $orderAmount) : 0;

                $order = Order::create([
                    'order_code'   => $orderCode,
                    'order_amount' => $total,
                    'order_change' => $request->input('order_change') ?? $orderChange,
                    'status'       => $paymentMethod === 'cash' ? 2 : 1, // Cash langsung lunas (2), Midtrans pending (1)
                ]);

                // Simpan OrderDetail & Update Stok jika bayar Cash
                foreach ($itemsData as $data) {
                    OrderDetail::create([
                        'order_id'       => $order->id,
                        'product_id'     => $data['product']->id,
                        'order_qty'      => $data['qty'],
                        'order_price'    => $data['price'],
                        'order_subtotal' => $data['subtotal'],
                    ]);

                    if ($paymentMethod === 'cash') {
                        $data['product']->decrement('qty', $data['qty']);
                    }
                }

                // Konfigurasi Midtrans jika metode pembayaran midtrans
                if ($paymentMethod === 'midtrans') {
                    Config::$serverKey = config('services.midtrans.server_key');
                    Config::$isProduction = config('services.midtrans.is_production');
                    Config::$isSanitized = true;
                    Config::$is3ds = true;

                    $params = [
                        "transaction_details" => [
                            "order_id"     => $order->order_code,
                            "gross_amount" => (int) round($total)
                        ],
                        "customer_details" => [
                            "first_name" => $request->customer_name ?? 'Customer'
                        ],
                    ];

                    $snapToken = Snap::getSnapToken($params);

                    return response()->json([
                        'success'        => true,
                        'snap_token'     => $snapToken,
                        'payment_method' => $paymentMethod,
                        'order_id'       => $order->id
                    ]);
                }

                return response()->json([
                    'success'        => true,
                    'payment_method' => $paymentMethod,
                    'order_id'       => $order->id
                ]);
            });
        } catch (Exception $th) {
            return response()->json([
                'message' => 'Gagal menyimpan transaksi: ' . $th->getMessage()
            ], 500);
        }
    }

    public function printReceipt(string $id)
    {
        $order = Order::with('orderDetails.product')->find($id);
        return view('order.print', compact('order'));
    }

    public function show(string $id) {}
    public function edit(string $id) {}
    public function update(Request $request, string $id) {}
    public function destroy(string $id) {}
}
