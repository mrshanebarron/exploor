@extends('layouts.app')

@section('heading', 'Dashboard')
@section('subheading', 'Peru Tailor-Made Tours Overview')

@section('content')
<div class="space-y-8">

    {{-- Stats Grid --}}
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">

        {{-- Total Quotes --}}
        <div class="bg-surface-50 border border-surface-200 rounded-xl p-5 relative overflow-hidden group hover:border-accent/30 transition-all duration-300">
            <div class="absolute top-0 right-0 w-20 h-20 bg-accent/5 rounded-bl-[40px] -mr-2 -mt-2 transition-all group-hover:bg-accent/10"></div>
            <div class="relative">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-9 h-9 rounded-lg bg-accent/10 border border-accent/20 flex items-center justify-center">
                        <svg class="w-4 h-4 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-display font-bold text-white">{{ $stats['total_quotes'] }}</p>
                <p class="text-xs text-gray-500 mt-1 font-medium uppercase tracking-wider">Total Quotes</p>
                <div class="flex gap-2 mt-2 text-[10px]">
                    <span class="text-gray-500">{{ $stats['draft_quotes'] }} draft</span>
                    <span class="text-gray-600">/</span>
                    <span class="text-blue-400/70">{{ $stats['sent_quotes'] }} sent</span>
                    <span class="text-gray-600">/</span>
                    <span class="text-green-400/70">{{ $stats['accepted_quotes'] }} won</span>
                </div>
            </div>
        </div>

        {{-- Pipeline Value --}}
        <div class="bg-surface-50 border border-surface-200 rounded-xl p-5 relative overflow-hidden group hover:border-blue-500/30 transition-all duration-300">
            <div class="absolute top-0 right-0 w-20 h-20 bg-blue-500/5 rounded-bl-[40px] -mr-2 -mt-2 transition-all group-hover:bg-blue-500/10"></div>
            <div class="relative">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-9 h-9 rounded-lg bg-blue-500/10 border border-blue-500/20 flex items-center justify-center">
                        <svg class="w-4 h-4 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5m.75-9l3-3 2.148 2.148A12.061 12.061 0 0116.5 7.605" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-display font-bold text-white">${{ number_format($stats['pipeline_value'], 0) }}</p>
                <p class="text-xs text-gray-500 mt-1 font-medium uppercase tracking-wider">Pipeline Value</p>
            </div>
        </div>

        {{-- Revenue --}}
        <div class="bg-surface-50 border border-accent/20 rounded-xl p-5 relative overflow-hidden group hover:border-accent/40 transition-all duration-300 shadow-lg shadow-accent/5">
            <div class="absolute top-0 right-0 w-20 h-20 bg-accent/5 rounded-bl-[40px] -mr-2 -mt-2 transition-all group-hover:bg-accent/10"></div>
            <div class="absolute bottom-0 left-0 w-full h-0.5 bg-gradient-to-r from-accent/50 via-accent to-accent/50"></div>
            <div class="relative">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-9 h-9 rounded-lg bg-accent/15 border border-accent/25 flex items-center justify-center">
                        <svg class="w-4 h-4 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-display font-bold text-accent">${{ number_format($stats['total_revenue'], 0) }}</p>
                <p class="text-xs text-gray-500 mt-1 font-medium uppercase tracking-wider">Revenue</p>
                @if($stats['total_revenue'] > 0 && $stats['total_cost'] > 0)
                    <p class="text-[10px] text-accent-muted mt-1">
                        {{ number_format((($stats['total_revenue'] - $stats['total_cost']) / $stats['total_revenue']) * 100, 0) }}% margin
                    </p>
                @endif
            </div>
        </div>

        {{-- Active Reservations --}}
        <div class="bg-surface-50 border border-surface-200 rounded-xl p-5 relative overflow-hidden group hover:border-green-500/30 transition-all duration-300">
            <div class="absolute top-0 right-0 w-20 h-20 bg-green-500/5 rounded-bl-[40px] -mr-2 -mt-2 transition-all group-hover:bg-green-500/10"></div>
            <div class="relative">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-9 h-9 rounded-lg bg-green-500/10 border border-green-500/20 flex items-center justify-center">
                        <svg class="w-4 h-4 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-display font-bold text-white">{{ $stats['active_reservations'] }}</p>
                <p class="text-xs text-gray-500 mt-1 font-medium uppercase tracking-wider">Active Reservations</p>
            </div>
        </div>

        {{-- Providers --}}
        <div class="bg-surface-50 border border-surface-200 rounded-xl p-5 relative overflow-hidden group hover:border-purple-500/30 transition-all duration-300">
            <div class="absolute top-0 right-0 w-20 h-20 bg-purple-500/5 rounded-bl-[40px] -mr-2 -mt-2 transition-all group-hover:bg-purple-500/10"></div>
            <div class="relative">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-9 h-9 rounded-lg bg-purple-500/10 border border-purple-500/20 flex items-center justify-center">
                        <svg class="w-4 h-4 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3H21m-3.75 3H21" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-display font-bold text-white">{{ $stats['providers'] }}</p>
                <p class="text-xs text-gray-500 mt-1 font-medium uppercase tracking-wider">Providers</p>
            </div>
        </div>

        {{-- Services --}}
        <div class="bg-surface-50 border border-surface-200 rounded-xl p-5 relative overflow-hidden group hover:border-teal-500/30 transition-all duration-300">
            <div class="absolute top-0 right-0 w-20 h-20 bg-teal-500/5 rounded-bl-[40px] -mr-2 -mt-2 transition-all group-hover:bg-teal-500/10"></div>
            <div class="relative">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-9 h-9 rounded-lg bg-teal-500/10 border border-teal-500/20 flex items-center justify-center">
                        <svg class="w-4 h-4 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-display font-bold text-white">{{ $stats['services'] }}</p>
                <p class="text-xs text-gray-500 mt-1 font-medium uppercase tracking-wider">Services</p>
            </div>
        </div>

    </div>

    {{-- Two Column: Recent Quotes + Upcoming Reservations --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Recent Quotes (2/3 width) --}}
        <div class="lg:col-span-2 bg-surface-50 border border-surface-200 rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-surface-200 flex items-center justify-between">
                <div>
                    <h3 class="font-display text-base font-semibold text-white">Recent Quotes</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Latest proposals and trip designs</p>
                </div>
                <a href="{{ route('quotes.index') }}" class="text-xs text-accent hover:text-accent-light transition font-medium">View All &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-surface-200">
                            <th class="text-left text-[10px] font-semibold text-gray-500 uppercase tracking-wider px-6 py-3">Reference</th>
                            <th class="text-left text-[10px] font-semibold text-gray-500 uppercase tracking-wider px-4 py-3">Client</th>
                            <th class="text-left text-[10px] font-semibold text-gray-500 uppercase tracking-wider px-4 py-3 hidden md:table-cell">Dates</th>
                            <th class="text-left text-[10px] font-semibold text-gray-500 uppercase tracking-wider px-4 py-3">Status</th>
                            <th class="text-right text-[10px] font-semibold text-gray-500 uppercase tracking-wider px-4 py-3">Total</th>
                            <th class="text-left text-[10px] font-semibold text-gray-500 uppercase tracking-wider px-6 py-3 hidden lg:table-cell">Agent</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-200/50">
                        @forelse ($recentQuotes as $quote)
                            <tr class="hover:bg-surface-100/50 transition-colors duration-150">
                                <td class="px-6 py-3">
                                    <a href="{{ route('quotes.show', $quote) }}" class="text-sm font-mono text-accent hover:text-accent-light transition">
                                        {{ $quote->reference }}
                                    </a>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="text-sm text-gray-300">{{ $quote->client_name }}</span>
                                </td>
                                <td class="px-4 py-3 hidden md:table-cell">
                                    @if($quote->start_date && $quote->end_date)
                                        <span class="text-xs text-gray-500">
                                            {{ $quote->start_date->format('M d') }} &mdash; {{ $quote->end_date->format('M d, Y') }}
                                        </span>
                                    @else
                                        <span class="text-xs text-gray-600 italic">No dates</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wider status-{{ $quote->status }}">
                                        {{ $quote->status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <span class="text-sm font-medium text-gray-300">${{ number_format($quote->total_price, 2) }}</span>
                                </td>
                                <td class="px-6 py-3 hidden lg:table-cell">
                                    <span class="text-xs text-gray-500">{{ $quote->user->name ?? '---' }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center">
                                    <div class="text-gray-600">
                                        <svg class="w-8 h-8 mx-auto mb-2 opacity-40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m6.75 12H9.75m3 0h3m-3 0v3m0-3V15m-6-3h.008v.008H9.75V12zm0 3h.008v.008H9.75V15zm0 3h.008v.008H9.75V18z" />
                                        </svg>
                                        <p class="text-sm">No quotes yet</p>
                                        <a href="{{ route('quotes.create') }}" class="text-accent text-xs hover:text-accent-light mt-1 inline-block">Create your first &rarr;</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Upcoming Reservations (1/3 width) --}}
        <div class="bg-surface-50 border border-surface-200 rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-surface-200 flex items-center justify-between">
                <div>
                    <h3 class="font-display text-base font-semibold text-white">Upcoming Trips</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Confirmed & pending reservations</p>
                </div>
                <a href="{{ route('reservations.index') }}" class="text-xs text-accent hover:text-accent-light transition font-medium">All &rarr;</a>
            </div>

            <div class="divide-y divide-surface-200/50">
                @forelse ($upcomingReservations as $reservation)
                    <a href="{{ route('reservations.show', $reservation) }}" class="block px-6 py-4 hover:bg-surface-100/50 transition-colors duration-150 group">
                        <div class="flex items-start justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-mono text-accent group-hover:text-accent-light transition">{{ $reservation->reference }}</span>
                                    <span class="inline-flex px-1.5 py-0.5 rounded-full text-[9px] font-semibold uppercase tracking-wider status-{{ $reservation->status }}">
                                        {{ $reservation->status }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-300 mt-1 truncate">{{ $reservation->quote->client_name ?? '---' }}</p>
                                @if($reservation->quote && $reservation->quote->start_date)
                                    <p class="text-xs text-gray-500 mt-1">
                                        <svg class="w-3 h-3 inline -mt-0.5 mr-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                        </svg>
                                        {{ $reservation->quote->start_date->format('M d') }} &mdash; {{ $reservation->quote->end_date->format('M d, Y') }}
                                    </p>
                                @endif
                            </div>
                            <div class="text-right ml-3 flex-shrink-0">
                                <p class="text-sm font-semibold text-white">${{ number_format($reservation->total_amount, 0) }}</p>
                                @if($reservation->balance_due > 0)
                                    <p class="text-[10px] text-red-400/70 mt-0.5">${{ number_format($reservation->balance_due, 0) }} due</p>
                                @else
                                    <p class="text-[10px] text-green-400/70 mt-0.5">Paid in full</p>
                                @endif
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="px-6 py-10 text-center">
                        <div class="text-gray-600">
                            <svg class="w-8 h-8 mx-auto mb-2 opacity-40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                            </svg>
                            <p class="text-sm">No upcoming trips</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
