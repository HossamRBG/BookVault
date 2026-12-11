@extends('layouts.app')

@section('title', 'Dashboard')
@section('description', 'A quick look at your library today.')

@section('content')
    <div class="page-actions">
        <a class="button" href="{{ route('loans.create') }}">Check out a book</a>
        <a class="button button-secondary" href="{{ route('books.create') }}">Add a book</a>
        <a class="button button-secondary" href="{{ route('members.create') }}">Add a member</a>
    </div>

    <section class="stats-grid" aria-label="Library totals">
        <article class="stat-card">
            <h2>Book titles</h2>
            <p>{{ number_format($bookTitles) }}</p>
            <span class="muted">{{ number_format($copiesInLibrary) }} copies in total</span>
        </article>

        <article class="stat-card">
            <h2>Books on loan</h2>
            <p>{{ number_format($activeLoans) }}</p>
            <span class="muted">{{ number_format($availableCopies) }} copies available</span>
        </article>

        <article class="stat-card">
            <h2>Overdue loans</h2>
            <p>{{ number_format($overdueLoans) }}</p>
            <span class="muted">Books past their due date</span>
        </article>

        <article class="stat-card">
            <h2>Members</h2>
            <p>{{ number_format($memberCount) }}</p>
            <span class="muted">Registered readers</span>
        </article>
    </section>

    <div class="dashboard-columns">
        <section class="card">
            <div class="section-heading">
                <h2>Recent loans</h2>
                <a href="{{ route('loans.index') }}">View all</a>
            </div>

            @if ($recentLoans->isEmpty())
                <p class="empty-state">There are no loans yet.</p>
            @else
                <div class="table-scroll">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Book</th>
                                <th>Member</th>
                                <th>Due date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentLoans as $loan)
                                <tr>
                                    <td>{{ $loan->book->title }}</td>
                                    <td>{{ $loan->member->name }}</td>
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
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="card">
            <div class="section-heading">
                <h2>Past due books</h2>
                <a href="{{ route('loans.index', ['filter' => 'overdue']) }}">View list</a>
            </div>

            @if ($overdueList->isEmpty())
                <p class="empty-state">There are no overdue books.</p>
            @else
                <div class="table-scroll">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Book</th>
                                <th>Member</th>
                                <th>Due date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($overdueList as $loan)
                                <tr>
                                    <td>{{ $loan->book->title }}</td>
                                    <td>{{ $loan->member->name }}</td>
                                    <td>{{ $loan->due_at->format('M j, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection