<x-guest-layout>
    <h2 class="auth-title">{{ __('Register Account') }}</h2>

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="alert-errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="form-group">
            <label for="name">{{ __('Name') }}</label>
            <input id="name" class="form-control" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="{{ __('Name') }}">
        </div>

        <!-- Email Address -->
        <div class="form-group">
            <label for="email">{{ __('Email') }}</label>
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required placeholder="example@domain.com">
        </div>

        <!-- Phone Number -->
        <div class="form-group">
            <label for="phone">{{ __('Phone Number') }}</label>
            <input id="phone" class="form-control" type="tel" name="phone" value="{{ old('phone') }}" required placeholder="+962 7 XXXX XXXX" autocomplete="tel">
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password">{{ __('Password') }}</label>
            <input id="password" class="form-control" type="password" name="password" required autocomplete="new-password" placeholder="••••••••">
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
            <label for="password_confirmation">{{ __('Confirm Password') }}</label>
            <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required placeholder="••••••••">
        </div>

        <div class="form-actions">
            <a class="auth-link" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <button type="submit" class="btn-auth">
                {{ __('Register') }}
            </button>
        </div>
    </form>
</x-guest-layout>
