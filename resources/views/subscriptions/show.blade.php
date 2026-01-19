@extends('layouts.app')

@section('title', $subscription->name . ' - Details')

@section('content')
  <div class="max-w-4xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
      <a href="{{ route('subscriptions.index') }}"
        class="text-gray-400 hover:text-white transition flex items-center gap-2">
        <span>←</span> Back to Subscriptions
      </a>
      <div class="flex gap-2">
        <a href="{{ route('subscriptions.edit', $subscription) }}"
          class="bg-accent-secondary hover:bg-blue-600 px-4 py-2 rounded-lg transition text-sm">Edit</a>
        <form action="{{ route('subscriptions.toggle-archive', $subscription) }}" method="POST">
          @csrf
          <button type="submit"
            class="bg-gray-700 hover:bg-gray-600 px-4 py-2 rounded-lg transition text-sm">Archive</button>
        </form>
      </div>
    </div>

    <div class="bg-dark-secondary rounded-xl border border-gray-700 p-8">
      <div class="flex items-center gap-6 mb-8">
        <span class="text-6xl">{{ $subscription->category->icon ?? '📦' }}</span>
        <div>
          <h1 class="text-3xl font-bold">{{ $subscription->name }}</h1>
          <span class="inline-block px-3 py-1 rounded-full text-sm font-medium mt-2"
            style="background-color: {{ $subscription->category->color ?? '#95a5a6' }}20; color: {{ $subscription->category->color ?? '#95a5a6' }}">
            {{ $subscription->category->name ?? 'Other' }}
          </span>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8 border-t border-gray-700 pt-8">
        <div class="space-y-4">
          <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Cost</label>
            <p class="text-xl font-bold text-accent-primary">{{ $subscription->currency }}
              {{ number_format($subscription->cost, 2) }} <span class="text-sm font-normal text-gray-400">/
                {{ $subscription->billing_cycle }}</span>
            </p>
          </div>
          <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Next
              Renewal</label>
            <p class="text-lg">{{ $subscription->renewal_date->format('F d, Y') }}
              ({{ $subscription->renewal_date->diffForHumans() }})</p>
          </div>
        </div>
        <div class="space-y-4">
          @if($subscription->payment_method)
            <div>
              <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Payment
                Method</label>
              <p class="text-gray-300">{{ $subscription->payment_method }}</p>
            </div>
          @endif
          <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Status</label>
            <p class="text-gray-300">{{ $subscription->is_archived ? 'Archived' : 'Active' }}</p>
          </div>
        </div>
      </div>

      @if($subscription->description)
        <div class="border-t border-gray-700 pt-8">
          <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Notes</label>
          <div class="text-gray-300 leading-relaxed whitespace-pre-wrap">{{ $subscription->description }}</div>
        </div>
      @endif
    </div>
  </div>
@endsection