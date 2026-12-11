@extends('layouts.auth')
@section('title', 'Confirm password')

@section('auth')
    <h1>Confirm your password</h1>
    <p class="sub">Please confirm your password before continuing.</p>
    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div class="fld">
            <label for="password">Password</label>
            <div class="pw">
                <input id="password" type="password" class="mb-input @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">
                <button type="button" class="js-eye" aria-label="Show password" aria-pressed="false">Show</button>
            </div>
            @error('password')<span class="err">{{ $message }}</span>@enderror
        </div>
        <button type="submit" class="mb-btn block">Confirm password</button>
    </form>
    @if (Route::has('password.request'))
        <p class="auth-switch"><a href="{{ route('password.request') }}">Forgot your password?</a></p>
    @endif
@endsection
