<?php

namespace App\Http\Controllers;

use App\Models\AcademicTerm;
use App\Models\FeeSchedule;
use App\Models\PaymentRecord;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinancialController extends Controller
{
    public function index(Request $request): View
    {
        $user       = $request->user()->load('profile');
        $activeTerm = AcademicTerm::where('is_active', true)->first();

        $feeSchedule = $activeTerm && $user->profile
            ? FeeSchedule::where('term_id', $activeTerm->id)
                ->where('program', $user->profile->program)
                ->where('year_level', $user->profile->year_level)
                ->first()
            : null;

        $totalPaid = $activeTerm
            ? PaymentRecord::where('user_id', $user->id)
                ->where('term_id', $activeTerm->id)
                ->sum('amount')
            : 0;

        $balance = $feeSchedule ? max(0, $feeSchedule->total_amount - $totalPaid) : null;

        $paymentHistory = PaymentRecord::where('user_id', $user->id)
            ->with('term')
            ->orderByDesc('paid_at')
            ->get();

        return view('financial.index', compact('activeTerm', 'feeSchedule', 'balance', 'paymentHistory', 'totalPaid'));
    }
}
