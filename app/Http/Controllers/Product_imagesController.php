<?php

namespace App\Http\Controllers;

use App\Models\Product_Images;
use App\Models\Products_Variants;
use App\Models\Products;
use Illuminate\Http\Request;

class Product_imagesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Product_Images::all();
        $variants = Products_Variants::all();
        return view('page.products.productsimages.index')->with([
            'data' => $data,
            'variants' => $variants
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'variant_id' => 'required',
            'image_url'  => 'required',
            'is_primary' => 'required',
        ]);

        Product_Images::create([
            'variant_id' => $request->variant_id,
            'image_url'  => $request->image_url,
            'is_primary' => $request->is_primary,
        ]);

        // Ambil product_id dari variant
        $variant = Products_Variants::find($request->variant_id);
        $product_id = $variant->product_id;

        return redirect()->route('products.show', ['product' => $product_id])
            ->with('success', 'Gambar berhasil disimpan!');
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
