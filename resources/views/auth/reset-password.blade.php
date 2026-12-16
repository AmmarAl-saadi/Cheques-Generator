<x-guest-layout>
    <h2 class="auth-title">إعادة تعيين كلمة المرور</h2>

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

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div class="form-group">
            <label for="email">البريد الإلكتروني</label>
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus placeholder="example@domain.com">
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password">كلمة المرور الجديدة</label>
            <input id="password" class="form-control" type="password" name="password" required placeholder="••••••••">
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
            <label for="password_confirmation">تأكيد كلمة المرور الجديدة</label>
            <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required placeholder="••••••••">
        </div>

        <div class="form-actions" style="justify-content: flex-end;">
            <button type="submit" class="btn-auth">
                تحديث كلمة المرور
            </button>
        </div>
    </form>
</x-guest-layout>
