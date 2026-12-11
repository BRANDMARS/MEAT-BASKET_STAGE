@extends('layouts.auth')
@section('title', 'Verify your email')

@section('auth')
    <h1>Check your email</h1>
    @if (session('resent'))
        <div class="auth-alert ok" role="status">A fresh verification link has been sent to your email address.</div>
    @endif
    <p class="auth-text">Before continuing, please open the verification link we sent to your email. If you didn't get it, we can send another.</p>
    <form method="POST" action="{{ route('verification.resend') }}">
        @csrf
        <button type="submit" class="mb-btn block">Resend verification email</button>
    </form>
@endsection
