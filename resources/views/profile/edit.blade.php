@extends('layouts.app')
@section('title', 'My profile')
@section('content')
<div class="card narrow">
    <h2>My profile</h2>
    <p class="muted">{{ $user->email }}</p>
    <form method="POST" action="{{ route('profile.update') }}">@csrf @method('PUT')
        <label>Name <input name="name" value="{{ old('name', $user->name) }}" required></label>
        <label>Bio <textarea name="bio" rows="3">{{ old('bio', $profile->bio) }}</textarea></label>
        <label>Phone <input name="phone" value="{{ old('phone', $profile->phone) }}"></label>
        <label>Location <input name="location" value="{{ old('location', $profile->location) }}"></label>
        <label>Birthday <input type="date" name="birthday" value="{{ old('birthday', optional($profile->birthday)->format('Y-m-d')) }}"></label>
        <button class="btn">Save</button>
    </form>
</div>
@endsection
