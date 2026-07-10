<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produts = Product::get();

        if($produts->isEmpty()){
            return response()->json([
                'message' => 'Products not found',
                'data' => '',
                'status' => 204
            ]);
        }
        return response()->json([
            'message' => 'Products found',
                'data' => $produts,
                'status' => 200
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
        $product = [
            'name'=> $request->name,
            'description' => $request->description,
            'price' => $request->price,
        ];

        if($request->hasFile('product_image')){
            $path = $request->file('product_image')->store('public/products');
            $product['product_image'] = $path;
        }
        $product = Product::create($product);
        $product->product_image = $product->product_image_url;

        return response()->json([
            'message' => 'Product created',
            'data' => $product,
            'status' => 200,
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return response()->json([
            'message' => 'Product showing',
            'data' => $product,
            'status' => 200
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
    }
}
