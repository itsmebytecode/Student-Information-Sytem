@extends('layouts.app')

@section('title', 'Fees & Payments')
@section('breadcrumb')<span class="text-ent-text">Fees &amp; Payments</span>@endsection

@section('content')
<div class="mb-6">
    <h1 class="text-xl font-bold text-ent-text">Fees &amp; Payments</h1>
    <p class="text-sm text-ent-muted">Your financial account summary.</p>
</div>

{{-- Balance summary --}}
<div class="mb-6 grid gap-4 sm:grid-cols-3">
    <div class="rounded-xl border border-ent-border bg-ent-surface p-5 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-widest text-ent-muted">Total Fees</p>
        <p class="mt-2 text-3xl font-bold text-ent-text">
            {{ $feeSchedule ? '₱' . number_format($feeSchedule->total_amount, 2) : '—' }}
        </p>
        @if($activeTerm)
        <p class="mt-1 text-xs text-ent-muted">{{ $activeTerm->label }}, {{ $activeTerm->school_year }}</p>
        @endif
    </div>
    <div class="rounded-xl border border-ent-border bg-ent-surface p-5 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-widest text-ent-muted">Total Paid</p>
        <p class="mt-2 text-3xl font-bold text-ent-success">₱{{ number_format($totalPaid, 2) }}</p>
    </div>
    <div class="rounded-xl border {{ $balance > 0 ? 'border-ent-danger/40' : 'border-ent-success/40' }} bg-ent-surface p-5 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-widest text-ent-muted">Balance Due</p>
        <p class="mt-2 text-3xl font-bold {{ $balance > 0 ? 'text-ent-danger' : 'text-ent-success' }}">
            {{ $balance !== null ? '₱' . number_format($balance, 2) : '—' }}
        </p>
        @if($balance === 0.0 || $balance === 0)
        <p class="mt-1 text-xs text-ent-success">Account settled ✓</p>
        @endif
    </div>
</div>

{{-- Pay Online placeholder --}}
<div class="mb-6 rounded-xl border border-ent-border bg-ent-surface-2 p-5 shadow-sm flex items-center justify-between">
    <div>
        <h3 class="text-sm font-semibold text-ent-text">Online Payment</h3>
        <p class="text-xs text-ent-muted mt-0.5">Online payment integration coming soon. Please pay at the cashier's office.</p>
    </div>
    <button disabled
        class="inline-flex items-center rounded-lg bg-ent-muted/30 px-4 py-2 text-sm font-semibold text-ent-muted cursor-not-allowed">
        Pay Online (Soon)
    </button>
</div>

{{-- Payment history --}}
<h2 class="mb-3 text-sm font-semibold uppercase tracking-widest text-ent-muted">Payment History</h2>

@if($paymentHistory->isEmpty())
    <x-empty-state title="No payment records" message="Your payment history will appear here once payments are recorded."/>
@else
<x-data-table>
    <table class="w-full text-sm">
        <thead class="bg-ent-surface-2">
            <tr>
                @foreach(['Date', 'Reference No.', 'Term', 'Method', 'Amount', 'Status'] as $h)
                <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-ent-muted">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-ent-border">
            @foreach($paymentHistory as $payment)
            <tr class="hover:bg-ent-surface-2/60 transition">
                <td class="px-4 py-3 text-ent-muted text-xs">{{ $payment->paid_at->format('d M Y') }}</td>
                <td class="px-4 py-3 font-mono text-xs text-ent-text">{{ $payment->reference_no }}</td>
                <td class="px-4 py-3 text-ent-muted text-xs">{{ $payment->term->label ?? '—' }}</td>
                <td class="px-4 py-3 text-ent-muted text-xs">{{ $payment->payment_method }}</td>
                <td class="px-4 py-3 font-semibold text-ent-success">₱{{ number_format($payment->amount, 2) }}</td>
                <td class="px-4 py-3"><x-badge color="success">Paid</x-badge></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</x-data-table>
@endif
@endsection
