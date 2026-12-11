@extends('layouts.app')

@section('title', 'Edit book')
@section('description', 'Update the book details.')

@section('content')
    <section class="card">
        <form method="POST" action="{{ route('books.update', $book) }}">
            @csrf
            @method('PUT')
            @include('books.form')

            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('books.index') }}">Cancel</a>
                <button class="button" type="submit">Save changes</button>
            </div>
        </form>
    </section>
@endsection