@extends('layouts.app')

@section('title', 'Subscriptions - TrackMySubs')

@section('content')
    <div x-data="subscriptionDashboard()" class="max-w-7xl relative" x-init="init()">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
            <h1 class="text-3xl font-bold">Subscriptions</h1>

            <!-- Search Bar -->
            <div class="relative w-full md:w-96">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </span>
                <input type="text" x-model="searchQuery" placeholder="Search subscriptions..."
                    class="w-full bg-dark-secondary border border-gray-800 rounded-lg py-2 pl-10 pr-4 text-sm focus:outline-none focus:border-accent-primary transition shadow-sm">
            </div>

            <a href="{{ route('subscriptions.create') }}"
                class="bg-accent-primary hover:bg-green-600 text-black px-6 py-2.5 rounded-lg font-bold transition shadow-lg text-sm">
                + New Subscription
            </a>
        </div>

        <!-- Category Filter -->
        <div class="mb-6 flex flex-wrap gap-2">
            <a href="{{ route('subscriptions.index') }}"
                class="px-4 py-2 rounded-lg text-sm font-medium transition {{ !request('category') ? 'bg-accent-primary text-black' : 'bg-dark-secondary text-gray-400 hover:bg-dark-tertiary' }}">
                All
            </a>
            @foreach($categories as $category)
                <a href="{{ route('subscriptions.index', ['category' => $category->id]) }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium transition {{ request('category') == $category->id ? 'bg-accent-primary text-black' : 'bg-dark-secondary text-gray-400 hover:bg-dark-tertiary' }}">
                    {{ $category->icon }} {{ $category->name }}
                </a>
            @endforeach
        </div>

        <!-- Subscriptions Grid -->
        @if($subscriptions->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-4">
                @foreach($subscriptions as $subscription)
                    <div @click="openPeek({{ $subscription->id }})"
                        x-show="searchQuery === '' || '{{ strtolower($subscription->name) }}'.includes(searchQuery.toLowerCase())"
                        x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        class="bg-dark-secondary p-4 rounded-xl border border-gray-800 hover:border-gray-600 transition-all duration-200 group relative cursor-pointer flex flex-col h-full shadow-sm hover:shadow-md">

                        <!-- Hover Actions (Top-Right) -->
                        <div
                            class="absolute top-2 right-2 flex gap-1 opacity-0 group-hover:opacity-100 transition duration-150 z-10 focus-within:opacity-100">
                            <a href="{{ route('subscriptions.edit', $subscription) }}" @click.stop
                                aria-label="Edit {{ $subscription->name }}"
                                class="p-1.5 bg-dark-tertiary hover:bg-accent-secondary rounded-md text-gray-500 hover:text-white transition border border-gray-800 focus:outline-none focus:ring-2 focus:ring-accent-primary">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                    </path>
                                </svg>
                            </a>
                            <button @click.stop="toggleArchive({{ $subscription->id }})"
                                aria-label="Archive {{ $subscription->name }}"
                                class="p-1.5 bg-dark-tertiary hover:bg-red-500 rounded-md text-gray-500 hover:text-white transition border border-gray-800 focus:outline-none focus:ring-2 focus:ring-red-500">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4">
                                    </path>
                                </svg>
                            </button>
                        </div>

                        <div class="flex items-center gap-2 mb-3">
                            <span class="text-2xl">{{ $subscription->category->icon ?? '📦' }}</span>
                            <h3 class="font-bold text-sm text-gray-200 group-hover:text-white transition truncate">
                                {{ $subscription->name }}</h3>
                        </div>

                        <div class="flex-1 space-y-1.5">
                            <div class="flex justify-between items-end">
                                <div class="space-y-0.5">
                                    <span class="block text-[10px] uppercase font-bold text-gray-500 tracking-wider">Cost</span>
                                    <p class="text-sm font-bold text-accent-primary">
                                        {{ $subscription->currency }} {{ number_format($subscription->cost, 2) }}
                                    </p>
                                </div>
                                <span class="text-[10px] text-gray-400 font-medium px-1.5 py-0.5 bg-dark-tertiary rounded">
                                    {{ ucfirst($subscription->billing_cycle) }}
                                </span>
                            </div>

                            @if($subscription->currency !== $baseCurrency)
                                <p class="text-[10px] text-gray-500 italic">
                                    ≈ {{ $baseCurrency }}
                                    {{ number_format($currencyService->convert($subscription->cost, $subscription->currency, $baseCurrency), 2) }}
                                </p>
                            @endif

                            <div class="pt-2">
                                <span class="block text-[10px] uppercase font-bold text-gray-500 tracking-wider">Renewal</span>
                                <p class="text-[11px] text-gray-300">{{ $subscription->renewal_date->format('M d, Y') }}</p>
                                <p class="text-[9px] text-gray-500">{{ $subscription->renewal_date->diffForHumans() }}</p>
                            </div>
                        </div>

                        <!-- Dynamic Properties Preview (if any) -->
                        @if($subscription->custom_properties && count($subscription->custom_properties) > 0)
                            <div class="mt-3 pt-3 border-t border-gray-800 flex gap-1 flex-wrap">
                                @foreach(array_slice($subscription->custom_properties, 0, 2) as $key => $prop)
                                    <span class="text-[9px] bg-dark-tertiary text-gray-400 px-1.5 py-0.5 rounded truncate max-w-[80px]">
                                        {{ is_array($prop) && isset($prop['label']) ? $prop['label'] : ucfirst($key) }}
                                    </span>
                                @endforeach
                                @if(count($subscription->custom_properties) > 2)
                                    <span class="text-[9px] text-gray-500 px-1">+ {{ count($subscription->custom_properties) - 2 }}</span>
                                @endif
                            </div>
                        @endif

                        <!-- Bottom Indicator -->
                        <div class="w-full h-0.5 bg-gray-800 absolute bottom-0 left-0 overflow-hidden rounded-b-xl">
                            <div class="h-full bg-accent-primary opacity-60"
                                style="width: {{ max(0, min(100, (30 - $subscription->renewal_date->diffInDays(now())) / 30 * 100)) }}%">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-dark-secondary p-12 rounded-lg border border-gray-700 text-center">
                <p class="text-gray-400 text-lg mb-4">
                    @if(request('category'))
                        No subscriptions in this category
                    @else
                        No subscriptions yet
                    @endif
                </p>
                <a href="{{ route('subscriptions.create') }}"
                    class="inline-block bg-accent-primary hover:bg-green-600 text-white px-6 py-3 rounded-lg font-medium transition">
                    + Add Subscription
                </a>
            </div>
        @endif

        <!-- Side Peek Panel -->
        @include('subscriptions.partials.detail-peek')

        <!-- Floating Overlay for Loading -->
        <div x-show="loading" class="fixed inset-0 bg-black/20 backdrop-blur-[1px] z-[60] flex items-center justify-center"
            x-cloak>
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-accent-primary"></div>
        </div>
    </div>
    
    <script>
        function subscriptionDashboard() {
            return {
                peekOpen: false,
                loading: false,
                searchQuery: '',
                activeSub: {},
                categories: @json($categories),
                baseCurrency: '{{ $baseCurrency }}',

                init() {
                    // Initialize Sortable property ordering
                    this.$nextTick(() => {
                        const el = document.getElementById('custom-properties-list');
                        if (el) {
                            Sortable.create(el, {
                                handle: '.handle',
                                animation: 150,
                                onEnd: (evt) => {
                                    const list = this.activeSub.custom_properties;
                                    const item = list.splice(evt.oldIndex, 1)[0];
                                    list.splice(evt.newIndex, 0, item);
                                    this.updateField('custom_properties', list);
                                }
                            });
                        }
                    });
                },

                openPeek(id) {
                    this.loading = true;
                    fetch(`/subscriptions/${id}`, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                        .then(res => {
                            if (!res.ok) throw new Error('Server error');
                            return res.json();
                        })
                        .then(data => {
                            this.activeSub = data;
                            this.peekOpen = true;
                        })
                        .catch(err => {
                            console.error('Error fetching subscription:', err);
                            alert('Oops! Couldn\'t load subscription details. Check console.');
                        })
                        .finally(() => this.loading = false);
                },

                closePeek() {
                    this.peekOpen = false;
                },

                updateField(field, value) {
                    if (field !== 'custom_properties' && this.activeSub[field] == value) return;

                    fetch(`/subscriptions/${this.activeSub.id}/field`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ field, value })
                    })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                this.activeSub = data.subscription;
                                // Optional: show toast
                            }
                        });
                },

                addCustomProp() {
                    if (!this.activeSub.custom_properties || !Array.isArray(this.activeSub.custom_properties)) {
                        this.activeSub.custom_properties = [];
                    }
                    this.activeSub.custom_properties.push({ label: 'New Property', value: '' });
                    this.updateField('custom_properties', this.activeSub.custom_properties);
                },

                removeCustomProp(index) {
                    this.activeSub.custom_properties.splice(index, 1);
                    this.updateField('custom_properties', this.activeSub.custom_properties);
                },

                updateCustomProp(index, field, value) {
                    this.activeSub.custom_properties[index][field] = value;
                    this.updateField('custom_properties', this.activeSub.custom_properties);
                },

                savePropertyOrder() {
                    // Collect labels in new order from DOM if needed, 
                    // or just rely on the fact that Alpine or Sortable might have sync issues.
                    // For simplicity, we assume the Alpine array order is what matters.
                    // Sortable might need more integration for perfect sync.
                    this.updateField('custom_properties', this.activeSub.custom_properties);
                },

                toggleArchive(id) {
                    fetch(`/subscriptions/${id}/toggle-archive`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                if (this.peekOpen && this.activeSub.id == id) {
                                    this.activeSub.is_archived = !this.activeSub.is_archived;
                                }
                                // Refresh page to update grid (or filter archive locally)
                                window.location.reload();
                            }
                        });
                },

                formatDateForInput(dateStr) {
                    if (!dateStr) return '';
                    const d = new Date(dateStr);
                    return d.toISOString().split('T')[0];
                }
            };
        }
    </script>

    <style>
        /* Styling for the date picker to look dark-mode friendly */
        .color-scheme-dark {
            color-scheme: dark;
        }

        [contenteditable="true"]:focus {
            outline: none;
            background: rgba(80, 200, 120, 0.1);
        }
    </style>
@endsection