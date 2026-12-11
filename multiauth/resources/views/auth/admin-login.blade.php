@extends('layouts.auth')
@section('title', 'Admin sign in')

@section('auth')
    <h1>Admin sign in</h1>
    <p class="sub">For {{ $mbSiteName }} staff only</p>
    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf
        <div class="fld">
            <label for="email">Email address</label>
            <input id="email" type="email" class="mb-input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="username" inputmode="email" autocapitalize="none" spellcheck="false" autofocus>
            @error('email')<span class="err">{{ $message }}</span>@enderror
        </div>
        <div class="fld">
            <label for="password">Password</label>
            <div class="pw">
                <input id="password" type="password" class="mb-input @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                <button type="button" class="js-eye" aria-label="Show password" aria-pressed="false">Show</button>
            </div>
            @error('password')<span class="err">{{ $message }}</span>@enderror
        </div>
        <div class="auth-row">
            <label><input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}> Keep me signed in</label>
            @if (Route::has('password.request'))<a href="{{ route('password.request') }}">Forgot password?</a>@endif
        </div>
        <button type="submit" class="mb-btn block">Sign in to admin</button>
    </form>
    <p class="auth-switch">Shopping? <a href="{{ route('login') }}">Customer sign in</a></p>
@endsection
