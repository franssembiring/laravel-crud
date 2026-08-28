<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Product Data';
        $products = Product::with('category')->orderBy('id', 'DESC')->get();
        return view('product.index', compact('title', 'products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Create Product Data';
        $categories = Category::get();
        return view('product.create', compact('title', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = [
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'price'       => $request->price,
            'description' => $request->description, // Added missing comma
            'qty'         => $request->qty,          // Fixed syntax
        ];

        // Jika User mengupload data
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('products', 'public');
        }

        Product::create($data);
        return redirect()->to('product')->with('success', 'Create product successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $categories = Category::get();
        $products = Product::findOrFail($id); // Changed 'id' string to $id variable
        $title = 'Detail Product';
        return view('product.index', compact('title', 'products', 'categories'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $title = "Edit Product";
        $categories = Category::get();
        $edit = Product::findOrFail($id);
        return view('product.edit', compact('title', 'categories', 'edit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $data = [
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'price'       => $request->price,
            'description' => $request->description, // Added missing comma
            'qty'         => $request->qty,          // Fixed: changed 'qty' -> qty to 'qty' => $request->qty
        ];

        if ($request->hasFile('photo')) {
            if ($product->photo) {
                Storage::disk('public')->delete($product->photo);
            }
            $data['photo'] = $request->file('photo')->store('products', 'public'); // Unified path to 'products'
        }

        $product->update($data);
        return redirect()->to('product')->with('success', 'Update product successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if ($product->photo) {
            Storage::disk('public')->delete($product->photo);
        }
        $product->delete();

        return redirect()->to('product')->with('success', 'Delete product successfully!');
    }
}
