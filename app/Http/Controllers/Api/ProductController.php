<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Using method GET => List all Product
        $products = Product::with('category')->get();
        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Using method POST -> Create products
        $validatedData = $request->validate([
            'productname' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'catid' => 'required|exists:categories,categoryid'
        ]);

        $product = Product::create($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
            'data' => $product->load('category')
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Using GET -> Get Product by ID
        $products = Product::with('category')->where('productid', $id)->firstOrFail();
        // if (!$products) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Product not found'
        //     ], 404);
        // }
        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Using method PUT -> Modify product data
        $products = Product::findOrFail($id)->firstOrFail();
        $validatedData = $request->validate([
            'productname' => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric|min:0',
            'quantity' => 'sometimes|integer|min:0',
            'description' => 'nullable|string',
            'catid' => 'sometimes|exists:categories,categoryid'
        ]);
        $products->update($validatedData);
        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully',
            'data' => $products->load('category')
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Using method DELETE -> Delete product
        $products = Product::where('productid', $id)->firstOrFail();
        $products->delete();
        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully',
            'data' => $products->load('category')
        ]);
    }

    public function search(Request $request)
    {
        $request->validate([
            'productname' => 'required|string|max:255',
        ]);
        $products=Product::where('productname', 'LIKE', '%' . $request->input('productname') . '%')->get();
        return response()->json([
            'success' => true,
            'message' => 'Products retrieved successfully',
            'data' => $products
        ]);
    }
}
