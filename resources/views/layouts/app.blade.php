<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Chat App')</title>
    <link rel="stylesheet" href="{{ asset('css/chat.css') }}">
</head>
<body>
<header class="nav">
    <a class="brand" href="{{ route('home') }}">💬 CHAT APP</a>
    <nav>
        @auth
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('groups.create') }}">New group</a>
            <a class="bell" href="{{ route('home') }}" title="Notifications">🔔<span class="count" id="notif-count">0</span></a>
            <a class="me" href="{{ route('profile.edit') }}">@include('partials.avatar', ['u' => auth()->user(), 'size' => 'sm']) {{ auth()->user()->name }}</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">@csrf
                <button class="link">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        @endauth
    </nav>
</header>
<main class="container">
    @if (session('status')) <div class="alert ok">{{ session('status') }}</div> @endif
    @if ($errors->any())
        <div class="alert err">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
    @endif
    @yield('content')
</main>
<div id="toasts"></div>
@auth
    <script>window.NOTIFY_URL = @json(route('notifications.poll'));</script>
    <script src="{{ asset('js/notify.js') }}"></script>
@endauth
<script src="{{ asset('js/chat.js') }}"></script>
</body>
</html>
