<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookController extends Controller
{
    
    public function index(): JsonResponse
    {
        $books = Book::with('author')->get();
        return response()->json($books);
    }

    
    public function create(): View
    {
        $authors = Author::all();
        return view('books.create', compact('authors'));
    }

    
    public function store(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'author_id' => 'required|exists:authors,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'isbn' => 'nullable|string|unique:books,isbn',
            'pages' => 'nullable|integer|min:1',
            'published_at' => 'nullable|date',
            'price' => 'nullable|numeric|min:0',
        ]);

        $book = Book::create($validatedData);
        return response()->json($book, 201);
    }

    
    public function show(Book $book): JsonResponse
    {
        return response()->json($book->load('author'));
    }

   
    public function edit(Book $book): View
    {
        $authors = Author::all();
        return view('books.edit', compact('book', 'authors'));
    }

    
    public function update(Request $request, Book $book): JsonResponse
    {
        $validatedData = $request->validate([
            'author_id' => 'sometimes|required|exists:authors,id',
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'isbn' => 'nullable|string|unique:books,isbn,' . $book->id,
            'pages' => 'nullable|integer|min:1',
            'published_at' => 'nullable|date',
            'price' => 'nullable|numeric|min:0',
        ]);

        $book->update($validatedData);
        return response()->json($book);
    }

    
    public function destroy(Book $book): JsonResponse
    {
        $book->delete();
        return response()->json(null, 204);
    }
}
