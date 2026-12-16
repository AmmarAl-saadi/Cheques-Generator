<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('Issued Cheques Report') }} - Cheques Generator</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #0f172a;
            --navy-light: #1e293b;
            --sky: #0284c7;
            --sky-light: #e0f2fe;
            --gold: #d97706;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --white: #ffffff;
            --green: #10b981;
            --green-light: #d1fae5;
            --purple: #8b5cf6;
            --purple-light: #ede9fe;
            --font-family: 'Cairo', sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-family);
            background-color: #f3f4f6;
            color: var(--gray-800);
            line-height: 1.5;
            padding: 0;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            word-spacing: 0.12em;
        }

        /* Top Toolbar Styles */
        .no-print-toolbar {
            background-color: var(--navy);
            color: var(--white);
            padding: 0.8rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .toolbar-title {
            font-weight: 700;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn {
            font-family: var(--font-family);
            font-size: 0.85rem;
            font-weight: 700;
            padding: 0.55rem 1.2rem;
            border-radius: 6px;
            cursor: pointer;
            border: 1px solid transparent;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: all 0.2s;
        }

        .btn-primary {
            background-color: #0066ff;
            color: var(--white);
        }

        .btn-primary:hover {
            background-color: #0052cc;
        }

        .btn-secondary {
            background-color: transparent;
            color: var(--white);
            border-color: var(--gray-300);
        }

        .btn-secondary:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        /* Page Container */
        .report-page-container {
            max-width: 100%;
            margin: 0;
            padding: 1.5rem;
        }

        /* Printable Document Content */
        #reportContent {
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
            padding: 2.5rem;
            border: 1px solid var(--gray-200);
        }

        /* Report Header */
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2rem;
        }

        .logo-section img {
            height: 55px;
            width: auto;
            object-fit: contain;
        }

        .logo-section p {
            font-size: 0.8rem;
            color: var(--gray-700);
            margin-top: 0.25rem;
            font-weight: 600;
        }

        /* Metadata Section */
        .meta-section {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .meta-card {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background-color: var(--gray-50);
            border: 1px solid var(--gray-200);
            padding: 0.5rem 1rem;
            border-radius: 8px;
        }

        .meta-icon-wrapper {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--sky-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--sky);
        }

        .meta-text {
            display: flex;
            flex-direction: column;
        }

        .meta-label {
            font-size: 0.75rem;
            color: var(--gray-700);
            font-weight: 600;
        }

        .meta-value {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--navy);
        }

        /* Title Area */
        .report-title-container {
            text-align: center;
            margin-bottom: 2.5rem;
            position: relative;
        }

        .report-title {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--navy);
            margin-bottom: 0.5rem;
        }

        .title-divider {
            width: 100px;
            height: 4px;
            background-color: #0066ff;
            margin: 0.5rem auto 0;
            border-radius: 2px;
            position: relative;
        }

        .title-divider::after {
            content: '';
            position: absolute;
            width: 6px;
            height: 6px;
            background-color: #0066ff;
            border-radius: 50%;
            bottom: -1px;
            {{ app()->getLocale() == 'ar' ? 'left: -12px;' : 'right: -12px;' }}
        }

        /* Stats Cards */
        .stats-summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }

        .stat-card {
            border: 1px solid var(--gray-200);
            border-radius: 12px;
            padding: 1.5rem;
            background-color: var(--white);
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
            transition: transform 0.2s;
        }

        .stat-info {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .stat-label {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--gray-700);
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 800;
        }

        .stat-icon-container {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Stat Specific Theme */
        .stat-total {
            border-left: 4px solid var(--purple);
        }
        .stat-total .stat-value { color: var(--purple); }
        .stat-total .stat-icon-container {
            background-color: var(--purple-light);
            color: var(--purple);
        }

        .stat-month {
            border-left: 4px solid var(--green);
        }
        .stat-month .stat-value { color: var(--green); }
        .stat-month .stat-icon-container {
            background-color: var(--green-light);
            color: var(--green);
        }

        .stat-amount {
            border-left: 4px solid var(--sky);
        }
        .stat-amount .stat-value { color: var(--sky); }
        .stat-amount .stat-icon-container {
            background-color: var(--sky-light);
            color: var(--sky);
        }

        /* Search / Filter Toolbar inside printable wrapper */
        .table-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .toolbar-left, .toolbar-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .action-select-btn {
            background-color: var(--white);
            border: 1px solid var(--gray-300);
            border-radius: 6px;
            padding: 0.45rem 1rem;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--gray-800);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .search-container {
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-input {
            border: 1px solid var(--gray-300);
            border-radius: 6px;
            padding: 0.45rem 1rem 0.45rem 2.5rem;
            font-size: 0.85rem;
            width: 240px;
            font-family: inherit;
            color: var(--gray-800);
        }

        .search-icon-wrapper {
            position: absolute;
            left: 0.75rem;
            color: var(--gray-700);
            display: flex;
            align-items: center;
        }

        /* Modern Table Style */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid var(--gray-200);
            margin-bottom: 1.5rem;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
        }

        .report-table th, .report-table td {
            padding: 0.9rem 1.2rem;
            text-align: center;
            vertical-align: middle;
            border-bottom: 1px solid var(--gray-200);
        }

        .report-table td {
            font-weight: 700;
        }

        .report-table th {
            background-color: var(--navy);
            color: var(--white);
            font-weight: 700;
            font-size: 0.8rem;
            text-transform: uppercase;
        }

        .report-table th .th-content {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
        }

        .report-table tbody tr:hover {
            background-color: var(--gray-50);
        }

        .cell-bold {
            font-weight: 700;
            color: var(--navy);
        }

        .badge-jd {
            background-color: var(--sky-light);
            color: var(--sky);
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 800;
            display: inline-block;
            margin-inline-end: 0.4rem;
        }

        .badge-crossing {
            display: inline-block;
            background-color: var(--gray-100);
            color: var(--gray-700);
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            font-size: 0.7rem;
            font-weight: 700;
        }

        .btn-view-details {
            background-color: var(--white);
            border: 1px solid var(--gray-300);
            color: var(--gray-800);
            border-radius: 6px;
            padding: 0.35rem 0.8rem;
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            transition: all 0.2s;
        }

        .btn-view-details:hover {
            background-color: var(--gray-100);
            color: var(--sky);
            border-color: var(--sky);
        }

        /* Footer / Pagination Mock */
        .table-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.85rem;
            color: var(--gray-700);
            margin-top: 1rem;
        }

        .pagination-mock {
            display: flex;
            gap: 0.25rem;
        }

        .page-num {
            width: 32px;
            height: 32px;
            border: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            text-decoration: none;
            color: var(--gray-800);
            font-weight: 600;
        }

        .page-num.active {
            background-color: #0066ff;
            color: var(--white);
            border-color: #0066ff;
        }

        /* SVG Icon Utility Styles */
        .icon-svg {
            width: 18px;
            height: 18px;
            fill: currentColor;
            display: inline-block;
            vertical-align: middle;
        }


        /* Print Settings and Page Breaks */
        @media print {
            /* Hide everything not part of the report */
            .no-print,
            .no-print-toolbar,
            .table-toolbar,
            .report-table th:last-child,
            .report-table td:last-child {
                display: none !important;
            }

            body {
                background-color: #ffffff !important;
                padding: 0;
                margin: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .report-page-container {
                margin: 0;
                padding: 0;
                max-width: 100%;
                justify-content: flex-start;
                align-items: flex-start;
            }

            #reportContent {
                box-shadow: none !important;
                border: none !important;
                padding: 0.8rem !important;
                width: 100% !important;
                max-width: 100% !important;
            }

            .stats-summary {
                margin-bottom: 1rem !important;
                gap: 0.75rem !important;
            }

            .stat-card {
                padding: 0.7rem 1rem !important;
            }

            .report-table th,
            .report-table td {
                padding: 0.5rem 0.6rem !important;
                font-size: 0.78rem !important;
                white-space: normal !important;
                word-wrap: break-word !important;
            }

            .report-header {
                margin-bottom: 0.75rem !important;
            }

            .report-title-container {
                margin-bottom: 1rem !important;
            }

            .report-title {
                font-size: 1.6rem !important;
            }
        }

        @page {
            size: A4 portrait;
            margin: 1cm;
        }
    </style>
</head>
<body>

    <!-- Dark Blue Toolbar / Header -->
    <div class="no-print-toolbar">
        <div class="toolbar-actions" style="{{ app()->getLocale() == 'ar' ? 'flex-direction: row-reverse;' : '' }}">
            <a href="{{ route('cheque.history') }}" class="btn btn-secondary">
                <svg class="icon-svg" viewBox="0 0 24 24" style="{{ app()->getLocale() == 'ar' ? 'transform: rotate(180deg);' : '' }}">
                    <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/>
                </svg>
                {{ __('Back to Log') }}
            </a>
            
            <button onclick="printReport()" class="btn btn-secondary" style="background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.3);">
                {{ __('Print') }}
            </button>

            <a href="{{ route('cheque.report.pdf') }}" class="btn btn-primary" target="_blank">
                {{ __('Save as PDF') }}
            </a>
        </div>

        <div class="toolbar-title" style="{{ app()->getLocale() == 'ar' ? 'flex-direction: row-reverse;' : '' }}">
            <span>{{ __('PDF Report Preview') }}</span>
            <svg class="icon-svg" viewBox="0 0 24 24">
                <path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/>
            </svg>
        </div>
    </div>

    <!-- Printable Content Container -->
    <div class="report-page-container">
        <div id="reportContent">
            
            <!-- Report Document Header -->
            <div class="report-header" style="direction: ltr !important;">
                <!-- Metadata items on top-left -->
                <div class="meta-section" style="direction: {{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}; {{ app()->getLocale() == 'ar' ? 'flex-direction: row;' : 'flex-direction: row-reverse;' }}">
                    <!-- Generated By -->
                    <div class="meta-card">
                        <div class="meta-icon-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon-svg" viewBox="0 0 24 24" width="18" height="18">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                            </svg>
                        </div>
                        <div class="meta-text">
                            <span class="meta-label">{{ __('Generated By') }}</span>
                            <span class="meta-value">{{ auth()->user()->name }}</span>
                        </div>
                    </div>

                    <!-- Date -->
                    <div class="meta-card">
                        <div class="meta-icon-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon-svg" viewBox="0 0 24 24" width="18" height="18">
                                <path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/>
                            </svg>
                        </div>
                        <div class="meta-text">
                            <span class="meta-label">{{ __('Report Date') }}</span>
                            <span class="meta-value">{{ now()->format('Y/m/d') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Logo Removed -->
                <div class="logo-section" style="display: none;"></div>
            </div>

            <!-- Title Area -->
            <div class="report-title-container">
                <h2 class="report-title">{{ __('Issued Cheques Report') }}</h2>
                <div class="title-divider"></div>
            </div>

            <!-- Summary Stats Section -->
            <div class="stats-summary">
                <!-- Total Cheques -->
                <div class="stat-card stat-total">
                    <div class="stat-info">
                        <span class="stat-label">{{ __('Total Cheques') }}</span>
                        <span class="stat-value">{{ $stats['total'] }}</span>
                    </div>
                    <div class="stat-icon-container">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon-svg" viewBox="0 0 24 24" width="24" height="24">
                            <path d="M14 2H6c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 2 2h18c1.1 0 2-.9 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/>
                        </svg>
                    </div>
                </div>

                <!-- Cheques this month -->
                <div class="stat-card stat-month">
                    <div class="stat-info">
                        <span class="stat-label">{{ __('Cheques this month') }}</span>
                        <span class="stat-value">{{ $stats['this_month'] }}</span>
                    </div>
                    <div class="stat-icon-container">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon-svg" viewBox="0 0 24 24" width="24" height="24">
                            <path d="M16 6l2.29 2.29-4.88 4.88-4-4L2 16.59 3.41 18l6-6 4 4 6.3-6.29L22 12V6z"/>
                        </svg>
                    </div>
                </div>

                <!-- Total Amount (JD) -->
                <div class="stat-card stat-amount">
                    <div class="stat-info">
                        <span class="stat-label">{{ __('Total Amounts') }}</span>
                        <span class="stat-value" style="direction: ltr; display: inline-block; text-align: right;">{{ number_format($stats['total_jd']) }} JD</span>
                    </div>
                    <div class="stat-icon-container">
                        <svg xmlns="http://www.w3.org/2000/svg" class="icon-svg" viewBox="0 0 24 24" width="24" height="24">
                            <path d="M21 18v1c0 1.1-.9 2-2 2H5c-1.11 0-2-.9-2-2V5c0-1.1.89-2 2-2h14c1.1 0 2 .9 2 2v1h-9c-1.11 0-2 .9-2 2v8c0 1.1.89 2 2 2h9zm-9-2h10V8H12v8zm4-2.5c-.83 0-1.5-.67-1.5-1.5s.67-1.5 1.5-1.5 1.5.67 1.5 1.5-.67 1.5-1.5 1.5z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Table Filter & Search Toolbar (Simulation) -->
            <div class="table-toolbar no-print" style="justify-content: center; margin-bottom: 1.5rem;">
                <div class="search-container">
                    <span class="search-icon-wrapper">
                        <svg class="icon-svg" viewBox="0 0 24 24" style="width: 16px; height: 16px;">
                            <path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/>
                        </svg>
                    </span>
                    <input type="text" class="search-input" placeholder="{{ __('Search Cheques...') }}" style="width: 320px;">
                </div>
            </div>

            <!-- Detailed Table -->
            <div class="table-responsive">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th style="width: 5%;">#</th>
                            <th style="width: 12%;">{{ __('Date') }}</th>
                            <th style="width: 16%;">{{ __('Beneficiary') }}</th>
                            <th style="width: 25%;">{{ __('Amount in Words') }}</th>
                            <th style="width: 14%;">{{ __('Amount') }}</th>
                            <th style="width: 12%;">{{ __('Paid For') }}</th>
                            <th style="width: 12%;">{{ __('Crossing') }}</th>
                            <th style="width: 16%;" class="no-print">{{ __('Actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cheques as $cheque)
                            @php
                                // Normalize all known merged Arabic word patterns
                                $fixArabic = function($text) {
                                    $replacements = [
                                        // Beneficiary name patterns
                                        'عمارالسعدي'       => 'عمار السعدي',
                                        'عمارال سعدي'      => 'عمار السعدي',
                                        // Amount in words patterns
                                        'دينارأردني'       => 'دينار أردني',
                                        'ديناراردني'       => 'دينار أردني',
                                        'لاغير'            => 'لا غير',
                                        'وخمسمائة'         => 'و خمسمائة',
                                        'وستمائة'          => 'و ستمائة',
                                        'وسبعمائة'         => 'و سبعمائة',
                                        'وثمانمائة'        => 'و ثمانمائة',
                                        'وتسعمائة'         => 'و تسعمائة',
                                        'وأربعمائة'        => 'و أربعمائة',
                                        'وثلاثمائة'        => 'و ثلاثمائة',
                                        'ومئتان'           => 'و مئتان',
                                        'ومائة'            => 'و مائة',
                                        'وألف'             => 'و ألف',
                                        'وألفان'           => 'و ألفان',
                                        'وعشرون'           => 'و عشرون',
                                        'وثلاثون'          => 'و ثلاثون',
                                        'وأربعون'          => 'و أربعون',
                                        'وخمسون'           => 'و خمسون',
                                        'وستون'            => 'و ستون',
                                        'وسبعون'           => 'و سبعون',
                                        'وثمانون'          => 'و ثمانون',
                                        'وتسعون'           => 'و تسعون',
                                        'وعشرة'            => 'و عشرة',
                                        'وفلس'             => 'و فلس',
                                        'وسبعمائةوخمسون'   => 'و سبعمائة و خمسون',
                                        // Paid For patterns
                                        'خدماتلا'          => 'خدمات لا',
                                        'خدماتلالا'        => 'خدمات لا',
                                        'خدماتمنهجية'      => 'خدمات منهجية',
                                        // Line type patterns
                                        'يصرفللمستفيد'     => 'يصرف للمستفيد',
                                        'للمستفيدالأول'    => 'للمستفيد الأول',
                                    ];
                                    // Collapse any double spaces that may result from replacements
                                    return preg_replace('/\s+/', ' ', trim(str_replace(array_keys($replacements), array_values($replacements), $text)));
                                };
                            @endphp
                            <tr data-currency="{{ $cheque->currency }}">
                                <td class="cell-bold">{{ $cheque->id }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($cheque->cheque_date)->format('Y/m/d') }}
                                </td>
                                <td style="white-space: normal; word-wrap: break-word;">
                                    {{ $fixArabic($cheque->beneficiary_name) }}
                                </td>
                                <td style="text-align: {{ app()->getLocale() == 'ar' ? 'right' : 'left' }}; font-style: normal; color: var(--gray-800); white-space: normal; word-wrap: break-word; max-width: 220px;">
                                    {{ $fixArabic($cheque->amount_in_words) }}
                                </td>
                                <td>
                                    {{ number_format($cheque->amount_jd + ($cheque->amount_fils / 1000), 3) }}
                                </td>
                                <td style="white-space: normal; word-wrap: break-word;">{{ $fixArabic($cheque->paid_for) }}</td>
                                <td style="white-space: normal; word-wrap: break-word;">
                                    {{ $cheque->line_type ? $fixArabic(__($cheque->line_type)) : '-' }}
                                </td>
                                <td class="no-print">
                                    <div style="display: flex; gap: 0.4rem; justify-content: center; align-items: center;">
                                        <a href="{{ route('cheque.show', $cheque->id) }}" class="btn-view-details">
                                            <svg class="icon-svg" viewBox="0 0 24 24" style="width: 14px; height: 14px;">
                                                <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                                            </svg>
                                            {{ __('View Details') }}
                                        </a>
                                        <form action="{{ route('cheque.destroy', $cheque->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('{{ __('Are you sure you want to delete this cheque?') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-view-details" style="color: #ef4444; border-color: #fca5a5;">
                                                <svg class="icon-svg" viewBox="0 0 24 24" style="width: 14px; height: 14px; color: #ef4444;">
                                                    <path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/>
                                                </svg>
                                                {{ __('Delete') }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Table content ends here -->
            <div style="margin-bottom: 2rem;"></div>

        </div>
    </div>

    <script>
        function printReport() {
            // Print to physical printer
            window.print();
        }

        function savePDF() {
            // Save as PDF — set document title so the browser suggests it as the filename
            const originalTitle = document.title;
            document.title = '{{ __("Issued Cheques Report") }}';
            window.print();
            // Restore title after dialog closes
            setTimeout(() => { document.title = originalTitle; }, 1000);
        }

        function generatePDF() {
            // Legacy alias
            savePDF();
        }

        window.onload = function() {
            // Removed auto-trigger — user clicks the Print button explicitly
        }

        function exportToCSV() {
            let csv = [];
            // headers
            let headers = ['#', 'Date', 'Beneficiary', 'Amount in Words', 'Amount', 'Paid For', 'Crossing'];
            csv.push(headers.join(','));
            
            let rows = document.querySelectorAll('.report-table tbody tr');
            rows.forEach(row => {
                if (row.style.display !== 'none') {
                    let cols = [];
                    cols.push('"' + row.cells[0].innerText.trim() + '"');
                    cols.push('"' + row.cells[1].innerText.trim() + '"');
                    cols.push('"' + row.cells[2].innerText.trim() + '"');
                    cols.push('"' + row.cells[3].innerText.trim().replace(/"/g, '""') + '"');
                    cols.push('"' + row.cells[4].innerText.trim() + '"');
                    cols.push('"' + row.cells[5].innerText.trim().replace(/"/g, '""') + '"');
                    cols.push('"' + row.cells[6].innerText.trim().replace(/"/g, '""') + '"');
                    csv.push(cols.join(','));
                }
            });
            
            let csvContent = "data:text/csv;charset=utf-8,\uFEFF" + csv.join("\n");
            let encodedUri = encodeURI(csvContent);
            let link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", "Issued_Cheques_Report.csv");
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        function applyFilters() {
            const searchQuery = document.querySelector('.search-input').value.toLowerCase().trim();
            const rows = document.querySelectorAll('.report-table tbody tr');
            let visibleCount = 0;

            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                const matchesSearch = text.includes(searchQuery);

                if (matchesSearch) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Filters applied
        }

        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('.search-input');
            
            if (searchInput) {
                searchInput.addEventListener('input', applyFilters);
            }
        });
    </script>
</body>
</html>
