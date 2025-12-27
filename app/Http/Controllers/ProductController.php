<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    // --- Get /api/products
    public function getProducts()
    {
        $products = Product::with('category')->get();
        return response()->json($products);
    }

    // --- Post /api/products
    public function createProduct(Request $request)
    {
        abort_unless(auth()->user()->can('products.create'), 403);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'pricing' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'images' => 'nullable|array'
        ]);

        $product = Product::create($validated);
        return response()->json($product->load('category'), 201);
    }

    // --- Get /api/products/{productId}
    public function getProduct($productId)
    {
        $product = Product::with('category')->findOrFail($productId);
        return response()->json($product);
    }

    // --- Patch /api/products/{productId}
    public function updateProduct(Request $request, $productId)
    {
        abort_unless(auth()->user()->can('products.update'), 403);
        
        $product = Product::findOrFail($productId);
        
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'category_id' => 'sometimes|exists:categories,id',
            'pricing' => 'sometimes|numeric|min:0',
            'description' => 'nullable|string',
            'images' => 'nullable|array'
        ]);

        $product->update($validated);
        return response()->json($product->load('category'));
    }

    // --- Delete /api/products/{productId}
    public function deleteProduct($productId)
    {
        abort_unless(auth()->user()->can('products.delete'), 403);
        
        $product = Product::findOrFail($productId);
        $product->delete();
        return response()->json(null, 204);
    }

    // --- Get /api/products/category/{categoryId}
    public function getProductsByCategory($categoryId)
    {
        // Verify category exists
        Category::findOrFail($categoryId);
        
        $products = Product::where('category_id', $categoryId)
            ->with('category')
            ->get();
            
        return response()->json($products);
    }
}
