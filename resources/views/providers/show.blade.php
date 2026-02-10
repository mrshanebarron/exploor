@extends('layouts.app')

@section('heading', $provider->name)
@section('subheading', ucfirst($provider->type) . ($provider->location ? ' — ' . $provider->location : ''))

@push('actions')
    <a href="{{ route('providers.edit', $provider) }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-surface-50 border border-surface-200 hover:border-accent/30 text-gray-300 hover:text-white font-medium text-sm rounded-lg transition-all duration-200">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
        </svg>
        Edit
    </a>

    <form method="POST" action="{{ route('providers.destroy', $provider) }}"
          onsubmit="return confirm('Delete this provider and all associated services?')">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="inline-flex items-center gap-2 px-4 py-2 bg-surface-50 border border-red-500/20 hover:border-red-500/40 text-red-400 hover:text-red-300 font-medium text-sm rounded-lg transition-all duration-200">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
            </svg>
            Delete
        </button>
    </form>
@endpush

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Main Info --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Image --}}
            @if($provider->image_url)
                <div class="rounded-xl overflow-hidden border border-surface-200 h-64">
                    <img src="{{ $provider->image_url }}" alt="{{ $provider->name }}"
                         class="w-full h-full object-cover">
                </div>
            @endif

            {{-- Details Card --}}
            <div class="bg-surface-50 border border-surface-200 rounded-xl p-6">
                <div class="flex items-center gap-3 mb-5">
                    <span class="badge-{{ $provider->type === 'hotel' ? 'accommodation' : $provider->type }} text-xs px-2.5 py-1 rounded-full font-medium">
                        {{ ucfirst($provider->type) }}
                    </span>

                    @if($provider->rating)
                        <div class="flex items-center gap-1">
                            @php
                                $ratingNum = is_numeric($provider->rating) ? (float)$provider->rating : 0;
                                $fullStars = floor($ratingNum);
                            @endphp
                            @for($i = 0; $i < 5; $i++)
                                <svg class="w-4 h-4 {{ $i < $fullStars ? 'text-accent' : 'text-surface-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            @endfor
                            <span class="text-sm text-gray-400 ml-1">{{ $provider->rating }}</span>
                        </div>
                    @endif

                    @if(!$provider->is_active)
                        <span class="text-xs px-2 py-0.5 rounded-full bg-red-500/10 text-red-400 border border-red-500/20 font-medium">Inactive</span>
                    @endif
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4">
                    @if($provider->location)
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Location</dt>
                            <dd class="text-sm text-white">{{ $provider->location }}</dd>
                        </div>
                    @endif

                    @if($provider->region)
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Region</dt>
                            <dd class="text-sm text-white">{{ $provider->region }}</dd>
                        </div>
                    @endif

                    @if($provider->contact_name)
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Contact</dt>
                            <dd class="text-sm text-white">{{ $provider->contact_name }}</dd>
                        </div>
                    @endif

                    @if($provider->contact_email)
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Email</dt>
                            <dd class="text-sm">
                                <a href="mailto:{{ $provider->contact_email }}" class="text-accent hover:text-accent-light transition">
                                    {{ $provider->contact_email }}
                                </a>
                            </dd>
                        </div>
                    @endif

                    @if($provider->contact_phone)
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Phone</dt>
                            <dd class="text-sm">
                                <a href="tel:{{ $provider->contact_phone }}" class="text-accent hover:text-accent-light transition">
                                    {{ $provider->contact_phone }}
                                </a>
                            </dd>
                        </div>
                    @endif

                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-1">Added</dt>
                        <dd class="text-sm text-gray-400">{{ $provider->created_at->format('M d, Y') }}</dd>
                    </div>
                </dl>

                @if($provider->notes)
                    <div class="mt-5 pt-5 border-t border-surface-200">
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-2">Notes</dt>
                        <dd class="text-sm text-gray-300 leading-relaxed whitespace-pre-line">{{ $provider->notes }}</dd>
                    </div>
                @endif
            </div>

            {{-- Services Table --}}
            <div class="bg-surface-50 border border-surface-200 rounded-xl overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-surface-200">
                    <h3 class="font-display text-base font-semibold text-white">
                        Services
                        <span class="text-sm font-body font-normal text-gray-500 ml-1">({{ $provider->services->count() }})</span>
                    </h3>
                    <a href="{{ route('services.create', ['provider_id' => $provider->id]) }}"
                       class="inline-flex items-center gap-1.5 text-xs text-accent hover:text-accent-light font-medium transition">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Add Service
                    </a>
                </div>

                @if($provider->services->isEmpty())
                    <div class="px-6 py-10 text-center">
                        <p class="text-sm text-gray-500">No services yet.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="border-b border-surface-200">
                                    <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider px-6 py-3">Service</th>
                                    <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider px-4 py-3">Type</th>
                                    <th class="text-right text-xs font-medium text-gray-500 uppercase tracking-wider px-4 py-3">Cost</th>
                                    <th class="text-right text-xs font-medium text-gray-500 uppercase tracking-wider px-4 py-3">Sell</th>
                                    <th class="text-right text-xs font-medium text-gray-500 uppercase tracking-wider px-4 py-3">Margin</th>
                                    <th class="text-left text-xs font-medium text-gray-500 uppercase tracking-wider px-4 py-3">Duration</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-surface-200">
                                @foreach($provider->services as $service)
                                    <tr class="hover:bg-surface-100/50 transition-colors">
                                        <td class="px-6 py-3">
                                            <a href="{{ route('services.edit', $service) }}" class="text-sm text-white hover:text-accent transition font-medium">
                                                {{ $service->name }}
                                            </a>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="badge-{{ $service->type }} text-xs px-2 py-0.5 rounded-full">
                                                {{ ucfirst($service->type) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right text-sm text-gray-400 font-mono">
                                            ${{ number_format($service->cost_price, 2) }}
                                        </td>
                                        <td class="px-4 py-3 text-right text-sm text-white font-mono">
                                            ${{ number_format($service->sell_price, 2) }}
                                        </td>
                                        <td class="px-4 py-3 text-right">
                                            @php $margin = $service->margin_percent; @endphp
                                            <span class="text-sm font-mono {{ $margin >= 20 ? 'text-green-400' : ($margin >= 10 ? 'text-yellow-400' : 'text-red-400') }}">
                                                {{ $margin }}%
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-400">
                                            {{ $service->duration ?? '—' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            @if($provider->services->count() > 1)
                                <tfoot>
                                    <tr class="border-t border-surface-300 bg-surface-100/30">
                                        <td class="px-6 py-3 text-sm font-semibold text-gray-400" colspan="2">Totals</td>
                                        <td class="px-4 py-3 text-right text-sm text-gray-400 font-mono font-semibold">
                                            ${{ number_format($provider->services->sum('cost_price'), 2) }}
                                        </td>
                                        <td class="px-4 py-3 text-right text-sm text-white font-mono font-semibold">
                                            ${{ number_format($provider->services->sum('sell_price'), 2) }}
                                        </td>
                                        <td class="px-4 py-3 text-right text-sm font-mono font-semibold text-accent">
                                            {{ $provider->margin }}%
                                        </td>
                                        <td class="px-4 py-3"></td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            {{-- Quick Stats --}}
            <div class="bg-surface-50 border border-surface-200 rounded-xl p-5">
                <h4 class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-4">Overview</h4>
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-400">Services</span>
                        <span class="text-sm font-semibold text-white">{{ $provider->services->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-400">Total Cost</span>
                        <span class="text-sm font-mono text-gray-400">${{ number_format($provider->services->sum('cost_price'), 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-400">Total Revenue</span>
                        <span class="text-sm font-mono text-white">${{ number_format($provider->services->sum('sell_price'), 2) }}</span>
                    </div>
                    <div class="pt-3 border-t border-surface-200 flex items-center justify-between">
                        <span class="text-sm text-gray-400">Avg. Margin</span>
                        <span class="text-sm font-mono font-semibold text-accent">{{ $provider->margin }}%</span>
                    </div>
                </div>
            </div>

            {{-- Contact Card --}}
            @if($provider->contact_name || $provider->contact_email || $provider->contact_phone)
                <div class="bg-surface-50 border border-surface-200 rounded-xl p-5">
                    <h4 class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-4">Contact</h4>
                    <div class="space-y-3">
                        @if($provider->contact_name)
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-accent/10 border border-accent/20 flex items-center justify-center flex-shrink-0">
                                    <span class="text-xs font-semibold text-accent">{{ substr($provider->contact_name, 0, 1) }}</span>
                                </div>
                                <span class="text-sm text-white">{{ $provider->contact_name }}</span>
                            </div>
                        @endif

                        @if($provider->contact_email)
                            <a href="mailto:{{ $provider->contact_email }}"
                               class="flex items-center gap-3 text-sm text-gray-400 hover:text-accent transition group">
                                <svg class="w-4 h-4 text-gray-600 group-hover:text-accent transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                                </svg>
                                {{ $provider->contact_email }}
                            </a>
                        @endif

                        @if($provider->contact_phone)
                            <a href="tel:{{ $provider->contact_phone }}"
                               class="flex items-center gap-3 text-sm text-gray-400 hover:text-accent transition group">
                                <svg class="w-4 h-4 text-gray-600 group-hover:text-accent transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                </svg>
                                {{ $provider->contact_phone }}
                            </a>
                        @endif
                    </div>
                </div>
            @endif

            {{-- Back Link --}}
            <a href="{{ route('providers.index') }}"
               class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-white transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                </svg>
                All Providers
            </a>
        </div>
    </div>
@endsection
