@extends('layouts.app')

@section('content')
<style>
    .admin-container {
        max-width: 1000px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid var(--gray-200);
        padding-bottom: 1rem;
        margin-bottom: 0.5rem;
    }

    .admin-title {
        font-size: 1.6rem;
        font-weight: 800;
        color: var(--navy);
    }

    .users-card {
        background-color: var(--white);
        border-radius: 8px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        overflow: hidden;
        border: 1px solid var(--gray-200);
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .users-table {
        width: 100%;
        border-collapse: collapse;
        text-align: right;
    }

    .users-table th {
        background-color: var(--gray-100);
        color: var(--gray-700);
        font-weight: 700;
        padding: 1rem 1.5rem;
        font-size: 0.95rem;
        border-bottom: 2px solid var(--gray-200);
    }

    .users-table td {
        padding: 1rem 1.5rem;
        font-size: 0.95rem;
        border-bottom: 1px solid var(--gray-200);
        vertical-align: middle;
        color: var(--gray-800);
    }

    .users-table tr:hover {
        background-color: #f8fafc;
    }

    /* Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.35rem 0.8rem;
        border-radius: 9999px;
        font-size: 0.85rem;
        font-weight: 700;
        gap: 0.3rem;
    }

    .badge-approved {
        background-color: #d1fae5;
        color: #065f46;
    }

    .badge-pending {
        background-color: #fee2e2;
        color: #991b1b;
    }

    /* Buttons */
    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem 1rem;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 700;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        gap: 0.3rem;
        text-decoration: none;
    }

    .btn-approve {
        background-color: #10b981;
        color: white;
    }

    .btn-approve:hover {
        background-color: #059669;
    }

    .btn-deactivate {
        background-color: #ef4444;
        color: white;
    }

    .btn-deactivate:hover {
        background-color: #dc2626;
    }

    .btn-reset {
        background-color: var(--navy);
        color: white;
    }

    .btn-reset:hover {
        background-color: var(--sky);
    }

    .admin-badge {
        background-color: #dbeafe;
        color: #1e40af;
        padding: 0.2rem 0.5rem;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 700;
        margin-right: 0.5rem;
    }
</style>

<div class="admin-container">
    <div class="admin-header">
        <h1 class="admin-title">{{ __('User Management & Activation') }}</h1>
        <div style="font-size: 0.95rem; font-weight: 600; color: var(--gray-600);">
            {{ __('Total Users') }}: {{ count($users) }}
        </div>
    </div>

    <div class="users-card">
        <div class="table-responsive">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Email') }}</th>
                        <th style="white-space: nowrap;">{{ __('Phone Number') }}</th>
                        <th>{{ __('Registration Date') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td style="font-weight: 700;">
                                {{ $user->name }}
                                @if($user->is_admin)
                                    <span class="admin-badge">{{ __('Admin') }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="mailto:{{ $user->email }}" style="color: var(--blue); text-decoration: none; font-weight: 600;">
                                    {{ $user->email }}
                                </a>
                            </td>
                            <td style="white-space: nowrap;">
                                @if($user->phone)
                                    <a href="tel:{{ $user->phone }}" style="color: var(--navy); text-decoration: none; font-weight: 600; direction: ltr; display: inline-block; white-space: nowrap;">
                                        {{ $user->phone }}
                                    </a>
                                @else
                                    <span style="color: var(--gray-600); font-style: italic;">-</span>
                                @endif
                            </td>
                            <td style="color: var(--gray-600);">
                                {{ $user->created_at->format('Y-m-d H:i') }}
                            </td>
                            <td>
                                @if($user->is_approved)
                                    <span class="status-badge badge-approved">
                                        {{ __('Active') }}
                                    </span>
                                @else
                                    <span class="status-badge badge-pending">
                                        {{ __('Pending') }}
                                    </span>
                                @endif
                            <td>
                                <div style="display: flex; gap: 0.5rem; justify-content: flex-start; align-items: center; flex-wrap: wrap;">
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.approve', $user->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="btn-action {{ $user->is_approved ? 'btn-deactivate' : 'btn-approve' }}">
                                                @if($user->is_approved)
                                                    {{ __('Deactivate') }}
                                                @else
                                                    {{ __('Activate') }}
                                                @endif
                                            </button>
                                        </form>
 
                                        <button type="button" onclick="resetPasswordPrompt({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ route('admin.users.reset-password', $user->id) }}')" class="btn-action btn-reset">
                                            🔑 {{ __('Reset Password') }}
                                        </button>

                                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('{{ __('Are you sure you want to delete this user account?') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action btn-deactivate">
                                                {{ __('Delete Account') }}
                                            </button>
                                        </form>
                                    @else
                                        <span style="color: var(--gray-600); font-style: italic;">{{ __('Current Account') }}</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 2rem; color: var(--gray-600);">
                                {{ __('No registered users yet.') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function resetPasswordPrompt(userId, userName, url) {
        const password = prompt("{{ __('Enter new password for') }} " + userName + ":");
        if (password === null) return; // cancelled
        if (password.length < 8) {
            alert("{{ __('Password must be at least 8 characters long.') }}");
            return;
        }

        const form = document.createElement('form');
        form.method = 'POST';
        form.action = url;

        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        form.appendChild(csrfInput);

        const passInput = document.createElement('input');
        passInput.type = 'hidden';
        passInput.name = 'password';
        passInput.value = password;
        form.appendChild(passInput);

        document.body.appendChild(form);
        form.submit();
    }
</script>
@endsection
