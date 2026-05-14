<?php

namespace App\Http\Controllers;

use App\Models\Brands;
use App\Models\Categories;
use App\Models\Product_Sizes;
use App\Models\Products;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $data = Products::all();
         return view('page.products.index')->with([
          'data' => $data,
         ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $brands = Brands::all();
        $categories = Categories::all();
        return view('page.products.create')->with([
            'brands' => $brands,
            'categories' => $categories
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = [
            'brand_id' => $request->input('brand_id'),
            'category_id' => $request->input('category_id'),
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'base_price' => $request->input('base_price'),
            'is_active' => $request->input('is_active')
        ];

        Products::create($data);

        return redirect()
            ->route('products.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
    $data = Products::findOrFail($id);
    $sizes = Product_Sizes::where('product_id', $id)->get();
    return view('page.products.detail')->with([
        'data' => $data,
        'sizes' => $sizes
    ]);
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
