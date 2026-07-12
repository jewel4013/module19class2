<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use PhpParser\Node\Stmt\TryCatch;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request) 
    {
        $query = Product::query();
        if($request->has('name')){
            $query->where('name', 'like', '%'.$request->name.'%');
        }
        if($request->has('min_price')){
            $query->where('price', '>=', $request->min_price);
        }
        if($request->has('max_price')){
            $query->where('price', '<=', $request->max_price);
        }
        // $qeryData = $query->get();
        $qeryData = $query->paginate(3);
        $produts = ProductResource::collection($qeryData);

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
        try{
            $request->validate([
                'name' => 'required',
                'description' => 'required',
                'price' => 'required',
                'product_image' => 'required|image|mimes:jpeg,png,jpg,svg|max:2048'
            ]);
            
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
                'data' => new ProductResource($product),
                'status' => 200,
            ]);
        }catch(ValidationException $e){
            return response()->json([
                'message' => 'Validation Error',
                'data' => $e->errors(),
                'status' => 401
            ]);
        }

        
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->product_image = $product->product_image_url;
        return response()->json([
            'message' => 'Product showing',
            'data' => new ProductResource($product),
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
        $productUpdate = [
            'name'=> $request->name,
            'description' => $request->description,
            'price' => $request->price,
        ];
         if($request->hasFile('product_image')){
            $path = $request->file('product_image')->store('public/products');
            $product['product_image'] = $path;
        }

        $product->update($productUpdate);

        return response()->json([
            'message' => 'Product Update success',
            'data' => $product,
            'status' => 200
        ]);



    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        if($product->product_image){
            Storage::delete($product->product_image);
        }

        $product->delete();

        return response()->json([
            'message' => 'Product Deleted',
            'data' => '',
            'status' => 204
        ]);
    }
}
