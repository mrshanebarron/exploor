@extends('layouts.app')

@section('heading', 'Services')
@section('subheading', $services->total() . ' services across ' . $providers->count() . ' providers')

@push('actions')
    <a href="{{ route('services.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-accent hover:bg-accent-light text-surface font-semibold text-sm rounded-lg transition-all duration-200">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        New Service
    </a>
@endpush

@section('content')
    {{-- Filters --}}
    <div class="mb-6" x-data="{ filtersOpen: {{ request()->hasAny(['type', 'provider_id', 'search']) ? 'true' : 'false' }} }">
        <div class="flex items-center justify-between mb-4">
            <button @click="filtersOpen = !filtersOpen"
                    class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-white transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z" />
                </svg>
                Filters
                <svg class="w-3 h-3 transition-transform" :class="filtersOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            @if(request()->hasAny(['type', 'provider_id', 'search']))
                <a href="{{ route('services.index') }}" class="text-xs text-accent hover:text-accent-light transition">Clear filters</a>
            @endif
        </div>

        <form method="GET" action="{{ route('services.index') }}"
              x-show="filtersOpen" x-collapse x-cloak
              class="flex flex-wrap items-end gap-4 p-4 bg-surface-50 border border-surface-200 rounded-xl">

            <div class="flex-1 min-w-[180px]">
                <label class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">Search</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Name or description..."
                       class="w-full px-3 py-2 bg-surface border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:border-accent focus:outline-none transition">
            </div>

            <div class="w-44">
                <label class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">Type</label>
                <select name="type"
                        class="w-full px-3 py-2 bg-surface border border-surface-200 rounded-lg text-sm text-white focus:border-accent focus:outline-none transition">
                    <option value="">All Types</option>
                    @foreach(['accommodation', 'transport', 'activity', 'meal', 'guide'] as $type)
                        <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="w-52">
                <label class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">Provider</label>
                <select name="provider_id"
                        class="w-full px-3 py-2 bg-surface border border-surface-200 rounded-lg text-sm text-white focus:border-accent focus:outline-none transition">
                    <option value="">All Providers</option>
                    @foreach($providers as $provider)
                        <option value="{{ $provider->id }}" {{ request('provider_id') == $provider->id ? 'selected' : '' }}>{{ $provider->name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit"
                    class="px-4 py-2 bg-accent hover:bg-accent-light text-surface font-semibold text-sm rounded-lg transition">
                Apply
            </button>
        </form>
    </div>

    {{-- Services Table --}}
    @if($services->isEmpty())
        <div class="flex flex-col items-center justify-center py-20 text-center">
            <div class="w-16 h-16 rounded-2xl bg-surface-50 border border-surface-200 flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z" />
                </svg>
            </div>
            <h3 class="font-display text-lg text-white mb-1">No services found</h3>
            <p class="text-sm text-gray-500 mb-4">
                @if(request()->hasAny(['type', 'provider_id', 'search']))
                    Try adjusting your filters.
                @else
                    Add your first service to get started.
                @endif
            </p>
            <a href="{{ route('services.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-accent hover:bg-accent-light text-surface font-semibold text-sm rounded-lg transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Service
            </a>
        </div>
    @else
        <div class="bg-surface-50 border border-surface-200 rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-surface-200">
                            <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider px-5 py-3">Service</th>
                            <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider px-4 py-3">Type</th>
                            <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider px-4 py-3">Provider</th>
                            <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider px-4 py-3">Location</th>
                            <th class="text-right text-xs font-medium text-gray-500 uppercase tracking-wider px-4 py-3">Cost</th>
                            <th class="text-right text-xs font-medium text-gray-500 uppercase tracking-wider px-4 py-3">Sell</th>
                            <th class="text-right text-xs font-medium text-gray-500 uppercase tracking-wider px-4 py-3">Margin</th>
                            <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider px-4 py-3">Duration</th>
                            <th class="text-center text-xs font-medium text-gray-500 uppercase tracking-wider px-4 py-3">Pax</th>
                            <th class="text-center text-xs font-medium text-gray-500 uppercase tracking-wider px-4 py-3">Active</th>
                            <th class="text-right text-xs font-medium text-gray-500 uppercase tracking-wider px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-200">
                        @foreach($services as $service)
                            <tr class="hover:bg-surface-100/50 transition-colors group">
                                {{-- Name --}}
                                <td class="px-5 py-3">
                                    <span class="text-sm text-white font-medium">{{ $service->name }}</span>
                                </td>

                                {{-- Type --}}
                                <td class="px-4 py-3">
                                    <span class="badge-{{ $service->type }} text-xs px-2 py-0.5 rounded-full font-medium">
                                        {{ ucfirst($service->type) }}
                                    </span>
                                </td>

                                {{-- Provider --}}
                                <td class="px-4 py-3">
                                    @if($service->provider)
                                        <a href="{{ route('providers.show', $service->provider) }}"
                                           class="text-sm text-gray-400 hover:text-accent transition">
                                            {{ $service->provider->name }}
                                        </a>
                                    @else
                                        <span class="text-sm text-gray-600">--</span>
                                    @endif
                                </td>

                                {{-- Location --}}
                                <td class="px-4 py-3 text-sm text-gray-500">
                                    {{ $service->location ?? '--' }}
                                </td>

                                {{-- Cost --}}
                                <td class="px-4 py-3 text-right text-sm text-gray-400 font-mono">
                                    ${{ number_format($service->cost_price, 2) }}
                                </td>

                                {{-- Sell --}}
                                <td class="px-4 py-3 text-right text-sm text-white font-mono">
                                    ${{ number_format($service->sell_price, 2) }}
                                </td>

                                {{-- Margin --}}
                                <td class="px-4 py-3 text-right">
                                    @php $margin = $service->margin_percent; @endphp
                                    <span class="text-sm font-mono {{ $margin >= 20 ? 'text-green-400' : ($margin >= 10 ? 'text-yellow-400' : 'text-red-400') }}">
                                        {{ $margin }}%
                                    </span>
                                </td>

                                {{-- Duration --}}
                                <td class="px-4 py-3 text-sm text-gray-500">
                                    {{ $service->duration ?? '--' }}
                                </td>

                                {{-- Max Pax --}}
                                <td class="px-4 py-3 text-center text-sm text-gray-500">
                                    {{ $service->max_pax ?? '--' }}
                                </td>

                                {{-- Active --}}
                                <td class="px-4 py-3 text-center">
                                    @if($service->is_active)
                                        <span class="inline-block w-2 h-2 rounded-full bg-green-400" title="Active"></span>
                                    @else
                                        <span class="inline-block w-2 h-2 rounded-full bg-gray-600" title="Inactive"></span>
                                    @endif
                                </td>

                                {{-- Actions --}}
                                <td class="px-5 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <a href="{{ route('services.edit', $service) }}"
                                           class="text-gray-500 hover:text-accent transition" title="Edit">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                            </svg>
                                        </a>
                                        <form method="POST" action="{{ route('services.destroy', $service) }}"
                                              onsubmit="return confirm('Delete this service?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-gray-500 hover:text-red-400 transition" title="Delete">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if($services->hasPages())
            <div class="mt-8 flex justify-center">
                {{ $services->withQueryString()->links() }}
            </div>
        @endif
    @endif
@endsection
