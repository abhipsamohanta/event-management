@extends('layouts.admin')

@section('title', 'Dynamic Site Content & Settings — Admin')
@section('page-title', 'Site Content & Settings')

@section('content')
<div class="space-y-6 max-w-5xl">

    <!-- Header Description Card -->
    <div class="bg-gradient-to-r from-indigo-500 via-purple-600 to-violet-600 rounded-3xl p-6 text-white shadow-lg shadow-indigo-500/15">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="inline-block px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-white/20 mb-2">
                    Dynamic Content Engine
                </span>
                <h2 class="text-2xl font-black font-display">Manage Landing Page & Branding Content</h2>
                <p class="text-xs text-indigo-100 mt-1 max-w-xl">
                    Every text string, badge, heading, feature box, and contact detail on the landing page is 100% dynamic and manageable directly from here.
                </p>
            </div>
            <a href="{{ route('home') }}" target="_blank" class="inline-flex items-center space-x-2 px-4 py-2.5 bg-white text-indigo-700 hover:bg-indigo-50 rounded-2xl text-xs font-bold shadow-md transition self-start sm:self-auto shrink-0">
                <span>View Live Site</span>
                <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i>
            </a>
        </div>
    </div>

    <!-- Main Settings Form -->
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        <!-- 1. Brand Identity, Logo & Favicon -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs" x-data="{ 
            logoPreview: '{{ !empty($settings['site_logo']) ? asset($settings['site_logo']) : '' }}',
            faviconPreview: '{{ !empty($settings['site_favicon']) ? asset($settings['site_favicon']) : '' }}',
            handleLogoSelect(e) {
                const file = e.target.files[0];
                if (file) {
                    this.logoPreview = URL.createObjectURL(file);
                }
            },
            handleFaviconSelect(e) {
                const file = e.target.files[0];
                if (file) {
                    this.faviconPreview = URL.createObjectURL(file);
                }
            }
        }">
            <div class="flex items-center space-x-3 pb-4 mb-6 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-[#6342e8] flex items-center justify-center text-lg">
                    <i class="fa-solid fa-palette"></i>
                </div>
                <div>
                    <h3 class="text-lg font-black text-slate-900 font-display">Brand Identity, Logo & Favicon</h3>
                    <p class="text-xs text-slate-400">Upload your custom logo, browser favicon, and manage site naming</p>
                </div>
            </div>

            <!-- Brand Name & Slogan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Brand Name</label>
                    <input type="text" name="brand_name" value="{{ $settings['brand_name'] ?? 'EventHub' }}" 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-900 focus:bg-white focus:border-[#6342e8] focus:ring-2 focus:ring-[#6342e8]/20 transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Brand Slogan (Subtitle)</label>
                    <input type="text" name="brand_slogan" value="{{ $settings['brand_slogan'] ?? 'Plan • Book • Enjoy' }}" 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-900 focus:bg-white focus:border-[#6342e8] focus:ring-2 focus:ring-[#6342e8]/20 transition">
                </div>
            </div>

            <!-- Logo & Favicon Upload Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-6 border-t border-slate-100">
                
                <!-- Card A: Logo Upload -->
                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/80 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center space-x-1.5">
                                <i class="fa-regular fa-image text-[#6342e8]"></i>
                                <span>Website Logo</span>
                            </span>
                            <span class="text-[10px] font-bold text-slate-400 bg-white px-2 py-0.5 rounded-full border border-slate-200">
                                PNG, SVG, JPG, WebP
                            </span>
                        </div>

                        <!-- Live Logo Preview Box -->
                        <div class="h-28 rounded-2xl bg-white border border-dashed border-slate-200 flex items-center justify-center p-3 mb-4 relative overflow-hidden group">
                            <template x-if="logoPreview">
                                <img :src="logoPreview" alt="Logo Preview" class="max-h-20 max-w-full object-contain">
                            </template>
                            <template x-if="!logoPreview">
                                <div class="flex items-center space-x-3 text-slate-400 text-center">
                                    <div class="w-10 h-10 rounded-2xl bg-[#6342e8] flex items-center justify-center text-white shadow-md">
                                        <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="4" width="18" height="18" rx="3" ry="3"></rect>
                                            <line x1="16" y1="2" x2="16" y2="6"></line>
                                            <line x1="8" y1="2" x2="8" y2="6"></line>
                                            <line x1="3" y1="10" x2="21" y2="10"></line>
                                            <polygon points="12 13 13.09 14.85 15.2 15.1 13.6 16.5 14.05 18.5 12 17.3 9.95 18.5 10.4 16.5 8.8 15.1 10.91 14.85 12 13" fill="white" stroke="none"></polygon>
                                        </svg>
                                    </div>
                                    <div class="text-left">
                                        <p class="text-xs font-bold text-slate-700">Default Vector Badge</p>
                                        <p class="text-[10px] text-slate-400">Upload an image below to replace</p>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <p class="text-[11px] text-slate-500 mb-3">
                            Displayed in the top navigation bar, footer, and emails. Recommended: transparent background, ~240x60px.
                        </p>
                    </div>

                    <div class="space-y-3">
                        <label class="block">
                            <span class="sr-only">Choose Logo File</span>
                            <input type="file" name="site_logo" accept="image/png, image/jpeg, image/jpg, image/svg+xml, image/webp" 
                                   @change="handleLogoSelect"
                                   class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-[#6342e8] file:text-white hover:file:bg-[#5534dc] cursor-pointer">
                        </label>

                        @if(!empty($settings['site_logo']))
                            <div class="flex items-center space-x-2 pt-2 border-t border-slate-200">
                                <label class="inline-flex items-center space-x-2 text-xs text-rose-600 font-bold cursor-pointer">
                                    <input type="checkbox" name="remove_site_logo" value="1" class="rounded text-rose-600 focus:ring-rose-500 border-slate-300">
                                    <span>Remove custom logo (Reset to default calendar badge)</span>
                                </label>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Card B: Favicon Upload -->
                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/80 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider flex items-center space-x-1.5">
                                <i class="fa-solid fa-globe text-emerald-600"></i>
                                <span>Browser Tab Favicon</span>
                            </span>
                            <span class="text-[10px] font-bold text-slate-400 bg-white px-2 py-0.5 rounded-full border border-slate-200">
                                ICO, PNG, SVG
                            </span>
                        </div>

                        <!-- Browser Tab Simulation Preview Box -->
                        <div class="h-28 rounded-2xl bg-white border border-dashed border-slate-200 flex items-center justify-center p-3 mb-4 relative overflow-hidden">
                            <div class="w-full max-w-xs bg-slate-100 rounded-xl px-3 py-2 border border-slate-200 flex items-center space-x-2 shadow-xs">
                                <template x-if="faviconPreview">
                                    <img :src="faviconPreview" alt="Favicon" class="w-5 h-5 rounded object-contain shrink-0">
                                </template>
                                <template x-if="!faviconPreview">
                                    <div class="w-5 h-5 rounded bg-[#6342e8] text-white flex items-center justify-center text-[10px] shrink-0 font-bold">
                                        ★
                                    </div>
                                </template>
                                <span class="text-xs font-bold text-slate-700 truncate">
                                    {{ $settings['brand_name'] ?? 'EventHub' }} — {{ $settings['brand_slogan'] ?? 'Plan • Book • Enjoy' }}
                                </span>
                                <i class="fa-solid fa-xmark text-[9px] text-slate-400 ml-auto"></i>
                            </div>
                        </div>

                        <p class="text-[11px] text-slate-500 mb-3">
                            Displayed in the browser tab, bookmarks bar, and mobile home screen. Recommended: 32x32px or 64x64px square.
                        </p>
                    </div>

                    <div class="space-y-3">
                        <label class="block">
                            <span class="sr-only">Choose Favicon File</span>
                            <input type="file" name="site_favicon" accept=".ico, image/x-icon, image/png, image/svg+xml, image/jpeg" 
                                   @change="handleFaviconSelect"
                                   class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-emerald-600 file:text-white hover:file:bg-emerald-700 cursor-pointer">
                        </label>

                        @if(!empty($settings['site_favicon']))
                            <div class="flex items-center space-x-2 pt-2 border-t border-slate-200">
                                <label class="inline-flex items-center space-x-2 text-xs text-rose-600 font-bold cursor-pointer">
                                    <input type="checkbox" name="remove_site_favicon" value="1" class="rounded text-rose-600 focus:ring-rose-500 border-slate-300">
                                    <span>Remove custom favicon (Reset to default)</span>
                                </label>
                            </div>
                        @endif
                    </div>
                </div>

            </div>
        </div>

        <!-- 2. Hero Section Settings -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
            <div class="flex items-center space-x-3 pb-4 mb-6 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-bullhorn"></i>
                </div>
                <div>
                    <h3 class="text-lg font-black text-slate-900 font-display">Hero Banner Section</h3>
                    <p class="text-xs text-slate-400">Manage the headline, highlights, floating badges, and hero image</p>
                </div>
            </div>

            <div class="space-y-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Top Pill Badge Text</label>
                    <input type="text" name="hero_badge" value="{{ $settings['hero_badge'] ?? 'Your Ultimate Event Platform' }}" 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-semibold text-slate-900 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Title Prefix (Black Text)</label>
                        <input type="text" name="hero_title_prefix" value="{{ $settings['hero_title_prefix'] ?? 'Discover & Join' }}" 
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-900 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Title Highlight (Purple Text with Underline)</label>
                        <input type="text" name="hero_title_highlight" value="{{ $settings['hero_title_highlight'] ?? 'Amazing Events' }}" 
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-bold text-purple-600 focus:bg-white focus:border-purple-500 focus:ring-2 focus:ring-purple-200 transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Hero Subtitle</label>
                    <textarea name="hero_subtitle" rows="3" 
                              class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-medium text-slate-900 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition">{{ $settings['hero_subtitle'] ?? 'From conferences to concerts, workshops to webinars – find and book the best events near you.' }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Handwritten Script Tag (Cursive Tagline)</label>
                        <input type="text" name="hero_script_tag" value="{{ $settings['hero_script_tag'] ?? 'Make Memories Together' }}" 
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-900 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Hero Concert Image URL (Pebble Mask)</label>
                        <input type="text" name="hero_image_url" value="{{ $settings['hero_image_url'] ?? 'https://images.unsplash.com/photo-1470225620780-dba8ba36b745?w=1000&auto=format&fit=crop&q=80' }}" 
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-medium text-slate-900 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition">
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Four Feature Highlights Row -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
            <div class="flex items-center space-x-3 pb-4 mb-6 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-list-check"></i>
                </div>
                <div>
                    <h3 class="text-lg font-black text-slate-900 font-display">4 Feature Highlight Items</h3>
                    <p class="text-xs text-slate-400">The 4 circular icon cards displayed right below the hero search bar</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Feature 1 -->
                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/80 space-y-3">
                    <span class="text-xs font-black uppercase text-indigo-600">Feature 1</span>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Title</label>
                        <input type="text" name="feature_1_title" value="{{ $settings['feature_1_title'] ?? 'Easy Booking' }}" 
                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-sm font-bold text-slate-900 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Description</label>
                        <input type="text" name="feature_1_desc" value="{{ $settings['feature_1_desc'] ?? 'Book events in just a few clicks' }}" 
                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-medium text-slate-700 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">FontAwesome Icon Class</label>
                        <input type="text" name="feature_1_icon" value="{{ $settings['feature_1_icon'] ?? 'fa-regular fa-calendar-check' }}" 
                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-mono text-slate-700 focus:border-indigo-500">
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/80 space-y-3">
                    <span class="text-xs font-black uppercase text-indigo-600">Feature 2</span>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Title</label>
                        <input type="text" name="feature_2_title" value="{{ $settings['feature_2_title'] ?? 'Secure Payments' }}" 
                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-sm font-bold text-slate-900 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Description</label>
                        <input type="text" name="feature_2_desc" value="{{ $settings['feature_2_desc'] ?? 'Your transactions are safe' }}" 
                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-medium text-slate-700 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">FontAwesome Icon Class</label>
                        <input type="text" name="feature_2_icon" value="{{ $settings['feature_2_icon'] ?? 'fa-solid fa-shield-halved' }}" 
                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-mono text-slate-700 focus:border-indigo-500">
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/80 space-y-3">
                    <span class="text-xs font-black uppercase text-indigo-600">Feature 3</span>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Title</label>
                        <input type="text" name="feature_3_title" value="{{ $settings['feature_3_title'] ?? 'Exclusive Events' }}" 
                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-sm font-bold text-slate-900 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Description</label>
                        <input type="text" name="feature_3_desc" value="{{ $settings['feature_3_desc'] ?? 'Get access to special events' }}" 
                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-medium text-slate-700 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">FontAwesome Icon Class</label>
                        <input type="text" name="feature_3_icon" value="{{ $settings['feature_3_icon'] ?? 'fa-solid fa-users' }}" 
                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-mono text-slate-700 focus:border-indigo-500">
                    </div>
                </div>

                <!-- Feature 4 -->
                <div class="p-5 rounded-2xl bg-slate-50/70 border border-slate-200/80 space-y-3">
                    <span class="text-xs font-black uppercase text-indigo-600">Feature 4</span>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Title</label>
                        <input type="text" name="feature_4_title" value="{{ $settings['feature_4_title'] ?? '24/7 Support' }}" 
                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-sm font-bold text-slate-900 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Description</label>
                        <input type="text" name="feature_4_desc" value="{{ $settings['feature_4_desc'] ?? 'We\'re here to help anytime' }}" 
                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-medium text-slate-700 focus:border-indigo-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">FontAwesome Icon Class</label>
                        <input type="text" name="feature_4_icon" value="{{ $settings['feature_4_icon'] ?? 'fa-solid fa-headset' }}" 
                               class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-mono text-slate-700 focus:border-indigo-500">
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Upcoming Events Section Header -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
            <div class="flex items-center space-x-3 pb-4 mb-6 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-calendar-star"></i>
                </div>
                <div>
                    <h3 class="text-lg font-black text-slate-900 font-display">Upcoming Events Section Header</h3>
                    <p class="text-xs text-slate-400">Controls the section title with the purple bar indicator</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Section Title</label>
                    <input type="text" name="upcoming_section_title" value="{{ $settings['upcoming_section_title'] ?? 'Upcoming Events' }}" 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-900 focus:bg-white focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Section Subtitle</label>
                    <input type="text" name="upcoming_section_subtitle" value="{{ $settings['upcoming_section_subtitle'] ?? 'Don\'t miss out on these amazing events!' }}" 
                           class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-medium text-slate-900 focus:bg-white focus:border-indigo-500">
                </div>
            </div>
        </div>

        <!-- 5. About & Contact Details -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
            <div class="flex items-center space-x-3 pb-4 mb-6 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-address-book"></i>
                </div>
                <div>
                    <h3 class="text-lg font-black text-slate-900 font-display">About & Contact Info</h3>
                    <p class="text-xs text-slate-400">Public contact and informative copy for footer and info panels</p>
                </div>
            </div>

            <div class="space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Support Email</label>
                        <input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? 'support@eventhub.com' }}" 
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-medium text-slate-900 focus:bg-white focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Support Phone</label>
                        <input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '+91 98765 43210' }}" 
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-medium text-slate-900 focus:bg-white focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Office Address</label>
                        <input type="text" name="contact_address" value="{{ $settings['contact_address'] ?? 'Connaught Place, New Delhi, India' }}" 
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-medium text-slate-900 focus:bg-white focus:border-indigo-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">About Description</label>
                    <textarea name="about_description" rows="3" 
                              class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-medium text-slate-900 focus:bg-white focus:border-indigo-500">{{ $settings['about_description'] ?? 'EventHub is your ultimate gateway to concerts, technology summits, festive carnivals, and hands-on workshops across India.' }}</textarea>
                </div>
            </div>
        </div>

        <!-- 6. Razorpay Payment Gateway (India UPI/Cards) -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
            <div class="flex items-center space-x-3 pb-4 mb-6 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-credit-card"></i>
                </div>
                <div>
                    <h3 class="text-lg font-black text-slate-900 font-display">Razorpay Payment Gateway (UPI / INR ₹)</h3>
                    <p class="text-xs text-slate-400">Dynamic credentials for processing Indian Rupee checkouts, UPI, & NetBanking</p>
                </div>
            </div>

            <div class="space-y-6">
                <div class="flex items-center space-x-3 p-4 rounded-2xl bg-slate-50 border border-slate-200/70">
                    <input type="checkbox" name="razorpay_enabled" value="1" id="razorpay_enabled"
                           {{ ($settings['razorpay_enabled'] ?? '0') === '1' ? 'checked' : '' }}
                           class="w-4 h-4 text-[#6342e8] rounded border-slate-300 focus:ring-[#6342e8] cursor-pointer">
                    <label for="razorpay_enabled" class="text-xs font-bold text-slate-900 cursor-pointer">
                        Enable Razorpay Payment Gateway for Paid Bookings
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Razorpay Key ID</label>
                        <input type="text" name="razorpay_key_id" value="{{ $settings['razorpay_key_id'] ?? '' }}" placeholder="rzp_test_..." 
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono font-bold text-slate-900 focus:bg-white focus:border-[#6342e8]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Razorpay Key Secret</label>
                        <input type="password" name="razorpay_key_secret" value="{{ $settings['razorpay_key_secret'] ?? '' }}" placeholder="••••••••••••" 
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono font-bold text-slate-900 focus:bg-white focus:border-[#6342e8]">
                    </div>
                </div>
            </div>
        </div>

        <!-- 7. Brevo Email API Integration -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
            <div class="flex items-center space-x-3 pb-4 mb-6 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-[#6342e8] flex items-center justify-center text-lg">
                    <i class="fa-solid fa-paper-plane"></i>
                </div>
                <div>
                    <h3 class="text-lg font-black text-slate-900 font-display">Brevo Email API (Transactional E-Tickets)</h3>
                    <p class="text-xs text-slate-400">Dynamic Brevo credentials for sending booking confirmations with QR code</p>
                </div>
            </div>

            <div class="space-y-6">
                <div class="flex items-center space-x-3 p-4 rounded-2xl bg-slate-50 border border-slate-200/70">
                    <input type="checkbox" name="brevo_enabled" value="1" id="brevo_enabled"
                           {{ ($settings['brevo_enabled'] ?? '0') === '1' ? 'checked' : '' }}
                           class="w-4 h-4 text-[#6342e8] rounded border-slate-300 focus:ring-[#6342e8] cursor-pointer">
                    <label for="brevo_enabled" class="text-xs font-bold text-slate-900 cursor-pointer">
                        Enable Brevo API Transactional Emails for Confirmed Bookings
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    <div class="sm:col-span-1">
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Brevo API Key</label>
                        <input type="password" name="brevo_api_key" value="{{ $settings['brevo_api_key'] ?? '' }}" placeholder="xkeysib-..." 
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-mono font-bold text-slate-900 focus:bg-white focus:border-[#6342e8]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Sender Email Address</label>
                        <input type="email" name="brevo_sender_email" value="{{ $settings['brevo_sender_email'] ?? 'tickets@eventhub.com' }}" placeholder="tickets@yourdomain.com" 
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#6342e8]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Sender Display Name</label>
                        <input type="text" name="brevo_sender_name" value="{{ $settings['brevo_sender_name'] ?? 'EventHub India' }}" placeholder="EventHub Passes" 
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#6342e8]">
                    </div>
                </div>
            </div>
        </div>

        <!-- 8. Multi-Vendor Marketplace Settings -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
            <div class="flex items-center space-x-3 pb-4 mb-6 border-b border-slate-100">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-store"></i>
                </div>
                <div>
                    <h3 class="text-lg font-black text-slate-900 font-display">Multi-Vendor Organizer Marketplace</h3>
                    <p class="text-xs text-slate-400">Platform fee commission deducted from third-party organizer ticket sales</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Platform Fee Commission (%)</label>
                    <div class="relative">
                        <input type="number" step="0.1" name="platform_fee_percent" value="{{ $settings['platform_fee_percent'] ?? '5.0' }}" 
                               class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-900 focus:bg-white focus:border-indigo-500">
                        <span class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 font-bold text-xs">%</span>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">e.g. 5% means organizer receives 95% net revenue upon ticket sale.</p>
                </div>
            </div>
        </div>

        <!-- Sticky Save Action Footer -->
        <div class="sticky bottom-6 z-20 bg-white/95 backdrop-blur-md p-4 rounded-3xl border border-slate-200/90 shadow-xl flex items-center justify-between">
            <div class="text-xs text-slate-500 font-medium hidden sm:block">
                <i class="fa-solid fa-cloud-arrow-up mr-1.5 text-indigo-600"></i>
                All settings are stored in MySQL and take effect immediately.
            </div>

            <div class="flex items-center space-x-3 w-full sm:w-auto justify-end">
                <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-2xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition">
                    Cancel
                </a>
                <button type="submit" class="px-7 py-3 rounded-2xl text-xs font-bold text-white bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 shadow-md shadow-indigo-500/25 hover:shadow-lg transition flex items-center space-x-2">
                    <i class="fa-solid fa-floppy-disk text-xs"></i>
                    <span>Save All Changes</span>
                </button>
            </div>
        </div>
    </form>

    <!-- Test Brevo API Connection Tool -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
        <div class="flex items-center space-x-3 pb-3 mb-3 border-b border-slate-100">
            <div class="w-8 h-8 rounded-xl bg-purple-50 text-[#6342e8] flex items-center justify-center text-sm">
                <i class="fa-solid fa-vial-circle-check"></i>
            </div>
            <div>
                <h4 class="text-sm font-bold text-slate-900">Verify Brevo API Connection</h4>
                <p class="text-xs text-slate-400">Send an instant test email using the credentials saved above</p>
            </div>
        </div>

        <form action="{{ route('admin.settings.test-brevo') }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            @csrf
            <input type="email" name="test_email" required placeholder="Enter your email to receive test message..." 
                   class="px-4 py-2.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-900 focus:bg-white focus:border-[#6342e8] w-full sm:w-80">
            <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-[#6342e8] text-white text-xs font-bold rounded-2xl shadow-xs transition">
                <i class="fa-solid fa-paper-plane mr-1.5 text-[10px]"></i>
                <span>Send Test Email</span>
            </button>
        </form>
    </div>

</div>
@endsection
