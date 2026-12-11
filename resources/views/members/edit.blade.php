@extends('layouts.app')

@section('title', 'Edit member')
@section('description')
Update {{ $member->name }}'s contact details.
@endsection

@section('content')
    <section class="card">
        <form method="POST" action="{{ route('members.update', $member) }}">
            @csrf
            @method('PUT')
            @include('members.form')

            <div class="form-actions">
                <a class="button button-secondary" href="{{ route('members.index') }}">Cancel</a>
                <button class="button" type="submit">Save changes</button>
            </div>
        </form>
    </section>
@endsection