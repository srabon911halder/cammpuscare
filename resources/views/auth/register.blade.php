@extends('layouts.app')
@section('title','Student Registration')
@section('content')
<div class="auth-wrap"><div class="card cc-card p-4">
<h2 class="fw-bold">Create student account</h2><p class="text-muted">Register to report campus issues.</p>
<form method="POST" action="{{ route('register.post') }}">@csrf
<label class="form-label">Full name</label><input class="form-control mb-3" name="name" value="{{ old('name') }}" required>
<label class="form-label">Email</label><input class="form-control mb-3" type="email" name="email" value="{{ old('email') }}" required>
<label class="form-label">Student ID (optional)</label><input class="form-control mb-3" name="student_id" value="{{ old('student_id') }}">
<label class="form-label">Phone (optional)</label><input class="form-control mb-3" name="phone" value="{{ old('phone') }}">
<label class="form-label">Password</label><input class="form-control mb-3" type="password" name="password" required>
<label class="form-label">Confirm password</label><input class="form-control mb-3" type="password" name="password_confirmation" required>
<button class="btn btn-primary w-100">Register</button>
</form><p class="text-center mt-3 mb-0">Already registered? <a href="{{ route('login') }}">Login</a></p>
</div></div>
@endsection
