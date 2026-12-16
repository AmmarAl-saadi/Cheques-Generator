@extends('layouts.app')

@section('content')
<style>
    /* Professional layout overrides */
    body {
        background-color: #f4f6fa;
    }

    .work-area {
        display: flex;
        gap: 2rem;
        flex-wrap: wrap;
        margin-top: 1rem;
    }

    .left-preview-panel {
        flex: 1 1 60%;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .sidebar-panel {
        flex: 1 1 30%;
        background-color: #0b1a75;
        color: var(--white);
        border-radius: 8px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .pill-info {
        display: block;
        margin-top: 1rem;
        background-color: rgba(255, 255, 255, 0.1);
        color: white !important;
        text-decoration: none;
        padding: 0.6rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 700;
        text-align: center;
        transition: all 0.2s ease;
        border: 1px dashed rgba(255, 255, 255, 0.3);
    }

    .pill-info:hover {
        background-color: rgba(255, 255, 255, 0.2);
        color: white !important;
        border-color: rgba(255, 255, 255, 0.6);
        transform: translateY(-1px);
    }

    /* TOP INQUIRY BANNER */
    .inquiry-banner {
        background: linear-gradient(90deg, #0b1a75 0%, #15329c 100%);
        color: white;
        border-radius: 6px;
        padding: 1rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .banner-left {
        display: flex;
        align-items: center;
        gap: 0.8rem;
    }

    .banner-logo-icon {
        background-color: white;
        color: #0b1a75;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.2rem;
    }

    .banner-logo-text {
        font-size: 1.15rem;
        font-weight: 800;
        letter-spacing: 0.5px;
    }

    .banner-logo-text span {
        color: #10b981;
    }

    .banner-right {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }

    .banner-text {
        font-size: 1.1rem;
        font-weight: 700;
    }

    .banner-phone {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #10b981;
        font-weight: 700;
        font-size: 1.05rem;
        direction: ltr;
    }

    /* BANK / COUNTRY SELECTION ROW */
    .bank-country-row {
        display: flex;
        gap: 1.5rem;
        background-color: white;
        padding: 1.25rem;
        border-radius: 6px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .select-group {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
    }

    .select-group label {
        font-size: 0.85rem;
        font-weight: 700;
        color: #4b5563;
        text-align: center;
    }

    .select-input-styled {
        width: 100%;
        background-color: #f9fafb;
        color: #1f2937;
        border: 1px solid #d1d5db;
        border-radius: 4px;
        padding: 0.5rem;
        font-family: var(--cairo);
        font-size: 0.95rem;
        text-align: center;
    }

    /* SIDEBAR COMPONENT STYLING */
    .sidebar-field-container {
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        padding-bottom: 1rem;
        margin-bottom: 1rem;
    }

    .sidebar-field-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    .field-left-tools {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        color: #93c5fd;
    }

    .field-tool-icon {
        cursor: pointer;
        opacity: 0.8;
        font-size: 0.9rem;
    }

    .field-tool-icon:hover {
        opacity: 1;
    }

    .field-checkbox {
        width: 14px;
        height: 14px;
        cursor: pointer;
        accent-color: #3b82f6;
    }

    .field-title-box {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .sidebar-input {
        width: 100%;
        background-color: white;
        color: #1f2937;
        border: 1px solid #d1d5db;
        border-radius: 4px;
        padding: 0.45rem 0.6rem;
        font-family: var(--cairo);
        font-size: 0.9rem;
        outline: none;
    }

    .sidebar-input:focus {
        border-color: #60a5fa;
    }

    .btn-reset-light {
        width: 100%;
        background-color: #0077ff;
        color: white;
        border: none;
        border-radius: 4px;
        padding: 0.65rem;
        font-weight: 700;
        font-family: var(--cairo);
        cursor: pointer;
        transition: background-color 0.2s;
        margin-top: 0.5rem;
    }

    .btn-reset-light:hover {
        background-color: #0062d1;
    }

    /* CHEQUE PREVIEW SPECIFIC DESIGN */
    .cheque-border-frame {
        border: 4px solid #002db3;
        border-radius: 8px;
        padding: 4px;
        background-color: white;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        width: 100%;
    }

    .cheque-wrapper {
        --cheque-font: 'Cairo';
        --cheque-font-size: 1.15rem;
        --cheque-label-size: 0.85rem;
        --cheque-row-height: 28px;
        --cheque-padding: 1.2rem;
        --cheque-box-width: 170px;
        --cheque-box-height: 35px;
        --cheque-amount-width: 230px;
        --cheque-sign-width: 220px;
        --cheque-stripe-top: 2.8rem;
        --cheque-stripe-height: 6px;
        --cheque-date-size: 1.05rem;
        --cheque-crossline-padding: 0.3rem 2rem;

        width: 100%;
        aspect-ratio: 2.15 / 1;
        background-image: url("{{ asset('images/jordan_cheque_empty.png') }}");
        background-size: 100% 100%;
        background-repeat: no-repeat;
        background-position: center;
        padding: var(--cheque-padding);
        position: relative;
        font-family: var(--cheque-font), sans-serif;
        color: #1a2a4a;
    }

    /* Hide pre-printed labels on screen since they are on the background image */
    .cheque-stripe,
    .white-box-placeholder,
    .cheque-line-label,
    .amount-header-row,
    .signature-label,
    .bottom-disclaimer,
    .cheque-date-section span,
    .sign-stamp-area {
        display: none !important;
    }

    /* Make intermediate containers static so percentage offsets are relative to cheque-wrapper */
    .cheque-line-row, .cheque-middle, .cheque-header > div:not(.center-crossline) {
        position: static !important;
        height: auto !important;
    }

    .center-crossline {
        position: absolute !important;
        top: 19.5% !important;
        left: 50% !important;
        right: auto !important;
        transform: translateX(-50%) !important;
        width: auto !important;
        background-color: transparent !important;
        border: none !important;
        box-shadow: none !important;
        padding: 0 !important;
        font-weight: bold !important;
        color: black;
    }
    .center-crossline.has-borders {
        border-top: 1.5px solid #000 !important;
        border-bottom: 1.5px solid #000 !important;
        padding: 0.15rem 1.2rem !important;
    }

    .cheque-date-section {
        position: absolute !important;
        top: 17% !important;
        left: 9% !important;
        right: auto !important;
        display: block !important;
    }

    .cheque-date-val {
        background-color: transparent !important;
        padding: 0 !important;
        font-family: var(--cheque-font, 'Cairo'), 'Cairo', sans-serif !important;
        font-size: var(--cheque-date-size);
        font-weight: 700;
        letter-spacing: 1px;
        color: black;
    }

    .cheque-middle {
        margin: 0 !important;
        padding: 0 !important;
    }

    .cheque-middle > .cheque-line-row:nth-child(1) .cheque-line-fill {
        position: absolute !important;
        top: 32% !important;
        right: 7% !important;
        left: 20% !important;
        width: auto !important;
        padding: 0 !important;
        text-align: right !important;
        font-weight: bold !important;
        color: black !important;
    }

    .cheque-amount-words {
        position: absolute !important;
        top: 41.5% !important;
        right: 39% !important;
        left: 8.3% !important;
        width: auto !important;
        padding: 0 !important;
        text-align: right !important;
        font-weight: bold !important;
        color: black !important;
    }

    .amount-words-line-2 {
        font-size: calc(var(--cheque-font-size) - 0.2rem);
        font-weight: 700;
        color: black;
    }

    .amount-words-line-2:last-child {
        position: absolute !important;
        top: 51.5% !important;
        right: 39% !important;
        left: 8.3% !important;
        width: auto !important;
        padding: 0 !important;
        text-align: right !important;
    }

    /* SPLIT AMOUNT BOX */
    .cheque-amount-box {
        position: absolute !important;
        top: 50.5% !important;
        left: 74.2% !important;
        right: auto !important;
        bottom: auto !important;
        display: flex !important;
        flex-direction: row !important;
        direction: ltr !important;
        align-items: center !important;
        width: 23% !important;
        border: none !important;
        box-shadow: none !important;
        background-color: transparent !important;
        z-index: 10;
    }

    .amount-header-row {
        display: none !important;
    }

    .amount-header-cell {
        display: none !important;
    }

    .amount-value-row {
        display: flex !important;
        width: 100% !important;
        background-color: transparent !important;
    }

    .amount-value-cell {
        text-align: center !important;
        font-family: monospace !important;
        font-size: var(--cheque-font-size) !important;
        font-weight: 700 !important;
        padding: 0 !important;
        color: black !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        background-color: transparent !important;
        border: none !important;
    }

    .amount-value-cell.jd {
        width: 66.8% !important;
        flex: none !important;
        border-right: none !important;
    }

    .amount-value-cell.fils {
        width: 33.2% !important;
        flex: none !important;
    }

    .cheque-bottom {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-top: 1rem;
        z-index: 2;
    }

    .sign-stamp-area {
        display: flex;
        align-items: center;
        gap: 0.8rem;
        border-bottom: 1px solid #888;
        padding-bottom: 4px;
        width: var(--cheque-sign-width);
        justify-content: space-between;
    }

    .signature-label {
        font-size: var(--cheque-label-size);
        font-weight: 700;
        color: #4b5563;
    }

    .signature-value {
        font-size: var(--cheque-font-size);
        font-weight: 700;
        color: #0b1a75;
    }

    .cheque-bottom-stamp-logo {
        display: flex;
        align-items: center;
        gap: 0.3rem;
        opacity: 0.8;
    }

    .stamp-logo-icon {
        background-color: #0b1a75;
        color: white;
        border-radius: 50%;
        width: 25px;
        height: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 0.75rem;
    }

    .stamp-logo-text {
        font-size: 0.7rem;
        font-weight: 800;
        color: #0b1a75;
    }

    .stamp-logo-text span {
        color: #10b981;
    }

    .bottom-disclaimer {
        text-align: center;
        font-size: 0.65rem;
        color: #555;
        margin-top: 0.5rem;
        border-top: 1px dashed rgba(0,0,0,0.1);
        padding-top: 0.3rem;
    }

    /* Action buttons below */
    .submit-button-frame {
        width: 100%;
        display: flex;
        gap: 1rem;
    }

    .btn-submit-save {
        flex: 3;
        background-color: #0077ff;
        color: white;
        border: none;
        border-radius: 4px;
        padding: 0.9rem;
        font-weight: 700;
        font-size: 1.1rem;
        font-family: var(--cairo);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: background-color 0.2s;
    }

    .btn-submit-save:hover {
        background-color: #0062d1;
    }

    .btn-print-large {
        flex: 1;
        background-color: #10b981;
        color: white;
        border: none;
        border-radius: 4px;
        padding: 0.9rem;
        font-weight: 700;
        font-size: 1.1rem;
        font-family: var(--cairo);
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: background-color 0.2s;
    }

    .btn-print-large:hover {
        background-color: #059669;
    }

    /* Mobile/Responsive scaling for Cheque Preview */
    @media (max-width: 800px) {
        .cheque-border-frame {
            overflow: hidden !important;
        }
        .cheque-wrapper {
            --cheque-font-size: 0.55rem;
            --cheque-label-size: 0.4rem;
            --cheque-row-height: 14px;
            --cheque-padding: 0.4rem;
            --cheque-box-width: 80px;
            --cheque-box-height: 18px;
            --cheque-amount-width: 110px;
            --cheque-sign-width: 100px;
            --cheque-stripe-top: 1.3rem;
            --cheque-stripe-height: 3px;
            --cheque-date-size: 0.5rem;
            --cheque-crossline-padding: 0.1rem 0.5rem;
        }
        .cheque-date-val {
            padding: 0.1rem 0.2rem !important;
            letter-spacing: 0px !important;
        }
        .amount-value-cell {
            padding: 2px 0 !important;
        }
        .amount-words-line-2 {
            font-size: 0.45rem !important;
        }
        .sign-stamp-area {
            padding-bottom: 2px !important;
        }
        .bottom-disclaimer {
            font-size: 0.35rem !important;
            margin-top: 0.2rem !important;
            padding-top: 0.1rem !important;
        }
        .cheque-middle {
            margin-top: 0.5rem !important;
            gap: 0.2rem !important;
        }
        .cheque-stripe {
            top: var(--cheque-stripe-top) !important;
        }
    }

    /* Print settings override */
    @media print {
        @page {
            size: letter landscape;
            margin: 0 !important;
        }
        html, body {
            margin: 0 !important;
            padding: 0 !important;
            height: 100%;
            overflow: hidden;
            background-color: transparent !important;
        }
        /* Hide all non-cheque elements */
        nav, .sidebar-panel, .inquiry-banner, .bank-country-row, .submit-button-frame, .pill-info {
            display: none !important;
        }
        /* Reset containers */
        .work-area, .left-preview-panel, form {
            display: block !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            height: auto !important;
            border: none !important;
            background: none !important;
            box-shadow: none !important;
        }
        .cheque-border-frame {
            border: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            position: absolute !important;
            right: 5mm !important;
            left: auto !important;
            top: 66mm !important;
            width: 180mm !important;
            height: 83mm !important;
        }
        .cheque-wrapper {
            width: 100% !important;
            height: 100% !important;
            border: none !important;
            background-color: transparent !important;
            background-image: none !important;
            position: relative !important;
            font-family: var(--cheque-font, 'Cairo'), 'Cairo', sans-serif !important;
            margin-left: var(--print-offset-x, 0mm) !important;
            margin-top: var(--print-offset-y, 0mm) !important;
        }

        /* Hide decorative and non-print elements */
        .cheque-stripe,
        .white-box-placeholder,
        .cheque-line-label,
        .amount-header-row,
        .signature-label,
        .bottom-disclaimer,
        #previewBankText,
        #previewPaidFor,
        #previewSignatory,
        .sign-stamp-area,
        .cheque-bottom {
            display: none !important;
        }


        /* All middle rows: static so absolute children use cheque-wrapper as positioning ref */
        .cheque-line-row, .cheque-middle {
            position: static !important;
        }

        /* ============================================================
           ROW 1: Date (left) | Crossing stamp (center)
           ============================================================ */

        /* Crossing stamp: centered */
        .center-crossline {
            position: absolute !important;
            top: 16.3mm !important;
            left: 102mm !important;
            right: auto !important;
            transform: translateX(-50%) !important;
            width: auto !important;
            background-color: transparent !important;
            border-left: none !important;
            border-right: none !important;
            border-top: none !important;
            border-bottom: none !important;
            box-shadow: none !important;
            padding: 0 !important;
            font-size: 0.85rem !important;
            font-weight: bold !important;
        }
        .center-crossline.has-borders {
            border-top: 1.5px solid #000 !important;
            border-bottom: 1.5px solid #000 !important;
            padding: 0.15rem 1.2rem !important;
        }

        /* Date: left */
        .cheque-date-section {
            position: absolute !important;
            top: 15mm !important;
            left: 32mm !important;
            right: auto !important;
            transform: none !important;
            display: block !important;
        }
        .cheque-date-section span {
            display: none !important;
        }
        .cheque-date-val {
            background-color: transparent !important;
            padding: 0 !important;
            font-size: 1rem !important;
            font-weight: 700 !important;
            letter-spacing: 1px !important;
            font-family: var(--cheque-font, 'Cairo'), 'Cairo', sans-serif !important;
        }

        /* ============================================================
           ROW 2: Beneficiary (far right)
           ============================================================ */

        /* Beneficiary name: far right */
        #previewBeneficiary {
            position: absolute !important;
            top: 27.3mm !important;
            right: 7mm !important;
            left: auto !important;
            width: auto !important;
            max-width: 200mm !important;
            padding: 0 !important;
            text-align: right !important;
            font-size: 1rem !important;
            font-weight: 700 !important;
            color: black !important;
        }

        /* ============================================================
           ROW 3: Verbal dinar words (left/middle, right-aligned)
           ============================================================ */
        #previewAmountWords {
            position: absolute !important;
            top: 34.5mm !important;
            right: 59.5mm !important;
            left: 15mm !important;
            width: auto !important;
            padding: 0 !important;
            text-align: right !important;
            font-size: 0.95rem !important;
            font-weight: 700 !important;
            color: black !important;
            font-weight: 700 !important;
            white-space: nowrap !important;
        }

        /* ============================================================
           ROW 4: Fils verbal words (left/middle) & Amount Box (right)
           ============================================================ */
        #previewWordsLine2 {
            position: absolute !important;
            top: 41.7mm !important;
            right: 59.5mm !important;
            left: 15mm !important;
            width: auto !important;
            padding: 0 !important;
            text-align: right !important;
            font-size: 0.95rem !important;
            font-weight: 700 !important;
            white-space: nowrap !important;
        }

        /* Amount box: JD | Fils side-by-side (horizontal), positioned on the far right */
        .cheque-amount-box {
            position: absolute !important;
            top: 39mm !important;
            left: 135mm !important;
            right: auto !important;
            bottom: auto !important;
            border: none !important;
            box-shadow: none !important;
            background-color: transparent !important;
            display: flex !important;
            flex-direction: row !important;
            direction: ltr !important;
            align-items: center !important;
            width: 44mm !important;
        }
        .amount-value-row {
            background-color: transparent !important;
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            width: 100% !important;
        }
        .amount-value-cell {
            background-color: transparent !important;
            border: none !important;
            padding: 0 !important;
            font-size: 1.1rem !important;
            font-weight: 700 !important;
            text-align: center !important;
            display: block !important;
            flex: none !important;
            font-family: var(--cheque-font, 'Cairo'), 'Cairo', sans-serif !important;
        }
        .amount-value-cell.jd {
            width: 66.8% !important;
            border-right: none !important;
        }
        .amount-value-cell.fils {
            width: 33.2% !important;
        }

        /* Page break prevention */
        .cheque-border-frame, .cheque-wrapper, .cheque-wrapper * {
            page-break-inside: avoid !important;
        }
    }
</style>

<div class="work-area">
    <!-- LEFT PANEL -->
    <div class="left-preview-panel">
        
        <form action="{{ route('cheque.store') }}" method="POST" id="chequeForm" style="display: flex; flex-direction: column; gap: 1.5rem; width: 100%;">
            @csrf

            <!-- Bank & Country Selector Row -->
            <div class="bank-country-row">
                <div class="select-group">
                    <label>{{ __('Bank') }}</label>
                    <select name="bank" id="bank" class="select-input-styled">
                        <option value="الأردن-نموذج موحد (*)" {{ (old('bank', $latestCheque->bank ?? '') == 'الأردن-نموذج موحد (*)') ? 'selected' : '' }}>{{ __('Unified Jordan Model (*)') }}</option>
                        <option value="البنك الأردني الكويتي" {{ (old('bank', $latestCheque->bank ?? '') == 'البنك الأردني الكويتي') ? 'selected' : '' }}>{{ __('Jordan Kuwait Bank') }}</option>
                        <option value="البنك العربي" {{ (old('bank', $latestCheque->bank ?? '') == 'البنك العربي') ? 'selected' : '' }}>{{ __('Arab Bank') }}</option>
                        <option value="بنك الإسكان" {{ (old('bank', $latestCheque->bank ?? '') == 'بنك الإسكان') ? 'selected' : '' }}>{{ __('Housing Bank') }}</option>
                    </select>
                </div>
                <div class="select-group">
                    <label>{{ __('Country') }}</label>
                    <select name="country" id="country" class="select-input-styled">
                        <option value="الأردن" {{ (old('country', $latestCheque->country ?? '') == 'الأردن') ? 'selected' : '' }}>{{ __('Jordan') }}</option>
                        <option value="فلسطين" {{ (old('country', $latestCheque->country ?? '') == 'فلسطين') ? 'selected' : '' }}>{{ __('Palestine') }}</option>
                        <option value="أخرى" {{ (old('country', $latestCheque->country ?? '') == 'أخرى') ? 'selected' : '' }}>{{ __('Other') }}</option>
                    </select>
                </div>
            </div>

            <!-- Cheque Frame -->
            <div class="cheque-border-frame">
                <div class="cheque-wrapper" id="chequeWrapper">
                    <div class="cheque-stripe"></div>
                    
                    <!-- Header -->
                    <div class="cheque-header">
                        <div class="white-box-placeholder"></div>
                        <div class="center-crossline {{ (!isset($latestCheque) || $latestCheque->crossing_lines) ? 'has-borders' : '' }}" id="previewLineType">يصرف للمستفيد الأول</div>
                        <div class="white-box-placeholder"></div>
                    </div>

                    <!-- Date & Bank SubHeader -->
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.8rem; z-index: 2;">
                        <div class="cheque-date-section">
                            <span style="color: #333;">Date</span>
                            <div class="cheque-date-val" id="previewDate">{{ old('cheque_date', $latestCheque->cheque_date ?? date('Y-m-d')) }}</div>
                            <span>التاريخ</span>
                        </div>
                        <div style="font-size: 0.85rem; font-weight: 700; color: #555; text-align: left;" id="previewBankText">
                            {{ old('bank', $latestCheque->bank ?? 'الأردن-نموذج موحد (*)') }}
                        </div>
                    </div>

                    <!-- Middle Section (Lines) -->
                    <div class="cheque-middle">
                        <div class="cheque-line-row">
                            <span class="cheque-line-label" style="right: auto; left: 0.5rem; bottom: 4px; font-size: 0.75rem; color: #555;">To</span>
                            <span class="cheque-line-label">لأمر</span>
                            <div class="cheque-line-fill" id="previewBeneficiary" style="padding-right: 4.5rem; padding-left: 2rem;">{{ old('beneficiary_name', $latestCheque->beneficiary_name ?? '') }}</div>
                        </div>

                        <div class="cheque-line-row" style="margin-top: 0.3rem;">
                            <span class="cheque-line-label" style="right: auto; left: 0.5rem; bottom: 4px; font-size: 0.75rem; color: #555;">The Sum Of</span>
                            <span class="cheque-line-label">مبلغ وقدره</span>
                            <div class="cheque-line-fill cheque-amount-words" id="previewAmountWords" style="padding-right: 8.5rem; padding-left: 12.5rem;">{{ isset($latestCheque) ? $latestCheque->amount_in_words : '' }}</div>
                            
                            <!-- Amount box nested in right bottom of words row -->
                            <div class="cheque-amount-box">
                                <div class="amount-header-row">
                                    <div class="amount-header-cell jd">J.D. دينار</div>
                                    <div class="amount-header-cell fils">Fils فلس</div>
                                </div>
                                <div class="amount-value-row">
                                    <div class="amount-value-cell jd" id="previewJDBox">{{ isset($latestCheque) ? '#' . number_format($latestCheque->amount_jd) . '#' : '' }}</div>
                                    <div class="amount-value-cell fils" id="previewFilsBox">{{ isset($latestCheque) ? str_pad($latestCheque->amount_fils, 3, '0', STR_PAD_LEFT) : '' }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Second Line of Words / Paid for -->
                        <div class="cheque-line-row" style="margin-top: 0.3rem;">
                        <div class="cheque-line-fill" style="justify-content: flex-start; gap: 3rem; padding-left: 12.5rem;">
                            <span class="amount-words-line-2" id="previewWordsLine2"></span>
                        </div>
                        </div>
                    </div>

                    <!-- Bottom row (Sign / stamp) -->
                    <div class="cheque-bottom">
                        <div style="flex: 1;"></div>
                        <div class="sign-stamp-area">
                            <span class="signature-label">التوقيع / Sign.</span>
                        </div>
                    </div>

                    <!-- Disclaimer -->
                    <div class="bottom-disclaimer">
                        ------ Please do not write under this line | الرجاء عدم الكتابة تحت هذا الخط ------
                    </div>
                </div>
            </div>

            <!-- Save and print triggers -->
            <div class="submit-button-frame no-print">
                <button type="submit" class="btn-submit-save" style="width: 100%;">
                    {{ __('Save and Preview') }}
                </button>
            </div>
            
            <input type="hidden" name="font_type" id="font_type_hidden" value="Cairo">
        </form>
    </div>

    <!-- RIGHT PANEL: Dark Blue Settings Sidebar -->
    <div class="sidebar-panel no-print">
        
        <!-- Font Selection -->
        <div class="sidebar-field-container">
            <div class="sidebar-field-header">
                <div class="field-left-tools">
                </div>
                <div class="field-title-box">
                    <span>{{ __('Font Type') }}</span>
                    <span>🅰️</span>
                </div>
            </div>
            <select id="font_type" class="sidebar-input">
                <option value="Cairo" {{ (old('font_type', $latestCheque->font_type ?? '') == 'Cairo') ? 'selected' : '' }}>Cairo</option>
                <option value="Tajawal" {{ (old('font_type', $latestCheque->font_type ?? '') == 'Tajawal') ? 'selected' : '' }}>Tajawal</option>
                <option value="Amiri" {{ (old('font_type', $latestCheque->font_type ?? '') == 'Amiri') ? 'selected' : '' }}>Amiri</option>
                <option value="Noto Naskh Arabic" {{ (old('font_type', $latestCheque->font_type ?? '') == 'Noto Naskh Arabic') ? 'selected' : '' }}>Noto Naskh Arabic</option>
            </select>
        </div>

        <!-- Cheque Date -->
        <div class="sidebar-field-container">
            <div class="sidebar-field-header">
                <div class="field-left-tools">
                    <span class="field-tool-icon">⚙️</span>
                    <input type="checkbox" class="field-checkbox" checked disabled>
                </div>
                <div class="field-title-box">
                    <span>{{ __('Cheque Date') }}</span>
                    <span>📅</span>
                </div>
            </div>
            <input type="date" name="cheque_date" id="cheque_date" form="chequeForm" class="sidebar-input"
                   value="{{ old('cheque_date', $latestCheque->cheque_date ?? date('Y-m-d')) }}" required>
        </div>

        <!-- Beneficiary Name -->
        <div class="sidebar-field-container">
            <div class="sidebar-field-header">
                <div class="field-left-tools">
                    <span class="field-tool-icon">⚙️</span>
                    <input type="checkbox" class="field-checkbox" checked disabled>
                </div>
                <div class="field-title-box">
                    <span>{{ __('Beneficiary Name') }}</span>
                    <span>👤</span>
                </div>
            </div>
            <input type="text" name="beneficiary_name" id="beneficiary_name" form="chequeForm" class="sidebar-input"
                   value="{{ old('beneficiary_name', $latestCheque->beneficiary_name ?? '') }}"
                   oninput="const el = document.getElementById('previewBeneficiary'); if(el) el.innerText = this.value;" required>
        </div>

        <!-- Amount -->
        <div class="sidebar-field-container">
            <div class="sidebar-field-header">
                <div class="field-left-tools">
                    <span class="field-tool-icon">⚙️</span>
                    <input type="checkbox" class="field-checkbox" checked disabled>
                </div>
                <div class="field-title-box">
                    <span>{{ __('Amount') }}</span>
                    <span>$</span>
                </div>
            </div>
            <input type="number" step="any" name="amount" id="amount" form="chequeForm" class="sidebar-input"
                   value="{{ old('amount', isset($latestCheque) ? ($latestCheque->amount_jd + ($latestCheque->amount_fils / 1000)) : '') }}"
                   oninput="const val = parseFloat(this.value) || 0; const jd = Math.floor(val); const fils = Math.round((val - jd) * 1000); const jdel = document.getElementById('previewJDBox'); const filsel = document.getElementById('previewFilsBox'); if(jdel) jdel.innerText = '#' + jd.toLocaleString('en-US') + '#'; if(filsel) filsel.innerText = fils.toString().padStart(3, '0');" required>
        </div>

        <!-- Currency -->
        <div class="sidebar-field-container">
            <div class="sidebar-field-header">
                <div class="field-left-tools">
                    <span class="field-tool-icon">⚙️</span>
                </div>
                <div class="field-title-box">
                    <span>{{ __('Currency') }}</span>
                    <span>💵</span>
                </div>
            </div>
            <select name="currency" id="currency" form="chequeForm" class="sidebar-input">
                <option value="JD" {{ (old('currency', $latestCheque->currency ?? '') == 'JD') ? 'selected' : '' }}>{{ __('Jordanian Dinar') }}</option>
                <option value="USD" {{ (old('currency', $latestCheque->currency ?? '') == 'USD') ? 'selected' : '' }}>{{ __('US Dollar') }}</option>
                <option value="EUR" {{ (old('currency', $latestCheque->currency ?? '') == 'EUR') ? 'selected' : '' }}>{{ __('Euro') }}</option>
            </select>
        </div>

        <!-- Paid For -->
        <div class="sidebar-field-container">
            <div class="sidebar-field-header">
                <div class="field-left-tools">
                    <span class="field-tool-icon">⚙️</span>
                    <input type="checkbox" id="enable_paid_for" class="field-checkbox" {{ (isset($latestCheque) && is_null($latestCheque->paid_for)) ? '' : 'checked' }}>
                </div>
                <div class="field-title-box">
                    <span>{{ __('Paid For') }}</span>
                    <span>🏷️</span>
                </div>
            </div>
            <input type="text" name="paid_for" id="paid_for" form="chequeForm" class="sidebar-input"
                   value="{{ old('paid_for', $latestCheque->paid_for ?? '') }}"
                   oninput="const el = document.getElementById('previewPaidFor'); if(el) el.innerText = this.value;">
        </div>


        <!-- Line Type / Crossing -->
        <div class="sidebar-field-container">
            <div class="sidebar-field-header">
                <div class="field-left-tools">
                    <span class="field-tool-icon">⚙️</span>
                    <input type="checkbox" id="enable_line_type" class="field-checkbox" {{ (isset($latestCheque) && is_null($latestCheque->line_type)) ? '' : 'checked' }}>
                </div>
                <div class="field-title-box">
                    <span>{{ __('Crossing') }}</span>
                    <span>👤</span>
                </div>
            </div>
            <select name="line_type" id="line_type" form="chequeForm" class="sidebar-input">
                <option value="">{{ __('None') }}</option>
                <option value="المستفيد الأول" {{ (old('line_type', $latestCheque->line_type ?? '') == 'المستفيد الأول') ? 'selected' : '' }}>{{ __('Account Payee Only') }}</option>
                <option value="CO" {{ (old('line_type', $latestCheque->line_type ?? '') == 'CO') ? 'selected' : '' }}>CO</option>
            </select>
            
            <div style="margin-top: 0.5rem; display: flex; align-items: center; gap: 0.5rem; justify-content: flex-end; direction: rtl;">
                <input type="checkbox" id="crossing_lines" name="crossing_lines" value="1" {{ (old('crossing_lines', $latestCheque->crossing_lines ?? 1) == 1) ? 'checked' : '' }} form="chequeForm" style="width: 15px; height: 15px; cursor: pointer;">
                <label for="crossing_lines" style="font-size: 0.85rem; color: #cbd5e1; cursor: pointer; user-select: none;">مع خطين أفقين (With 2 lines)</label>
            </div>
        </div>



        <button type="button" id="resetBtn" class="btn-reset-light">
            {{ __('Default Settings') }}
        </button>

        @if($totalCount > 0)
            <a href="{{ route('cheque.history') }}" class="pill-info">
                {{ __('You have :count saved cheques — View Log', ['count' => $totalCount]) }}
            </a>
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fontSelect = document.getElementById('font_type');
        const hiddenFontInput = document.getElementById('font_type_hidden');
        const dateInput = document.getElementById('cheque_date');
        const nameInput = document.getElementById('beneficiary_name');
        const amountInput = document.getElementById('amount');
        const currencySelect = document.getElementById('currency');
        const paidInput = document.getElementById('paid_for');
        const bankSelect = document.getElementById('bank');
        const countrySelect = document.getElementById('country');
        const lineSelect = document.getElementById('line_type');

        const chequeWrapper = document.getElementById('chequeWrapper');
        const previewDate = document.getElementById('previewDate');
        const previewBankText = document.getElementById('previewBankText');
        const previewBeneficiary = document.getElementById('previewBeneficiary');
        const previewAmountWords = document.getElementById('previewAmountWords');
        const previewJDBox = document.getElementById('previewJDBox');
        const previewFilsBox = document.getElementById('previewFilsBox');
        const previewPaidFor = document.getElementById('previewPaidFor');
        const previewLineType = document.getElementById('previewLineType');
        const previewWordsLine2 = document.getElementById('previewWordsLine2');

        const enablePaidForCb = document.getElementById('enable_paid_for');
        const enableLineTypeCb = document.getElementById('enable_line_type');

        const resetBtn = document.getElementById('resetBtn');

        // Reset settings

        function updatePreview() {
            // Font type
            if (fontSelect && chequeWrapper && hiddenFontInput) {
                chequeWrapper.style.setProperty('--cheque-font', fontSelect.value);
                hiddenFontInput.value = fontSelect.value;
            }

            // Date
            if (dateInput && previewDate) {
                previewDate.innerText = dateInput.value || '';
            }

            // Bank Name
            if (bankSelect && previewBankText) {
                previewBankText.innerText = bankSelect.value;
            }

            // Beneficiary
            if (nameInput && previewBeneficiary) {
                previewBeneficiary.innerText = nameInput.value || '';
            }

            // Amount parse
            if (amountInput && previewJDBox && previewFilsBox && currencySelect && previewAmountWords && previewWordsLine2) {
                const amountVal = parseFloat(amountInput.value) || 0;
                const jdVal = Math.floor(amountVal);
                const filsVal = Math.round((amountVal - jdVal) * 1000);

                previewJDBox.innerText = `#${jdVal.toLocaleString('en-US')}#`;
                previewFilsBox.innerText = filsVal.toString().padStart(3, '0');

                // Word conversion
                let currencyText = 'دينار أردني';
                let filsText = 'فلس';
                if (currencySelect.value === 'USD') {
                    currencyText = 'دولار أمريكي';
                    filsText = 'سنت';
                } else if (currencySelect.value === 'EUR') {
                    currencyText = 'يورو';
                    filsText = 'سنت';
                }

                let fullText = "";
                if (jdVal > 0) {
                    let jdWord = convertThreeDigitsJS(jdVal);
                    fullText = `فقط ${jdWord} ${currencyText}`;
                    if (filsVal > 0) {
                        fullText += ` و #${filsVal.toString().padStart(3, '0')}# ${filsText}`;
                    }
                } else {
                    if (filsVal > 0) {
                        fullText = `فقط #${filsVal.toString().padStart(3, '0')}# ${filsText}`;
                    } else {
                        fullText = `صفر ${currencyText}`;
                    }
                }
                
                fullText += " لا غير";
                
                if (enablePaidForCb && enablePaidForCb.checked && paidInput && paidInput.value.trim() !== "") {
                    fullText += " وذلك عن " + paidInput.value.trim();
                }

                let line1 = fullText;
                let line2 = "";

                if (fullText.length > 45) {
                    let lastSpace = fullText.substring(0, 45).lastIndexOf(' ');
                    if (lastSpace !== -1) {
                        line1 = fullText.substring(0, lastSpace);
                        line2 = fullText.substring(lastSpace + 1);
                    }
                }

                previewAmountWords.innerText = line1;
                previewWordsLine2.innerText = line2;
            }

            // Paid for
            if (enablePaidForCb && paidInput) {
                if (enablePaidForCb.checked) {
                    paidInput.disabled = false;
                } else {
                    paidInput.disabled = true;
                }
            }

            // Crossline Stamp
            if (enableLineTypeCb && lineSelect && previewLineType) {
                if (enableLineTypeCb.checked) {
                    lineSelect.disabled = false;
                    previewLineType.innerText = lineSelect.value;
                    previewLineType.style.opacity = lineSelect.value ? '1' : '0';
                    previewLineType.style.display = lineSelect.value ? '' : 'none';

                    // Toggle borders dynamically
                    const crossingLinesCb = document.getElementById('crossing_lines');
                    if (crossingLinesCb) {
                        if (crossingLinesCb.checked) {
                            previewLineType.classList.add('has-borders');
                        } else {
                            previewLineType.classList.remove('has-borders');
                        }
                    }
                } else {
                    lineSelect.disabled = true;
                    previewLineType.innerText = '';
                    previewLineType.style.opacity = '0';
                    previewLineType.style.display = 'none';
                }
            }
        }

        // Event listeners
        const inputs = [fontSelect, dateInput, nameInput, amountInput, currencySelect, paidInput, bankSelect, countrySelect, lineSelect];
        inputs.forEach(input => {
            if (input) {
                input.addEventListener('input', updatePreview);
                input.addEventListener('change', updatePreview);
                input.addEventListener('keyup', updatePreview);
            }
        });

        if (enablePaidForCb) {
            enablePaidForCb.addEventListener('change', updatePreview);
        }
        if (enableLineTypeCb) {
            enableLineTypeCb.addEventListener('change', updatePreview);
        }
        const crossingLinesCb = document.getElementById('crossing_lines');
        if (crossingLinesCb) {
            crossingLinesCb.addEventListener('change', updatePreview);
        }

        // Reset to default
        resetBtn.addEventListener('click', function() {
            document.getElementById('chequeForm').reset();
            bankSelect.value = 'الأردن-نموذج موحد (*)';
            countrySelect.value = 'الأردن';
            fontSelect.value = 'Cairo';
            
            // Dynamically set reset date to today's date format YYYY-MM-DD
            const today = new Date();
            const yyyy = today.getFullYear();
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const dd = String(today.getDate()).padStart(2, '0');
            dateInput.value = `${yyyy}-${mm}-${dd}`;
            
            nameInput.value = 'عمار السعدي';
            amountInput.value = '1400';
            currencySelect.value = 'JD';
            paidInput.value = 'Services';
            lineSelect.value = 'المستفيد الأول';
            if (crossingLinesCb) crossingLinesCb.checked = true;
            updatePreview();
        });

        updatePreview();

        function arabicNumberToWordsJS(jd, fils, currency) {
            if (jd === 0 && fils === 0) return 'صفر ' + (currency === 'JD' ? 'دينار أردني' : (currency === 'USD' ? 'دولار أمريكي' : 'يورو'));
            
            let jdWord = convertThreeDigitsJS(jd);
            let currencyText = 'دينار أردني';
            if (currency === 'USD') currencyText = 'دولار أمريكي';
            if (currency === 'EUR') currencyText = 'يورو';

            let result = '';
            if (jd > 0) {
                result += jdWord + ' ' + currencyText;
            }

            if (fils > 0) {
                let filsWord = convertThreeDigitsJS(fils);
                let filsText = currency === 'JD' ? 'فلس' : 'سنت';
                if (jd > 0) {
                    result += ' و ' + filsWord + ' ' + filsText;
                } else {
                    result += filsWord + ' ' + filsText;
                }
            }

            return result;
        }

        function convertThreeDigitsJS(num) {
            const ones = ['', 'واحد', 'اثنان', 'ثلاثة', 'أربعة', 'خمسة', 'ستة', 'سبعة', 'ثمانية', 'تسعة'];
            const tens = ['', 'عشرة', 'عشرون', 'ثلاثون', 'أربعون', 'خمسون', 'ستون', 'سبعون', 'ثمانون', 'تسعون'];
            const teens = {
                11: 'أحد عشر', 12: 'اثنا عشر', 13: 'ثلاثة عشر', 14: 'أربعة عشر', 15: 'خمسة عشر',
                16: 'ستة عشر', 17: 'سبعة عشر', 18: 'ثمانية عشر', 19: 'تسعة عشر'
            };
            const hundreds = ['', 'مائة', 'مئتان', 'ثلاثمائة', 'أربعمائة', 'خمسمائة', 'ستمائة', 'سبعمائة', 'ثمانمائة', 'تسعمائة'];

            if (num === 0) return '';
            
            let parts = [];
            
            if (num >= 1000) {
                let thousands = Math.floor(num / 1000);
                let rem = num % 1000;
                let thWord = '';
                if (thousands === 1) thWord = 'ألف';
                else if (thousands === 2) thWord = 'ألفان';
                else if (thousands <= 10) thWord = convertThreeDigitsJS(thousands) + ' آلاف';
                else thWord = convertThreeDigitsJS(thousands) + ' ألفاً';
                
                parts.push(thWord);
                if (rem > 0) {
                    parts.push(convertThreeDigitsJS(rem));
                }
                return parts.join(' و ');
            }

            let h = Math.floor(num / 100);
            if (h > 0) {
                parts.push(hundreds[h]);
            }

            let rem = num % 100;
            if (rem > 0) {
                if (teens[rem]) {
                    parts.push(teens[rem]);
                } else {
                    let t = Math.floor(rem / 10);
                    let o = rem % 10;
                    if (o > 0 && t > 0) {
                        parts.push(ones[o] + ' و ' + tens[t]);
                    } else if (o > 0) {
                        parts.push(ones[o]);
                    } else if (t > 0) {
                        parts.push(tens[t]);
                    }
                }
            }

            return parts.join(' و ');
        }
    });
</script>
@endsection
