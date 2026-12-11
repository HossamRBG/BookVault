@extends('layouts.app')

@section('title', 'Add a book')
@section('description', 'Enter the book details below.')

@section('content')
    <section class="card">
        <form method="POST" action="{{ route('books.store') }}">
            @csrf
            @include('books.form')

            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('books.index') }}">Cancel</a>
                <button class="button" type="submit">Save book</button>
            </div>
        </form>
    </section>
@endsection