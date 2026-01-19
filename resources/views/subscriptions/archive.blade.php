@extends('layouts.app')

@section('title', 'Archive - TrackMySubs')

@section('content')
  <div class="max-w-7xl">
    <h1 class="text-3xl font-bold mb-8">Archived Subscriptions</h1>

    @if($subscriptions->count() > 0)
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($subscriptions as $subscription)
          <div class="bg-dark-secondary p-6 rounded-lg border border-gray-700 hover:border-gray-500 transition opacity-75">
            <div class="flex items-start justify-between mb-4">
              <div class="flex items-center gap-3">
                <span class="text-3xl grayscale">{{ $subscription->category->icon ?? '📦' }}</span>
                <div>
                  <h3 class="font-bold text-lg">{{ $subscription->name }}</h3>
                  <span class="inline-block text-xs px-2 py-1 rounded-full bg-gray-700 text-gray-400 mt-1">
                    Archived
                  </span>
                </div>
              </div>
            </div>

            <div class="space-y-2 mb-4">
              <div class="flex justify-between text-sm">
                <span class="text-gray-400">Cost:</span>
                <span class="font-medium">${{ number_format($subscription->cost, 2) }}
                  {{ $subscription->currency }}</span>
              </div>
              <div class="flex justify-between text-sm">
                <span class="text-gray-400">Billing:</span>
                <span>{{ ucfirst($subscription->billing_cycle) }}</span>
              </div>
              <div class="flex justify-between text-sm">
                <span class="text-gray-400">Last Renewal:</span>
                <span>{{ $subscription->renewal_date->format('M d, Y') }}</span>
              </div>
            </div>

            <form action="{{ route('subscriptions.toggle-archive', $subscription) }}" method="POST"
              class="pt-4 border-t border-gray-700">
              @csrf
              <button type="submit"
                class="w-full bg-accent-primary hover:bg-green-600 text-white px-4 py-2 rounded-lg transition text-sm">
                Restore
              </button>
            </form>
          </div>
        @endforeach
      </div>
    @else
      <div class="bg-dark-secondary p-12 rounded-lg border border-gray-700 text-center">
        <span class="text-6xl mb-4 block grayscale opacity-50">📦</span>
        <p class="text-gray-400 text-lg">No archived subscriptions</p>
      </div>
    @endif
  </div>
@endsection