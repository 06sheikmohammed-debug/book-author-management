@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h4>{{ $author->name }}</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Name:</strong> {{ $author->name }}</p>
                        <p><strong>Birth Date:</strong> {{ $author->birth_date ? \Carbon\Carbon::parse($author->birth_date)->format('M d, Y') : 'N/A' }}</p>
                        <p><strong>Nationality:</strong> {{ $author->nationality ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Biography:</strong></p>
                        <p>{{ $author->bio ?? 'No biography available' }}</p>
                    </div>
                </div>
                
                <hr>
                
                <h5>Books by this Author</h5>
                @if($author->books->count() > 0)
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Published Date</th>
                                    <th>Price</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($author->books as $book)
                                <tr>
                                    <td>{{ $book->title }}</td>
                                    <td>{{ $book->published_at ? \Carbon\Carbon::parse($book->published_at)->format('M d, Y') : 'N/A' }}</td>
                                    <td>${{ number_format($book->price, 2) }}</td>
                                    <td>
                                        <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-info">View</a>
                                        <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Edit</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p>No books found for this author.</p>
                @endif
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-3">
                    <a href="{{ route('authors.index') }}" class="btn btn-secondary me-md-2">Back to Authors</a>
                    <a href="{{ route('authors.edit', $author) }}" class="btn btn-warning me-md-2">Edit Author</a>
                    <form action="{{ route('authors.destroy', $author) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this author?')">Delete Author</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection