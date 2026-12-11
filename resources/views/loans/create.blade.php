@extends('layouts.app')

@section('title', 'Check out a book')
@section('description', 'Choose a member, an available book, and a due date.')

@section('content')
    <section class="card">
        @if ($books->isEmpty())
            <p class="alert alert-error">There are no available books. Add copies or record a return first.</p>
        @endif

        @if ($members->isEmpty())
            <p class="alert alert-error">There are no members yet. Add a member before recording a loan.</p>
        @endif

        <form method="POST" action="{{ route('loans.store') }}">
            @csrf

            <div class="form-grid">
                <div class="field field-span-2">
                    <label for="member_id">Member</label>
                    <select class="text-input" id="member_id" name="member_id" required>
                        <option value="">Choose a member</option>
                        @foreach ($members as $member)
                            <option value="{{ $member->id }}"
                                @selected((string) old('member_id') === (string) $member->id)>
                                {{ $member->name }} ({{ $member->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field field-span-2">
                    <label for="book_id">Available book</label>
                    <select class="text-input" id="book_id" name="book_id" required>
                        <option value="">Choose a book</option>
                        @foreach ($books as $book)
                            <option value="{{ $book->id }}"
                                @selected((string) old('book_id') === (string) $book->id)>
                                {{ $book->title }} — {{ $book->available_copies }} available
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="due_at">Due date</label>
                    <input class="text-input" id="due_at" type="date" name="due_at"
                        min="{{ today()->toDateString() }}"
                        value="{{ old('due_at', today()->addDays(14)->toDateString()) }}" required>
                </div>
            </div>

            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('loans.index') }}">Cancel</a>
                <button class="button" type="submit" @disabled($books->isEmpty() || $members->isEmpty())>
                    Save loan
                </button>
            </div>
        </form>
    </section>
@endsection