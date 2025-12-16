@extends('layouts.app')

@section('content')
<form id="registration-form" method="POST" action="{{ route('register') }}">
    @csrf
    <div class="login-box">
        <div class="login-form">
             <a href="{{ url('/') }}" class="login-logo">
                    <img src="{{ asset('rgptech.png') }}" alt="Logo" />
                </a>
                <div class="login-welcome">
                    Welcome back, <br />Please create your account.
                </div>
            <div class="mb-3">
                <label class="form-label">{{ __('Email') }}</label>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" autocomplete="email">
                @error('email')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">{{ __('Username') }}</label>
                <input type="text" class="form-control  @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" autocomplete="username" autofocus>

                @error('username')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror

            </div>
            <div class="mb-3">
                <label class="form-label">{{ __('Password') }}</label>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" autocomplete="new-password" placeholder="Minimum of 6 characters password">
                <input id="plan_get" name="plan_get" type="hidden">
                @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('Confirm Password') }}</label>
                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" autocomplete="new-password">
            </div>


            <div class="login-form-actions">
                <button id="submit-btn" type="submit" class="btn"> <span class="icon"> <i class="bi bi-arrow-right-circle"></i> </span>
                <span id="front-text">Signup</span>
                <span id="waiting-msg" style="display: none;">Please wait...</span> </button>
            </div>

            <div class="login-form-footer">
                <div class="additional-link">
                    Already have an account? <a href="{{ route('login') }}"> Login</a>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection
