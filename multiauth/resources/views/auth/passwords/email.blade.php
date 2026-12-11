@extends('layouts.auth')
@section('title', 'Forgot password')

@section('auth')
    <h1>Forgot your password?</h1>
    <p class="sub">Enter your email and we'll send you a link to reset it.</p>
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="fld">
            <label for="email">Email address</label>
            <input id="email" type="email" class="mb-input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" inputmode="email" autocapitalize="none" spellcheck="false">
            @error('email')<span class="err">{{ $message }}</span>@enderror
        </div>
        <button type="submit" class="mb-btn block">Send reset link</button>
    </form>
    <p class="auth-switch">Remembered it? <a href="{{ route('login') }}">Back to sign in</a></p>
@endsection
