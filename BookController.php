<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function store(Request $request)
    {
        // Step 1: Validation
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year' => 'required|integer|digits:4|min:1500|max:' . date('Y'),
        ]);

        // Step 2: Save Book
        $book = Book::create($validated);

        // Step 3: Return JSON Response
        return response()->json([
            'message' => 'Book created successfully!',
            'data' => $book,
        ], 201);
    }
    public function index()
{
    $books = \App\Models\Book::all();

    return response()->json([
        'message' => 'All books fetched successfully!',
        'data' => $books
    ], 200);
}

}
