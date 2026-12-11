@extends('layouts.app')

@section('title', 'Add a member')
@section('description', 'Enter the new member details.')

@section('content')
    <section class="card">
        <form method="POST" action="{{ route('members.store') }}">
            @csrf
            @include('members.form')

            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('members.index') }}">Cancel</a>
                <button class="button" type="submit">Save member</button>
            </div>
        </form>
    </section>
@endsection