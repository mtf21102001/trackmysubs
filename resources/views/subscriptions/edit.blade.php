@extends('layouts.app')

@section('title', 'Edit Subscription - TrackMySubs')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-8">
            <a href="{{ route('subscriptions.index') }}"
                class="text-accent-secondary hover:text-blue-400 mb-4 inline-block">
                ← Back to Subscriptions
            </a>
            <h1 class="text-3xl font-bold">Edit Subscription</h1>
        </div>

        <div class="bg-dark-secondary p-8 rounded-lg border border-gray-700">
            <form action="{{ route('subscriptions.update', $subscription) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Service Name -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-2">Service Name *</label>
                        <input type="text" name="name" value="{{ old('name', $subscription->name) }}" required
                            class="w-full bg-dark-tertiary border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-accent-primary transition">
                        @error('name')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-2">Description</label>
                        <textarea name="description" rows="3"
                            class="w-full bg-dark-tertiary border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-accent-primary transition">{{ old('description', $subscription->description) }}</textarea>
                    </div>

                    <!-- Cost -->
                    <div>
                        <label class="block text-sm font-medium mb-2">Cost *</label>
                        <input type="number" step="0.01" name="cost" value="{{ old('cost', $subscription->cost) }}" required
                            class="w-full bg-dark-tertiary border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-accent-primary transition">
                    </div>

                    <!-- Currency -->
                    <div>
                        <label class="block text-sm font-medium mb-2">Currency *</label>
                        <select name="currency" required
                            class="w-full bg-dark-tertiary border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-accent-primary transition">
                            <option value="USD" {{ old('currency', $subscription->currency) == 'USD' ? 'selected' : '' }}>USD
                                ($)</option>
                            <option value="EUR" {{ old('currency', $subscription->currency) == 'EUR' ? 'selected' : '' }}>EUR
                                (€)</option>
                            <option value="GBP" {{ old('currency', $subscription->currency) == 'GBP' ? 'selected' : '' }}>GBP
                                (£)</option>
                            <option value="EGP" {{ old('currency', $subscription->currency) == 'EGP' ? 'selected' : '' }}>EGP
                                (E£)</option>
                        </select>
                    </div>

                    <!-- Billing Cycle -->
                    <div>
                        <label class="block text-sm font-medium mb-2">Billing Cycle *</label>
                        <select name="billing_cycle" required
                            class="w-full bg-dark-tertiary border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-accent-primary transition">
                            <option value="monthly" {{ old('billing_cycle', $subscription->billing_cycle) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                            <option value="quarterly" {{ old('billing_cycle', $subscription->billing_cycle) == 'quarterly' ? 'selected' : '' }}>Quarterly</option>
                            <option value="yearly" {{ old('billing_cycle', $subscription->billing_cycle) == 'yearly' ? 'selected' : '' }}>Yearly</option>
                        </select>
                    </div>

                    <!-- Renewal Date -->
                    <div>
                        <label class="block text-sm font-medium mb-2">Next Renewal Date *</label>
                        <input type="date" name="renewal_date"
                            value="{{ old('renewal_date', $subscription->renewal_date->format('Y-m-d')) }}" required
                            class="w-full bg-dark-tertiary border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-accent-primary transition">
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="block text-sm font-medium mb-2">Category</label>
                        <select name="category_id"
                            class="w-full bg-dark-tertiary border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-accent-primary transition">
                            <option value="">Select a category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $subscription->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->icon }} {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Payment Method -->
                    <div>
                        <label class="block text-sm font-medium mb-2">Payment Method</label>
                        <input type="text" name="payment_method"
                            value="{{ old('payment_method', $subscription->payment_method) }}"
                            class="w-full bg-dark-tertiary border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-accent-primary transition">
                    </div>

                    <!-- License Key -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-2">License Key / Activation Code</label>
                        <input type="text" name="license_key" value="{{ old('license_key', $subscription->license_key) }}"
                            class="w-full bg-dark-tertiary border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-accent-primary transition">
                        <p class="text-xs text-gray-400 mt-1">⚠️ This will be stored encrypted for security</p>
                    </div>
                </div>

                <div class="flex gap-4 mt-8">
                    <button type="submit"
                        class="flex-1 bg-accent-primary hover:bg-green-600 text-white px-6 py-3 rounded-lg font-medium transition">
                        Update Subscription
                    </button>
                    <a href="{{ route('subscriptions.index') }}"
                        class="flex-1 bg-gray-700 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-medium transition text-center">
                        Cancel
                    </a>
                </div>
            </form>

            <!-- Delete Button -->
            <form action="{{ route('subscriptions.destroy', $subscription) }}" method="POST"
                class="mt-6 pt-6 border-t border-gray-700"
                onsubmit="return confirm('Are you sure you want to delete this subscription?');">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="w-full bg-red-900/50 hover:bg-red-900 border border-red-500 text-red-200 px-6 py-3 rounded-lg font-medium transition">
                    🗑️ Delete Subscription
                </button>
            </form>
        </div>
    </div>
@endsection