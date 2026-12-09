@extends('layouts.app')
@section('title','Login')
@section('content')
<div class="auth-wrap"><div class="card cc-card p-4">
  <div class="text-center mb-3"><div class="brand-mark">CC</div><h2 class="fw-bold mt-2">Welcome back</h2><p class="text-muted">Sign in to CampusCare</p></div>
  <form method="POST" action="{{ route('login.post') }}">@csrf
    <label class="form-label">Email address</label><input class="form-control mb-3" type="email" name="email" value="{{ old('email') }}" required autofocus>
    <label class="form-label">Password</label><input class="form-control mb-3" type="password" name="password" required>
    <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" value="1"><label class="form-check-label">Remember me</label></div>
    <button class="btn btn-primary w-100 py-2">Login</button>
  </form>
  <p class="text-center mt-3 mb-0">New student? <a href="{{ route('register') }}">Create an account</a></p>
</div></div>
@endsection
