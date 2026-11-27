@extends('layouts.organizer')

@section('title', 'Payouts & Earnings — Organizer Hub')
@section('page-title', 'Withdrawals & Earnings')

@section('content')
<div class="space-y-8 max-w-6xl">

    <!-- Financial Balance Overview -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <div>
                <span class="text-2xl font-black text-emerald-600 font-display block">₹{{ number_format($availableBalance, 2) }}</span>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Available for Withdrawal</span>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </div>
            <div>
                <span class="text-2xl font-black text-slate-900 font-display block">₹{{ number_format($pending, 2) }}</span>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pending Processing</span>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-[#6342e8] flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <span class="text-2xl font-black text-slate-900 font-display block">₹{{ number_format($totalPaid, 2) }}</span>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Lifetime Payouts (₹)</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Request Withdrawal Form (4 Cols) -->
        <div class="lg:col-span-4 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm">
            <h3 class="text-base font-bold text-slate-900 pb-3 mb-4 border-b border-slate-100 flex items-center space-x-2">
                <i class="fa-solid fa-money-bill-transfer text-emerald-600"></i>
                <span>Request Payout</span>
            </h3>

            @if($availableBalance < 100)
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-500">
                    <p class="font-bold text-slate-700">Minimum threshold: ₹100.00</p>
                    <p class="mt-1">You must have at least ₹100 in available balance to request a withdrawal.</p>
                </div>
            @else
                <form action="{{ route('organizer.payouts.request') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Amount in INR (₹) *
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center font-bold text-slate-400 text-xs">₹</span>
                            <input type="number" step="0.01" name="amount" required max="{{ $availableBalance }}" min="100" 
                                   value="{{ $availableBalance }}"
                                   class="w-full pl-8 pr-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none">
                        </div>
                        <span class="text-[10px] text-slate-400 mt-1 block">Max: ₹{{ number_format($availableBalance, 2) }}</span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            UPI ID (GPay, PhonePe, Paytm)
                        </label>
                        <input type="text" name="upi_id" placeholder="e.g. yourname@okhdfcbank" 
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-mono font-medium text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Or Bank Account Details (NEFT/IMPS)
                        </label>
                        <textarea rows="3" name="bank_account_details" placeholder="Account Number, IFSC Code, Account Holder Name, Bank Name..."
                                  class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Note (Optional)</label>
                        <input type="text" name="reference_note" placeholder="e.g. Monthly withdrawal" 
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none">
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-md shadow-emerald-500/20 transition">
                            Submit Withdrawal Request
                        </button>
                    </div>
                </form>
            @endif
        </div>

        <!-- Payout History Table (8 Cols) -->
        <div class="lg:col-span-8 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm overflow-hidden">
            <h3 class="text-base font-bold text-slate-900 pb-3 mb-4 border-b border-slate-100">
                Withdrawal History
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider">
                            <th class="pb-3 pl-2">ID</th>
                            <th class="pb-3">Amount (₹)</th>
                            <th class="pb-3">Destination</th>
                            <th class="pb-3">Date</th>
                            <th class="pb-3 text-right pr-2">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($payouts as $p)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 pl-2 font-mono text-slate-500">#{{ $p->id }}</td>
                                <td class="py-3.5 font-black text-slate-900 font-display">₹{{ number_format($p->amount, 2) }}</td>
                                <td class="py-3.5 text-slate-700 font-mono">
                                    {{ $p->upi_id ? 'UPI: ' . $p->upi_id : Str::limit($p->bank_account_details, 25) }}
                                </td>
                                <td class="py-3.5 text-slate-500">{{ $p->created_at->format('M d, Y') }}</td>
                                <td class="py-3.5 text-right pr-2">
                                    @if($p->status === 'approved')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Approved</span>
                                    @elseif($p->status === 'pending')
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Pending</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">Rejected</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-8 text-slate-400 italic">
                                    No payouts requested yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $payouts->links() }}
            </div>
        </div>

    </div>

</div>
@endsection
