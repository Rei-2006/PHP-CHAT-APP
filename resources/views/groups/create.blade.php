@extends('layouts.app')
@section('title', 'New group')
@section('content')
<div class="card narrow">
    <h2>Create group</h2>
    <p class="muted">You will become the group admin.</p>
    <form method="POST" action="{{ route('groups.store') }}">@csrf
        <label>Group name <input name="name" value="{{ old('name') }}" required autofocus></label>
        <label>Description <input name="description" value="{{ old('description') }}"></label>
        <button class="btn">Create</button>
    </form>
</div>
@endsection
