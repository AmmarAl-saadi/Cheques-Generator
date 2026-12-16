@extends('layouts.app')

@section('content')
<style>
    .show-container {
        max-width: 800px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2rem;
    }

    /* Action buttons bar */
    .actions-bar {
        display: flex;
        gap: 1rem;
        width: 100%;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.75rem 1.5rem;
        border-radius: 4px;
        font-weight: 700;
        font-family: var(--cairo);
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        gap: 0.5rem;
        text-decoration: none;
        font-size: 0.95rem;
    }

    .btn-blue {
        background-color: var(--blue);
        color: var(--white);
    }

    .btn-blue:hover {
        background-color: #1d4ed8;
    }

    .btn-gold {
        background-color: #10b981;
        color: var(--white);
    }

    .btn-gold:hover {
        background-color: #059669;
    }

    .btn-gray {
        background-color: var(--gray-600);
        color: var(--white);
    }

    .btn-gray:hover {
        background-color: #374151;
    }

    .btn-danger {
        background-color: var(--danger);
        color: var(--white);
    }

    .btn-danger:hover {
        background-color: #b91c1c;
    }

    /* CHEQUE PREVIEW FRAME */
    .cheque-border-frame {
        border: 4px solid #002db3;
        border-radius: 8px;
        padding: 4px;
        background-color: white;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        width: 100%;
    }

    .cheque-wrapper {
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
        font-family: var(--cheque-font, 'Cairo'), sans-serif;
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

    /* Print styles */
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
        nav, .actions-bar, .pill-info {
            display: none !important;
        }
        /* Reset containers */
        .show-container {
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
        .sign-stamp-area,
        .cheque-bottom {
            display: none !important;
        }


        /* All cheque-middle rows: make static so absolute children use cheque-wrapper as ref */
        .cheque-line-row, .cheque-middle, .cheque-header > div:not(.center-crossline):not(.white-box-placeholder) {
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
        .cheque-middle > .cheque-line-row:nth-child(1) .cheque-line-fill {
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
        .cheque-amount-words {
            position: absolute !important;
            top: 34.5mm !important;
            right: 59.5mm !important;
            left: 15mm !important;
            width: auto !important;
            padding: 0 !important;
            text-align: right !important;
            font-size: 0.95rem !important;
            font-weight: 700 !important;
            white-space: nowrap !important;
            color: black !important;
        }

        /* ============================================================
           ROW 4: Fils verbal words (left/middle) & Amount Box (right)
           ============================================================ */
        .amount-words-line-2:last-child {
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

@php
    $currencyMap = ['JD' => 'دينار أردني', 'USD' => 'دولار أمريكي', 'EUR' => 'يورو'];
    $currencyText = $currencyMap[$cheque->currency] ?? 'دينار أردني';
    $filsMap = ['JD' => 'فلس', 'USD' => 'سنت', 'EUR' => 'سنت'];
    $filsText = $filsMap[$cheque->currency] ?? 'فلس';
    
    $jdWords = '';
    if ($cheque->amount_jd > 0) {
        $fullJdWords = App\Helpers\ArabicNumber::toWords($cheque->amount_jd, 0, $cheque->currency);
        $jdWords = str_replace(['فقط ', ' لا غير'], '', $fullJdWords);
    } else {
        $jdWords = 'صفر ' . $currencyText;
    }

    $fullText = "";
    if ($cheque->amount_jd > 0) {
        $fullText = "فقط " . $jdWords;
        if ($cheque->amount_fils > 0) {
            $fullText .= " و #" . str_pad($cheque->amount_fils, 3, '0', STR_PAD_LEFT) . "# " . $filsText;
        }
    } else {
        if ($cheque->amount_fils > 0) {
            $fullText = "فقط #" . str_pad($cheque->amount_fils, 3, '0', STR_PAD_LEFT) . "# " . $filsText;
        } else {
            $fullText = "صفر " . $currencyText;
        }
    }
    
    $fullText .= " لا غير";
    
    if (!empty($cheque->paid_for)) {
        $fullText .= " وذلك عن " . $cheque->paid_for;
    }

    $printLine1 = $fullText;
    $printLine2 = "";

    if (mb_strlen($fullText) > 45) {
        $spacePos = mb_strrpos(mb_substr($fullText, 0, 45), ' ');
        if ($spacePos !== false) {
            $printLine1 = mb_substr($fullText, 0, $spacePos);
            $printLine2 = mb_substr($fullText, $spacePos + 1);
        }
    }
@endphp

<div class="show-container">
    <!-- Visual Cheque Layout -->
    <div class="cheque-border-frame">
        <div class="cheque-wrapper" style="--cheque-font: '{{ $cheque->font_type }}';">
            <div class="cheque-stripe"></div>
            
            <!-- Header -->
            <div class="cheque-header">
                <div class="white-box-placeholder"></div>
                @if($cheque->line_type)
                    <div class="center-crossline {{ $cheque->crossing_lines ? 'has-borders' : '' }}">{{ $cheque->line_type }}</div>
                @endif
                <div class="white-box-placeholder"></div>
            </div>

            <!-- Date & Bank SubHeader -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.8rem; z-index: 2;">
                <div class="cheque-date-section">
                    <span style="color: #333;">Date</span>
                    <div class="cheque-date-val">
                        {{ \Carbon\Carbon::parse($cheque->cheque_date)->format('Y-m-d') }}
                    </div>
                    <span>التاريخ</span>
                </div>
                <div style="font-size: 0.85rem; font-weight: 700; color: #555; text-align: left;" id="previewBankText">
                    {{ $cheque->bank }}
                </div>
            </div>

            <!-- Middle Section (Lines) -->
            <div class="cheque-middle">
                <div class="cheque-line-row">
                    <span class="cheque-line-label" style="right: auto; left: 0.5rem; bottom: 4px; font-size: 0.75rem; color: #555;">To</span>
                    <span class="cheque-line-label">لأمر</span>
                    <div class="cheque-line-fill" style="padding-right: 4.5rem; padding-left: 2rem;">{{ $cheque->beneficiary_name }}</div>
                </div>

                <div class="cheque-line-row" style="margin-top: 0.3rem;">
                    <span class="cheque-line-label" style="right: auto; left: 0.5rem; bottom: 4px; font-size: 0.75rem; color: #555;">The Sum Of</span>
                    <span class="cheque-line-label">مبلغ وقدره</span>
                    <div class="cheque-line-fill cheque-amount-words" style="padding-right: 8.5rem; padding-left: 12.5rem;">
                        {{ $printLine1 }}
                    </div>
                    
                    <!-- Amount box: JD on top, Fils below (stacked) -->
                    <div class="cheque-amount-box">
                        <div class="amount-header-row">
                            <div class="amount-header-cell jd">J.D. دينار</div>
                            <div class="amount-header-cell fils">Fils فلس</div>
                        </div>
                        <div class="amount-value-row">
                            <div class="amount-value-cell jd">#{{ number_format($cheque->amount_jd) }}#</div>
                            <div class="amount-value-cell fils">{{ str_pad($cheque->amount_fils, 3, '0', STR_PAD_LEFT) }}</div>
                        </div>
                    </div>
                </div>

                <!-- Second Line of Words / Paid for -->
                <div class="cheque-line-row" style="margin-top: 0.3rem;">
                    <div class="cheque-line-fill" style="justify-content: flex-start; gap: 3rem; padding-left: 12.5rem;">
                        <span class="amount-words-line-2">
                            {{ $printLine2 }}
                        </span>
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

    <!-- Actions Bar -->
    <div class="actions-bar no-print">
        <button onclick="window.print()" class="btn btn-gold">
            {{ __('Print Cheque') }}
        </button>

        <a href="{{ route('cheque.index') }}" class="btn btn-blue">
            {{ __('Create New Cheque') }}
        </a>

        <a href="{{ route('cheque.history') }}" class="btn btn-gray">
            {{ __('Cheque History') }}
        </a>

        <form action="{{ route('cheque.destroy', $cheque->id) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to delete this cheque permanently?') }}');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                {{ __('Delete this Cheque') }}
            </button>
        </form>
    </div>
</div>
@endsection
