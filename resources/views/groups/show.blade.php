@extends('layouts.app')
@section('title', $group->name)
@section('content')
<div class="split">
    <section class="card grow">
        <h3>{{ $group->name }} <span class="muted small">{{ $members->count() }}/100 members</span></h3>
        @if ($group->description)<p class="muted">{{ $group->description }}</p>@endif
        @include('partials.chatbox', [
            'listUrl'   => route('groups.messages.index', $group),
            'sendUrl'   => route('groups.messages.store', $group),
            'deleteUrl' => route('groups.messages.destroy', [$group, '__ID__']),
        ])
    </section>

    <aside class="card side">
        <h3>Members</h3>
        @foreach ($members as $m)
            <div class="row">
                <span class="who">@include('partials.avatar', ['u' => $m, 'size' => 'sm']) {{ $m->name }} @if ($m->pivot->role === 'admin')<span class="badge">admin</span>@endif</span>
                @if ($isAdmin && $m->id !== $me->id)
                    <form method="POST" action="{{ route('groups.members.remove', [$group, $m]) }}" class="inline"
                          onsubmit="return confirm('Remove {{ e($m->name) }}?')">@csrf @method('DELETE')
                        <button class="btn small danger">Remove</button>
                    </form>
                @endif
            </div>
        @endforeach

        @if ($isAdmin)
            <form method="POST" action="{{ route('groups.members.add', $group) }}" class="stack">@csrf
                <input type="email" name="email" placeholder="Add member by email" required>
                <button class="btn small">Add</button>
            </form>
        @endif

        <form method="POST" action="{{ route('groups.leave', $group) }}" class="stack"
              onsubmit="return confirm('Leave this group?')">@csrf
            <button class="btn danger">Leave group</button>
        </form>
    </aside>
</div>
@endsection
