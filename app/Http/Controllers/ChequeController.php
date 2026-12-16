<?php

namespace App\Http\Controllers;

use App\Helpers\ArabicNumber;
use App\Models\Cheque;
use Illuminate\Http\Request;

class ChequeController extends Controller
{
    public function index()
    {
        $latestCheque = auth()->user()->cheques()->latest()->first();
        $totalCount = auth()->user()->cheques()->count();

        return view('cheque.index', compact('latestCheque', 'totalCount'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'beneficiary_name' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0|max:999999.999',
            'currency' => 'required|in:JD,USD,EUR',
            'paid_for' => 'nullable|string|max:200',
            'cheque_date' => 'required|date',
            'bank' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'line_type' => 'nullable|string|max:60',
            'signatory_name' => 'nullable|string|max:100',
            'font_type' => 'required|string|max:50',
            'crossing_lines' => 'nullable|boolean',
        ]);
        // Ensure nullable fields are explicitly set to null if missing from request (disabled fields)
        $validated['paid_for'] = $request->input('paid_for');
        $validated['line_type'] = $request->input('line_type');
        $validated['crossing_lines'] = $request->has('crossing_lines') ? true : false;

        // Parse amount into JD and Fils
        $amount = (float) $validated['amount'];
        $jd = floor($amount);
        $fils = round(($amount - $jd) * 1000);

        $validated['amount_jd'] = (int) $jd;
        $validated['amount_fils'] = (int) $fils;
        unset($validated['amount']);

        // Generate Arabic amount in words
        $validated['amount_in_words'] = ArabicNumber::toWords(
            $validated['amount_jd'],
            $validated['amount_fils'],
            $validated['currency']
        );

        $cheque = auth()->user()->cheques()->create($validated);

        return redirect()->route('cheque.show', $cheque->id)
            ->with('success', 'تم حفظ وتوليد الشيك بنجاح.');
    }

    public function show($id)
    {
        $cheque = auth()->user()->cheques()->findOrFail($id);

        return view('cheque.show', compact('cheque'));
    }

    public function destroy($id)
    {
        $cheque = auth()->user()->cheques()->findOrFail($id);
        $cheque->delete();

        return redirect()->route('cheque.history')
            ->with('success', __('Cheque deleted successfully.'));
    }
}
