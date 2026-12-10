@extends('layouts.app')
@section('title', 'Register')
@section('content')
<div class="card narrow">
    <div class="auth-hero"><div class="logo">💬</div><h2>Create account</h2></div>
    <form method="POST" action="{{ route('register') }}">@csrf
        <label>Name <input name="name" value="{{ old('name') }}" required autofocus></label>
        <label>Email <input type="email" name="email" value="{{ old('email') }}" required></label>
        <label>Password <input type="password" name="password" required minlength="8"></label>
        <label>Confirm password <input type="password" name="password_confirmation" required></label>
        <button class="btn">Register</button>
    </form>
    <p class="muted">Already registered? <a href="{{ route('login') }}">Login</a></p>
</div>
@endsection
