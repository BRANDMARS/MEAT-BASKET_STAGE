@extends('layouts.auth')
@section('title', 'Create account')

@section('auth')
    @include('auth.partials.signup-form')
    <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
@endsection
