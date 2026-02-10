@extends('layouts.app')

@section('heading', $quote->reference)
@section('subheading', $quote->client_name . ' — ' . ($quote->start_date ? $quote->start_date->format('M d') . ' to ' . $quote->end_date->format('M d, Y') : 'Dates TBD'))

@push('actions')
    <a href="{{ route('quotes.edit', $quote) }}"
       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-surface-200 text-gray-400 hover:text-white hover:border-surface-300 text-xs font-medium transition">
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
        </svg>
        Edit
    </a>
@endpush

@section('content')
<div class="space-y-6" x-data="quoteBuilder()">

    {{-- Quote Header --}}
    <div class="bg-surface-50 border border-surface-200 rounded-xl overflow-hidden">
        <div class="p-6">
            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                {{-- Left: Quote Info --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-3 mb-3">
                        <span class="font-mono text-sm text-accent font-medium">{{ $quote->reference }}</span>
                        <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-semibold uppercase tracking-wider status-{{ $quote->status }}">
                            {{ $quote->status }}
                        </span>
                        @if($quote->trip_style)
                            <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-medium capitalize bg-surface-100 border border-surface-200 text-gray-400">
                                {{ $quote->trip_style }}
                            </span>
                        @endif
                    </div>
                    <h2 class="font-display text-xl font-bold text-white mb-1">{{ $quote->client_name }}</h2>
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-1 text-xs text-gray-500">
                        @if($quote->start_date && $quote->end_date)
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                </svg>
                                {{ $quote->start_date->format('M d') }} &mdash; {{ $quote->end_date->format('M d, Y') }}
                                <span class="text-gray-600">({{ $quote->start_date->diffInDays($quote->end_date) + 1 }} days)</span>
                            </span>
                        @endif
                        <span class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                            </svg>
                            {{ $quote->adults }} adult{{ $quote->adults !== 1 ? 's' : '' }}{{ $quote->children > 0 ? ', ' . $quote->children . ' child' . ($quote->children !== 1 ? 'ren' : '') : '' }}
                        </span>
                        @if($quote->client_email)
                            <span class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                </svg>
                                {{ $quote->client_email }}
                            </span>
                        @endif
                        <span class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                            </svg>
                            {{ $quote->user->name ?? 'Unassigned' }}
                        </span>
                    </div>
                </div>

                {{-- Right: Actions --}}
                <div class="flex flex-wrap items-center gap-2 flex-shrink-0">
                    {{-- Status Dropdown --}}
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" @click.outside="open = false"
                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-surface-200 text-gray-400 hover:text-white hover:border-surface-300 text-xs font-medium transition">
                            Change Status
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>
                        <div x-show="open" x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-75" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-40 bg-surface-50 border border-surface-200 rounded-lg shadow-xl shadow-black/30 py-1 z-20" x-cloak>
                            @foreach(['draft', 'sent', 'accepted', 'rejected'] as $status)
                                @if($status !== $quote->status)
                                    <form method="POST" action="{{ route('quotes.status', $quote) }}">
                                        @csrf
                                        <input type="hidden" name="status" value="{{ $status }}">
                                        <button type="submit" class="w-full text-left px-4 py-2 text-xs text-gray-400 hover:text-white hover:bg-surface-100 transition capitalize">
                                            {{ $status }}
                                        </button>
                                    </form>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <a href="{{ route('quotes.itinerary', $quote) }}"
                       class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-surface-200 text-gray-400 hover:text-white hover:border-surface-300 text-xs font-medium transition"
                       target="_blank">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        View Itinerary
                    </a>

                    @if($quote->status === 'accepted' && !$quote->reservation)
                        <form method="POST" action="{{ route('quotes.convert', $quote) }}">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-peru-emerald hover:bg-peru-teal text-white text-xs font-semibold transition shadow-lg shadow-peru-emerald/20"
                                    onclick="return confirm('Convert this quote to a reservation?')">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Convert to Reservation
                            </button>
                        </form>
                    @endif

                    @if($quote->reservation)
                        <a href="{{ route('reservations.show', $quote->reservation) }}"
                           class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-accent/10 border border-accent/20 text-accent hover:bg-accent/20 text-xs font-medium transition">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                            </svg>
                            {{ $quote->reservation->reference }}
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Financial Summary Bar --}}
        <div class="border-t border-surface-200 bg-surface-100/30">
            <div class="grid grid-cols-2 md:grid-cols-4 divide-x divide-surface-200/50">
                <div class="px-6 py-4">
                    <p class="text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Total Cost</p>
                    <p class="text-lg font-display font-bold text-gray-400">${{ number_format($quote->total_cost, 2) }}</p>
                </div>
                <div class="px-6 py-4">
                    <p class="text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Total Price</p>
                    <p class="text-lg font-display font-bold text-white">${{ number_format($quote->total_price, 2) }}</p>
                </div>
                <div class="px-6 py-4">
                    <p class="text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Margin</p>
                    <p class="text-lg font-display font-bold {{ $quote->margin_percent >= 20 ? 'text-green-400' : ($quote->margin_percent >= 10 ? 'text-yellow-400' : 'text-red-400') }}">
                        {{ number_format($quote->margin_percent, 1) }}%
                    </p>
                </div>
                <div class="px-6 py-4">
                    <p class="text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Profit</p>
                    <p class="text-lg font-display font-bold text-accent">${{ number_format($quote->total_price - $quote->total_cost, 2) }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Day-by-Day Itinerary Builder --}}
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="font-display text-lg font-semibold text-white">Itinerary Builder</h3>
            <span class="text-xs text-gray-500">{{ $quote->days->count() }} day{{ $quote->days->count() !== 1 ? 's' : '' }}</span>
        </div>

        @forelse ($quote->days as $day)
            <div class="bg-surface-50 border border-surface-200 rounded-xl overflow-hidden">
                {{-- Day Header --}}
                <div class="px-6 py-4 border-b border-surface-200 flex items-center justify-between bg-surface-100/30">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-lg bg-accent/10 border border-accent/20 flex items-center justify-center flex-shrink-0">
                            <span class="text-sm font-display font-bold text-accent">{{ $day->day_number }}</span>
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-white">{{ $day->title ?? 'Day ' . $day->day_number }}</h4>
                            <div class="flex items-center gap-3 text-[10px] text-gray-500 mt-0.5">
                                @if($day->date)
                                    <span>{{ $day->date->format('l, M d Y') }}</span>
                                @endif
                                @if($day->location)
                                    <span class="flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                        </svg>
                                        {{ $day->location }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="text-right hidden sm:block">
                            <p class="text-[10px] text-gray-500 uppercase tracking-wider">Day Total</p>
                            <p class="text-sm font-semibold text-white">${{ number_format($day->day_price, 2) }}</p>
                        </div>
                        <button @click="openServiceModal({{ $day->id }}, {{ $day->day_number }})"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-accent/10 border border-accent/20 text-accent hover:bg-accent/20 text-xs font-medium transition">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            Add Service
                        </button>
                    </div>
                </div>

                {{-- Items --}}
                @if($day->items->count() > 0)
                    <div class="divide-y divide-surface-200/30">
                        @foreach($day->items as $item)
                            <div class="px-6 py-3 flex items-center gap-4 hover:bg-surface-100/30 transition-colors duration-150 group">
                                {{-- Type Badge --}}
                                <div class="flex-shrink-0">
                                    <span class="inline-flex px-2 py-0.5 rounded text-[9px] font-semibold uppercase tracking-wider badge-{{ $item->type }}">
                                        {{ $item->type }}
                                    </span>
                                </div>

                                {{-- Name & Provider --}}
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-gray-200 truncate">{{ $item->name }}</p>
                                    <div class="flex items-center gap-3 text-[10px] text-gray-500 mt-0.5">
                                        @if($item->provider)
                                            <span>{{ $item->provider->name }}</span>
                                        @endif
                                        @if($item->time_slot)
                                            <span class="capitalize">{{ str_replace('_', ' ', $item->time_slot) }}</span>
                                        @endif
                                        @if($item->notes)
                                            <span class="truncate max-w-[200px] italic" title="{{ $item->notes }}">{{ $item->notes }}</span>
                                        @endif
                                    </div>
                                </div>

                                {{-- Pricing --}}
                                <div class="hidden md:flex items-center gap-6 text-xs flex-shrink-0">
                                    <div class="text-right">
                                        <p class="text-[10px] text-gray-600 uppercase tracking-wider">Cost</p>
                                        <p class="text-gray-500">${{ number_format($item->cost_price, 2) }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-[10px] text-gray-600 uppercase tracking-wider">Sell</p>
                                        <p class="text-gray-300">${{ number_format($item->sell_price, 2) }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-[10px] text-gray-600 uppercase tracking-wider">Qty</p>
                                        <p class="text-gray-400">{{ $item->quantity }}</p>
                                    </div>
                                    <div class="text-right min-w-[80px]">
                                        <p class="text-[10px] text-gray-600 uppercase tracking-wider">Line Total</p>
                                        <p class="text-sm font-semibold text-white">${{ number_format($item->line_total, 2) }}</p>
                                    </div>
                                </div>

                                {{-- Mobile Price --}}
                                <div class="md:hidden text-right flex-shrink-0">
                                    <p class="text-sm font-semibold text-white">${{ number_format($item->line_total, 2) }}</p>
                                    <p class="text-[10px] text-gray-500">x{{ $item->quantity }}</p>
                                </div>

                                {{-- Remove --}}
                                <form method="POST" action="{{ route('quotes.removeItem', [$quote, $item]) }}" class="flex-shrink-0 opacity-0 group-hover:opacity-100 transition-opacity">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="p-1.5 rounded-md hover:bg-red-500/10 text-gray-600 hover:text-red-400 transition"
                                            onclick="return confirm('Remove this item?')"
                                            title="Remove item">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>

                    {{-- Day Summary --}}
                    <div class="px-6 py-2.5 bg-surface-100/20 border-t border-surface-200/50 flex items-center justify-between">
                        <span class="text-[10px] text-gray-600">{{ $day->items->count() }} item{{ $day->items->count() !== 1 ? 's' : '' }}</span>
                        <div class="flex items-center gap-4 text-xs">
                            <span class="text-gray-500">Cost: ${{ number_format($day->day_cost, 2) }}</span>
                            <span class="text-gray-300 font-medium">Sell: ${{ number_format($day->day_price, 2) }}</span>
                        </div>
                    </div>
                @else
                    <div class="px-6 py-8 text-center">
                        <p class="text-sm text-gray-600">No services added to this day yet.</p>
                        <button @click="openServiceModal({{ $day->id }}, {{ $day->day_number }})"
                                class="inline-flex items-center gap-1.5 mt-3 px-3 py-1.5 rounded-lg text-accent text-xs hover:bg-accent/10 transition">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            Add the first service
                        </button>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-surface-50 border border-surface-200 border-dashed rounded-xl px-6 py-12 text-center">
                <svg class="w-10 h-10 mx-auto mb-3 text-gray-600 opacity-40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                </svg>
                <p class="text-base text-gray-500 mb-1">No days in this itinerary</p>
                <p class="text-sm text-gray-600">Add your first day to start building the trip.</p>
            </div>
        @endforelse

        {{-- Add Day --}}
        <div x-data="{ addingDay: false }" class="mt-2">
            <button x-show="!addingDay" @click="addingDay = true"
                    class="w-full py-3 rounded-xl border-2 border-dashed border-surface-200 hover:border-accent/30 text-gray-500 hover:text-accent text-sm font-medium transition-all duration-200 flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Day
            </button>

            <form x-show="addingDay" x-transition x-cloak
                  method="POST" action="{{ route('quotes.addDay', $quote) }}"
                  class="bg-surface-50 border border-surface-200 rounded-xl p-5">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Title</label>
                        <input type="text" name="title" placeholder="Day {{ $quote->days->count() + 1 }}"
                               class="w-full px-3 py-2 rounded-lg bg-surface border border-surface-200 text-gray-200 text-sm placeholder-gray-600 focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition">
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Location</label>
                        <input type="text" name="location" placeholder="Cusco, Sacred Valley..."
                               class="w-full px-3 py-2 rounded-lg bg-surface border border-surface-200 text-gray-200 text-sm placeholder-gray-600 focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition">
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Description</label>
                        <input type="text" name="description" placeholder="Optional notes..."
                               class="w-full px-3 py-2 rounded-lg bg-surface border border-surface-200 text-gray-200 text-sm placeholder-gray-600 focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition">
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 mt-4">
                    <button type="button" @click="addingDay = false" class="px-4 py-2 rounded-lg text-gray-500 hover:text-gray-300 text-xs transition">Cancel</button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-accent hover:bg-accent-dark text-surface text-xs font-semibold transition shadow-lg shadow-accent/20">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Add Day
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Internal Notes --}}
    @if($quote->internal_notes || $quote->client_notes)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @if($quote->client_notes)
                <div class="bg-surface-50 border border-surface-200 rounded-xl overflow-hidden">
                    <div class="px-5 py-3 border-b border-surface-200 bg-surface-100/30">
                        <h4 class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Client Notes</h4>
                    </div>
                    <div class="px-5 py-4">
                        <p class="text-sm text-gray-400 leading-relaxed whitespace-pre-line">{{ $quote->client_notes }}</p>
                    </div>
                </div>
            @endif
            @if($quote->internal_notes)
                <div class="bg-surface-50 border border-yellow-500/10 rounded-xl overflow-hidden">
                    <div class="px-5 py-3 border-b border-yellow-500/10 bg-yellow-500/5">
                        <h4 class="text-xs font-semibold text-yellow-500/70 uppercase tracking-wider flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                            </svg>
                            Internal Notes
                        </h4>
                    </div>
                    <div class="px-5 py-4">
                        <p class="text-sm text-gray-400 leading-relaxed whitespace-pre-line">{{ $quote->internal_notes }}</p>
                    </div>
                </div>
            @endif
        </div>
    @endif

    {{-- Add Service Modal --}}
    <div x-show="showServiceModal" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 flex items-start justify-center pt-[10vh] px-4" x-cloak>

        {{-- Backdrop --}}
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="closeServiceModal()"></div>

        {{-- Modal --}}
        <div x-show="showServiceModal" x-transition:enter="transition ease-out duration-200 delay-75" x-transition:enter-start="opacity-0 translate-y-4 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0 scale-100" x-transition:leave-end="opacity-0 translate-y-4 scale-95"
             class="relative w-full max-w-lg bg-surface-50 border border-surface-200 rounded-2xl shadow-2xl shadow-black/40 overflow-hidden">

            {{-- Modal Header --}}
            <div class="px-6 py-4 border-b border-surface-200 flex items-center justify-between bg-surface-100/30">
                <div>
                    <h3 class="font-display text-base font-semibold text-white">Add Service</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Day <span x-text="modalDayNumber"></span></p>
                </div>
                <button @click="closeServiceModal()" class="p-1.5 rounded-lg hover:bg-surface-200/50 text-gray-500 hover:text-white transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Modal Form --}}
            <form :action="modalAction" method="POST" class="p-6 space-y-4 max-h-[65vh] overflow-y-auto scrollbar-thin">
                @csrf

                {{-- Service Select --}}
                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Select Service <span class="text-gray-600 normal-case font-normal">(or fill manually below)</span></label>
                    <select x-model="selectedServiceId" @change="onServiceSelect()"
                            class="w-full px-4 py-2.5 rounded-lg bg-surface border border-surface-200 text-gray-200 text-sm focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition appearance-none cursor-pointer">
                        <option value="">Choose from catalog...</option>
                        @php
                            $grouped = $services->groupBy('type');
                        @endphp
                        @foreach($grouped as $type => $typeServices)
                            <optgroup label="{{ ucfirst($type) }}">
                                @foreach($typeServices as $service)
                                    <option value="{{ $service->id }}"
                                            data-name="{{ $service->name }}"
                                            data-type="{{ $service->type }}"
                                            data-cost="{{ $service->cost_price }}"
                                            data-sell="{{ $service->sell_price }}"
                                            data-provider="{{ $service->provider->name ?? '' }}">
                                        {{ $service->name }} — ${{ number_format($service->sell_price, 2) }}{{ $service->provider ? ' (' . $service->provider->name . ')' : '' }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    <input type="hidden" name="service_id" :value="selectedServiceId">
                </div>

                <div class="h-px bg-surface-200/50"></div>

                {{-- Name & Type --}}
                <div class="grid grid-cols-3 gap-3">
                    <div class="col-span-2">
                        <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Name <span class="text-red-400">*</span></label>
                        <input type="text" name="name" x-model="formName" required
                               class="w-full px-3 py-2 rounded-lg bg-surface border border-surface-200 text-gray-200 text-sm placeholder-gray-600 focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition"
                               placeholder="Service name">
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Type <span class="text-red-400">*</span></label>
                        <select name="type" x-model="formType" required
                                class="w-full px-3 py-2 rounded-lg bg-surface border border-surface-200 text-gray-200 text-sm focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition appearance-none cursor-pointer">
                            <option value="">Select...</option>
                            <option value="transport">Transport</option>
                            <option value="accommodation">Accommodation</option>
                            <option value="activity">Activity</option>
                            <option value="meal">Meal</option>
                            <option value="guide">Guide</option>
                        </select>
                    </div>
                </div>

                {{-- Time Slot --}}
                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Time Slot</label>
                    <select name="time_slot" x-model="formTimeSlot"
                            class="w-full px-3 py-2 rounded-lg bg-surface border border-surface-200 text-gray-200 text-sm focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition appearance-none cursor-pointer">
                        <option value="">Unspecified</option>
                        <option value="morning">Morning</option>
                        <option value="afternoon">Afternoon</option>
                        <option value="evening">Evening</option>
                        <option value="full_day">Full Day</option>
                    </select>
                </div>

                {{-- Pricing --}}
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Cost Price</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-600 text-sm">$</span>
                            <input type="number" name="cost_price" x-model="formCost" step="0.01" min="0"
                                   class="w-full pl-7 pr-3 py-2 rounded-lg bg-surface border border-surface-200 text-gray-200 text-sm focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition"
                                   placeholder="0.00">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Sell Price</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-600 text-sm">$</span>
                            <input type="number" name="sell_price" x-model="formSell" step="0.01" min="0"
                                   class="w-full pl-7 pr-3 py-2 rounded-lg bg-surface border border-surface-200 text-gray-200 text-sm focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition"
                                   placeholder="0.00">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Qty</label>
                        <input type="number" name="quantity" x-model="formQty" min="1" value="1"
                               class="w-full px-3 py-2 rounded-lg bg-surface border border-surface-200 text-gray-200 text-sm focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition">
                    </div>
                </div>

                {{-- Margin Preview --}}
                <div x-show="formCost > 0 && formSell > 0" class="bg-surface-100/50 rounded-lg px-4 py-2.5 flex items-center justify-between">
                    <span class="text-[10px] text-gray-500 uppercase tracking-wider">Margin</span>
                    <span class="text-xs font-medium" :class="((formSell - formCost) / formCost * 100) >= 20 ? 'text-green-400' : ((formSell - formCost) / formCost * 100) >= 10 ? 'text-yellow-400' : 'text-red-400'">
                        <span x-text="formCost > 0 ? (((formSell - formCost) / formCost) * 100).toFixed(1) : '0'"></span>%
                        &mdash; $<span x-text="((formSell - formCost) * formQty).toFixed(2)"></span> profit
                    </span>
                </div>

                {{-- Notes --}}
                <div>
                    <label class="block text-[10px] font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Notes</label>
                    <input type="text" name="notes" x-model="formNotes"
                           class="w-full px-3 py-2 rounded-lg bg-surface border border-surface-200 text-gray-200 text-sm placeholder-gray-600 focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition"
                           placeholder="Optional notes...">
                </div>

                {{-- Modal Actions --}}
                <div class="flex items-center justify-end gap-3 pt-2">
                    <button type="button" @click="closeServiceModal()" class="px-4 py-2.5 rounded-lg text-gray-500 hover:text-gray-300 text-xs font-medium transition">Cancel</button>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-lg bg-accent hover:bg-accent-dark text-surface text-sm font-semibold transition shadow-lg shadow-accent/20">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Add to Day
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function quoteBuilder() {
        return {
            showServiceModal: false,
            modalDayId: null,
            modalDayNumber: null,
            modalAction: '',
            selectedServiceId: '',
            formName: '',
            formType: '',
            formTimeSlot: '',
            formCost: 0,
            formSell: 0,
            formQty: 1,
            formNotes: '',

            // Service catalog for auto-fill
            services: @json($serviceCatalog),

            openServiceModal(dayId, dayNumber) {
                this.modalDayId = dayId;
                this.modalDayNumber = dayNumber;
                this.modalAction = '{{ url("quotes") }}/{{ $quote->id }}/days/' + dayId + '/items';
                this.resetForm();
                this.showServiceModal = true;
            },

            closeServiceModal() {
                this.showServiceModal = false;
            },

            resetForm() {
                this.selectedServiceId = '';
                this.formName = '';
                this.formType = '';
                this.formTimeSlot = '';
                this.formCost = 0;
                this.formSell = 0;
                this.formQty = 1;
                this.formNotes = '';
            },

            onServiceSelect() {
                if (!this.selectedServiceId) return;
                const svc = this.services.find(s => s.id == this.selectedServiceId);
                if (svc) {
                    this.formName = svc.name;
                    this.formType = svc.type;
                    this.formCost = svc.cost_price;
                    this.formSell = svc.sell_price;
                }
            }
        };
    }
</script>
@endpush
