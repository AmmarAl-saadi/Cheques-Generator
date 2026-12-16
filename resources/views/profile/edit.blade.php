@extends('layouts.app')

@section('content')
<style>
    .profile-container {
        max-width: 700px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .profile-header {
        border-bottom: 2px solid var(--gray-200);
        padding-bottom: 1rem;
        margin-bottom: 0.5rem;
    }

    .profile-title {
        font-size: 1.6rem;
        font-weight: 800;
        color: var(--navy);
    }

    .profile-card {
        background-color: var(--white);
        border-radius: 8px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        padding: 2rem;
        border: 1px solid var(--gray-200);
    }

    .card-title {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        margin-bottom: 1.25rem;
    }

    .form-group label {
        font-weight: 700;
        font-size: 0.9rem;
        color: var(--gray-700);
    }

    .form-control {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1.5px solid var(--gray-200);
        border-radius: 6px;
        font-size: 0.95rem;
        font-family: inherit;
        background-color: var(--white);
        color: var(--gray-800);
        transition: border-color 0.2s;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--sky);
    }

    .form-control:disabled {
        background-color: var(--gray-100);
        color: var(--gray-700);
        cursor: not-allowed;
    }

    .btn-save {
        background-color: var(--navy);
        color: var(--white);
        font-weight: 700;
        padding: 0.75rem 1.5rem;
        border-radius: 6px;
        border: none;
        cursor: pointer;
        font-size: 0.95rem;
        transition: background-color 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .btn-save:hover {
        background-color: var(--sky);
    }
</style>

<div class="profile-container">
    <div class="profile-header">
        <h1 class="profile-title">{{ __('Profile Settings') }}</h1>
    </div>

    <!-- Account Information Card -->
    <div class="profile-card">
        <h2 class="card-title">👤 {{ __('Account Details') }}</h2>
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf

            <!-- Name -->
            <div class="form-group">
                <label for="name">{{ __('Name') }}</label>
                <input id="name" class="form-control" type="text" name="name" value="{{ old('name', $user->name) }}" required placeholder="{{ __('Name') }}">
            </div>

            <!-- Email (Read-Only) -->
            <div class="form-group">
                <label for="email">{{ __('Email') }}</label>
                <input id="email" class="form-control" type="email" value="{{ $user->email }}" disabled>
            </div>

            <!-- Phone Number -->
            <div class="form-group">
                <label for="phone">{{ __('Phone Number') }}</label>
                <input id="phone" class="form-control" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" required placeholder="+962 7 XXXX XXXX" autocomplete="tel">
            </div>

            <button type="submit" class="btn-save">
                💾 {{ __('Update Profile') }}
            </button>
        </form>
    </div>

    <!-- Change Password Card -->
    <div class="profile-card">
        <h2 class="card-title">🔑 {{ __('Change Password') }}</h2>
        <form method="POST" action="{{ route('profile.password') }}">
            @csrf

            <!-- Current Password -->
            <div class="form-group">
                <label for="current_password">{{ __('Current Password') }}</label>
                <input id="current_password" class="form-control" type="password" name="current_password" required placeholder="••••••••">
            </div>

            <!-- New Password -->
            <div class="form-group">
                <label for="password">{{ __('New Password') }}</label>
                <input id="password" class="form-control" type="password" name="password" required placeholder="••••••••">
            </div>

            <!-- Confirm New Password -->
            <div class="form-group">
                <label for="password_confirmation">{{ __('Confirm New Password') }}</label>
                <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required placeholder="••••••••">
            </div>

            <button type="submit" class="btn-save">
                🔒 {{ __('Change Password') }}
            </button>
        </form>
    </div>
</div>
@endsection
