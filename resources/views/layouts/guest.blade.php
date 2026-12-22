<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cheques Generator</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200..1000&family=Tajawal:wght@200..900&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #66001F;
            --blue: #7F0A2B;
            --sky: #9A1B3D;
            --gold: #66001F;
            --white: #ffffff;
            --gray-100: #FEFCEF;
            --gray-200: #E9E0CE;
            --gray-600: #6E5A60;
            --gray-700: #554248;
            --gray-800: #2B1B21;
            --danger: #C0392B;
            --cairo: 'Plus Jakarta Sans', 'Cairo', sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        input, select, textarea, button, input[type="date"] {
            font-family: 'Cairo', var(--cairo), sans-serif !important;
        }

        body {
            font-family: var(--cairo);
            background: #FEFCEF;
            color: var(--gray-800);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .auth-container {
            width: 100%;
            max-width: 480px;
            background-color: var(--white);
            border-radius: 16px;
            box-shadow: 0 2px 16px rgba(61, 0, 18, 0.08);
            border: 1px solid var(--gray-200);
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
        }

        /* Top decorative line */
        .auth-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: #66001F;
        }

        .auth-logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo-text {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--navy);
            text-decoration: none;
            display: inline-block;
            direction: ltr !important;
        }

        .logo-text span {
            color: var(--gold);
        }

        .auth-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--navy);
            text-align: center;
            margin-bottom: 1.5rem;
        }

        /* Forms styling */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-group label {
            display: block;
            font-size: 0.9rem;
            font-weight: 700;
            margin-bottom: 0.4rem;
            color: var(--gray-700);
        }

        .form-control {
            width: 100%;
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-family: var(--cairo);
            font-size: 0.95rem;
            color: var(--gray-800);
            outline: none;
            transition: all 0.2s ease;
        }

        .form-control:focus {
            border-color: var(--navy);
            box-shadow: 0 0 0 3px rgba(102, 0, 31, 0.15);
        }

        /* Error/Validation Alert */
        .alert-errors {
            background-color: #FDECEA;
            border: 1px solid #fca5a5;
            color: #C0392B;
            padding: 0.85rem 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .alert-errors ul {
            list-style: none;
            padding-right: 0.5rem;
        }

        .alert-status {
            background-color: #E3F5EC;
            border: 1px solid #a7f3d0;
            color: #1B7F5B;
            padding: 0.85rem 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.85rem;
            font-weight: 600;
        }

        /* Footer and action links */
        .form-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 1.5rem;
            gap: 1rem;
        }

        .auth-link {
            color: var(--blue);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 700;
            transition: color 0.2s;
        }

        .auth-link:hover {
            color: var(--navy);
            text-decoration: underline;
        }

        .btn-auth {
            background-color: var(--navy);
            color: var(--white);
            font-family: var(--cairo);
            font-weight: 700;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.95rem;
        }

        .btn-auth:hover {
            background-color: var(--blue);
            transform: translateY(-1px);
        }

        .btn-auth:active {
            transform: translateY(0);
        }

        /* Remember me checkbox */
        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--gray-600);
        }

        .checkbox-label input {
            cursor: pointer;
            width: 16px;
            height: 16px;
            accent-color: var(--navy);
        }
    </style>
</head>
<body>
    <div style="position: absolute; top: 1.5rem; right: 1.5rem; font-weight: 700; font-size: 0.9rem; z-index: 1000;">
        @if(app()->getLocale() == 'ar')
            <a href="{{ route('lang.switch', 'en') }}" style="color: var(--navy); text-decoration: none; background-color: var(--white); padding: 0.5rem 1rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid var(--gray-200);">English</a>
        @else
            <a href="{{ route('lang.switch', 'ar') }}" style="color: var(--navy); text-decoration: none; background-color: var(--white); padding: 0.5rem 1rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border: 1px solid var(--gray-200);">العربية</a>
        @endif
    </div>
    <div class="auth-container">
        <div class="auth-logo">
            <a href="/" class="logo-text">
                <img src="{{ asset('logo.png') }}" alt="Logo" style="height: 60px; width: auto; object-fit: contain; display: block; margin: 0 auto 0.5rem;">
            </a>
            <div style="font-size: 1.6rem; font-weight: 800; color: var(--navy); line-height: 1.2;">شيكاتي</div>
        </div>
        
        {{ $slot }}
    </div>
</body>
</html>
