@extends('layouts.admin')

@section('title', 'Organizer Payouts & Withdrawals — Admin')
@section('page-title', 'Organizer Payouts')

@section('content')
<div class="space-y-6 max-w-6xl">

    <!-- Header Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-hourglass-half"></i>
            </div>
            <div>
                <span class="text-2xl font-black text-slate-900 font-display block">{{ $pendingCount }}</span>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pending Requests</span>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <span class="text-2xl font-black text-slate-900 font-display block">₹{{ number_format($totalPaid, 2) }}</span>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Disbursed (₹)</span>
            </div>
        </div>

        <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-xs flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-[#6342e8] flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <div>
                <span class="text-2xl font-black text-slate-900 font-display block">{{ $payouts->total() }}</span>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">All Payout Records</span>
            </div>
        </div>
    </div>

    <!-- Payout Requests Table -->
    <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
            <h3 class="text-base font-bold text-slate-900">Withdrawal Requests from Event Organizers</h3>

            <!-- Status filter -->
            <div class="flex items-center space-x-2 text-xs">
                <a href="{{ route('admin.payouts.index') }}" 
                   class="px-3 py-1.5 rounded-full font-bold {{ !request('status') ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600' }}">All</a>
                <a href="{{ route('admin.payouts.index', ['status' => 'pending']) }}" 
                   class="px-3 py-1.5 rounded-full font-bold {{ request('status') === 'pending' ? 'bg-amber-500 text-white' : 'bg-slate-100 text-slate-600' }}">Pending</a>
                <a href="{{ route('admin.payouts.index', ['status' => 'approved']) }}" 
                   class="px-3 py-1.5 rounded-full font-bold {{ request('status') === 'approved' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600' }}">Approved</a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider">
                        <th class="pb-3 pl-2">Organizer</th>
                        <th class="pb-3">Amount (₹)</th>
                        <th class="pb-3">Payout Destination (UPI / Bank)</th>
                        <th class="pb-3">Requested Date</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3 text-right pr-2">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($payouts as $payout)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="py-3.5 pl-2">
                                <div class="font-bold text-slate-900">{{ $payout->organizer->name }}</div>
                                <div class="text-[10px] text-slate-400">{{ $payout->organizer->email }}</div>
                            </td>
                            <td class="py-3.5 font-black text-slate-900 font-display text-sm text-emerald-600">
                                ₹{{ number_format($payout->amount, 2) }}
                            </td>
                            <td class="py-3.5 font-mono text-slate-700">
                                @if($payout->upi_id)
                                    <span class="px-2 py-0.5 bg-purple-50 text-[#6342e8] rounded-md font-bold">UPI: {{ $payout->upi_id }}</span>
                                @elseif($payout->bank_account_details)
                                    <span class="text-[11px]">{{ $payout->bank_account_details }}</span>
                                @else
                                    <span class="text-slate-400 italic">Not specified</span>
                                @endif
                                @if($payout->reference_note)
                                    <div class="text-[10px] text-slate-400 font-sans mt-0.5">{{ $payout->reference_note }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 text-slate-500">
                                {{ $payout->created_at->format('M d, Y h:i A') }}
                            </td>
                            <td class="py-3.5">
                                @if($payout->status === 'approved')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Approved</span>
                                @elseif($payout->status === 'pending')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Pending Review</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">Rejected</span>
                                @endif
                            </td>
                            <td class="py-3.5 text-right pr-2">
                                @if($payout->status === 'pending')
                                    <div class="flex items-center justify-end space-x-2">
                                        <form action="{{ route('admin.payouts.process', $payout->id) }}" method="POST" onsubmit="return confirm('Approve payout of ₹{{ number_format($payout->amount, 2) }}?')">
                                            @csrf
                                            <input type="hidden" name="action" value="approve">
                                            <button type="submit" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-[11px] font-bold shadow-xs">
                                                Approve
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.payouts.process', $payout->id) }}" method="POST" onsubmit="return confirm('Reject this payout request?')">
                                            @csrf
                                            <input type="hidden" name="action" value="reject">
                                            <button type="submit" class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-xl text-[11px] font-bold border border-rose-200">
                                                Reject
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-[11px] text-slate-400">Processed</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-400 italic">
                                No withdrawal requests found.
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
@endsection
