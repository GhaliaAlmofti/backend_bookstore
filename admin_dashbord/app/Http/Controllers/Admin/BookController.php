<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index() {
        // Correct the relationship path: Book -> Subcategory -> Category
        return response()->json(Book::with('subcategory.category')->get());
    }

    public function store(Request $request) {
        $data = $request->validate([
            'title'          => 'required|string|max:255',
            'price'          => 'required|numeric|min:0',
            'stock'          => 'required|integer|min:0',
            'subcategory_id' => 'required|exists:subcategories,id',
        ]);

        $book = Book::create($data);
        return response()->json([
            'message' => 'Book added successfully',
            'data' => $book->load('subcategory.category')
        ], 201);
    }

    public function update(Request $request, Book $book) {
        $data = $request->validate([
            'title'          => 'sometimes|string',
            'price'          => 'sometimes|numeric',
            'stock'          => 'sometimes|integer',
            'subcategory_id' => 'sometimes|exists:subcategories,id' // Fixed: was category_id
        ]);

        $book->update($data);
        return response()->json($book->load('subcategory.category'));
    }

    public function destroy(Book $book) {
        $book->delete();
        return response()->json(['message' => 'Book removed']);
    }
}
