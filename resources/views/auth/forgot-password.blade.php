<x-guest-layout>
    <h2 class="auth-title">استعادة كلمة المرور</h2>

    <div style="font-size: 0.9rem; color: var(--gray-600); margin-bottom: 1.5rem; line-height: 1.6; text-align: justify;">
        نسيت كلمة المرور؟ لا توجد مشكلة. أدخل بريدك الإلكتروني وسنرسل لك رابطاً لإعادة تعيين كلمة المرور واختيار واحدة جديدة.
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="alert-status">
            {{ session('status') }}
        </div>
    @endif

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

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="form-group">
            <label for="email">البريد الإلكتروني</label>
            <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="example@domain.com">
        </div>

        <div class="form-actions">
            <a class="auth-link" href="{{ route('login') }}">
                العودة لتسجيل الدخول
            </a>

            <button type="submit" class="btn-auth">
                إرسال رابط الاستعادة
            </button>
        </div>
    </form>
</x-guest-layout>
