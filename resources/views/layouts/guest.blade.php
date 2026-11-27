<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sign In') — {{ \App\Models\Setting::get('brand_name', 'EventHub') }}</title>

    <!-- Dynamic Browser Favicon -->
    @if(\App\Models\Setting::get('site_favicon') && file_exists(public_path(\App\Models\Setting::get('site_favicon'))))
        <link rel="icon" href="{{ asset(\App\Models\Setting::get('site_favicon')) }}">
    @else
        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%236342e8'><rect x='3' y='4' width='18' height='18' rx='4' fill='%236342e8'/><polygon points='12 9 13.09 11.5 15.5 11.8 13.7 13.4 14.2 15.8 12 14.5 9.8 15.8 10.3 13.4 8.5 11.8 10.91 11.5 12 9' fill='white'/></svg>">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        h1, h2, h3, .font-display { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="h-full flex flex-col justify-center py-12 sm:px-6 lg:px-8 bg-gradient-to-tr from-slate-50 via-purple-50/40 to-slate-50 antialiased relative overflow-hidden">
    
    <!-- Ambient floating decorative light blobs -->
    <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-96 h-96 bg-purple-200/40 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-80 h-80 bg-violet-200/30 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative z-10 sm:mx-auto sm:w-full sm:max-w-md">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="flex items-center justify-center space-x-3 mb-8 group">
            @if(\App\Models\Setting::get('site_logo') && file_exists(public_path(\App\Models\Setting::get('site_logo'))))
                <img src="{{ asset(\App\Models\Setting::get('site_logo')) }}" 
                     alt="{{ \App\Models\Setting::get('brand_name', 'EventHub') }}" 
                     class="h-12 max-w-[180px] object-contain group-hover:scale-105 transition transform duration-300">
            @else
                <div class="w-12 h-12 rounded-2xl bg-[#6342e8] flex items-center justify-center text-white shadow-xl shadow-[#6342e8]/25 group-hover:scale-105 transition transform duration-300">
                    <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="3" ry="3"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                        <polygon points="12 13 13.09 14.85 15.2 15.1 13.6 16.5 14.05 18.5 12 17.3 9.95 18.5 10.4 16.5 8.8 15.1 10.91 14.85 12 13" fill="white" stroke="none"></polygon>
                    </svg>
                </div>
            @endif
            <div class="flex flex-col">
                <span class="text-3xl font-black text-slate-900 tracking-tight font-display">
                    {{ \App\Models\Setting::get('brand_name', 'EventHub') }}
                </span>
                <span class="text-[11px] text-slate-400 font-bold -mt-1 tracking-wider">
                    {{ \App\Models\Setting::get('brand_slogan', 'Plan • Book • Enjoy') }}
                </span>
            </div>
        </a>
    </div>

    <div class="relative z-10 sm:mx-auto sm:w-full sm:max-w-md px-4">
        <x-alert />
        
        <div class="bg-white/95 backdrop-blur-md py-8 px-6 shadow-2xl shadow-[#6342e8]/5 sm:rounded-3xl border border-slate-200/80 sm:px-10">
            @yield('content')
        </div>

        <p class="mt-6 text-center text-xs text-slate-500">
            <a href="{{ route('home') }}" class="text-[#6342e8] hover:text-[#5534dc] font-bold inline-flex items-center space-x-2 transition">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                <span>Return to {{ \App\Models\Setting::get('brand_name', 'EventHub') }} Home</span>
            </a>
        </p>
    </div>
</body>
</html>
