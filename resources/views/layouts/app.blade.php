<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Exploor') — Travel Reservation System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        surface: { DEFAULT: '#0f1117', 50: '#1a1d27', 100: '#242836', 200: '#2e3345', 300: '#383e54' },
                        accent: { DEFAULT: '#c8956c', light: '#daa88a', dark: '#a67a55', muted: '#8b6b4a' },
                        peru: { emerald: '#2d6a4f', teal: '#1b4d3e', gold: '#c8956c', sand: '#daa88a', terracotta: '#c44536' },
                    },
                    fontFamily: {
                        display: ['Playfair Display', 'serif'],
                        body: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        body { background: #0f1117; }
        .scrollbar-thin::-webkit-scrollbar { width: 6px; }
        .scrollbar-thin::-webkit-scrollbar-track { background: #1a1d27; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: #383e54; border-radius: 3px; }
        .scrollbar-thin::-webkit-scrollbar-thumb:hover { background: #c8956c; }
        .service-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .service-card:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(200, 149, 108, 0.15); }
        .day-column { min-height: 200px; }
        .drag-ghost { opacity: 0.5; }
        .drag-chosen { box-shadow: 0 0 0 2px #c8956c; }
        .badge-transport { background: rgba(59, 130, 246, 0.15); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.3); }
        .badge-accommodation { background: rgba(168, 85, 247, 0.15); color: #d8b4fe; border: 1px solid rgba(168, 85, 247, 0.3); }
        .badge-activity { background: rgba(34, 197, 94, 0.15); color: #86efac; border: 1px solid rgba(34, 197, 94, 0.3); }
        .badge-meal { background: rgba(251, 191, 36, 0.15); color: #fde68a; border: 1px solid rgba(251, 191, 36, 0.3); }
        .badge-guide { background: rgba(244, 114, 182, 0.15); color: #f9a8d4; border: 1px solid rgba(244, 114, 182, 0.3); }
        .status-draft { background: rgba(156, 163, 175, 0.15); color: #d1d5db; }
        .status-sent { background: rgba(59, 130, 246, 0.15); color: #93c5fd; }
        .status-accepted { background: rgba(34, 197, 94, 0.15); color: #86efac; }
        .status-rejected { background: rgba(239, 68, 68, 0.15); color: #fca5a5; }
        .status-converted { background: rgba(200, 149, 108, 0.15); color: #daa88a; }
        .status-pending { background: rgba(251, 191, 36, 0.15); color: #fde68a; }
        .status-confirmed { background: rgba(34, 197, 94, 0.15); color: #86efac; }
        .status-in_progress { background: rgba(59, 130, 246, 0.15); color: #93c5fd; }
        .status-completed { background: rgba(168, 85, 247, 0.15); color: #d8b4fe; }
        .status-cancelled { background: rgba(239, 68, 68, 0.15); color: #fca5a5; }
    </style>
    @stack('styles')
</head>
<body class="bg-surface text-gray-200 font-body antialiased min-h-screen" x-data="{ sidebarOpen: true, mobileMenu: false }">

    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="fixed inset-y-0 left-0 z-40 flex flex-col bg-surface-50 border-r border-surface-200 transition-all duration-300"
               :class="sidebarOpen ? 'w-64' : 'w-20'">

            {{-- Logo --}}
            <div class="flex items-center h-16 px-4 border-b border-surface-200">
                <div class="flex items-center gap-3 overflow-hidden">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-peru-emerald to-peru-teal flex items-center justify-center flex-shrink-0">
                        <svg class="w-6 h-6 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498l4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 00-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z" />
                        </svg>
                    </div>
                    <div x-show="sidebarOpen" x-transition class="whitespace-nowrap">
                        <h1 class="font-display text-lg font-bold text-white tracking-wide">Exploor</h1>
                        <p class="text-xs text-gray-500 -mt-0.5">Tailor-Made Tours</p>
                    </div>
                </div>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 py-4 px-3 space-y-1 overflow-y-auto scrollbar-thin">
                @php
                    $navItems = [
                        ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z'],
                        ['route' => 'quotes.index', 'label' => 'Quotes', 'icon' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
                        ['route' => 'providers.index', 'label' => 'Providers', 'icon' => 'M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3H21m-3.75 3H21'],
                        ['route' => 'services.index', 'label' => 'Services', 'icon' => 'M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z'],
                        ['route' => 'reservations.index', 'label' => 'Reservations', 'icon' => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008zM9.75 15h.008v.008H9.75V15zm0 2.25h.008v.008H9.75v-.008zM7.5 15h.008v.008H7.5V15zm0 2.25h.008v.008H7.5v-.008zm6.75-4.5h.008v.008h-.008v-.008zm0 2.25h.008v.008h-.008V15zm0 2.25h.008v.008h-.008v-.008zm2.25-4.5h.008v.008H16.5v-.008zm0 2.25h.008v.008H16.5V15z'],
                    ];
                @endphp

                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-200 group
                              {{ request()->routeIs($item['route'] . '*') ? 'bg-accent/10 text-accent border border-accent/20' : 'text-gray-400 hover:text-white hover:bg-surface-100' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                        </svg>
                        <span x-show="sidebarOpen" x-transition class="text-sm font-medium">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            {{-- Collapse button --}}
            <div class="p-3 border-t border-surface-200">
                <button @click="sidebarOpen = !sidebarOpen"
                        class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg text-gray-500 hover:text-white hover:bg-surface-100 transition">
                    <svg class="w-5 h-5 transition-transform" :class="sidebarOpen ? '' : 'rotate-180'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.75 19.5l-7.5-7.5 7.5-7.5m-6 15L5.25 12l7.5-7.5" />
                    </svg>
                    <span x-show="sidebarOpen" x-transition class="text-xs">Collapse</span>
                </button>
            </div>
        </aside>

        {{-- Main Content --}}
        <main class="flex-1 transition-all duration-300" :class="sidebarOpen ? 'ml-64' : 'ml-20'">
            {{-- Top Bar --}}
            <header class="sticky top-0 z-30 h-16 bg-surface-50/80 backdrop-blur-xl border-b border-surface-200 flex items-center justify-between px-6">
                <div>
                    <h2 class="font-display text-lg font-semibold text-white">@yield('heading', 'Dashboard')</h2>
                    @hasSection('subheading')
                        <p class="text-xs text-gray-500 -mt-0.5">@yield('subheading')</p>
                    @endif
                </div>
                <div class="flex items-center gap-4">
                    @stack('actions')
                    <div class="flex items-center gap-2 text-sm text-gray-400">
                        <div class="w-8 h-8 rounded-full bg-peru-emerald/20 border border-peru-emerald/30 flex items-center justify-center">
                            <span class="text-xs font-semibold text-peru-emerald">{{ substr(auth()->user()->name ?? 'C', 0, 1) }}</span>
                        </div>
                        <span class="hidden sm:block">{{ auth()->user()->name ?? 'Carlos' }}</span>
                    </div>
                </div>
            </header>

            {{-- Page Content --}}
            <div class="p-6">
                @if (session('success'))
                    <div class="mb-4 px-4 py-3 rounded-lg bg-green-500/10 border border-green-500/20 text-green-400 text-sm" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 px-4 py-3 rounded-lg bg-red-500/10 border border-red-500/20 text-red-400 text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
