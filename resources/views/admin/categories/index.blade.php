@extends('layouts.admin')

@section('title', 'Category Management — Admin Portal')
@section('page_title', 'Category Management')

@section('content')
<div class="space-y-8">
    
    <div>
        <h2 class="text-2xl font-black text-slate-900 tracking-tight font-display">Categories & Genres</h2>
        <p class="text-xs text-slate-500 mt-0.5">Organize event topics, tags, and category icon badges in light theme</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left: Category List in Light Theme -->
        <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-base font-black text-slate-900 tracking-tight font-display">Active Genres ({{ $categories->count() }})</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50/80 text-slate-400 uppercase font-black text-[10px] tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="py-4 px-6">Name</th>
                            <th class="py-4 px-6">Slug</th>
                            <th class="py-4 px-6">Icon Identifier</th>
                            <th class="py-4 px-6">Assigned Events</th>
                            <th class="py-4 px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($categories as $cat)
                            <tr class="hover:bg-slate-50/80 transition duration-150" x-data="{ editing: false, name: '{{ addslashes($cat->name) }}', icon: '{{ addslashes($cat->icon) }}' }">
                                <td class="py-4 px-6 font-bold text-slate-900">
                                    <template x-if="!editing">
                                        <span x-text="name" class="font-display text-sm"></span>
                                    </template>
                                    <template x-if="editing">
                                        <input type="text" x-model="name" class="px-3 py-1.5 bg-slate-50 border border-slate-300 rounded-xl text-xs w-full">
                                    </template>
                                </td>
                                <td class="py-4 px-6 font-mono text-slate-500">
                                    {{ $cat->slug }}
                                </td>
                                <td class="py-4 px-6">
                                    <template x-if="!editing">
                                        <span class="inline-flex items-center space-x-1.5 px-3 py-1 bg-slate-100 text-slate-700 rounded-xl text-[11px] font-bold">
                                            <i class="fa-solid fa-tag text-[10px] text-indigo-500"></i>
                                            <span x-text="icon"></span>
                                        </span>
                                    </template>
                                    <template x-if="editing">
                                        <input type="text" x-model="icon" class="px-3 py-1.5 bg-slate-50 border border-slate-300 rounded-xl text-xs w-28">
                                    </template>
                                </td>
                                <td class="py-4 px-6 font-black text-indigo-600 font-display">
                                    {{ $cat->events_count }} {{ Str::plural('event', $cat->events_count) }}
                                </td>
                                <td class="py-4 px-6 text-right whitespace-nowrap">
                                    <template x-if="!editing">
                                        <div class="flex items-center justify-end space-x-2">
                                            <button @click="editing = true" class="p-2 text-slate-400 hover:text-indigo-600 hover:bg-slate-100 rounded-xl transition" title="Edit">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" 
                                                  onsubmit="return confirm('Delete category \'{{ addslashes($cat->name) }}\'?');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-xl transition" title="Delete">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </template>
                                    <template x-if="editing">
                                        <div class="flex items-center justify-end space-x-2">
                                            <form action="{{ route('admin.categories.update', $cat->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="name" :value="name">
                                                <input type="hidden" name="icon" :value="icon">
                                                <button type="submit" class="px-3 py-1.5 bg-emerald-600 text-white rounded-xl text-xs font-bold shadow-xs">Save</button>
                                            </form>
                                            <button @click="editing = false" class="px-3 py-1.5 bg-slate-200 text-slate-700 rounded-xl text-xs font-bold">Cancel</button>
                                        </div>
                                    </template>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400 font-medium">No categories found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right: Add Category Form in Light Theme -->
        <div class="lg:col-span-4 bg-white p-6 rounded-3xl border border-slate-200/90 shadow-xs">
            <h3 class="text-base font-black text-slate-900 tracking-tight mb-4 font-display">Add New Genre</h3>
            
            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Category Name *</label>
                    <input type="text" name="name" id="name" required placeholder="e.g. Comedy & Theatre" 
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="icon" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Icon Identifier (Optional)</label>
                    <input type="text" name="icon" id="icon" placeholder="e.g. masks-theater, music, microchip" 
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-medium focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <p class="text-[11px] text-slate-400 mt-1">FontAwesome icon key or descriptor.</p>
                </div>

                <button type="submit" 
                        class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl text-xs font-bold shadow-md shadow-indigo-500/20 transition flex items-center justify-center space-x-2 hover:scale-[1.02]">
                    <i class="fa-solid fa-plus text-xs"></i>
                    <span>Create Genre</span>
                </button>
            </form>
        </div>

    </div>

</div>
@endsection
