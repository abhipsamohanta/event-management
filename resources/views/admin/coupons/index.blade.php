@extends('layouts.admin')

@section('title', 'Promo Codes & Discounts — Admin')
@section('page-title', 'Promo Codes & Discounts')

@section('content')
<div class="space-y-6 max-w-6xl">

    <!-- Header Description Card -->
    <div class="bg-gradient-to-r from-emerald-600 to-teal-600 rounded-3xl p-6 text-white shadow-xl shadow-emerald-500/15 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
            <span class="inline-block px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-white/20 mb-2">
                Marketing & Revenue
            </span>
            <h2 class="text-2xl font-black font-display">Manage Promo Codes & Vouchers (₹)</h2>
            <p class="text-xs text-emerald-100 mt-1 max-w-xl">
                Create percentage or flat rupee discounts with usage limits and minimum order amounts. Attendees can apply these directly during booking checkout.
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Create New Coupon Form (4 Cols) -->
        <div class="lg:col-span-4 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm">
            <h3 class="text-base font-bold text-slate-900 pb-3 mb-4 border-b border-slate-100 flex items-center space-x-2">
                <i class="fa-solid fa-tag text-[#6342e8]"></i>
                <span>Create Promo Code</span>
            </h3>

            <form action="{{ route('admin.coupons.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Coupon Code</label>
                    <input type="text" name="code" required placeholder="e.g. FESTIVAL20" 
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-mono font-bold text-slate-900 uppercase focus:bg-white focus:border-[#6342e8] focus:outline-none">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Discount Type</label>
                        <select name="type" required class="w-full px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-800 focus:bg-white focus:border-[#6342e8] focus:outline-none cursor-pointer">
                            <option value="percent">Percent (%)</option>
                            <option value="fixed">Flat (₹ INR)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Discount Value</label>
                        <input type="number" step="0.01" name="value" required placeholder="20 or 250" 
                               class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-bold text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Min Order (₹)</label>
                        <input type="number" step="0.01" name="min_order_amount" placeholder="0" 
                               class="w-full px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Max Cap (₹)</label>
                        <input type="number" step="0.01" name="max_discount" placeholder="No limit" 
                               class="w-full px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Usage Limit (Count)</label>
                    <input type="number" name="usage_limit" placeholder="Optional max total uses" 
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Expiration Date</label>
                    <input type="date" name="expires_at" 
                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#6342e8] focus:outline-none cursor-pointer">
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3 bg-[#6342e8] hover:bg-[#5534dc] text-white rounded-xl text-xs font-bold shadow-md shadow-[#6342e8]/20 transition">
                        <i class="fa-solid fa-plus-circle mr-1"></i> Save Promo Code
                    </button>
                </div>
            </form>
        </div>

        <!-- Coupons List Table (8 Cols) -->
        <div class="lg:col-span-8 bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm overflow-hidden">
            <h3 class="text-base font-bold text-slate-900 pb-3 mb-4 border-b border-slate-100">
                Active Promo Codes
            </h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-slate-100 text-slate-400 font-bold uppercase tracking-wider">
                            <th class="pb-3 pl-2">Code</th>
                            <th class="pb-3">Discount</th>
                            <th class="pb-3">Min Order</th>
                            <th class="pb-3">Used</th>
                            <th class="pb-3">Status</th>
                            <th class="pb-3 text-right pr-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($coupons as $coupon)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 pl-2 font-mono font-bold text-slate-900">
                                    <span class="px-2.5 py-1 bg-purple-50 text-[#6342e8] rounded-lg">
                                        {{ $coupon->code }}
                                    </span>
                                </td>
                                <td class="py-3.5 font-bold text-slate-800">
                                    {{ $coupon->type === 'percent' ? $coupon->value . '%' : '₹' . number_format($coupon->value, 2) }}
                                    @if($coupon->max_discount)
                                        <span class="text-[10px] text-slate-400 block font-normal">(Max ₹{{ $coupon->max_discount }})</span>
                                    @endif
                                </td>
                                <td class="py-3.5 text-slate-600">
                                    {{ $coupon->min_order_amount > 0 ? '₹' . number_format($coupon->min_order_amount, 2) : 'No min' }}
                                </td>
                                <td class="py-3.5">
                                    <span class="font-bold text-slate-800">{{ $coupon->used_count }}</span>
                                    @if($coupon->usage_limit)
                                        <span class="text-slate-400 font-normal">/ {{ $coupon->usage_limit }}</span>
                                    @endif
                                </td>
                                <td class="py-3.5">
                                    @if($coupon->is_active)
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Active</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">Inactive</span>
                                    @endif
                                </td>
                                <td class="py-3.5 text-right pr-2 space-x-2">
                                    <form action="{{ route('admin.coupons.toggle', $coupon->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-xs font-semibold {{ $coupon->is_active ? 'text-amber-600 hover:text-amber-800' : 'text-emerald-600 hover:text-emerald-800' }}">
                                            {{ $coupon->is_active ? 'Disable' : 'Enable' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this promo code?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-500 hover:text-rose-700 ml-2">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-8 text-slate-400 italic">
                                    No promo codes created yet. Add one using the form on the left.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $coupons->links() }}
            </div>
        </div>

    </div>

</div>
@endsection
