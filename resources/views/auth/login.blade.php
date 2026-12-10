@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="card narrow">
    <div class="auth-hero"><div class="logo">💬</div><h2>Welcome back</h2></div>
    <form method="POST" action="{{ route('login') }}">@csrf
        <label>Email <input type="email" name="email" value="{{ old('email') }}" required autofocus></label>
        <label>Password <input type="password" name="password" required></label>
        <label class="check"><input type="checkbox" name="remember" value="1"> Remember me</label>
        <button class="btn">Login</button>
    </form>
    <p class="muted">No account? <a href="{{ route('register') }}">Register</a></p>
</div>
@endsection
