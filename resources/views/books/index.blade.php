@extends('layouts.app')

@section('title', 'Books')
@section('description', 'Search and manage the books in your library.')

@section('content')
    <div class="page-actions">
        <a class="button" href="{{ route('books.create') }}">Add a book</a>
    </div>

    <section class="card">
        <form method="GET" action="{{ route('books.index') }}" class="search-form">
            <input class="text-input search-field" type="search" name="search"
                value="{{ $search }}" placeholder="Search title, author, or ISBN"
                aria-label="Search books">

            <select name="category" aria-label="Filter by category">
                <option value="">All categories</option>
                @foreach ($categories as $item)
                    <option value="{{ $item }}" @selected($category === $item)>{{ $item }}</option>
                @endforeach
            </select>

            <button class="button" type="submit">Search</button>

            @if ($search || $category)
                <a class="button button-secondary" href="{{ route('books.index') }}">Clear</a>
            @endif
        </form>

        @if ($books->isEmpty())
            <div class="empty-state">
                <h2>No books found</h2>
                <p class="muted">
                    @if ($search || $category)
                        Try a different search or clear the filters.
                    @else
                        Add your first book to start the collection.
                    @endif
                </p>
            </div>
        @else
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Title and author</th>
                            <th>ISBN</th>
                            <th>Category</th>
                            <th>Available</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($books as $book)
                            <tr>
                                <td>
                                    <a href="{{ route('books.show', $book) }}">{{ $book->title }}</a><br>
                                    <span class="muted">{{ $book->author }}</span>
                                </td>
                                <td>{{ $book->isbn ?: '—' }}</td>
                                <td>{{ $book->category }}</td>
                                <td>{{ $book->available_copies }} of {{ $book->total_copies }}</td>
                                <td>
                                    @if ($book->available_copies > 0)
                                        <span class="status">Available</span>
                                    @else
                                        <span class="status status-overdue">All borrowed</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="row-actions">
                                        <a class="button button-secondary button-small"
                                            href="{{ route('books.edit', $book) }}">Edit</a>

                                        <form method="POST" action="{{ route('books.destroy', $book) }}"
                                            data-confirm="Delete this book? Books with loan history cannot be deleted.">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button button-danger button-small" type="submit">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @include('partials.pagination', ['paginator' => $books])
        @endif
    </section>
@endsection