<x-guest-layout>
    <h2 class="auth-title">{{ __('Login') }}</h2>

    <!-- Session Status -->
    @if (session('status'))
        <div class="alert-status">
            {!! session('status') !!}
        </div>
    @endif

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="alert-errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{!! $error !!}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="form-group">
            <label for="email">{{ __('Email') }}</label>
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="example@domain.com">
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password">{{ __('Password') }}</label>
            <input id="password" class="form-control" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
        </div>

        <!-- Remember Me -->
        <div class="form-group">
            <label for="remember_me" class="checkbox-label">
                <input id="remember_me" type="checkbox" name="remember">
                <span>{{ __('Remember me on this device') }}</span>
            </label>
        </div>

        <div class="form-actions">
            @if (Route::has('password.request'))
                <a class="auth-link" href="#" onclick="alert('{{ __('Please contact +962 7 8260 4444 to reset your password.') }}'); return false;">
                    {{ __('Forgot password?') }}
                </a>
            @endif

            <div style="display: flex; gap: 0.5rem; align-items: center;">
                <a class="auth-link" href="{{ route('register') }}" style="margin-left: 1rem;">{{ __('Register') }}</a>
                <button type="submit" class="btn-auth">
                    {{ __('Sign In') }}
                </button>
            </div>
        </div>
    </form>
</x-guest-layout>
