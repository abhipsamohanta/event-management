@extends('layouts.guest')

@section('title', 'Sign In — ' . \App\Models\Setting::get('brand_name', 'EventHub'))

@section('content')
<div class="space-y-6">
    <div class="text-center">
        <h2 class="text-2xl font-black text-slate-900 tracking-tight font-display">Welcome Back</h2>
        <p class="text-xs text-slate-500 mt-1">Sign in to access your digital passes and manage bookings</p>
    </div>

    <!-- Quick Demo Credentials Box for easy evaluation -->
    <div class="bg-purple-50/70 border border-purple-100 rounded-2xl p-3.5 text-xs text-purple-900">
        <p class="font-bold flex items-center space-x-1.5 mb-2 text-[#6342e8]">
            <i class="fa-solid fa-key"></i>
            <span>Quick Demo Accounts:</span>
        </p>
        <div class="grid grid-cols-3 gap-2 text-[10px]">
            <div class="bg-white/90 p-2 rounded-xl border border-purple-100">
                <span class="font-bold block text-[#6342e8]">Admin</span>
                <code class="text-[9px]">admin@eventflow.com</code><br>
                <span class="text-slate-400">password123</span>
            </div>
            <div class="bg-white/90 p-2 rounded-xl border border-purple-100">
                <span class="font-bold block text-purple-700">Organizer</span>
                <code class="text-[9px]">organizer@eventhub.com</code><br>
                <span class="text-slate-400">password123</span>
            </div>
            <div class="bg-white/90 p-2 rounded-xl border border-purple-100">
                <span class="font-bold block text-slate-800">Attendee</span>
                <code class="text-[9px]">jane@example.com</code><br>
                <span class="text-slate-400">password123</span>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Email Address</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-regular fa-envelope text-xs"></i>
                </div>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                    placeholder="you@example.com"
                    class="block w-full pl-10 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6342e8]/20 focus:border-[#6342e8] transition">
            </div>
        </div>

        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Password</label>
            </div>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-lock text-xs"></i>
                </div>
                <input id="password" name="password" type="password" required
                    placeholder="••••••••"
                    class="block w-full pl-10 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#6342e8]/20 focus:border-[#6342e8] transition">
            </div>
        </div>

        <div class="flex items-center justify-between text-xs">
            <label class="flex items-center space-x-2 text-slate-600 cursor-pointer">
                <input type="checkbox" name="remember" class="w-4 h-4 rounded text-[#6342e8] focus:ring-[#6342e8] border-slate-300">
                <span>Remember me</span>
            </label>
        </div>

        <button type="submit" 
            class="w-full flex justify-center items-center space-x-2 py-3 px-4 border border-transparent rounded-full shadow-md shadow-[#6342e8]/20 text-xs font-bold text-white bg-[#6342e8] hover:bg-[#5534dc] focus:outline-none transition">
            <span>Sign In</span>
            <i class="fa-solid fa-arrow-right text-xs"></i>
        </button>
    </form>

    <div class="text-center pt-2 border-t border-slate-100">
        <p class="text-xs text-slate-500">
            Don't have an account? 
            <a href="{{ route('register') }}" class="font-bold text-[#6342e8] hover:underline">
                Create one now
            </a>
        </p>
    </div>
</div>
@endsection
