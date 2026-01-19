@extends('layouts.app')

@section('title', 'Dashboard - TrackMySubs')

@section('content')
  <div class="max-w-7xl">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold tracking-tight text-gray-100">Dashboard</h1>
      <a href="{{ route('subscriptions.create') }}"
        class="bg-accent-primary hover:bg-green-600 text-black px-4 py-2 rounded-lg text-sm font-bold transition">
        + New Subscription
      </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
      <div class="bg-dark-secondary p-4 rounded-xl border border-gray-800 shadow-sm">
        <p class="text-gray-500 text-[11px] uppercase font-bold tracking-wider mb-1">Total Subscriptions</p>
        <p class="text-2xl font-bold text-accent-primary">{{ $subscriptions->count() }}</p>
        <p class="text-[9px] text-gray-500 mt-1">Active & Monitored</p>
      </div>

      <div class="bg-dark-secondary p-4 rounded-xl border border-gray-800 shadow-sm">
        <p class="text-gray-500 text-[11px] uppercase font-bold tracking-wider mb-1">Monthly Cost ({{ $baseCurrency }})</p>
        <p class="text-2xl font-bold text-accent-secondary">{{ $baseCurrency }} {{ number_format($totalMonthly, 2) }}</p>
        <p class="text-[9px] text-gray-500 mt-1">Combined Monthly Equivalent</p>
      </div>

      <div class="bg-dark-secondary p-4 rounded-xl border border-gray-800 shadow-sm">
        <p class="text-gray-500 text-[11px] uppercase font-bold tracking-wider mb-1">Yearly Projection</p>
        <p class="text-2xl font-bold text-yellow-500">{{ $baseCurrency }} {{ number_format($totalMonthly * 12, 2) }}</p>
        <p class="text-[9px] text-gray-500 mt-1">Based on current rates</p>
      </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Spending Trend Chart -->
        <div class="lg:col-span-2 bg-dark-secondary p-4 rounded-xl border border-gray-800 shadow-sm">
            <h2 class="text-sm font-bold mb-4 flex items-center gap-2 text-gray-400">
                <span>📈</span> Spending Trend (Next 6 Mo)
            </h2>
            <div class="h-[250px]">
                <canvas id="trendChart"></canvas>
            </div>
        </div>

        <!-- Top Spenders Leaderboard -->
        <div class="bg-dark-secondary p-4 rounded-xl border border-gray-800 shadow-sm">
            <h2 class="text-sm font-bold mb-4 text-gray-400">🏆 Top Spenders</h2>
            <div class="space-y-3">
                @foreach($topSpenders as $sub)
                    <div class="flex items-center justify-between p-2 bg-dark-tertiary rounded-lg hover:border-accent-secondary border border-transparent transition cursor-pointer">
                        <div class="flex items-center gap-2">
                            <span class="text-lg">{{ $sub->category->icon ?? '📦' }}</span>
                            <div>
                                <p class="font-bold text-xs truncate w-24 text-gray-200">{{ $sub->name }}</p>
                                <p class="text-[9px] text-gray-500 line-clamp-1">{{ $sub->category->name }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-accent-primary text-xs">{{ $baseCurrency }} {{ number_format($sub->monthly_equivalent_base, 2) }}</p>
                            <p class="text-[9px] text-gray-500">/mo</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Upcoming Renewals -->
        <div class="bg-dark-secondary p-4 rounded-xl border border-gray-800 shadow-sm">
            <h2 class="text-sm font-bold mb-3 text-gray-400">Upcoming Renewals</h2>

            @if($upcomingRenewals->count() > 0)
                <div class="space-y-2">
                    @foreach($upcomingRenewals as $subscription)
                        <div class="flex items-center justify-between p-3 bg-dark-tertiary rounded-lg border-l-2" style="border-color: {{ $subscription->category->color ?? '#50c878' }}">
                            <div class="flex items-center gap-3">
                                <span class="text-xl">{{ $subscription->category->icon ?? '📦' }}</span>
                                <div>
                                    <p class="text-sm font-bold text-gray-200">{{ $subscription->name }}</p>
                                    <p class="text-[10px] text-gray-500">
                                        Renews {{ $subscription->renewal_date->format('M d') }}
                                        <span class="text-accent-primary ml-1">({{ $subscription->renewal_date->diffForHumans() }})</span>
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-accent-primary text-sm">{{ $subscription->currency }} {{ number_format($subscription->cost, 2) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-6 text-sm">No upcoming renewals soon</p>
            @endif
        </div>

        <!-- Spending by Category -->
        <div class="bg-dark-secondary p-4 rounded-xl border border-gray-800 shadow-sm">
            <h2 class="text-sm font-bold mb-3 text-gray-400">Spending by Category</h2>
            <div class="h-[200px] flex items-center justify-center">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>

    <!-- All Subscriptions Table -->
    <div class="bg-dark-secondary p-4 rounded-xl border border-gray-800 shadow-sm">
      <h2 class="text-sm font-bold mb-3 text-gray-400">Detailed View</h2>

      @if($subscriptions->count() > 0)
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead>
              <tr class="border-b border-gray-800 text-left text-gray-500 text-[11px] uppercase tracking-wider font-bold">
                <th class="pb-2 px-2">Service</th>
                <th class="pb-2 px-2">Category</th>
                <th class="pb-2 px-2">Original Cost</th>
                <th class="pb-2 px-2">Monthly ({{ $baseCurrency }})</th>
                <th class="pb-2 px-2">Lifetime (Est.)</th>
                <th class="pb-2 px-2 text-right">Next Renewal</th>
              </tr>
            </thead>
            <tbody>
              @foreach($subscriptions as $subscription)
                <tr class="border-b border-gray-800 hover:bg-dark-tertiary transition cursor-pointer" onclick="window.location='{{ route('subscriptions.index') }}'">
                  <td class="py-3 px-2">
                    <p class="font-bold text-gray-200">{{ $subscription->name }}</p>
                  </td>
                  <td class="py-3 px-2">
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-medium"
                      style="background-color: {{ $subscription->category->color ?? '#95a5a6' }}20; color: {{ $subscription->category->color ?? '#95a5a6' }}">
                      {{ $subscription->category->icon ?? '📦' }}
                      {{ $subscription->category->name ?? 'Other' }}
                    </span>
                  </td>
                  <td class="py-3 px-2">
                    <p class="text-gray-300 font-medium">{{ $subscription->currency }} {{ number_format($subscription->cost, 2) }}</p>
                    <p class="text-[9px] text-gray-500 uppercase font-bold tracking-tight">{{ $subscription->billing_cycle }}</p>
                  </td>
                  <td class="py-3 px-2">
                    <p class="font-bold text-accent-primary text-sm">{{ $baseCurrency }} {{ number_format($subscription->monthly_equivalent_base, 2) }}</p>
                  </td>
                  <td class="py-3 px-2 text-[11px] text-gray-500">
                    {{ $baseCurrency }} {{ number_format($subscription->lifetime_spend_base, 2) }}
                  </td>
                  <td class="py-3 px-2 text-right">
                    <p class="text-xs text-gray-400">{{ $subscription->renewal_date->format('M d, Y') }}</p>
                    <p class="text-[9px] text-gray-500">{{ $subscription->renewal_date->diffForHumans() }}</p>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Trend Chart
        const ctxTrend = document.getElementById('trendChart').getContext('2d');
        new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: @json($months),
                datasets: [{
                    label: 'Projected Spend ({{ $baseCurrency }})',
                    data: @json($trendData),
                    borderColor: '#4a90e2',
                    backgroundColor: 'rgba(74, 144, 226, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointBackgroundColor: '#4a90e2',
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { color: '#888' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#888' }
                    }
                }
            }
        });

        // Category Chart
        const ctxCat = document.getElementById('categoryChart').getContext('2d');
        new Chart(ctxCat, {
            type: 'doughnut',
            data: {
                labels: @json($byCategory->keys()),
                datasets: [{
                    data: @json($byCategory->values()),
                    backgroundColor: [
                        '#50c878', '#4a90e2', '#f39c12', '#e74c3c', '#9b59b6', '#34495e'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { color: '#ccc', padding: 20 }
                    }
                },
                cutout: '70%'
            }
        });
    });
</script>
@endsection