<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $quote->client_name }} — Peru Itinerary | Exploor</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        surface: { DEFAULT: '#0f1117', 50: '#1a1d27', 100: '#242836', 200: '#2e3345' },
                        gold: { DEFAULT: '#c8956c', light: '#daa88a', dark: '#a67a55' },
                        forest: { DEFAULT: '#2d6a4f', light: '#40916c', dark: '#1b4d3e' },
                    },
                    fontFamily: {
                        display: ['Playfair Display', 'Georgia', 'serif'],
                        body: ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <style>
        body { background: #0f1117; }
        .day-section { visibility: hidden; }
        body.gsap-ready .day-section { visibility: hidden; }
        .ornament-line {
            background: linear-gradient(90deg, transparent, #c8956c, transparent);
        }
        .day-marker::before {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 1px;
            background: linear-gradient(180deg, #c8956c 0%, rgba(200, 149, 108, 0.1) 100%);
            transform: translateX(-50%);
            z-index: 0;
        }
        .item-card {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s ease;
        }
        .item-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(200, 149, 108, 0.08);
        }
        .includes-tag {
            background: rgba(45, 106, 79, 0.12);
            border: 1px solid rgba(45, 106, 79, 0.25);
            color: #86efac;
        }
        @media print {
            body { background: white !important; }
            .day-section { visibility: visible !important; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="font-body text-gray-300 antialiased min-h-screen">

    {{-- ===== HERO HEADER ===== --}}
    <header class="relative overflow-hidden">
        {{-- Background Texture --}}
        <div class="absolute inset-0 bg-gradient-to-b from-surface-50 via-surface to-surface"></div>
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: url('data:image/svg+xml,%3Csvg width=%2260%22 height=%2260%22 viewBox=%220 0 60 60%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cg fill=%22none%22 fill-rule=%22evenodd%22%3E%3Cg fill=%22%23c8956c%22 fill-opacity=%221%22%3E%3Cpath d=%22M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z%22/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>

        <div class="relative max-w-4xl mx-auto px-6 pt-16 pb-12">
            {{-- Brand --}}
            <div class="flex items-center gap-3 mb-12">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-forest to-forest-dark flex items-center justify-center border border-forest-light/20">
                    <svg class="w-6 h-6 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-display text-xl font-semibold text-white tracking-wide">Exploor</h2>
                    <p class="text-[11px] text-gold-dark uppercase tracking-[0.2em]">Tailor-Made Peru Tours</p>
                </div>
            </div>

            {{-- Title --}}
            <div class="mb-10">
                <p class="text-gold uppercase tracking-[0.25em] text-xs font-medium mb-3">Your Personalized Peru Journey</p>
                <h1 class="font-display text-4xl sm:text-5xl font-bold text-white leading-tight mb-4">
                    {{ $quote->client_name }}
                </h1>
                <div class="ornament-line h-px w-32 mt-6 mb-6"></div>
            </div>

            {{-- Trip Meta --}}
            <div class="flex flex-wrap gap-8">
                @if($quote->start_date && $quote->end_date)
                    <div>
                        <p class="text-[10px] text-gray-500 uppercase tracking-[0.2em] mb-1">Travel Dates</p>
                        <p class="text-white font-display text-lg">
                            {{ $quote->start_date->format('F j') }} &mdash; {{ $quote->end_date->format('F j, Y') }}
                        </p>
                    </div>
                @endif
                <div>
                    <p class="text-[10px] text-gray-500 uppercase tracking-[0.2em] mb-1">Duration</p>
                    <p class="text-white font-display text-lg">{{ $quote->days->count() }} Days</p>
                </div>
                <div>
                    <p class="text-[10px] text-gray-500 uppercase tracking-[0.2em] mb-1">Travelers</p>
                    <p class="text-white font-display text-lg">
                        {{ $quote->adults }} Adult{{ $quote->adults !== 1 ? 's' : '' }}@if($quote->children > 0), {{ $quote->children }} Child{{ $quote->children !== 1 ? 'ren' : '' }}@endif
                    </p>
                </div>
                @if($quote->trip_style)
                    <div>
                        <p class="text-[10px] text-gray-500 uppercase tracking-[0.2em] mb-1">Style</p>
                        <p class="text-white font-display text-lg capitalize">{{ $quote->trip_style }}</p>
                    </div>
                @endif
            </div>
        </div>
    </header>

    {{-- ===== ITINERARY DAYS ===== --}}
    <main class="max-w-4xl mx-auto px-6 py-16">

        @if($quote->client_notes)
            <div class="day-section mb-16 bg-surface-50 border border-surface-200 rounded-2xl p-8">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-gold/10 border border-gold/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-5 h-5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-display text-lg font-semibold text-white mb-2">A Note About Your Trip</h3>
                        <p class="text-gray-400 leading-relaxed">{{ $quote->client_notes }}</p>
                    </div>
                </div>
            </div>
        @endif

        <div class="space-y-0">
            @foreach($quote->days as $day)
                <div class="day-section relative pb-16 last:pb-0">

                    {{-- Connecting line between days --}}
                    @if(!$loop->last)
                        <div class="absolute left-6 top-20 bottom-0 w-px bg-gradient-to-b from-gold/20 to-transparent hidden sm:block"></div>
                    @endif

                    {{-- Day Header --}}
                    <div class="flex items-start gap-5 mb-8">
                        {{-- Day Number Circle --}}
                        <div class="relative flex-shrink-0">
                            <div class="w-12 h-12 rounded-full border-2 border-gold/40 bg-surface flex items-center justify-center">
                                <span class="font-display text-gold font-bold text-lg">{{ $day->day_number }}</span>
                            </div>
                        </div>

                        {{-- Day Title & Location --}}
                        <div class="pt-1">
                            <div class="flex items-baseline gap-3 flex-wrap">
                                <h2 class="font-display text-2xl sm:text-3xl font-bold text-white">
                                    {{ $day->title ?? 'Day ' . $day->day_number }}
                                </h2>
                            </div>
                            <div class="flex items-center gap-4 mt-1.5">
                                @if($day->date)
                                    <span class="text-gold/80 text-sm font-medium">{{ $day->date->format('l, F j') }}</span>
                                @endif
                                @if($day->location)
                                    <span class="flex items-center gap-1.5 text-gray-500 text-sm">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                        </svg>
                                        {{ $day->location }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Day Description --}}
                    @if($day->description)
                        <div class="ml-0 sm:ml-[68px] mb-6">
                            <p class="text-gray-400 leading-relaxed text-[15px]">{{ $day->description }}</p>
                        </div>
                    @endif

                    {{-- Day Items --}}
                    @if($day->items->count())
                        <div class="ml-0 sm:ml-[68px] space-y-4">
                            @foreach($day->items as $item)
                                <div class="item-card bg-surface-50 border border-surface-200 rounded-xl p-5 relative overflow-hidden">
                                    {{-- Accent bar --}}
                                    <div class="absolute left-0 top-0 bottom-0 w-1 rounded-l-xl
                                        @if($item->type === 'transport') bg-blue-500/60
                                        @elseif($item->type === 'accommodation') bg-purple-500/60
                                        @elseif($item->type === 'activity') bg-green-500/60
                                        @elseif($item->type === 'meal') bg-amber-500/60
                                        @elseif($item->type === 'guide') bg-pink-500/60
                                        @else bg-gray-500/60
                                        @endif
                                    "></div>

                                    <div class="flex items-start gap-4">
                                        {{-- Type Icon --}}
                                        <div class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0
                                            @if($item->type === 'transport') bg-blue-500/10 border border-blue-500/20
                                            @elseif($item->type === 'accommodation') bg-purple-500/10 border border-purple-500/20
                                            @elseif($item->type === 'activity') bg-green-500/10 border border-green-500/20
                                            @elseif($item->type === 'meal') bg-amber-500/10 border border-amber-500/20
                                            @elseif($item->type === 'guide') bg-pink-500/10 border border-pink-500/20
                                            @else bg-gray-500/10 border border-gray-500/20
                                            @endif
                                        ">
                                            @if($item->type === 'transport')
                                                {{-- Airplane / Vehicle --}}
                                                <svg class="w-5 h-5 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5" />
                                                </svg>
                                            @elseif($item->type === 'accommodation')
                                                {{-- Building / Bed --}}
                                                <svg class="w-5 h-5 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3H21m-3.75 3H21" />
                                                </svg>
                                            @elseif($item->type === 'activity')
                                                {{-- Compass / Hiking --}}
                                                <svg class="w-5 h-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                                                </svg>
                                            @elseif($item->type === 'meal')
                                                {{-- Utensils --}}
                                                <svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.871c1.355 0 2.697.056 4.024.166C17.155 8.51 18 9.473 18 10.608v2.513M15 8.25v-1.5m-6 1.5v-1.5m12 9.75l-1.5.75a3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0 3.354 3.354 0 00-3 0 3.354 3.354 0 01-3 0L3 16.5m15-3.379a48.474 48.474 0 00-6-.371c-2.032 0-4.034.126-6 .371m12 0c.39.049.777.102 1.163.16 1.07.16 1.837 1.094 1.837 2.175v5.169c0 .621-.504 1.125-1.125 1.125H4.125A1.125 1.125 0 013 20.625v-5.17c0-1.08.768-2.014 1.837-2.174A47.78 47.78 0 016 13.12M12.265 3.11a.375.375 0 11-.53 0L12 2.845l.265.265zm-3 0a.375.375 0 11-.53 0L9 2.845l.265.265zm6 0a.375.375 0 11-.53 0L15 2.845l.265.265z" />
                                                </svg>
                                            @elseif($item->type === 'guide')
                                                {{-- Person --}}
                                                <svg class="w-5 h-5 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                                </svg>
                                            @else
                                                <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                                                </svg>
                                            @endif
                                        </div>

                                        {{-- Item Content --}}
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-start justify-between gap-3">
                                                <div>
                                                    <h4 class="font-display text-lg font-semibold text-white leading-snug">{{ $item->name }}</h4>
                                                    @if($item->time_slot)
                                                        <p class="text-gold/70 text-xs font-medium uppercase tracking-wider mt-0.5">
                                                            @if($item->time_slot === 'full_day') Full Day
                                                            @else {{ ucfirst($item->time_slot) }}
                                                            @endif
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>

                                            @if($item->description)
                                                <p class="text-gray-400 text-sm leading-relaxed mt-2">{{ $item->description }}</p>
                                            @endif

                                            {{-- Includes from linked Service --}}
                                            @if($item->service && $item->service->includes)
                                                <div class="mt-3 pt-3 border-t border-surface-200">
                                                    <p class="text-[10px] text-gray-500 uppercase tracking-[0.15em] mb-2">Includes</p>
                                                    <div class="flex flex-wrap gap-1.5">
                                                        @foreach(preg_split('/[,\n]+/', $item->service->includes) as $include)
                                                            @if(trim($include))
                                                                <span class="includes-tag px-2.5 py-1 rounded-full text-[11px] font-medium">
                                                                    {{ trim($include) }}
                                                                </span>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Day separator ornament --}}
                    @if(!$loop->last)
                        <div class="ml-0 sm:ml-[68px] mt-12 flex items-center gap-4">
                            <div class="flex-1 h-px bg-gradient-to-r from-gold/15 to-transparent"></div>
                            <svg class="w-4 h-4 text-gold/25" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                            </svg>
                            <div class="flex-1 h-px bg-gradient-to-l from-gold/15 to-transparent"></div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </main>

    {{-- ===== PRICING SUMMARY ===== --}}
    @if($quote->total_price > 0)
    <section class="day-section max-w-4xl mx-auto px-6 pb-8">
        <div class="bg-surface-50 border border-gold/20 rounded-2xl overflow-hidden">
            <div class="px-8 py-5 border-b border-surface-200 bg-surface-100/30">
                <h3 class="font-display text-xl font-semibold text-white">Trip Investment</h3>
            </div>
            <div class="px-8 py-6">
                <div class="flex items-end justify-between">
                    <div class="space-y-2 text-sm text-gray-400">
                        <p>{{ $quote->days->count() }}-day tailor-made itinerary</p>
                        <p>{{ $quote->adults }} traveler{{ $quote->adults !== 1 ? 's' : '' }}{{ $quote->children > 0 ? ' + ' . $quote->children . ' child' . ($quote->children !== 1 ? 'ren' : '') : '' }}</p>
                        <p>All services, transfers, and accommodations included</p>
                    </div>
                    <div class="text-right">
                        <p class="text-[10px] text-gray-500 uppercase tracking-[0.2em] mb-1">Total</p>
                        <p class="font-display text-4xl font-bold text-gold">${{ number_format($quote->total_price, 0) }}</p>
                        <p class="text-xs text-gray-500 mt-1">USD per trip</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- ===== PRINT BUTTON (floating) ===== --}}
    <div class="no-print fixed bottom-6 right-6 z-50">
        <button onclick="window.print()"
                class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-gold hover:bg-gold-dark text-surface font-body font-semibold text-sm shadow-lg shadow-gold/25 transition-all hover:-translate-y-0.5">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0110.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0l.229 2.523a1.125 1.125 0 01-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0021 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 00-1.913-.247M6.34 18H5.25A2.25 2.25 0 013 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 011.913-.247m10.5 0a48.536 48.536 0 00-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5zm-3 0h.008v.008H15V10.5z" />
            </svg>
            Print Itinerary
        </button>
    </div>

    {{-- ===== FOOTER ===== --}}
    <footer class="border-t border-surface-200 mt-8">
        <div class="max-w-4xl mx-auto px-6 py-16 text-center">
            <div class="ornament-line h-px w-24 mx-auto mb-8"></div>

            <div class="flex items-center justify-center gap-3 mb-4">
                <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-forest to-forest-dark flex items-center justify-center border border-forest-light/20">
                    <svg class="w-5 h-5 text-gold" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z" />
                    </svg>
                </div>
            </div>

            <p class="font-display text-xl font-semibold text-white mb-1">Crafted by Exploor</p>
            <p class="text-gold/60 text-sm tracking-wide">Tailor-Made Peru Tours</p>

            <div class="flex flex-wrap justify-center gap-6 mt-6 text-sm text-gray-500">
                <span>info@exploor.pe</span>
                <span class="text-surface-200">|</span>
                <span>+51 984 000 000</span>
                <span class="text-surface-200">|</span>
                <span>Lima, Peru</span>
            </div>

            <p class="text-gray-600 text-xs mt-8">
                This itinerary was prepared exclusively for {{ $quote->client_name }}.
                All services are subject to availability and final confirmation.
            </p>
        </div>
    </footer>

    {{-- ===== GSAP SCROLL ANIMATIONS ===== --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.body.classList.add('gsap-ready');
            gsap.registerPlugin(ScrollTrigger);

            const sections = document.querySelectorAll('.day-section');

            sections.forEach(function(section, index) {
                // Check if already in viewport on load
                const rect = section.getBoundingClientRect();
                const inViewport = rect.top < window.innerHeight;

                if (inViewport) {
                    // Already visible — animate immediately with stagger
                    gsap.fromTo(section,
                        { autoAlpha: 0, y: 40 },
                        {
                            autoAlpha: 1,
                            y: 0,
                            duration: 0.8,
                            delay: index * 0.15,
                            ease: 'power3.out'
                        }
                    );
                } else {
                    // Below the fold — use ScrollTrigger
                    gsap.fromTo(section,
                        { autoAlpha: 0, y: 50 },
                        {
                            autoAlpha: 1,
                            y: 0,
                            duration: 0.9,
                            ease: 'power3.out',
                            scrollTrigger: {
                                trigger: section,
                                start: 'top 85%',
                                once: true
                            }
                        }
                    );
                }
            });

            // Animate item cards within each day with stagger
            sections.forEach(function(section) {
                const cards = section.querySelectorAll('.item-card');
                if (cards.length === 0) return;

                const rect = section.getBoundingClientRect();
                const inViewport = rect.top < window.innerHeight;

                if (inViewport) {
                    gsap.fromTo(cards,
                        { autoAlpha: 0, x: -20 },
                        {
                            autoAlpha: 1,
                            x: 0,
                            duration: 0.6,
                            stagger: 0.1,
                            delay: 0.4,
                            ease: 'power2.out'
                        }
                    );
                } else {
                    ScrollTrigger.create({
                        trigger: section,
                        start: 'top 80%',
                        once: true,
                        onEnter: function() {
                            gsap.fromTo(cards,
                                { autoAlpha: 0, x: -20 },
                                {
                                    autoAlpha: 1,
                                    x: 0,
                                    duration: 0.6,
                                    stagger: 0.1,
                                    ease: 'power2.out'
                                }
                            );
                        }
                    });
                }
            });
        });
    </script>

</body>
</html>
