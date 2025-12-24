<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index() {
        return response()->json(Category::all());
    }

    public function store(Request $request) {
        $data = $request->validate(['name' => 'required|string|unique:categories']);
        $category = Category::create($data);
        return response()->json($category, 201);
    }

    public function show(Category $category) {
        return response()->json($category);
    }

    public function destroy(Category $category) {
        if ($category->books()->count() > 0) {
            return response()->json(['error' => 'Cannot delete category with active books'], 422);
        }
        $category->delete();
        return response()->json(['message' => 'Category deleted']);
    }
}
