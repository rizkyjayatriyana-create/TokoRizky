<?php

namespace App\Http\Controllers;

use App\Models\Product_Sizes;
use Illuminate\Http\Request;

class Product_SizesController extends Controller
{
    public function index(Request $request)
    {
        $data = Product_Sizes::all();
        return view('page.products.productssizes.index')->with([
            'data'       => $data,
            'product_id' => $request->query('product_id')
        ]);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
{
    $request->validate([
        'size_name' => 'required',
    ]);

    Product_Sizes::create([
        'product_id' => $request->input('product_id'), // ← tambahkan ini
        'size_name'  => $request->input('size_name'),
    ]);

    $product_id = $request->input('product_id');

    if ($product_id) {
        return redirect()->route('products.show', ['product' => $product_id])
                         ->with('success', 'Size berhasil disimpan!');
    }

    return redirect()->back()->with('success', 'Size berhasil disimpan!');
}

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}