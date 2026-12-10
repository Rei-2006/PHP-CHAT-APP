@extends('layouts.app')
@section('title', 'Chat with ' . $other->name)
@section('content')
<section class="card">
    <h3>Chat with <a href="{{ route('profile.show', $other) }}">{{ $other->name }}</a></h3>
    @include('partials.chatbox', [
        'listUrl'   => route('chats.messages.index', $conversation),
        'sendUrl'   => route('chats.messages.store', $conversation),
        'deleteUrl' => route('chats.messages.destroy', [$conversation, '__ID__']),
    ])
</section>
@endsection
