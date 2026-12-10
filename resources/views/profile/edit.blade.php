@extends('layouts.app')
@section('title', 'My profile')
@section('content')
<div class="card narrow">
    <div class="profile-head">
        @include('partials.avatar', ['u' => $user, 'size' => 'lg'])
        <h2 style="margin:10px 0 0">My profile</h2>
        <p class="muted" style="margin:2px 0 0">{{ $user->email }}</p>
    </div>
    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">@csrf @method('PUT')
        <label>Profile picture <input type="file" name="avatar" accept="image/png,image/jpeg,image/webp"></label>
        @if ($profile->avatar)
            <label class="check"><input type="checkbox" name="remove_avatar" value="1"> Remove current picture</label>
        @endif
        <label>Name <input name="name" value="{{ old('name', $user->name) }}" required></label>
        <label>Bio <textarea name="bio" rows="3">{{ old('bio', $profile->bio) }}</textarea></label>
        <label>Phone <input name="phone" value="{{ old('phone', $profile->phone) }}"></label>
        <label>Location <input name="location" value="{{ old('location', $profile->location) }}"></label>
        <label>Birthday <input type="date" name="birthday" value="{{ old('birthday', optional($profile->birthday)->format('Y-m-d')) }}"></label>
        <button class="btn">Save</button>
    </form>
</div>
@endsection
