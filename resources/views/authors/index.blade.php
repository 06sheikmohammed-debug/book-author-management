@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Authors</h4>
                <a href="{{ route('authors.create') }}" class="btn btn-primary">Add New Author</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Nationality</th>
                                <th>Birth Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($authors as $author)
                            <tr>
                                <td>{{ $author->id }}</td>
                                <td>{{ $author->name }}</td>
                                <td>{{ $author->nationality ?? 'N/A' }}</td>
                                <td>{{ $author->birth_date ? \Carbon\Carbon::parse($author->birth_date)->format('M d, Y') : 'N/A' }}</td>
                                <td>
                                    <a href="{{ route('authors.show', $author) }}" class="btn btn-sm btn-info">View</a>
                                    <a href="{{ route('authors.edit', $author) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('authors.destroy', $author) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this author?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">No authors found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection