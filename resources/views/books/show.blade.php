@extends('layouts.app')

@section('title', 'Book details')
@section('description', 'Book information and borrowing history.')

@section('content')
    <div class="page-actions">
        <a class="button button-secondary" href="{{ route('books.index') }}">Back to books</a>
        <a class="button" href="{{ route('books.edit', $book) }}">Edit book</a>
    </div>

    <section class="card">
        <h2>{{ $book->title }}</h2>
        <p><strong>Author:</strong> {{ $book->author }}</p>
        <p><strong>Category:</strong> {{ $book->category }}</p>
        <p><strong>ISBN:</strong> {{ $book->isbn ?: 'Not entered' }}</p>
        <p><strong>Publisher:</strong> {{ $book->publisher ?: 'Not entered' }}</p>
        <p><strong>Publication year:</strong> {{ $book->published_year ?: 'Not entered' }}</p>
        <p><strong>Copies available:</strong> {{ $book->available_copies }} of {{ $book->total_copies }}</p>

        @if ($book->available_copies > 0)
            <a class="button" href="{{ route('loans.create') }}">Check out a copy</a>
        @endif
    </section>

    <section class="card">
        <div class="section-heading">
            <h2>Loan history</h2>
            <span>{{ $book->loans()->count() }} records</span>
        </div>

        @if ($loans->isEmpty())
            <p class="empty-state">This book has not been borrowed yet.</p>
        @else
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Checked out</th>
                            <th>Due date</th>
                            <th>Returned</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($loans as $loan)
                            <tr>
                                <td>{{ $loan->member->name }}</td>
                                <td>{{ $loan->checked_out_at->format('M j, Y') }}</td>
                                <td>{{ $loan->due_at->format('M j, Y') }}</td>
                                <td>
                                    @if ($loan->returned_at)
                                        {{ $loan->returned_at->format('M j, Y') }}
                                    @elseif ($loan->is_overdue)
                                        <span class="status status-overdue">Overdue</span>
                                    @else
                                        <span class="status">On loan</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @include('partials.pagination', ['paginator' => $loans])
        @endif
    </section>
@endsection