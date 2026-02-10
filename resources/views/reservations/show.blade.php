@extends('layouts.app')

@section('title', $reservation->reference)
@section('heading', $reservation->reference)
@section('subheading', $reservation->quote->client_name ?? 'Reservation Details')

@push('actions')
    <a href="{{ route('reservations.index') }}" class="flex items-center gap-1.5 px-3 py-1.5 text-xs text-gray-400 hover:text-white bg-surface-100 border border-surface-200 rounded-lg transition">
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
        </svg>
        All Reservations
    </a>
    @if($reservation->quote)
        <a href="{{ route('quotes.itinerary', $reservation->quote) }}" target="_blank" class="flex items-center gap-1.5 px-3 py-1.5 text-xs text-accent hover:text-accent-light bg-accent/10 border border-accent/20 rounded-lg transition">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
            </svg>
            Client Itinerary
        </a>
    @endif
@endpush

@section('content')
<div class="max-w-6xl" x-data="{ showPaymentForm: false }">

    {{-- Header Card --}}
    <div class="bg-surface-50 border border-surface-200 rounded-xl p-6 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6">
            {{-- Left: Client Info --}}
            <div class="flex-1">
                <div class="flex items-center gap-3 mb-4">
                    <span class="font-mono text-accent text-sm font-medium tracking-wide">{{ $reservation->reference }}</span>
                    <span class="status-{{ $reservation->status }} px-3 py-1 rounded-full text-xs font-semibold capitalize">
                        {{ str_replace('_', ' ', $reservation->status) }}
                    </span>
                </div>

                @if($reservation->quote)
                    <h3 class="font-display text-2xl font-bold text-white mb-1">{{ $reservation->quote->client_name }}</h3>
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-1 text-sm text-gray-400 mt-2">
                        @if($reservation->quote->client_email)
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                </svg>
                                {{ $reservation->quote->client_email }}
                            </div>
                        @endif
                        @if($reservation->quote->client_phone)
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                </svg>
                                {{ $reservation->quote->client_phone }}
                            </div>
                        @endif
                        @if($reservation->quote->client_country)
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-1.605.42-3.113 1.157-4.418" />
                                </svg>
                                {{ $reservation->quote->client_country }}
                            </div>
                        @endif
                    </div>
                    @if($reservation->quote->start_date && $reservation->quote->end_date)
                        <div class="flex items-center gap-2 mt-3">
                            <svg class="w-4 h-4 text-accent/60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                            </svg>
                            <span class="text-white font-medium text-sm">
                                {{ $reservation->quote->start_date->format('F j') }} &mdash; {{ $reservation->quote->end_date->format('F j, Y') }}
                            </span>
                            <span class="text-gray-500 text-xs">({{ $reservation->quote->days->count() }} days)</span>
                        </div>
                    @endif
                @endif
            </div>

            {{-- Right: Status Controls --}}
            <div class="flex flex-col gap-2 lg:items-end">
                <p class="text-xs text-gray-500 mb-1 font-medium uppercase tracking-wider">Change Status</p>
                <div class="flex flex-wrap gap-2">
                    @php
                        $statusOptions = [
                            'pending' => ['label' => 'Pending', 'color' => 'text-yellow-400 hover:bg-yellow-500/10 border-yellow-500/20'],
                            'confirmed' => ['label' => 'Confirmed', 'color' => 'text-green-400 hover:bg-green-500/10 border-green-500/20'],
                            'in_progress' => ['label' => 'In Progress', 'color' => 'text-blue-400 hover:bg-blue-500/10 border-blue-500/20'],
                            'completed' => ['label' => 'Completed', 'color' => 'text-purple-400 hover:bg-purple-500/10 border-purple-500/20'],
                            'cancelled' => ['label' => 'Cancelled', 'color' => 'text-red-400 hover:bg-red-500/10 border-red-500/20'],
                        ];
                    @endphp
                    @foreach($statusOptions as $statusKey => $statusMeta)
                        @if($statusKey !== $reservation->status)
                            <form method="POST" action="{{ route('reservations.status', $reservation) }}">
                                @csrf
                                <input type="hidden" name="status" value="{{ $statusKey }}">
                                <button type="submit"
                                        class="px-3 py-1.5 rounded-lg border text-xs font-medium transition {{ $statusMeta['color'] }}"
                                        onclick="return confirm('Change status to {{ $statusMeta['label'] }}?')">
                                    {{ $statusMeta['label'] }}
                                </button>
                            </form>
                        @endif
                    @endforeach
                </div>
                @if($reservation->confirmed_at)
                    <p class="text-xs text-gray-600 mt-1">Confirmed {{ $reservation->confirmed_at->format('M j, Y \a\t g:i A') }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left Column: Financials + Trip Summary --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Financial Card --}}
            <div class="bg-surface-50 border border-surface-200 rounded-xl overflow-hidden">
                <div class="px-6 py-4 border-b border-surface-200">
                    <h4 class="font-display text-base font-semibold text-white flex items-center gap-2">
                        <svg class="w-4 h-4 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z" />
                        </svg>
                        Financial Summary
                    </h4>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
                        <div class="bg-surface/60 border border-surface-200 rounded-lg p-4 text-center">
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Total Amount</p>
                            <p class="text-xl font-bold text-white font-display">${{ number_format($reservation->total_amount, 2) }}</p>
                        </div>
                        <div class="bg-surface/60 border border-surface-200 rounded-lg p-4 text-center">
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Amount Paid</p>
                            <p class="text-xl font-bold text-peru-emerald font-display">${{ number_format($reservation->amount_paid, 2) }}</p>
                        </div>
                        <div class="bg-surface/60 border border-surface-200 rounded-lg p-4 text-center">
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Balance Due</p>
                            <p class="text-xl font-bold {{ $reservation->balance_due > 0 ? 'text-peru-terracotta' : 'text-peru-emerald' }} font-display">
                                ${{ number_format($reservation->balance_due, 2) }}
                            </p>
                        </div>
                        <div class="bg-surface/60 border border-surface-200 rounded-lg p-4 text-center">
                            <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Due Date</p>
                            <p class="text-lg font-semibold text-gray-300">
                                @if($reservation->payment_due_date)
                                    {{ $reservation->payment_due_date->format('M j, Y') }}
                                @else
                                    <span class="text-gray-600 text-sm">Not set</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    {{-- Payment Progress --}}
                    @php
                        $paidPercent = $reservation->total_amount > 0
                            ? min(100, round(($reservation->amount_paid / $reservation->total_amount) * 100))
                            : 0;
                    @endphp
                    <div class="mb-5">
                        <div class="flex justify-between text-xs text-gray-500 mb-1.5">
                            <span>Payment Progress</span>
                            <span>{{ $paidPercent }}%</span>
                        </div>
                        <div class="h-2 bg-surface-200 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-500 {{ $paidPercent >= 100 ? 'bg-peru-emerald' : 'bg-accent' }}"
                                 style="width: {{ $paidPercent }}%"></div>
                        </div>
                    </div>

                    {{-- Record Payment --}}
                    <div>
                        <button @click="showPaymentForm = !showPaymentForm"
                                class="flex items-center gap-2 px-4 py-2 bg-accent/10 border border-accent/20 text-accent rounded-lg text-sm font-medium hover:bg-accent/20 transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            Record Payment
                        </button>

                        <form method="POST"
                              action="{{ route('reservations.payment', $reservation) }}"
                              x-show="showPaymentForm"
                              x-transition:enter="transition ease-out duration-200"
                              x-transition:enter-start="opacity-0 -translate-y-2"
                              x-transition:enter-end="opacity-100 translate-y-0"
                              x-cloak
                              class="mt-4 flex items-end gap-3 p-4 bg-surface/60 border border-surface-200 rounded-lg">
                            @csrf
                            <div class="flex-1">
                                <label class="block text-xs text-gray-500 mb-1.5">Payment Amount (USD)</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm">$</span>
                                    <input type="number"
                                           name="amount"
                                           step="0.01"
                                           min="0.01"
                                           max="{{ $reservation->balance_due }}"
                                           placeholder="0.00"
                                           required
                                           class="w-full pl-7 pr-4 py-2.5 bg-surface-50 border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:outline-none focus:border-accent/50 focus:ring-1 focus:ring-accent/30 transition">
                                </div>
                                @error('amount')
                                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit" class="px-5 py-2.5 bg-peru-emerald text-white rounded-lg text-sm font-semibold hover:bg-peru-emerald/80 transition">
                                Submit
                            </button>
                            <button type="button" @click="showPaymentForm = false" class="px-4 py-2.5 text-gray-500 hover:text-gray-300 text-sm transition">
                                Cancel
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Trip Summary from Quote --}}
            @if($reservation->quote && $reservation->quote->days->count())
                <div class="bg-surface-50 border border-surface-200 rounded-xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-surface-200">
                        <h4 class="font-display text-base font-semibold text-white flex items-center gap-2">
                            <svg class="w-4 h-4 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z" />
                            </svg>
                            Trip Summary
                            <span class="text-xs text-gray-500 font-normal">(from {{ $reservation->quote->reference }})</span>
                        </h4>
                    </div>
                    <div class="divide-y divide-surface-200">
                        @foreach($reservation->quote->days as $day)
                            <div class="px-6 py-4">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="w-8 h-8 rounded-lg bg-accent/10 border border-accent/20 flex items-center justify-center flex-shrink-0">
                                        <span class="text-accent font-bold text-xs">{{ $day->day_number }}</span>
                                    </div>
                                    <div>
                                        <h5 class="text-white font-semibold text-sm">
                                            {{ $day->title ?? 'Day ' . $day->day_number }}
                                        </h5>
                                        <div class="flex items-center gap-3 text-xs text-gray-500">
                                            @if($day->date)
                                                <span>{{ $day->date->format('M j, Y') }}</span>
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

                                @if($day->items->count())
                                    <div class="ml-11 space-y-2">
                                        @foreach($day->items as $item)
                                            <div class="flex items-center justify-between py-1.5">
                                                <div class="flex items-center gap-2">
                                                    <span class="badge-{{ $item->type }} px-2 py-0.5 rounded text-[10px] font-semibold uppercase">{{ $item->type }}</span>
                                                    <span class="text-gray-300 text-sm">{{ $item->name }}</span>
                                                    @if($item->time_slot)
                                                        <span class="text-gray-600 text-xs capitalize">({{ str_replace('_', ' ', $item->time_slot) }})</span>
                                                    @endif
                                                </div>
                                                <div class="text-right">
                                                    @if($item->provider)
                                                        <span class="text-gray-500 text-xs">{{ $item->provider->name }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Right Column: Notes & Details --}}
        <div class="space-y-6">

            {{-- Reservation Details --}}
            <div class="bg-surface-50 border border-surface-200 rounded-xl overflow-hidden">
                <div class="px-5 py-3.5 border-b border-surface-200">
                    <h4 class="text-sm font-semibold text-white">Details</h4>
                </div>
                <div class="p-5 space-y-4 text-sm">
                    <div>
                        <p class="text-gray-500 text-xs uppercase tracking-wider mb-1">Assigned Agent</p>
                        <div class="flex items-center gap-2">
                            <div class="w-7 h-7 rounded-full bg-peru-emerald/20 border border-peru-emerald/30 flex items-center justify-center">
                                <span class="text-[10px] font-semibold text-peru-emerald">{{ substr($reservation->user->name ?? '?', 0, 1) }}</span>
                            </div>
                            <span class="text-gray-200">{{ $reservation->user->name ?? '---' }}</span>
                        </div>
                    </div>
                    @if($reservation->quote)
                        <div>
                            <p class="text-gray-500 text-xs uppercase tracking-wider mb-1">Travelers</p>
                            <p class="text-gray-200">{{ $reservation->quote->adults }} adult{{ $reservation->quote->adults !== 1 ? 's' : '' }}{{ $reservation->quote->children > 0 ? ', ' . $reservation->quote->children . ' child' . ($reservation->quote->children !== 1 ? 'ren' : '') : '' }}</p>
                        </div>
                        @if($reservation->quote->trip_style)
                            <div>
                                <p class="text-gray-500 text-xs uppercase tracking-wider mb-1">Trip Style</p>
                                <p class="text-gray-200 capitalize">{{ $reservation->quote->trip_style }}</p>
                            </div>
                        @endif
                        <div>
                            <p class="text-gray-500 text-xs uppercase tracking-wider mb-1">Quote Reference</p>
                            <a href="{{ route('quotes.show', $reservation->quote) }}" class="text-accent hover:text-accent-light transition text-xs font-mono">
                                {{ $reservation->quote->reference }}
                            </a>
                        </div>
                    @endif
                    <div>
                        <p class="text-gray-500 text-xs uppercase tracking-wider mb-1">Created</p>
                        <p class="text-gray-400 text-xs">{{ $reservation->created_at->format('M j, Y \a\t g:i A') }}</p>
                    </div>
                </div>
            </div>

            {{-- Special Requests --}}
            <div class="bg-surface-50 border border-surface-200 rounded-xl overflow-hidden">
                <div class="px-5 py-3.5 border-b border-surface-200">
                    <h4 class="text-sm font-semibold text-white flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z" />
                        </svg>
                        Special Requests
                    </h4>
                </div>
                <div class="p-5">
                    @if($reservation->special_requests)
                        <p class="text-gray-300 text-sm leading-relaxed whitespace-pre-line">{{ $reservation->special_requests }}</p>
                    @else
                        <p class="text-gray-600 text-sm italic">No special requests recorded</p>
                    @endif
                </div>
            </div>

            {{-- Internal Notes --}}
            <div class="bg-surface-50 border border-surface-200 rounded-xl overflow-hidden">
                <div class="px-5 py-3.5 border-b border-surface-200">
                    <h4 class="text-sm font-semibold text-white flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                        </svg>
                        Internal Notes
                    </h4>
                </div>
                <div class="p-5">
                    @if($reservation->internal_notes)
                        <p class="text-gray-300 text-sm leading-relaxed whitespace-pre-line">{{ $reservation->internal_notes }}</p>
                    @else
                        <p class="text-gray-600 text-sm italic">No internal notes</p>
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
