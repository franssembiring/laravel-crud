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
                        'product' => $product,
                        'qty' => $item['qty'],
                        'price' => $product->price,
                        'subtotal' => $itemSubtotal
                    ];
                }

                $tax = $subtotal * 0.1;
                $total = $subtotal + $tax;
                $orderCode = 'ORD-' . date('Ymd') . '-' . rand(1000, 9999);
                $paymentMethod = $request->payment_method ?? 'cash';

                // Simpan Data Order
                $orderAmount = $request->input('order_amount');
                $cashPaid = $request->input('cash_paid', 0);

                $orderChange = $cashPaid > $orderAmount ? ($cashPaid - $orderAmount) : 0;

                $order = Order::create([
                    'order_code' => $orderCode,
                    'order_amount' => $total,
                    'order_change' => $request->input('order_change') ?? $orderChange,
                    'status' => 1,
                ]);

                // Simpan OrderDetail & Update Stok
                foreach ($itemsData as $data) {
                    OrderDetail::create([
                        'order_id' => $order->id,
                        'product_id' => $data['product']->id, // PERBAIKAN: Ambil ID dari object product
                        'order_qty' => $data['qty'],
                        'order_price' => $data['price'],
                        'order_subtotal' => $data['subtotal'],
                    ]);

                    // Jika bayar tunai/cash, langsung kurangi stok
                    if ($paymentMethod === 'cash') {
                        $data['product']->decrement('qty', $data['qty']); // PERBAIKAN: Gunakan object product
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
                            "order_id" => $order->order_code,
                            "gross_amount" => (int) round($total)
                        ],
                        "customer_details" => [
                            "first_name" => $request->customer_name ?? 'Customer'
                        ],
                    ];

                    $snapToken = Snap::getSnapToken($params); // PERBAIKAN: getSnapToken

                    return response()->json([
                        'success' => true, // PERBAIKAN: Typo 'sucess'
                        'snap_token' => $snapToken,
                        'payment_method' => $paymentMethod,
                        'order_id' => $order->id
                    ]);
                }

                return response()->json([
                    'success' => true,
                    'payment_method' => $paymentMethod,
                    'order_id' => $order->id
                ]);
            });
        } catch (Exception $th) {
            return response()->json([
                'message' => 'Gagal menyimpan transaksi: ' . $th->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
