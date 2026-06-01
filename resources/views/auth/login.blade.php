@extends('layouts.login_app')

@section('content')
    <form id="loginForm" method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="field-wrap">
            <input type="email" name="email" class="field-input" id="email" placeholder="User Email"
                value="{{ old('email') }}" autocomplete="username"  />
            <i class="bi bi-envelope field-icon"></i>
        </div>
        <x-input-error :messages="$errors->get('email')" class="mt-2" />

        <!-- Password -->
        <div class="field-wrap mt-4"> 
            <input type="password" name="password" class="field-input" id="password"
                placeholder="Password" autocomplete="current-password" style="padding-right:3rem;"  />
            <i class="bi bi-lock field-icon"></i>
            <button class="eye-toggle" type="button" onclick="togglePwd()" id="eyeBtn" aria-label="Toggle password">
                <i class="bi bi-eye" id="eyeIco"></i>
            </button>
        </div>
        <x-input-error :messages="$errors->get('password')" class="mt-2" />


        <div class="opt-row">
            <label class="check-label">
                <input type="checkbox" name="remember" class="custom-cb" id="remember_me" />
                {{ __('app.remember_me') }}
            </label>
            @if (Route::has('password.request'))
            <a  class="forgot-link"  href="{{ route('password.request') }}">{{ __('app.forgot_password') }}</a>
            @endif
        </div>

        <button class="login-btn" type="submit" id="loginBtn">
            <span id="btnText">{{ __('app.login_to_sanad') }}</span>
            <i class="bi bi-arrow-right-circle-fill" id="btnIcon"></i>
        </button>
    </form>
@endsection
