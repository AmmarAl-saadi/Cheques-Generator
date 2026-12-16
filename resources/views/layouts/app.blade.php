<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cheques Generator</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400;1,700&family=Cairo:wght@200..1000&family=Noto+Naskh+Arabic:wght@400..700&family=Tajawal:wght@200..900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --navy: #1E3A8A;
            --blue: #2563EB;
            --sky: #38BDF8;
            --gold: #d4a017;
            --cheque-bg: #f5f0e8;
            --cheque-border: #1a3a6b;
            --white: #ffffff;
            --gray-100: #f0f4f8;
            --gray-200: #e2e8f0;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --danger: #dc2626;
            --cairo: 'Cairo', sans-serif;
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
            background-color: var(--gray-100);
            color: var(--gray-800);
            direction: rtl;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar Styles */
        .navbar {
            background-color: var(--white);
            border-bottom: 1px solid var(--gray-200);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--navy);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            direction: ltr !important;
        }

        .navbar-brand span {
            color: var(--gold);
        }

        .navbar-menu {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .nav-link {
            color: var(--gray-700);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.95rem;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            color: var(--blue);
            background-color: var(--gray-100);
        }

        .user-info {
            color: var(--gray-600);
            font-size: 0.9rem;
            font-weight: 600;
            border-left: 1px solid var(--gray-200);
            padding-left: 1.5rem;
            margin-left: 0.5rem;
        }

        .btn-logout {
            background: none;
            border: none;
            color: var(--danger);
            font-family: var(--cairo);
            font-weight: 700;
            cursor: pointer;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.2s ease;
        }

        .btn-logout:hover {
            background-color: #fee2e2;
        }

        /* Container & Grid layout */
        .container {
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
            padding: 2rem;
            flex: 1;
        }

        /* Alert notifications */
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-weight: 600;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert-danger {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        /* Print styles */
        @media print {
            .navbar, .sidebar, .no-print {
                display: none !important;
            }
            body {
                background: white;
                color: black;
                padding: 0;
                margin: 0;
            }
            .container {
                padding: 0;
                margin: 0;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('cheque.index') }}" class="navbar-brand">
            <img src="{{ asset('logo.png') }}" alt="Logo" style="height: 48px; width: auto; object-fit: contain;">
        </a>

        <div style="display: flex; gap: 1rem; align-items: center;">
            <div class="lang-switcher" style="display: flex; gap: 0.5rem; font-weight: 700; font-size: 0.9rem;">
                @if(app()->getLocale() == 'ar')
                    <a href="{{ route('lang.switch', 'en') }}" class="nav-link" style="color: var(--blue);">English</a>
                @else
                    <a href="{{ route('lang.switch', 'ar') }}" class="nav-link" style="color: var(--blue);">العربية</a>
                @endif
            </div>

            @auth
            <div class="navbar-menu">
                @if(!str_contains(request()->header('User-Agent'), 'Electron'))
                    <a href="{{ asset('Cheques_Setup.exe') }}" class="nav-link" download style="color: #10b981; border: 1px solid #10b981; display: inline-flex; align-items: center; gap: 0.3rem;">
                        💻 {{ __('Download Desktop App') }} (.exe)
                    </a>
                    @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.users.index') }}" class="nav-link" style="color: var(--gold); border: 1px solid var(--gold);">
                        {{ __('Manage Users') }}
                    </a>
                    @endif
                @endif
                <a href="{{ route('cheque.history') }}" class="nav-link">
                    {{ __('Cheque History') }} ({{ auth()->user()->cheques()->count() }})
                </a>
                @if(!str_contains(request()->header('User-Agent'), 'Electron'))
                    <a href="{{ route('profile.edit') }}" class="nav-link" style="display: inline-flex; align-items: center; gap: 0.3rem;">
                        👤 {{ __('Profile Settings') }}
                    </a>
                    <span class="user-info">
                        {{ __('Welcome, :name', ['name' => auth()->user()->name]) }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-logout">
                            {{ __('Logout') }}
                        </button>
                    </form>
                @endif
            </div>
            @endauth
        </div>
    </nav>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success no-print">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger no-print">
                <ul style="list-style: none;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
