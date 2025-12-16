@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="login-box">



        <div class="login-form">
            <a href="{{ url('/') }}" class="login-logo">
                <img src="{{ asset('rgptech.png') }}" alt="Logo" />
            </a>

            @if (session('status'))
            <div class="alert alert-success" role="alert">
                {{ session('status') }}
            </div>
            @endif

            <div class="login-welcome">
                Welcome back, <br />Please login to your account to start your session.
            </div>
            <div class="mb-3">
                <label class="form-label">{{ __('Username') }}</label>
                <input type="text" class="form-control @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" autocomplete="username" autofocus>
                @error('username')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
            <div class="mb-3">
                <div class="d-flex justify-content-between">
                    <label class="form-label">Password</label>
                    @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="btn-link ml-auto">{{ __('Forgot Your
                            Password?') }}</a>
                    @endif
                </div>
                <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" autocomplete="current-password">

                @error('password')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
                @enderror
            </div>
            <div class="login-form-actions" style="display:flex;justify-content:space-between">

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember')
                            ? 'checked' : '' }}>

                    <label class="form-check-label" for="remember">
                        {{ __('Remember Me') }}
                    </label>
                </div>

                <button type="submit" class="btn"> <span class="icon"> <i class="bi bi-arrow-right-circle"></i>
                    </span>
                    {{ __('Login') }}</button>
            </div>

            <div class="login-form-footer">
                <div class="additional-link">
                    Don't have an account? <a href="{{ route('register') }}"> Signup</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

