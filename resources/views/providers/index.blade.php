@extends('layouts.app')

@section('heading', 'Providers')
@section('subheading', $providers->total() . ' partners across Peru')

@push('actions')
    <a href="{{ route('providers.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-accent hover:bg-accent-light text-surface font-semibold text-sm rounded-lg transition-all duration-200">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
        </svg>
        New Provider
    </a>
@endpush

@section('content')
    {{-- Filters --}}
    <div class="mb-6" x-data="{ filtersOpen: {{ request()->hasAny(['type', 'search']) ? 'true' : 'false' }} }">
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

            @if(request()->hasAny(['type', 'search']))
                <a href="{{ route('providers.index') }}" class="text-xs text-accent hover:text-accent-light transition">Clear filters</a>
            @endif
        </div>

        <form method="GET" action="{{ route('providers.index') }}"
              x-show="filtersOpen" x-collapse x-cloak
              class="flex flex-wrap items-end gap-4 p-4 bg-surface-50 border border-surface-200 rounded-xl">

            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">Search</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Name or location..."
                       class="w-full px-3 py-2 bg-surface border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:border-accent focus:outline-none transition">
            </div>

            <div class="w-48">
                <label class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">Type</label>
                <select name="type"
                        class="w-full px-3 py-2 bg-surface border border-surface-200 rounded-lg text-sm text-white focus:border-accent focus:outline-none transition">
                    <option value="">All Types</option>
                    @foreach(['hotel', 'transport', 'activity', 'guide', 'restaurant'] as $type)
                        <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit"
                    class="px-4 py-2 bg-accent hover:bg-accent-light text-surface font-semibold text-sm rounded-lg transition">
                Apply
            </button>
        </form>
    </div>

    {{-- Provider Grid --}}
    @if($providers->isEmpty())
        <div class="flex flex-col items-center justify-center py-20 text-center">
            <div class="w-16 h-16 rounded-2xl bg-surface-50 border border-surface-200 flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3H21m-3.75 3H21" />
                </svg>
            </div>
            <h3 class="font-display text-lg text-white mb-1">No providers found</h3>
            <p class="text-sm text-gray-500 mb-4">
                @if(request()->hasAny(['type', 'search']))
                    Try adjusting your filters.
                @else
                    Add your first provider to get started.
                @endif
            </p>
            <a href="{{ route('providers.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-accent hover:bg-accent-light text-surface font-semibold text-sm rounded-lg transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add Provider
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach($providers as $provider)
                <a href="{{ route('providers.show', $provider) }}"
                   class="group block bg-surface-50 border border-surface-200 rounded-xl overflow-hidden hover:border-accent/30 transition-all duration-300 hover:shadow-lg hover:shadow-accent/5">

                    {{-- Image or placeholder --}}
                    @if($provider->image_url)
                        <div class="h-40 overflow-hidden">
                            <img src="{{ $provider->image_url }}" alt="{{ $provider->name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                    @else
                        <div class="h-2 bg-gradient-to-r
                            {{ $provider->type === 'hotel' ? 'from-purple-500/40 to-purple-600/20' : '' }}
                            {{ $provider->type === 'transport' ? 'from-blue-500/40 to-blue-600/20' : '' }}
                            {{ $provider->type === 'activity' ? 'from-green-500/40 to-green-600/20' : '' }}
                            {{ $provider->type === 'guide' ? 'from-pink-500/40 to-pink-600/20' : '' }}
                            {{ $provider->type === 'restaurant' ? 'from-amber-500/40 to-amber-600/20' : '' }}
                        "></div>
                    @endif

                    <div class="p-5">
                        {{-- Header --}}
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex-1 min-w-0">
                                <h3 class="font-display text-base font-semibold text-white truncate group-hover:text-accent transition-colors">
                                    {{ $provider->name }}
                                </h3>
                                @if($provider->location)
                                    <p class="text-xs text-gray-500 mt-0.5 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                        </svg>
                                        {{ $provider->location }}{{ $provider->region ? ', ' . $provider->region : '' }}
                                    </p>
                                @endif
                            </div>
                            <span class="badge-{{ $provider->type === 'hotel' ? 'accommodation' : $provider->type }} text-xs px-2 py-0.5 rounded-full font-medium ml-2 flex-shrink-0">
                                {{ ucfirst($provider->type) }}
                            </span>
                        </div>

                        {{-- Rating --}}
                        @if($provider->rating)
                            <div class="flex items-center gap-1 mb-3">
                                @php
                                    $ratingNum = is_numeric($provider->rating) ? (float)$provider->rating : 0;
                                    $fullStars = floor($ratingNum);
                                    $halfStar = ($ratingNum - $fullStars) >= 0.5;
                                @endphp
                                @for($i = 0; $i < 5; $i++)
                                    @if($i < $fullStars)
                                        <svg class="w-3.5 h-3.5 text-accent" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    @elseif($halfStar && $i === $fullStars)
                                        <svg class="w-3.5 h-3.5 text-accent" fill="currentColor" viewBox="0 0 20 20">
                                            <defs><clipPath id="half-{{ $provider->id }}"><rect x="0" y="0" width="10" height="20"/></clipPath></defs>
                                            <path clip-path="url(#half-{{ $provider->id }})" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                            <path fill="#383e54" d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    @else
                                        <svg class="w-3.5 h-3.5 text-surface-300" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                    @endif
                                @endfor
                                <span class="text-xs text-gray-500 ml-1">{{ $provider->rating }}</span>
                            </div>
                        @endif

                        {{-- Footer --}}
                        <div class="flex items-center justify-between pt-3 border-t border-surface-200">
                            <div class="flex items-center gap-1 text-xs text-gray-500">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z" />
                                </svg>
                                {{ $provider->services_count }} {{ Str::plural('service', $provider->services_count) }}
                            </div>

                            @if($provider->contact_email || $provider->contact_phone)
                                <div class="flex items-center gap-2">
                                    @if($provider->contact_email)
                                        <span class="text-gray-600 hover:text-accent transition" title="{{ $provider->contact_email }}">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                            </svg>
                                        </span>
                                    @endif
                                    @if($provider->contact_phone)
                                        <span class="text-gray-600 hover:text-accent transition" title="{{ $provider->contact_phone }}">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                            </svg>
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($providers->hasPages())
            <div class="mt-8 flex justify-center">
                {{ $providers->withQueryString()->links() }}
            </div>
        @endif
    @endif
@endsection
