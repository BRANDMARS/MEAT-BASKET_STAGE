@extends('layouts.auth')
@section('title', 'Reset password')

@section('auth')
    <h1>Choose a new password</h1>
    <p class="sub">Use at least 8 characters.</p>
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div class="fld">
            <label for="email">Email address</label>
            <input id="email" type="email" class="mb-input @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" inputmode="email" autocapitalize="none" spellcheck="false">
            @error('email')<span class="err">{{ $message }}</span>@enderror
        </div>
        <div class="fld">
            <label for="password">New password</label>
            <div class="pw">
                <input id="password" type="password" class="mb-input @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" minlength="8">
                <button type="button" class="js-eye" aria-label="Show password" aria-pressed="false">Show</button>
            </div>
            @error('password')<span class="err">{{ $message }}</span>@enderror
        </div>
        <div class="fld">
            <label for="password-confirm">Confirm new password</label>
            <div class="pw">
                <input id="password-confirm" type="password" class="mb-input" name="password_confirmation" required autocomplete="new-password" minlength="8">
                <button type="button" class="js-eye" aria-label="Show password" aria-pressed="false">Show</button>
            </div>
        </div>
        <button type="submit" class="mb-btn block">Reset password</button>
    </form>
@endsection
