<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //
    // public function edit(){
    //     return view('product.edit_product');
    // }


    // public function show(){
    //     return view('product.listProduct');
    // }
    // public function getProductbyid(Request $request, $id){
    //     // Implementation for retrieving product by ID
    //     return view('product.listProduct')->with($id, 'productid');
    // }

    // 1. Create function create()-> open view product
    public function create()
    {
        $categories = Category::all();
        return view('product.createproduct', compact('categories'));
    }

    // 2. Create function store() -> make product to database
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'productname' => 'required|string|max:255|unique:products,productname',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'catid' => 'required|exists:categories,categoryid'
        ]);

        // Create the product
        Product::create($validatedData);
        return redirect('/product/list')->with('success', 'Product created successfully.');
    }
    // 3. Create function index() -> view listProduct
    public function index()
    {
        $product = Product::with('category')->get();
        return view('product.listProduct', compact('product'));
    }
    // 4. Create function edit() -> open view edit_product
    public function edit(int $productid)
    {
        $product = Product::findOrFail($productid);
        $category = Category::all();
        return view('product.editproduct', compact('product', 'category'));
    }

    // 5. Create function update() -> update product to database
    public function update(Request $request, int $productid)
    {
        $product = Product::findOrFail($productid);
        $validatedData = $request->validate([
            'productname' => 'required|string|max:255|unique:products,productname,' . $productid . ',productid',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'catid' => 'required|exists:categories,categoryid'
        ]);
        $product->update($validatedData);
        // return redirect('/product/list')->with('success', 'Product updated successfully.');
        return redirect()->route('product.list')->with('success', 'Product updated successfully.');
    }

    // 6. Create function delete() -> Get Form Delete BYID
    public function delete(int $productid)
    {
        $product = Product::findOrFail($productid);
        return view('product.deleteproduct', compact('product'));
    }
    // 7. Create function destroy() -> Resquest Delete Product ByID
    public function destroy(int $productid)
    {
        $product = Product::findOrFail($productid);
        $product->delete();
        return redirect()->route('product.list')->with('success', 'Product deleted successfully.');
    }
}
