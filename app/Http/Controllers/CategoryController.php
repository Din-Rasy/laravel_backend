<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    // --- Get /api/categories
    public function getCategories()
    {
        $categories = Category::all();
        return response()->json($categories);
    }

    // --- Post /api/categories
    public function createCategory(Request $request)
    {
        abort_unless(auth()->user()->can('categories.create'), 403);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $category = Category::create($validated);
        return response()->json($category, 201);
    }

    // --- Get /api/categories/{categoryId}
    public function getCategory($categoryId)
    {
        $category = Category::findOrFail($categoryId);
        return response()->json($category);
    }

    // --- Patch /api/categories/{categoryId}
    public function updateCategory(Request $request, $categoryId)
    {
        abort_unless(auth()->user()->can('categories.update'), 403);
        
        $category = Category::findOrFail($categoryId);
        
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255'
        ]);

        $category->update($validated);
        return response()->json($category);
    }

    // --- Delete /api/categories/{categoryId}
    public function deleteCategory($categoryId)
    {
        abort_unless(auth()->user()->can('categories.delete'), 403);
        
        $category = Category::findOrFail($categoryId);
        $category->delete();
        return response()->json(null, 204);
    }
}
