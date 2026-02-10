@extends('layouts.app')

@section('title', 'Reservations')
@section('heading', 'Reservations')
@section('subheading', 'Manage bookings and payments')

@section('content')
<div x-data="{ status: '{{ request('status') }}' }">

    {{-- Search & Filter Bar --}}
    <form method="GET" action="{{ route('reservations.index') }}" class="flex flex-col sm:flex-row gap-3 mb-6">
        <div class="relative flex-1">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
            </svg>
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Search by reference or client name..."
                   class="w-full pl-10 pr-4 py-2.5 bg-surface-50 border border-surface-200 rounded-lg text-sm text-gray-200 placeholder-gray-500 focus:outline-none focus:border-accent/50 focus:ring-1 focus:ring-accent/30 transition">
        </div>
        <select name="status"
                x-model="status"
                @change="$el.form.submit()"
                class="px-4 py-2.5 bg-surface-50 border border-surface-200 rounded-lg text-sm text-gray-300 focus:outline-none focus:border-accent/50 transition appearance-none cursor-pointer"
                style="background-image: url('data:image/svg+xml;charset=UTF-8,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 20 20%22 fill=%22%236b7280%22%3E%3Cpath fill-rule=%22evenodd%22 d=%22M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z%22 clip-rule=%22evenodd%22 /%3E%3C/svg%3E'); background-repeat: no-repeat; background-position: right 0.75rem center; background-size: 1.25rem; padding-right: 2.5rem;">
            <option value="">All Statuses</option>
            <option value="pending">Pending</option>
            <option value="confirmed">Confirmed</option>
            <option value="in_progress">In Progress</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
        </select>
        <button type="submit" class="px-5 py-2.5 bg-accent/10 border border-accent/20 text-accent rounded-lg text-sm font-medium hover:bg-accent/20 transition">
            Search
        </button>
        @if(request('search') || request('status'))
            <a href="{{ route('reservations.index') }}" class="px-4 py-2.5 bg-surface-100 border border-surface-200 text-gray-400 rounded-lg text-sm hover:text-white hover:border-surface-300 transition text-center">
                Clear
            </a>
        @endif
    </form>

    {{-- Results Count --}}
    <div class="flex items-center justify-between mb-4">
        <p class="text-xs text-gray-500">
            {{ $reservations->total() }} reservation{{ $reservations->total() !== 1 ? 's' : '' }}
            @if(request('search'))
                matching "{{ request('search') }}"
            @endif
            @if(request('status'))
                with status <span class="text-accent">{{ str_replace('_', ' ', request('status')) }}</span>
            @endif
        </p>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto rounded-xl border border-surface-200">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-surface-200 bg-surface-50">
                    <th class="text-left px-4 py-3 font-semibold text-gray-400 text-xs uppercase tracking-wider">Reference</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-400 text-xs uppercase tracking-wider">Client</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-400 text-xs uppercase tracking-wider">Trip Dates</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-400 text-xs uppercase tracking-wider">Status</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-400 text-xs uppercase tracking-wider">Total</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-400 text-xs uppercase tracking-wider">Paid</th>
                    <th class="text-right px-4 py-3 font-semibold text-gray-400 text-xs uppercase tracking-wider">Balance</th>
                    <th class="text-left px-4 py-3 font-semibold text-gray-400 text-xs uppercase tracking-wider">Agent</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-surface-200">
                @forelse ($reservations as $reservation)
                    <tr class="hover:bg-surface-50/60 transition cursor-pointer group" onclick="window.location='{{ route('reservations.show', $reservation) }}'">
                        <td class="px-4 py-3.5">
                            <span class="font-mono text-accent font-medium text-xs tracking-wide">{{ $reservation->reference }}</span>
                        </td>
                        <td class="px-4 py-3.5">
                            <div>
                                <p class="text-gray-200 font-medium">{{ $reservation->quote->client_name ?? '---' }}</p>
                                @if($reservation->quote?->client_email)
                                    <p class="text-gray-500 text-xs mt-0.5">{{ $reservation->quote->client_email }}</p>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3.5 text-gray-400">
                            @if($reservation->quote?->start_date && $reservation->quote?->end_date)
                                <div class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-gray-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                    </svg>
                                    <span class="text-xs">
                                        {{ $reservation->quote->start_date->format('M j') }} &mdash; {{ $reservation->quote->end_date->format('M j, Y') }}
                                    </span>
                                </div>
                            @else
                                <span class="text-gray-600 text-xs">Not set</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="status-{{ $reservation->status }} inline-block px-2.5 py-1 rounded-full text-xs font-semibold capitalize">
                                {{ str_replace('_', ' ', $reservation->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <span class="text-gray-200 font-medium">${{ number_format($reservation->total_amount, 2) }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <span class="text-peru-emerald font-medium">${{ number_format($reservation->amount_paid, 2) }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            @if($reservation->balance_due > 0)
                                <span class="text-peru-terracotta font-medium">${{ number_format($reservation->balance_due, 2) }}</span>
                            @else
                                <span class="text-peru-emerald font-medium">Paid</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-2">
                                <div class="w-6 h-6 rounded-full bg-peru-emerald/20 border border-peru-emerald/30 flex items-center justify-center flex-shrink-0">
                                    <span class="text-[10px] font-semibold text-peru-emerald">{{ substr($reservation->user->name ?? '?', 0, 1) }}</span>
                                </div>
                                <span class="text-gray-400 text-xs">{{ $reservation->user->name ?? '---' }}</span>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-16 text-center">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-14 h-14 rounded-2xl bg-surface-100 border border-surface-200 flex items-center justify-center">
                                    <svg class="w-7 h-7 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-gray-400 font-medium">No reservations found</p>
                                    <p class="text-gray-600 text-xs mt-1">Convert an accepted quote to create a reservation</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($reservations->hasPages())
        <div class="mt-6 flex justify-center">
            <div class="flex items-center gap-1">
                @if($reservations->onFirstPage())
                    <span class="px-3 py-2 text-gray-600 text-sm cursor-not-allowed">Previous</span>
                @else
                    <a href="{{ $reservations->previousPageUrl() }}" class="px-3 py-2 text-gray-400 text-sm hover:text-accent transition">Previous</a>
                @endif

                @foreach ($reservations->getUrlRange(1, $reservations->lastPage()) as $page => $url)
                    <a href="{{ $url }}"
                       class="w-9 h-9 flex items-center justify-center rounded-lg text-sm transition
                              {{ $page == $reservations->currentPage() ? 'bg-accent/15 text-accent border border-accent/25 font-semibold' : 'text-gray-400 hover:text-white hover:bg-surface-100' }}">
                        {{ $page }}
                    </a>
                @endforeach

                @if($reservations->hasMorePages())
                    <a href="{{ $reservations->nextPageUrl() }}" class="px-3 py-2 text-gray-400 text-sm hover:text-accent transition">Next</a>
                @else
                    <span class="px-3 py-2 text-gray-600 text-sm cursor-not-allowed">Next</span>
                @endif
            </div>
        </div>
    @endif

</div>
@endsection
