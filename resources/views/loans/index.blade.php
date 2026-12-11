@extends('layouts.app')

@section('title', 'Loans')
@section('description', 'Review books on loan and record returns.')

@section('content')
    <div class="page-actions">
        <a class="button" href="{{ route('loans.create') }}">Check out a book</a>
    </div>

    <nav class="tabs" aria-label="Filter loans">
        <a class="{{ $filter === 'active' ? 'active' : '' }}"
            href="{{ route('loans.index', ['filter' => 'active']) }}">On loan</a>
        <a class="{{ $filter === 'overdue' ? 'active' : '' }}"
            href="{{ route('loans.index', ['filter' => 'overdue']) }}">Overdue</a>
        <a class="{{ $filter === 'returned' ? 'active' : '' }}"
            href="{{ route('loans.index', ['filter' => 'returned']) }}">Returned</a>
        <a class="{{ $filter === 'all' ? 'active' : '' }}"
            href="{{ route('loans.index', ['filter' => 'all']) }}">All loans</a>
    </nav>

    <section class="card">
        @if ($loans->isEmpty())
            <p class="empty-state">There are no loans in this list.</p>
        @else
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Book</th>
                            <th>Member</th>
                            <th>Checked out</th>
                            <th>Due date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($loans as $loan)
                            <tr>
                                <td>{{ $loan->book->title }}</td>
                                <td>{{ $loan->member->name }}</td>
                                <td>{{ $loan->checked_out_at->format('M j, Y') }}</td>
                                <td>{{ $loan->due_at->format('M j, Y') }}</td>
                                <td>
                                    @if ($loan->returned_at)
                                        <span class="status status-returned">Returned</span>
                                    @elseif ($loan->is_overdue)
                                        <span class="status status-overdue">Overdue</span>
                                    @else
                                        <span class="status">On loan</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($loan->returned_at)
                                        Returned
                                    @else
                                        <form method="POST" action="{{ route('loans.return', $loan) }}"
                                            data-confirm="Record this book as returned?">
                                            @csrf
                                            <button class="button button-secondary button-small" type="submit">
                                                Record return
                                            </button>
                                        </form>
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