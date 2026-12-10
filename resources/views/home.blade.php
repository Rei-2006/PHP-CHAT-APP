@extends('layouts.app')
@section('title', 'Home')
@section('content')
<div class="grid3">
    <section class="card">
        <h3>My groups <a class="small" href="{{ route('groups.create') }}">+ New</a></h3>
        @forelse ($groups as $g)
            <a class="row" href="{{ route('groups.show', $g) }}">
                <strong>{{ $g->name }}</strong>
                <span class="muted">{{ $g->members_count }} members{{ $g->pivot->role === 'admin' ? ' · admin' : '' }}</span>
            </a>
        @empty <p class="muted">You are not in any group yet.</p> @endforelse
    </section>

    <section class="card">
        <h3>My chats</h3>
        @forelse ($chats as $c)
            @php($other = $c->other($me))
            <a class="row" href="{{ route('chats.show', $c) }}"><strong>{{ $other->name }}</strong></a>
        @empty <p class="muted">No conversations yet.</p> @endforelse
    </section>

    <section class="card">
        <h3>Find people</h3>
        <form method="GET" class="searchbar">
            <input name="q" value="{{ $q }}" placeholder="Name or email">
            <button class="btn">Search</button>
        </form>
        @foreach ($users as $u)
            <div class="row">
                <a href="{{ route('profile.show', $u) }}"><strong>{{ $u->name }}</strong></a>
                <form method="POST" action="{{ route('chats.start', $u) }}" class="inline">@csrf
                    <button class="btn small">Chat</button>
                </form>
            </div>
        @endforeach
    </section>
</div>
@endsection
