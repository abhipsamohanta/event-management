@extends('layouts.guest')

@section('title', 'Create Account — ' . \App\Models\Setting::get('brand_name', 'EventHub'))

@section('content')
<div class="space-y-6">
    <div class="text-center">
        <h2 class="text-2xl font-black text-slate-900 tracking-tight font-display">Create Account</h2>
        <p class="text-xs text-slate-500 mt-1">Join {{ \App\Models\Setting::get('brand_name', 'EventHub') }} to book passes, explore live summits, and manage events</p>
    </div>

    <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Full Name</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-regular fa-user text-xs"></i>
                </div>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                    placeholder="e.g. Rahul Sharma"
                    class="block w-full pl-10 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6342e8]/20 focus:border-[#6342e8] transition">
            </div>
        </div>

        <div>
            <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Email Address</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-regular fa-envelope text-xs"></i>
                </div>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required
                    placeholder="rahul@example.com"
                    class="block w-full pl-10 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6342e8]/20 focus:border-[#6342e8] transition">
            </div>
        </div>

        <div>
            <label for="phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Phone Number (Optional)</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-phone text-xs"></i>
                </div>
                <input id="phone" name="phone" type="text" value="{{ old('phone') }}"
                    placeholder="+91 98765 43210"
                    class="block w-full pl-10 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6342e8]/20 focus:border-[#6342e8] transition">
            </div>
        </div>

        <div>
            <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Password</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-lock text-xs"></i>
                </div>
                <input id="password" name="password" type="password" required
                    placeholder="Minimum 6 characters"
                    class="block w-full pl-10 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6342e8]/20 focus:border-[#6342e8] transition">
            </div>
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Confirm Password</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-lock-open text-xs"></i>
                </div>
                <input id="password_confirmation" name="password_confirmation" type="password" required
                    placeholder="Repeat password"
                    class="block w-full pl-10 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6342e8]/20 focus:border-[#6342e8] transition">
            </div>
        </div>

        <button type="submit" 
            class="w-full flex justify-center items-center space-x-2 py-3 px-4 border border-transparent rounded-full shadow-md shadow-[#6342e8]/20 text-xs font-bold text-white bg-[#6342e8] hover:bg-[#5534dc] focus:outline-none transition">
            <span>Create Account</span>
            <i class="fa-solid fa-user-plus text-xs"></i>
        </button>
    </form>

    <div class="text-center pt-2 border-t border-slate-100">
        <p class="text-xs text-slate-500">
            Already have an account? 
            <a href="{{ route('login') }}" class="font-bold text-[#6342e8] hover:underline">
                Sign in
            </a>
        </p>
    </div>
</div>
@endsection
