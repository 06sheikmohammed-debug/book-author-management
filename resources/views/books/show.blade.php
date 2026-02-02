@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4>{{ $book->title }}</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Title:</strong> {{ $book->title }}</p>
                        <p><strong>Author:</strong> <a href="{{ route('authors.show', $book->author) }}">{{ $book->author->name }}</a></p>
                        <p><strong>Published Date:</strong> {{ $book->published_at ? \Carbon\Carbon::parse($book->published_at)->format('M d, Y') : 'N/A' }}</p>
                        <p><strong>Price:</strong> ${{ number_format($book->price, 2) }}</p>
                        <p><strong>Pages:</strong> {{ $book->pages ?? 'N/A' }}</p>
                        <p><strong>ISBN:</strong> {{ $book->isbn ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Description:</strong></p>
                        <p>{{ $book->description ?? 'No description available' }}</p>
                    </div>
                </div>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-3">
                    <a href="{{ route('books.index') }}" class="btn btn-secondary me-md-2">Back to Books</a>
                    <a href="{{ route('books.edit', $book) }}" class="btn btn-warning me-md-2">Edit Book</a>
                    <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this book?')">Delete Book</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection