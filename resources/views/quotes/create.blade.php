@extends('layouts.app')

@section('heading', 'New Quote')
@section('subheading', 'Create a new trip proposal')

@section('content')
<div class="max-w-3xl">

    <form method="POST" action="{{ route('quotes.store') }}" class="space-y-6">
        @csrf

        {{-- Client Information --}}
        <div class="bg-surface-50 border border-surface-200 rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-surface-200">
                <h3 class="font-display text-base font-semibold text-white">Client Information</h3>
                <p class="text-xs text-gray-500 mt-0.5">Who is this trip for?</p>
            </div>
            <div class="p-6 space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- Client Name --}}
                    <div>
                        <label for="client_name" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Client Name <span class="text-red-400">*</span></label>
                        <input type="text"
                               id="client_name"
                               name="client_name"
                               value="{{ old('client_name') }}"
                               required
                               class="w-full px-4 py-2.5 rounded-lg bg-surface-50 border border-surface-200 text-gray-200 text-sm placeholder-gray-600 focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition"
                               placeholder="John & Jane Smith">
                        @error('client_name')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Client Email --}}
                    <div>
                        <label for="client_email" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Email</label>
                        <input type="email"
                               id="client_email"
                               name="client_email"
                               value="{{ old('client_email') }}"
                               class="w-full px-4 py-2.5 rounded-lg bg-surface-50 border border-surface-200 text-gray-200 text-sm placeholder-gray-600 focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition"
                               placeholder="john@example.com">
                        @error('client_email')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Client Phone --}}
                    <div>
                        <label for="client_phone" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Phone</label>
                        <input type="text"
                               id="client_phone"
                               name="client_phone"
                               value="{{ old('client_phone') }}"
                               class="w-full px-4 py-2.5 rounded-lg bg-surface-50 border border-surface-200 text-gray-200 text-sm placeholder-gray-600 focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition"
                               placeholder="+1 555 123 4567">
                        @error('client_phone')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Client Country --}}
                    <div>
                        <label for="client_country" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Country</label>
                        <input type="text"
                               id="client_country"
                               name="client_country"
                               value="{{ old('client_country') }}"
                               class="w-full px-4 py-2.5 rounded-lg bg-surface-50 border border-surface-200 text-gray-200 text-sm placeholder-gray-600 focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition"
                               placeholder="United States">
                        @error('client_country')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- Trip Details --}}
        <div class="bg-surface-50 border border-surface-200 rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-surface-200">
                <h3 class="font-display text-base font-semibold text-white">Trip Details</h3>
                <p class="text-xs text-gray-500 mt-0.5">Dates, travelers, and style preferences</p>
            </div>
            <div class="p-6 space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- Start Date --}}
                    <div>
                        <label for="start_date" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Start Date</label>
                        <input type="date"
                               id="start_date"
                               name="start_date"
                               value="{{ old('start_date') }}"
                               class="w-full px-4 py-2.5 rounded-lg bg-surface-50 border border-surface-200 text-gray-200 text-sm focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition">
                        @error('start_date')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- End Date --}}
                    <div>
                        <label for="end_date" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">End Date</label>
                        <input type="date"
                               id="end_date"
                               name="end_date"
                               value="{{ old('end_date') }}"
                               class="w-full px-4 py-2.5 rounded-lg bg-surface-50 border border-surface-200 text-gray-200 text-sm focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition">
                        @error('end_date')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Adults --}}
                    <div>
                        <label for="adults" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Adults</label>
                        <input type="number"
                               id="adults"
                               name="adults"
                               value="{{ old('adults', 2) }}"
                               min="1"
                               class="w-full px-4 py-2.5 rounded-lg bg-surface-50 border border-surface-200 text-gray-200 text-sm focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition">
                        @error('adults')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Children --}}
                    <div>
                        <label for="children" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Children</label>
                        <input type="number"
                               id="children"
                               name="children"
                               value="{{ old('children', 0) }}"
                               min="0"
                               class="w-full px-4 py-2.5 rounded-lg bg-surface-50 border border-surface-200 text-gray-200 text-sm focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition">
                        @error('children')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Trip Style --}}
                <div>
                    <label for="trip_style" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Trip Style</label>
                    <select id="trip_style"
                            name="trip_style"
                            class="w-full px-4 py-2.5 rounded-lg bg-surface-50 border border-surface-200 text-gray-200 text-sm focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition appearance-none cursor-pointer">
                        <option value="">Select a style...</option>
                        <option value="luxury" {{ old('trip_style') === 'luxury' ? 'selected' : '' }}>Luxury</option>
                        <option value="adventure" {{ old('trip_style') === 'adventure' ? 'selected' : '' }}>Adventure</option>
                        <option value="cultural" {{ old('trip_style') === 'cultural' ? 'selected' : '' }}>Cultural</option>
                        <option value="family" {{ old('trip_style') === 'family' ? 'selected' : '' }}>Family</option>
                        <option value="honeymoon" {{ old('trip_style') === 'honeymoon' ? 'selected' : '' }}>Honeymoon</option>
                    </select>
                    @error('trip_style')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Notes --}}
        <div class="bg-surface-50 border border-surface-200 rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-surface-200">
                <h3 class="font-display text-base font-semibold text-white">Notes</h3>
            </div>
            <div class="p-6 space-y-5">
                {{-- Client Notes --}}
                <div>
                    <label for="client_notes" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Client Notes</label>
                    <p class="text-[10px] text-gray-600 mb-2">Preferences, dietary requirements, special requests from the client</p>
                    <textarea id="client_notes"
                              name="client_notes"
                              rows="3"
                              class="w-full px-4 py-2.5 rounded-lg bg-surface-50 border border-surface-200 text-gray-200 text-sm placeholder-gray-600 focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition resize-y"
                              placeholder="Allergic to shellfish, prefers early morning tours...">{{ old('client_notes') }}</textarea>
                    @error('client_notes')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Internal Notes --}}
                <div>
                    <label for="internal_notes" class="block text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1.5">Internal Notes</label>
                    <p class="text-[10px] text-gray-600 mb-2">Private notes for the team &mdash; never shown to client</p>
                    <textarea id="internal_notes"
                              name="internal_notes"
                              rows="3"
                              class="w-full px-4 py-2.5 rounded-lg bg-surface-50 border border-surface-200 text-gray-200 text-sm placeholder-gray-600 focus:border-accent focus:outline-none focus:ring-1 focus:ring-accent/30 transition resize-y"
                              placeholder="Referred by agency X, high-value repeat client...">{{ old('internal_notes') }}</textarea>
                    @error('internal_notes')
                        <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('quotes.index') }}" class="text-sm text-gray-500 hover:text-gray-300 transition">
                &larr; Back to Quotes
            </a>
            <button type="submit"
                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-lg bg-accent hover:bg-accent-dark text-surface font-semibold text-sm transition-all duration-200 shadow-lg shadow-accent/20 hover:shadow-accent/30">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Create Quote
            </button>
        </div>

    </form>
</div>
@endsection
