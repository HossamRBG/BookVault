@extends('layouts.app')

@section('title', 'Members')
@section('description', 'Search and manage library members.')

@section('content')
    <div class="page-actions">
        <a class="button" href="{{ route('members.create') }}">Add a member</a>
    </div>

    <section class="card">
        <form method="GET" action="{{ route('members.index') }}" class="search-form">
            <input class="text-input search-field" type="search" name="search"
                value="{{ $search }}" placeholder="Search name, email, or phone"
                aria-label="Search members">

            <button class="button" type="submit">Search</button>

            @if ($search)
                <a class="button button-secondary" href="{{ route('members.index') }}">Clear</a>
            @endif
        </form>

        @if ($members->isEmpty())
            <div class="empty-state">
                <h2>No members found</h2>
                <p class="muted">
                    @if ($search)
                        Try a different search.
                    @else
                        Add a member to start recording loans.
                    @endif
                </p>
            </div>
        @else
            <div class="table-scroll">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Joined</th>
                            <th>Active loans</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($members as $member)
                            <tr>
                                <td>{{ $member->name }}</td>
                                <td>{{ $member->email }}</td>
                                <td>{{ $member->phone ?: '—' }}</td>
                                <td>{{ $member->joined_at->format('M j, Y') }}</td>
                                <td>{{ $member->active_loans_count }}</td>
                                <td>
                                    <div class="row-actions">
                                        <a class="button button-secondary button-small"
                                            href="{{ route('members.edit', $member) }}">Edit</a>

                                        <form method="POST" action="{{ route('members.destroy', $member) }}"
                                            data-confirm="Delete this member? Members with loan history cannot be deleted.">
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

            @include('partials.pagination', ['paginator' => $members])
        @endif
    </section>
@endsection