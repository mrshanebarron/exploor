@extends('layouts.app')

@section('heading', 'New Provider')
@section('subheading', 'Add a new partner to your network')

@section('content')
    <div class="max-w-2xl">
        <form method="POST" action="{{ route('providers.store') }}" class="space-y-6">
            @csrf

            {{-- Name & Type --}}
            <div class="bg-surface-50 border border-surface-200 rounded-xl p-6">
                <h3 class="font-display text-sm font-semibold text-white mb-4 uppercase tracking-wider">Basic Information</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <label for="name" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">
                            Name <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                               placeholder="e.g. Belmond Sanctuary Lodge"
                               class="w-full px-4 py-2.5 bg-surface border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:border-accent focus:outline-none transition">
                        @error('name')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="type" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">
                            Type <span class="text-red-400">*</span>
                        </label>
                        <select name="type" id="type" required
                                class="w-full px-4 py-2.5 bg-surface border border-surface-200 rounded-lg text-sm text-white focus:border-accent focus:outline-none transition">
                            <option value="" class="text-gray-600">Select type...</option>
                            @foreach(['hotel', 'transport', 'activity', 'guide', 'restaurant'] as $type)
                                <option value="{{ $type }}" {{ old('type') === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                            @endforeach
                        </select>
                        @error('type')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="rating" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">Rating</label>
                        <input type="text" name="rating" id="rating" value="{{ old('rating') }}"
                               placeholder="e.g. 4.5"
                               class="w-full px-4 py-2.5 bg-surface border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:border-accent focus:outline-none transition">
                        @error('rating')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Location --}}
            <div class="bg-surface-50 border border-surface-200 rounded-xl p-6">
                <h3 class="font-display text-sm font-semibold text-white mb-4 uppercase tracking-wider">Location</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="location" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">City / Area</label>
                        <input type="text" name="location" id="location" value="{{ old('location') }}"
                               placeholder="e.g. Cusco"
                               class="w-full px-4 py-2.5 bg-surface border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:border-accent focus:outline-none transition">
                        @error('location')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="region" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">Region</label>
                        <input type="text" name="region" id="region" value="{{ old('region') }}"
                               placeholder="e.g. Sacred Valley"
                               class="w-full px-4 py-2.5 bg-surface border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:border-accent focus:outline-none transition">
                        @error('region')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Contact --}}
            <div class="bg-surface-50 border border-surface-200 rounded-xl p-6">
                <h3 class="font-display text-sm font-semibold text-white mb-4 uppercase tracking-wider">Contact Details</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <label for="contact_name" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">Contact Name</label>
                        <input type="text" name="contact_name" id="contact_name" value="{{ old('contact_name') }}"
                               placeholder="Full name"
                               class="w-full px-4 py-2.5 bg-surface border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:border-accent focus:outline-none transition">
                        @error('contact_name')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact_email" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">Email</label>
                        <input type="email" name="contact_email" id="contact_email" value="{{ old('contact_email') }}"
                               placeholder="contact@provider.com"
                               class="w-full px-4 py-2.5 bg-surface border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:border-accent focus:outline-none transition">
                        @error('contact_email')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact_phone" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">Phone</label>
                        <input type="text" name="contact_phone" id="contact_phone" value="{{ old('contact_phone') }}"
                               placeholder="+51 984 123 456"
                               class="w-full px-4 py-2.5 bg-surface border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:border-accent focus:outline-none transition">
                        @error('contact_phone')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Notes & Image --}}
            <div class="bg-surface-50 border border-surface-200 rounded-xl p-6">
                <h3 class="font-display text-sm font-semibold text-white mb-4 uppercase tracking-wider">Additional</h3>

                <div class="space-y-5">
                    <div>
                        <label for="image_url" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">Image URL</label>
                        <input type="url" name="image_url" id="image_url" value="{{ old('image_url') }}"
                               placeholder="https://..."
                               class="w-full px-4 py-2.5 bg-surface border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:border-accent focus:outline-none transition">
                        @error('image_url')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="notes" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">Notes</label>
                        <textarea name="notes" id="notes" rows="4"
                                  placeholder="Internal notes about this provider..."
                                  class="w-full px-4 py-2.5 bg-surface border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:border-accent focus:outline-none transition resize-y">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3">
                <button type="submit"
                        class="px-6 py-2.5 bg-accent hover:bg-accent-light text-surface font-semibold text-sm rounded-lg transition-all duration-200">
                    Create Provider
                </button>
                <a href="{{ route('providers.index') }}"
                   class="px-6 py-2.5 text-gray-400 hover:text-white text-sm font-medium transition">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
