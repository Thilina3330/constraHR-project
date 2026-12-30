@extends('layouts.app')

@section('content')
<style>
    .card-header {
        background-color: #082544;
        color: white;
    }

    .logo_1 {
        text-align: center;
        margin-top: 15px;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Reset Password') }}</div>

                <div class="logo_1">
                    <img src="{{ asset('images/logo_1.png') }}" alt="Logo" class="img-fluid" style="max-height: 140px;">
                </div>

                <h1 class="text-center mt-2">Welcome to ConstraHR</h1>
                <p class="text-center text-muted mb-0">Enter your email address to receive a password reset link</p>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end">{{ __('Email Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4 text-center">
                                <button type="submit" class="btn btn-primary" style="background-color:#F59A00; border-color:#F59A00;">
                                    {{ __('Send Password Reset Link') }}
                                </button>
                            </div>
                        </div>

                        <div class="text-center mt-3">
                            <span class="text-muted">Remember your password?</span>
                            <a href="{{ route('login') }}" class="text-decoration-none fw-bold" style="color: #0c0fbb;">Back to Login</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
