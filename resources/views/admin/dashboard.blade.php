@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page_title', 'KPI Overview & Analytics')

@section('content')
<div class="space-y-8">
    
    <!-- KPI Metric Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1: Total Revenue -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Revenue</span>
                <span class="text-3xl font-black text-slate-900">₹{{ number_format($totalRevenue, 2) }}</span>
                <span class="text-[11px] text-emerald-600 font-semibold block mt-1">
                    <i class="fa-solid fa-arrow-trend-up mr-1"></i>From confirmed sales
                </span>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl shrink-0">
                <i class="fa-solid fa-indian-rupee-sign"></i>
            </div>
        </div>

        <!-- Card 2: Total Bookings -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Bookings</span>
                <span class="text-3xl font-black text-slate-900">{{ $totalBookings }}</span>
                <span class="text-[11px] text-indigo-600 font-semibold block mt-1">
                    <i class="fa-solid fa-ticket mr-1"></i>All-time reservations
                </span>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl shrink-0">
                <i class="fa-solid fa-receipt"></i>
            </div>
        </div>

        <!-- Card 3: Active Events -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Active Events</span>
                <span class="text-3xl font-black text-slate-900">{{ $activeEvents }}</span>
                <span class="text-[11px] text-violet-600 font-semibold block mt-1">
                    <i class="fa-solid fa-calendar-check mr-1"></i>Upcoming & open
                </span>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-violet-50 text-violet-600 flex items-center justify-center text-2xl shrink-0">
                <i class="fa-solid fa-calendar-days"></i>
            </div>
        </div>

        <!-- Card 4: Registered Users -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Registered Users</span>
                <span class="text-3xl font-black text-slate-900">{{ $registeredUsers }}</span>
                <span class="text-[11px] text-blue-600 font-semibold block mt-1">
                    <i class="fa-solid fa-users mr-1"></i>Attendee accounts
                </span>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl shrink-0">
                <i class="fa-solid fa-user-group"></i>
            </div>
        </div>
    </div>

    <!-- Analytics Charts Grid: Row 1 (Revenue Trend & Category Distribution) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Chart 1: Revenue & Ticket Sales Trend -->
        <div class="lg:col-span-8 bg-white p-6 rounded-3xl border border-slate-200/90 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-black text-slate-900 tracking-tight">Revenue & Booking Velocity</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Monthly revenue generated in ₹ and volume of ticket reservations</p>
                </div>
                <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 text-[11px] font-bold rounded-lg">
                    Last 6 Months
                </span>
            </div>
            <div class="relative h-72 w-full">
                <canvas id="revenueTrendChart"></canvas>
            </div>
        </div>

        <!-- Chart 2: Category Distribution -->
        <div class="lg:col-span-4 bg-white p-6 rounded-3xl border border-slate-200/90 shadow-xs flex flex-col justify-between">
            <div>
                <h2 class="text-base font-black text-slate-900 tracking-tight">Sales by Category</h2>
                <p class="text-xs text-slate-400 mt-0.5">Attendee preference distribution across genres</p>
            </div>
            <div class="relative h-64 w-full my-auto flex items-center justify-center">
                <canvas id="categoryDistributionChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Analytics Charts Grid: Row 2 (Booking Status & Event Capacity Utilization) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Chart 3: Booking Status Breakdown -->
        <div class="lg:col-span-4 bg-white p-6 rounded-3xl border border-slate-200/90 shadow-xs">
            <h2 class="text-base font-black text-slate-900 tracking-tight">Booking Status Ratio</h2>
            <p class="text-xs text-slate-400 mt-0.5">Confirmed check-ins vs completed attendance</p>
            <div class="relative h-64 w-full mt-4 flex items-center justify-center">
                <canvas id="bookingStatusChart"></canvas>
            </div>
        </div>

        <!-- Chart 4: Capacity vs Sold for Top Upcoming Events -->
        <div class="lg:col-span-8 bg-white p-6 rounded-3xl border border-slate-200/90 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-black text-slate-900 tracking-tight">Top Events Capacity Utilization</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Tickets sold vs remaining capacity for active events</p>
                </div>
                <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 text-[11px] font-bold rounded-lg">
                    Real-time Inventory
                </span>
            </div>
            <div class="relative h-64 w-full">
                <canvas id="capacityUtilizationChart"></canvas>
            </div>
        </div>
    </div>

    <!-- 2-Column Section: Left Recent Bookings, Right Popular Events & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left: Recent Bookings Table -->
        <div class="lg:col-span-8 bg-white rounded-3xl border border-slate-200/90 shadow-xs overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-black text-slate-900 tracking-tight">Recent Reservations</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Latest ticket bookings across all events</p>
                </div>
                <a href="{{ route('admin.bookings.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">
                    View All &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-400 uppercase font-bold text-[10px] tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="py-3.5 px-6">Reference</th>
                            <th class="py-3.5 px-6">Attendee</th>
                            <th class="py-3.5 px-6">Event</th>
                            <th class="py-3.5 px-6">Quantity</th>
                            <th class="py-3.5 px-6">Total</th>
                            <th class="py-3.5 px-6">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentBookings as $b)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="py-4 px-6 font-mono font-bold text-slate-900">
                                    {{ $b->booking_reference }}
                                </td>
                                <td class="py-4 px-6">
                                    <span class="font-bold text-slate-900 block">{{ $b->user->name }}</span>
                                    <span class="text-slate-400 text-[11px]">{{ $b->user->email }}</span>
                                </td>
                                <td class="py-4 px-6 max-w-xs truncate text-slate-700 font-medium">
                                    {{ $b->event->title }}
                                </td>
                                <td class="py-4 px-6 text-slate-700 font-semibold">
                                    {{ $b->ticket_quantity }}
                                </td>
                                <td class="py-4 px-6 font-bold text-slate-900">
                                    ₹{{ number_format($b->total_price, 2) }}
                                </td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $b->status === 'confirmed' ? 'bg-emerald-100 text-emerald-800' : ($b->status === 'attended' ? 'bg-indigo-100 text-indigo-800' : 'bg-rose-100 text-rose-800') }}">
                                        {{ $b->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400">No bookings yet recorded.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right Column: Popular Events & Quick Actions -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Quick Actions Card -->
            <div class="bg-indigo-900 text-white p-6 rounded-3xl shadow-sm space-y-4">
                <h3 class="text-base font-black tracking-tight">Quick Actions</h3>
                <div class="space-y-2">
                    <a href="{{ route('admin.events.create') }}" class="flex items-center space-x-3 p-3 bg-white/10 hover:bg-white/20 rounded-2xl text-xs font-bold transition">
                        <i class="fa-solid fa-plus-circle text-indigo-300"></i>
                        <span>Create New Event</span>
                    </a>
                    <a href="{{ route('admin.bookings.export') }}" class="flex items-center space-x-3 p-3 bg-white/10 hover:bg-white/20 rounded-2xl text-xs font-bold transition">
                        <i class="fa-solid fa-file-csv text-emerald-300"></i>
                        <span>Export All Attendees (CSV)</span>
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="flex items-center space-x-3 p-3 bg-white/10 hover:bg-white/20 rounded-2xl text-xs font-bold transition">
                        <i class="fa-solid fa-layer-group text-violet-300"></i>
                        <span>Manage Event Categories</span>
                    </a>
                </div>
            </div>

            <!-- Top Performing Events -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/90 shadow-xs">
                <h3 class="text-base font-black text-slate-900 tracking-tight mb-4">Top Events by Bookings</h3>
                <div class="space-y-4">
                    @foreach ($popularEvents as $pe)
                        <div class="flex items-center justify-between text-xs">
                            <div class="truncate mr-3">
                                <p class="font-bold text-slate-800 truncate">{{ $pe->title }}</p>
                                <p class="text-slate-400 text-[10px]">{{ $pe->category->name }} &bull; {{ $pe->city }}</p>
                            </div>
                            <span class="px-2.5 py-1 bg-indigo-50 text-indigo-700 font-bold rounded-lg shrink-0">
                                {{ $pe->bookings_count }} {{ Str::plural('sale', $pe->bookings_count) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

    </div>

</div>

<!-- Chart.js Scripts Initialization -->
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Revenue & Bookings Trend Chart (Dual Axis)
        const ctxRevenue = document.getElementById('revenueTrendChart').getContext('2d');
        new Chart(ctxRevenue, {
            type: 'line',
            data: {
                labels: {!! json_encode($trendMonths) !!},
                datasets: [
                    {
                        label: 'Revenue (₹)',
                        data: {!! json_encode($revenueTrend) !!},
                        borderColor: '#4f46e5',
                        backgroundColor: 'rgba(79, 70, 229, 0.12)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.35,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Tickets Booked',
                        data: {!! json_encode($bookingsTrend) !!},
                        borderColor: '#06b6d4',
                        backgroundColor: '#06b6d4',
                        type: 'bar',
                        borderRadius: 8,
                        barThickness: 24,
                        yAxisID: 'y1',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        ticks: {
                            callback: function(value) {
                                return '₹' + value.toLocaleString('en-IN');
                            }
                        },
                        grid: { color: 'rgba(226, 232, 240, 0.6)' }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: { stepSize: 1 }
                    },
                    x: {
                        grid: { display: false }
                    }
                },
                plugins: {
                    legend: { position: 'top', labels: { boxWidth: 12, font: { weight: 600 } } }
                }
            }
        });

        // 2. Category Distribution Doughnut Chart
        const ctxCategory = document.getElementById('categoryDistributionChart').getContext('2d');
        new Chart(ctxCategory, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($categoryChartLabels) !!},
                datasets: [{
                    data: {!! json_encode($categoryChartValues) !!},
                    backgroundColor: [
                        '#4f46e5', '#06b6d4', '#10b981', '#f59e0b', '#ec4899', '#8b5cf6'
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11, weight: 600 } } }
                },
                cutout: '68%'
            }
        });

        // 3. Booking Status Doughnut Chart
        const ctxStatus = document.getElementById('bookingStatusChart').getContext('2d');
        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($statusLabels) !!},
                datasets: [{
                    data: {!! json_encode($statusValues) !!},
                    backgroundColor: ['#10b981', '#6366f1', '#f43f5e'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11, weight: 600 } } }
                },
                cutout: '65%'
            }
        });

        // 4. Capacity Utilization Stacked Bar Chart
        const ctxCapacity = document.getElementById('capacityUtilizationChart').getContext('2d');
        new Chart(ctxCapacity, {
            type: 'bar',
            data: {
                labels: {!! json_encode($capacityLabels) !!},
                datasets: [
                    {
                        label: 'Tickets Sold',
                        data: {!! json_encode($capacitySold) !!},
                        backgroundColor: '#4f46e5',
                        borderRadius: 6,
                    },
                    {
                        label: 'Available Seats',
                        data: {!! json_encode($capacityAvailable) !!},
                        backgroundColor: '#e2e8f0',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        stacked: true,
                        grid: { color: 'rgba(226, 232, 240, 0.6)' }
                    },
                    y: {
                        stacked: true,
                        grid: { display: false }
                    }
                },
                plugins: {
                    legend: { position: 'top', labels: { boxWidth: 12, font: { weight: 600 } } }
                }
            }
        });
    });
</script>
@endpush
@endsection
