<!DOCTYPE html>
<html lang="en" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', \App\Models\Setting::get('brand_name', 'EventHub') . ' — ' . \App\Models\Setting::get('brand_slogan', 'Plan • Book • Enjoy'))</title>

    <!-- Dynamic Browser Favicon -->
    @if(\App\Models\Setting::get('site_favicon') && file_exists(public_path(\App\Models\Setting::get('site_favicon'))))
        <link rel="icon" href="{{ asset(\App\Models\Setting::get('site_favicon')) }}">
    @else
        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%236342e8'><rect x='3' y='4' width='18' height='18' rx='4' fill='%236342e8'/><polygon points='12 9 13.09 11.5 15.5 11.8 13.7 13.4 14.2 15.8 12 14.5 9.8 15.8 10.3 13.4 8.5 11.8 10.91 11.5 12 9' fill='white'/></svg>">
    @endif

    <!-- Google Fonts: Plus Jakarta Sans, Outfit, & Caveat (Handwritten) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Outfit:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 Free Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- AOS (Animate on Scroll) Library -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                        script: ['Caveat', 'cursive'],
                    },
                    colors: {
                        brand: {
                            50: '#f4f0ff',
                            100: '#ebe4ff',
                            200: '#d9cdfe',
                            300: '#bfa7fc',
                            400: '#9f77f8',
                            500: '#6342e8', // Exact EventHub Purple
                            600: '#5534dc',
                            700: '#4825d1',
                            800: '#3c1eb3',
                            900: '#321992',
                        }
                    },
                    animation: {
                        'float-slow': 'float 5s ease-in-out infinite',
                        'float-delayed': 'float 6s ease-in-out 1.5s infinite',
                        'pulse-glow': 'pulseGlow 3s ease-in-out infinite',
                        'bounce-gentle': 'bounceGentle 3s ease-in-out infinite',
                        'spin-slow': 'spin 20s linear infinite',
                        'blob-morph': 'blobMorph 12s ease-in-out infinite alternate',
                        'shimmer': 'shimmer 2.5s infinite linear',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-12px)' },
                        },
                        bounceGentle: {
                            '0%, 100%': { transform: 'translateY(0) scale(1)' },
                            '50%': { transform: 'translateY(-6px) scale(1.02)' },
                        },
                        pulseGlow: {
                            '0%, 100%': { opacity: '0.4', transform: 'scale(1)' },
                            '50%': { opacity: '0.8', transform: 'scale(1.04)' },
                        },
                        blobMorph: {
                            '0%': { borderRadius: '48% 52% 62% 38% / 46% 48% 52% 54%' },
                            '33%': { borderRadius: '54% 46% 42% 58% / 58% 42% 58% 42%' },
                            '66%': { borderRadius: '42% 58% 50% 50% / 50% 60% 40% 50%' },
                            '100%': { borderRadius: '50% 50% 60% 40% / 44% 54% 46% 56%' },
                        },
                        shimmer: {
                            '0%': { transform: 'translateX(-100%)' },
                            '100%': { transform: 'translateX(100%)' },
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        h1, h2, h3, .font-display { font-family: 'Outfit', sans-serif; }
        .font-script { font-family: 'Caveat', cursive; }

        /* Custom soft background blobs */
        .hero-blob-mask {
            border-radius: 48% 52% 62% 38% / 46% 48% 52% 54%;
            transition: all 4s ease-in-out;
        }
        .hero-blob-mask:hover {
            border-radius: 54% 46% 48% 52% / 52% 54% 46% 48%;
        }

        .dot-matrix {
            background-image: radial-gradient(#6342e8 1.5px, transparent 1.5px);
            background-size: 14px 14px;
        }

        .hover-lift {
            transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(99, 66, 232, 0.1), 0 8px 10px -6px rgba(99, 66, 232, 0.05);
        }

        .glow-purple {
            box-shadow: 0 0 40px -10px rgba(99, 66, 232, 0.35);
        }
    </style>
    @stack('styles')
</head>
<body class="flex flex-col min-h-full bg-white text-slate-800 antialiased selection:bg-[#6342e8] selection:text-white">

    <!-- Navigation Header -->
    <x-navbar />

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer Component -->
    <footer class="bg-slate-50 border-t border-slate-200/80 pt-16 pb-12 mt-20 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-10 mb-12">
                <!-- Col 1: Brand Info -->
                <div class="md:col-span-2 space-y-4">
                    <div class="flex items-center space-x-3">
                        @if(\App\Models\Setting::get('site_logo') && file_exists(public_path(\App\Models\Setting::get('site_logo'))))
                            <img src="{{ asset(\App\Models\Setting::get('site_logo')) }}" 
                                 alt="{{ \App\Models\Setting::get('brand_name', 'EventHub') }}" 
                                 class="h-10 max-w-[150px] object-contain">
                        @else
                            <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#6342e8] to-[#7952f5] flex items-center justify-center text-white shadow-md shadow-[#6342e8]/25">
                                <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="3" ry="3"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                    <polygon points="12 13 13.09 14.85 15.2 15.1 13.6 16.5 14.05 18.5 12 17.3 9.95 18.5 10.4 16.5 8.8 15.1 10.91 14.85 12 13" fill="white" stroke="none"></polygon>
                                </svg>
                            </div>
                        @endif
                        <div class="flex flex-col">
                            <span class="text-2xl font-black tracking-tight text-slate-900 font-display">
                                {{ \App\Models\Setting::get('brand_name', 'EventHub') }}
                            </span>
                            <span class="text-[10px] text-slate-400 font-bold -mt-1 tracking-wider">
                                {{ \App\Models\Setting::get('brand_slogan', 'Plan • Book • Enjoy') }}
                            </span>
                        </div>
                    </div>
                    <p class="text-sm text-slate-500 leading-relaxed max-w-sm">
                        {{ \App\Models\Setting::get('about_description', 'Your ultimate event platform for discovering and booking live concerts, conferences, festive carnivals, and workshops across India in Indian Rupees (₹).') }}
                    </p>
                    <div class="flex items-center space-x-3 pt-2">
                        <a href="#" class="w-9 h-9 rounded-xl bg-white hover:bg-brand-50 text-slate-500 hover:text-brand-500 flex items-center justify-center transition border border-slate-200/80 shadow-xs">
                            <i class="fa-brands fa-x-twitter text-sm"></i>
                        </a>
                        <a href="#" class="w-9 h-9 rounded-xl bg-white hover:bg-brand-50 text-slate-500 hover:text-brand-500 flex items-center justify-center transition border border-slate-200/80 shadow-xs">
                            <i class="fa-brands fa-instagram text-sm"></i>
                        </a>
                        <a href="#" class="w-9 h-9 rounded-xl bg-white hover:bg-brand-50 text-slate-500 hover:text-brand-500 flex items-center justify-center transition border border-slate-200/80 shadow-xs">
                            <i class="fa-brands fa-linkedin text-sm"></i>
                        </a>
                        <a href="#" class="w-9 h-9 rounded-xl bg-white hover:bg-brand-50 text-slate-500 hover:text-brand-500 flex items-center justify-center transition border border-slate-200/80 shadow-xs">
                            <i class="fa-brands fa-youtube text-sm"></i>
                        </a>
                    </div>
                </div>

                <!-- Col 2: Quick Links -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 mb-4">Explore</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}" class="text-slate-500 hover:text-[#6342e8] transition">Home</a></li>
                        <li><a href="{{ route('events.index') }}" class="text-slate-500 hover:text-[#6342e8] transition">All Events</a></li>
                        <li><a href="{{ route('features') }}" class="text-slate-500 hover:text-[#6342e8] transition">Features</a></li>
                        <li><a href="{{ route('about') }}" class="text-slate-500 hover:text-[#6342e8] transition">About Us</a></li>
                        <li><a href="{{ route('contact') }}" class="text-slate-500 hover:text-[#6342e8] transition">Contact</a></li>
                    </ul>
                </div>

                <!-- Col 3: Categories -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 mb-4">Categories</h4>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('events.index', ['category' => 'concert']) }}" class="text-slate-500 hover:text-[#6342e8] transition">Music & Concerts</a></li>
                        <li><a href="{{ route('events.index', ['category' => 'conference']) }}" class="text-slate-500 hover:text-[#6342e8] transition">Tech Conferences</a></li>
                        <li><a href="{{ route('events.index', ['category' => 'festival']) }}" class="text-slate-500 hover:text-[#6342e8] transition">Festivals & Carnivals</a></li>
                        <li><a href="{{ route('events.index', ['category' => 'workshop']) }}" class="text-slate-500 hover:text-[#6342e8] transition">Workshops & Webinars</a></li>
                    </ul>
                </div>

                <!-- Col 4: Contact & Support -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 mb-4">Contact Info</h4>
                    <ul class="space-y-3 text-xs text-slate-500">
                        <li class="flex items-start space-x-2">
                            <i class="fa-solid fa-location-dot text-[#6342e8] mt-0.5"></i>
                            <span>{{ \App\Models\Setting::get('contact_address', 'Connaught Place, New Delhi, India') }}</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <i class="fa-solid fa-phone text-[#6342e8]"></i>
                            <span>{{ \App\Models\Setting::get('contact_phone', '+91 98765 43210') }}</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <i class="fa-solid fa-envelope text-[#6342e8]"></i>
                            <span>{{ \App\Models\Setting::get('contact_email', 'support@eventhub.com') }}</span>
                        </li>
                        <li class="pt-2">
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center space-x-1.5 text-xs font-bold text-[#6342e8] hover:underline">
                                <i class="fa-solid fa-shield-halved text-xs"></i>
                                <span>Admin Portal</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-slate-200/80 pt-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} {{ \App\Models\Setting::get('brand_name', 'EventHub') }}. All rights reserved. Indian Rupee (₹) enabled.</p>
                <div class="flex items-center space-x-6 mt-4 sm:mt-0">
                    <span class="inline-flex items-center space-x-1.5 text-emerald-600 font-semibold">
                        <i class="fa-solid fa-lock text-[10px]"></i>
                        <span>256-Bit SSL Secured</span>
                    </span>
                    <a href="#" class="hover:text-slate-800 transition">Privacy</a>
                    <a href="#" class="hover:text-slate-800 transition">Terms</a>
                    <a href="#" class="hover:text-slate-800 transition">Support</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- AOS Script initialization -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            AOS.init({
                duration: 650,
                once: true,
                easing: 'ease-out-cubic',
                offset: 50,
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
