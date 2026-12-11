@extends('layouts.auth')
@section('title', 'Login')

@php
    // Validation errors from the sign-up form come back to this page too
    $showSignup = $errors->has('name') || $errors->has('password_confirmation') || old('name');
@endphp

@section('auth')
    {{-- ===== Sign in ===== --}}
    <section data-panel="signin" @if ($showSignup) hidden @endif>
        <h1>Welcome back</h1>
        <p class="sub">Sign in to your account</p>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="fld">
                <label for="email">Email address</label>
                <input id="email" type="email" class="mb-input @if (!$showSignup) @error('email') is-invalid @enderror @endif" name="email"
                       value="{{ $showSignup ? '' : old('email') }}" required autocomplete="email" inputmode="email" autocapitalize="none" spellcheck="false"
                       @if (!$showSignup) @error('email') aria-invalid="true" aria-describedby="email-err" @enderror @endif>
                @if (!$showSignup) @error('email')<span class="err" id="email-err">{{ $message }}</span>@enderror @endif
            </div>
            <div class="fld">
                <label for="password">Password</label>
                <div class="pw">
                    <input id="password" type="password" class="mb-input @if (!$showSignup) @error('password') is-invalid @enderror @endif" name="password" required autocomplete="current-password">
                    <button type="button" class="js-eye" aria-label="Show password" aria-pressed="false">Show</button>
                </div>
                @if (!$showSignup) @error('password')<span class="err">{{ $message }}</span>@enderror @endif
            </div>
            <div class="auth-row">
                <label><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Remember me</label>
                @if (Route::has('password.request'))<a href="{{ route('password.request') }}">Forgot password?</a>@endif
            </div>
            <button type="submit" class="mb-btn block">Sign in</button>
        </form>
        @if (Route::has('register'))
            <p class="auth-switch">New to {{ $mbSiteName }}? <a href="#signup" class="js-show" data-show="signup">Create an account</a></p>
        @endif
    </section>

    {{-- ===== Sign up ===== --}}
    @if (Route::has('register'))
        <section data-panel="signup" @unless ($showSignup) hidden @endunless>
            @include('auth.partials.signup-form')
            <p class="auth-switch">Already have an account? <a href="#signin" class="js-show" data-show="signin">Sign in</a></p>
        </section>
    @endif
@endsection
