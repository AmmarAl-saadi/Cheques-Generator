<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = auth()->user()->cheques();

        if ($request->filled('from_date')) {
            $query->whereDate('cheque_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('cheque_date', '<=', $request->to_date);
        }

        $cheques = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total'      => auth()->user()->cheques()->count(),
            'this_month' => auth()->user()->cheques()
                                ->whereMonth('created_at', now()->month)
                                ->whereYear('created_at', now()->year)
                                ->count(),
            'total_jd'   => auth()->user()->cheques()
                                ->where('currency', 'JD')
                                ->sum('amount_jd'),
        ];

        return view('cheque.history', compact('cheques', 'stats'));
    }

    public function report()
    {
        $cheques = auth()->user()->cheques()
            ->latest()
            ->get();

        $stats = [
            'total'      => $cheques->count(),
            'this_month' => $cheques->filter(function($cheque) {
                return \Carbon\Carbon::parse($cheque->created_at)->month === now()->month 
                    && \Carbon\Carbon::parse($cheque->created_at)->year === now()->year;
            })->count(),
            'total_jd'   => $cheques->where('currency', 'JD')->sum('amount_jd'),
        ];

        return view('cheque.report', compact('cheques', 'stats'));
    }

    public function downloadPdf()
    {
        $cheques = auth()->user()->cheques()
            ->latest()
            ->get();

        $stats = [
            'total'      => $cheques->count(),
            'this_month' => $cheques->filter(function($cheque) {
                return \Carbon\Carbon::parse($cheque->created_at)->month === now()->month
                    && \Carbon\Carbon::parse($cheque->created_at)->year === now()->year;
            })->count(),
            'total_jd'   => $cheques->where('currency', 'JD')->sum('amount_jd'),
        ];

        $html = view('cheque.report_pdf', compact('cheques', 'stats'))->render();

        $mpdf = new \Mpdf\Mpdf([
            'mode'              => 'utf-8',
            'format'            => 'A4',
            'margin_top'        => 12,
            'margin_bottom'     => 12,
            'margin_left'       => 12,
            'margin_right'      => 12,
            'default_font'      => 'dejavusans',
            'autoScriptToLang'  => true,
            'autoLangToFont'    => true,
            'direction'         => 'rtl',
        ]);

        $mpdf->WriteHTML($html);

        return response($mpdf->Output('تقرير-الشيكات-الصادرة.pdf', \Mpdf\Output\Destination::STRING_RETURN), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="تقرير-الشيكات-الصادرة.pdf"',
        ]);
    }
}
