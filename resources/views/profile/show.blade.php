@extends('layouts.app')
@section('title', $user->name)
@section('content')
<div class="card narrow">
    <div class="profile-head">
        @include('partials.avatar', ['u' => $user, 'size' => 'lg'])
        <h2 style="margin:10px 0 0">{{ $user->name }}</h2>
        <p class="muted" style="margin:2px 0 0">{{ $user->email }}</p>
    </div>
    @if ($profile)
        @if ($profile->bio)<p>{{ $profile->bio }}</p>@endif
        @if ($profile->location)<p>📍 {{ $profile->location }}</p>@endif
        @if ($profile->phone)<p>📞 {{ $profile->phone }}</p>@endif
        @if ($profile->birthday)<p>🎂 {{ $profile->birthday->format('d M Y') }}</p>@endif
    @endif
    @if ($user->id !== auth()->id())
        <form method="POST" action="{{ route('chats.start', $user) }}">@csrf
            <button class="btn">Send message</button>
        </form>
    @endif
</div>
@endsection
