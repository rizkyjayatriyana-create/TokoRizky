<?php

namespace App\Http\Controllers;
use App\Models\Products;
use App\Models\Products_Variants;
use Illuminate\Http\Request;

class Product_VariantsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Products::all();
        $data = Products_Variants::with('product')->get();
        return view('page.products.productsvariant.index')-> with([
            'products' => $products, 
            'data' => $data
            ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'product_id' => 'required',
        'color_code'  => 'required',
        'color_name'  => 'required',
    ]);

    Products_Variants::create([
        'product_id' => $request->product_id,
        'color_code'  => $request->color_code,
        'color_name'  => $request->color_name,
    ]);

    return redirect()->route('products.show', ['product' => $request->product_id])->with('success', 'Variant berhasil disimpan!');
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
