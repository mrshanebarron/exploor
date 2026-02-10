@extends('layouts.app')

@section('heading', 'Edit Service')
@section('subheading', $service->name . ' — ' . ($service->provider ? $service->provider->name : 'No provider'))

@section('content')
    <div class="max-w-2xl">
        <form method="POST" action="{{ route('services.update', $service) }}" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Provider & Basics --}}
            <div class="bg-surface-50 border border-surface-200 rounded-xl p-6">
                <h3 class="font-display text-sm font-semibold text-white mb-4 uppercase tracking-wider">Service Details</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="sm:col-span-2">
                        <label for="provider_id" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">
                            Provider <span class="text-red-400">*</span>
                        </label>
                        <select name="provider_id" id="provider_id" required
                                class="w-full px-4 py-2.5 bg-surface border border-surface-200 rounded-lg text-sm text-white focus:border-accent focus:outline-none transition">
                            <option value="" class="text-gray-600">Select provider...</option>
                            @foreach($providers as $provider)
                                <option value="{{ $provider->id }}"
                                    {{ old('provider_id', $service->provider_id) == $provider->id ? 'selected' : '' }}>
                                    {{ $provider->name }} ({{ ucfirst($provider->type) }})
                                </option>
                            @endforeach
                        </select>
                        @error('provider_id')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="name" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">
                            Name <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name', $service->name) }}" required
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
                            @foreach(['accommodation', 'transport', 'activity', 'meal', 'guide'] as $type)
                                <option value="{{ $type }}" {{ old('type', $service->type) === $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                            @endforeach
                        </select>
                        @error('type')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="location" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">Location</label>
                        <input type="text" name="location" id="location" value="{{ old('location', $service->location) }}"
                               placeholder="e.g. Machu Picchu"
                               class="w-full px-4 py-2.5 bg-surface border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:border-accent focus:outline-none transition">
                        @error('location')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="description" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">Description</label>
                        <textarea name="description" id="description" rows="3"
                                  placeholder="Service details visible on quotes..."
                                  class="w-full px-4 py-2.5 bg-surface border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:border-accent focus:outline-none transition resize-y">{{ old('description', $service->description) }}</textarea>
                        @error('description')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Pricing --}}
            <div class="bg-surface-50 border border-surface-200 rounded-xl p-6">
                <h3 class="font-display text-sm font-semibold text-white mb-4 uppercase tracking-wider">Pricing & Capacity</h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5" x-data="{
                    cost: {{ old('cost_price', $service->cost_price) }},
                    sell: {{ old('sell_price', $service->sell_price) }},
                    get margin() {
                        return this.cost > 0 ? (((this.sell - this.cost) / this.cost) * 100).toFixed(1) : '0.0';
                    }
                }">
                    <div>
                        <label for="cost_price" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">
                            Cost Price (USD) <span class="text-red-400">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-600 text-sm">$</span>
                            <input type="number" name="cost_price" id="cost_price" step="0.01" min="0" required
                                   x-model="cost"
                                   class="w-full pl-7 pr-4 py-2.5 bg-surface border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:border-accent focus:outline-none transition">
                        </div>
                        @error('cost_price')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="sell_price" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">
                            Sell Price (USD) <span class="text-red-400">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-600 text-sm">$</span>
                            <input type="number" name="sell_price" id="sell_price" step="0.01" min="0" required
                                   x-model="sell"
                                   class="w-full pl-7 pr-4 py-2.5 bg-surface border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:border-accent focus:outline-none transition">
                        </div>
                        @error('sell_price')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">Margin</label>
                        <div class="flex items-center h-[42px] px-4 bg-surface-100 border border-surface-200 rounded-lg">
                            <span class="text-sm font-mono font-semibold"
                                  :class="margin >= 20 ? 'text-green-400' : (margin >= 10 ? 'text-yellow-400' : 'text-red-400')"
                                  x-text="margin + '%'">0.0%</span>
                        </div>
                    </div>

                    <div>
                        <label for="duration" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">Duration</label>
                        <input type="text" name="duration" id="duration" value="{{ old('duration', $service->duration) }}"
                               placeholder="e.g. 2 hours, full day"
                               class="w-full px-4 py-2.5 bg-surface border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:border-accent focus:outline-none transition">
                        @error('duration')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="min_pax" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">Min Pax</label>
                        <input type="number" name="min_pax" id="min_pax" min="1" value="{{ old('min_pax', $service->min_pax) }}"
                               placeholder="1"
                               class="w-full px-4 py-2.5 bg-surface border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:border-accent focus:outline-none transition">
                        @error('min_pax')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="max_pax" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">Max Pax</label>
                        <input type="number" name="max_pax" id="max_pax" min="1" value="{{ old('max_pax', $service->max_pax) }}"
                               placeholder="20"
                               class="w-full px-4 py-2.5 bg-surface border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:border-accent focus:outline-none transition">
                        @error('max_pax')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Includes / Excludes --}}
            <div class="bg-surface-50 border border-surface-200 rounded-xl p-6">
                <h3 class="font-display text-sm font-semibold text-white mb-4 uppercase tracking-wider">Inclusions</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="includes" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">
                            <span class="text-green-400 mr-1">+</span> Includes
                        </label>
                        <textarea name="includes" id="includes" rows="4"
                                  placeholder="One item per line..."
                                  class="w-full px-4 py-2.5 bg-surface border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:border-accent focus:outline-none transition resize-y">{{ old('includes', $service->includes) }}</textarea>
                        @error('includes')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="excludes" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">
                            <span class="text-red-400 mr-1">-</span> Excludes
                        </label>
                        <textarea name="excludes" id="excludes" rows="4"
                                  placeholder="One item per line..."
                                  class="w-full px-4 py-2.5 bg-surface border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:border-accent focus:outline-none transition resize-y">{{ old('excludes', $service->excludes) }}</textarea>
                        @error('excludes')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Image & Status --}}
            <div class="bg-surface-50 border border-surface-200 rounded-xl p-6">
                <h3 class="font-display text-sm font-semibold text-white mb-4 uppercase tracking-wider">Media & Status</h3>

                <div class="space-y-5">
                    <div>
                        <label for="image_url" class="block text-xs font-medium text-gray-500 mb-1.5 uppercase tracking-wider">Image URL</label>
                        <input type="url" name="image_url" id="image_url" value="{{ old('image_url', $service->image_url) }}"
                               placeholder="https://..."
                               class="w-full px-4 py-2.5 bg-surface border border-surface-200 rounded-lg text-sm text-white placeholder-gray-600 focus:border-accent focus:outline-none transition">
                        @error('image_url')
                            <p class="mt-1 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                        @if($service->image_url)
                            <div class="mt-2 rounded-lg overflow-hidden border border-surface-200 h-32">
                                <img src="{{ $service->image_url }}" alt="Current image" class="w-full h-full object-cover">
                            </div>
                        @endif
                    </div>

                    {{-- Active toggle --}}
                    <div class="flex items-center gap-3" x-data="{ active: {{ old('is_active', $service->is_active) ? 'true' : 'false' }} }">
                        <input type="hidden" name="is_active" :value="active ? 1 : 0">
                        <button type="button" @click="active = !active"
                                class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors duration-200"
                                :class="active ? 'bg-accent' : 'bg-surface-300'">
                            <span class="inline-block h-4 w-4 transform rounded-full bg-white shadow-sm transition-transform duration-200"
                                  :class="active ? 'translate-x-6' : 'translate-x-1'"></span>
                        </button>
                        <span class="text-sm" :class="active ? 'text-white' : 'text-gray-500'">
                            <span x-text="active ? 'Active' : 'Inactive'"></span>
                        </span>
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button type="submit"
                            class="px-6 py-2.5 bg-accent hover:bg-accent-light text-surface font-semibold text-sm rounded-lg transition-all duration-200">
                        Update Service
                    </button>
                    <a href="{{ route('services.index') }}"
                       class="px-6 py-2.5 text-gray-400 hover:text-white text-sm font-medium transition">
                        Cancel
                    </a>
                </div>

                <form method="POST" action="{{ route('services.destroy', $service) }}"
                      onsubmit="return confirm('Delete this service permanently?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 text-red-400 hover:text-red-300 text-sm font-medium transition">
                        Delete
                    </button>
                </form>
            </div>
        </form>
    </div>
@endsection
