<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthorController extends Controller
{
    
    public function index(): JsonResponse
    {
        $authors = Author::with('books')->get();
        return response()->json($authors);
    }

    
    public function create(): View
    {
        return view('authors.create');
    }

    
    public function store(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'nationality' => 'nullable|string|max:100',
        ]);

        $author = Author::create($validatedData);
        return response()->json($author, 201);
    }

    
    public function show(Author $author): JsonResponse
    {
        return response()->json($author->load('books'));
    }

    
    public function edit(Author $author): View
    {
        return view('authors.edit', compact('author'));
    }

   
    public function update(Request $request, Author $author): JsonResponse
    {
        $validatedData = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'bio' => 'nullable|string',
            'birth_date' => 'nullable|date',
            'nationality' => 'nullable|string|max:100',
        ]);

        $author->update($validatedData);
        return response()->json($author);
    }

    
    public function destroy(Author $author): JsonResponse
    {
        $author->delete();
        return response()->json(null, 204);
    }
}
