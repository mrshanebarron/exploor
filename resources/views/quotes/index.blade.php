@extends('layouts.app')

@section('heading', 'Quotes')
@section('subheading', 'Manage trip proposals and pricing')

@push('actions')
    <a href="{{ route('quotes.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-accent hover:bg-accent-dark text-surface font-semibold text-sm transition-all duration-200 shadow-lg shadow-accent/20 hover:shadow-accent/30">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        New Quote
    </a>
@endpush

@section('content')
<div class="space-y-6">

    {{-- Filter Bar --}}
    <div class="bg-surface-50 border border-surface-200 rounded-xl p-4">
        <form method="GET" action="{{ route('quotes.index') }}" class="flex flex-col sm:flex-row gap-3">
            <div class="flex-1 relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search by client, reference, or email..."
                       class="w-full pl-10 pr-4 py-2.5 rounded-lg bg-surface border border-surface-200 text-gray-200 text-sm placeholder-gray-600 focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition">
            </div>
            <div class="flex gap-3">
                <select name="status"
                        onchange="this.form.submit()"
                        class="px-4 py-2.5 rounded-lg bg-surface border border-surface-200 text-gray-300 text-sm focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition appearance-none cursor-pointer min-w-[140px]">
                    <option value="">All Statuses</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="sent" {{ request('status') === 'sent' ? 'selected' : '' }}>Sent</option>
                    <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Accepted</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="converted" {{ request('status') === 'converted' ? 'selected' : '' }}>Converted</option>
                </select>
                <button type="submit" class="px-4 py-2.5 rounded-lg bg-surface-100 border border-surface-200 text-gray-400 hover:text-white hover:border-surface-300 text-sm font-medium transition">
                    Filter
                </button>
                @if(request('search') || request('status'))
                    <a href="{{ route('quotes.index') }}" class="px-4 py-2.5 rounded-lg border border-surface-200 text-gray-500 hover:text-gray-300 hover:border-surface-300 text-sm transition flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-surface-50 border border-surface-200 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-surface-200">
                        <th class="text-left text-[10px] font-semibold text-gray-500 uppercase tracking-wider px-6 py-3.5">Reference</th>
                        <th class="text-left text-[10px] font-semibold text-gray-500 uppercase tracking-wider px-4 py-3.5">Client</th>
                        <th class="text-left text-[10px] font-semibold text-gray-500 uppercase tracking-wider px-4 py-3.5 hidden lg:table-cell">Trip Dates</th>
                        <th class="text-center text-[10px] font-semibold text-gray-500 uppercase tracking-wider px-4 py-3.5 hidden md:table-cell">Pax</th>
                        <th class="text-left text-[10px] font-semibold text-gray-500 uppercase tracking-wider px-4 py-3.5 hidden xl:table-cell">Style</th>
                        <th class="text-left text-[10px] font-semibold text-gray-500 uppercase tracking-wider px-4 py-3.5">Status</th>
                        <th class="text-right text-[10px] font-semibold text-gray-500 uppercase tracking-wider px-4 py-3.5">Total</th>
                        <th class="text-left text-[10px] font-semibold text-gray-500 uppercase tracking-wider px-4 py-3.5 hidden lg:table-cell">Agent</th>
                        <th class="text-right text-[10px] font-semibold text-gray-500 uppercase tracking-wider px-6 py-3.5">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-200/50">
                    @forelse ($quotes as $quote)
                        <tr class="hover:bg-surface-100/50 transition-colors duration-150 group">
                            <td class="px-6 py-3.5">
                                <a href="{{ route('quotes.show', $quote) }}" class="text-sm font-mono text-accent hover:text-accent-light transition font-medium">
                                    {{ $quote->reference }}
                                </a>
                            </td>
                            <td class="px-4 py-3.5">
                                <div>
                                    <p class="text-sm text-gray-200">{{ $quote->client_name }}</p>
                                    @if($quote->client_country)
                                        <p class="text-[10px] text-gray-500 mt-0.5">{{ $quote->client_country }}</p>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3.5 hidden lg:table-cell">
                                @if($quote->start_date && $quote->end_date)
                                    <div>
                                        <span class="text-xs text-gray-400">{{ $quote->start_date->format('M d') }}</span>
                                        <span class="text-gray-600 mx-1">&mdash;</span>
                                        <span class="text-xs text-gray-400">{{ $quote->end_date->format('M d, Y') }}</span>
                                        <p class="text-[10px] text-gray-600 mt-0.5">{{ $quote->start_date->diffInDays($quote->end_date) + 1 }} days</p>
                                    </div>
                                @else
                                    <span class="text-xs text-gray-600 italic">TBD</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center hidden md:table-cell">
                                <span class="text-sm text-gray-300">{{ $quote->adults }}</span>
                                @if($quote->children > 0)
                                    <span class="text-[10px] text-gray-500">+{{ $quote->children }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 hidden xl:table-cell">
                                @if($quote->trip_style)
                                    <span class="text-xs text-gray-400 capitalize">{{ $quote->trip_style }}</span>
                                @else
                                    <span class="text-xs text-gray-600">&mdash;</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-semibold uppercase tracking-wider status-{{ $quote->status }}">
                                    {{ $quote->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                <span class="text-sm font-semibold text-gray-200">${{ number_format($quote->total_price, 2) }}</span>
                                @if($quote->total_cost > 0)
                                    <p class="text-[10px] text-gray-600 mt-0.5">cost ${{ number_format($quote->total_cost, 2) }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 hidden lg:table-cell">
                                <span class="text-xs text-gray-500">{{ $quote->user->name ?? '---' }}</span>
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('quotes.show', $quote) }}" class="p-1.5 rounded-md hover:bg-surface-200/50 text-gray-500 hover:text-white transition" title="View">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('quotes.edit', $quote) }}" class="p-1.5 rounded-md hover:bg-surface-200/50 text-gray-500 hover:text-accent transition" title="Edit">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-16 text-center">
                                <div class="text-gray-600">
                                    <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m6.75 12H9.75m3 0h3m-3 0v3m0-3V15m-6-3h.008v.008H9.75V12zm0 3h.008v.008H9.75V15zm0 3h.008v.008H9.75V18z" />
                                    </svg>
                                    <p class="text-base text-gray-500 mb-1">No quotes found</p>
                                    <p class="text-sm text-gray-600">Create your first quote to begin building trip proposals.</p>
                                    <a href="{{ route('quotes.create') }}" class="inline-flex items-center gap-2 mt-4 px-4 py-2 rounded-lg bg-accent/10 border border-accent/20 text-accent text-sm hover:bg-accent/20 transition">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                                        </svg>
                                        Create Quote
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($quotes->hasPages())
            <div class="px-6 py-4 border-t border-surface-200">
                <div class="flex items-center justify-between">
                    <p class="text-xs text-gray-500">
                        Showing {{ $quotes->firstItem() }}&ndash;{{ $quotes->lastItem() }} of {{ $quotes->total() }} quotes
                    </p>
                    <div class="flex items-center gap-1">
                        @if($quotes->onFirstPage())
                            <span class="px-3 py-1.5 rounded-md text-xs text-gray-600 cursor-not-allowed">&laquo; Prev</span>
                        @else
                            <a href="{{ $quotes->previousPageUrl() }}" class="px-3 py-1.5 rounded-md text-xs text-gray-400 hover:text-white hover:bg-surface-200/50 transition">&laquo; Prev</a>
                        @endif

                        @foreach($quotes->getUrlRange(max(1, $quotes->currentPage() - 2), min($quotes->lastPage(), $quotes->currentPage() + 2)) as $page => $url)
                            @if($page == $quotes->currentPage())
                                <span class="px-3 py-1.5 rounded-md text-xs font-semibold bg-accent/15 text-accent border border-accent/20">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="px-3 py-1.5 rounded-md text-xs text-gray-500 hover:text-white hover:bg-surface-200/50 transition">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if($quotes->hasMorePages())
                            <a href="{{ $quotes->nextPageUrl() }}" class="px-3 py-1.5 rounded-md text-xs text-gray-400 hover:text-white hover:bg-surface-200/50 transition">Next &raquo;</a>
                        @else
                            <span class="px-3 py-1.5 rounded-md text-xs text-gray-600 cursor-not-allowed">Next &raquo;</span>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
