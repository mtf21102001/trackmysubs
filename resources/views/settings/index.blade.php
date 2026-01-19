@extends('layouts.app')

@section('title', 'Settings - TrackMySubs')

@section('content')
  <div class="max-w-3xl mx-auto">
    <h1 class="text-3xl font-bold mb-8">Settings</h1>

    <div class="bg-dark-secondary p-8 rounded-lg border border-gray-700">
      <form action="{{ route('settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Default Currency -->
        <div class="mb-6">
          <label class="block text-sm font-medium mb-2">Default Currency</label>
          <select name="default_currency" required
            class="w-full bg-dark-tertiary border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-accent-primary transition">
            <option value="USD" {{ $settings->default_currency == 'USD' ? 'selected' : '' }}>USD ($)</option>
            <option value="EUR" {{ $settings->default_currency == 'EUR' ? 'selected' : '' }}>EUR (€)</option>
            <option value="GBP" {{ $settings->default_currency == 'GBP' ? 'selected' : '' }}>GBP (£)</option>
            <option value="EGP" {{ $settings->default_currency == 'EGP' ? 'selected' : '' }}>EGP (E£)</option>
          </select>
          <p class="text-xs text-gray-400 mt-1">This will be the default currency for new subscriptions</p>
        </div>

        <div class="border-t border-gray-700 my-6"></div>

        <h2 class="text-xl font-bold mb-4">Notification Settings</h2>

        <!-- Email Recipients -->
        <div class="mb-6">
          <label class="block text-sm font-medium mb-2">Email Recipients</label>
          <input type="text" name="email_recipients"
            value="{{ is_array($settings->email_recipients) ? implode(', ', $settings->email_recipients) : '' }}"
            class="w-full bg-dark-tertiary border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-accent-primary transition"
            placeholder="email1@example.com, email2@example.com">
          <p class="text-xs text-gray-400 mt-1">Separate multiple emails with commas</p>
        </div>

        <!-- Reminder Days -->
        <div class="mb-6">
          <label class="block text-sm font-medium mb-2">Reminder Days (Before Renewal)</label>
          <input type="text" name="reminder_days"
            value="{{ is_array($settings->reminder_days) ? implode(', ', $settings->reminder_days) : '7, 3, 1' }}"
            class="w-full bg-dark-tertiary border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-accent-primary transition"
            placeholder="7, 3, 1">
          <p class="text-xs text-gray-400 mt-1">Send reminders X days before renewal (comma-separated numbers)</p>
        </div>

        <!-- Notification Time -->
        <div class="mb-6">
          <label class="block text-sm font-medium mb-2">Notification Time</label>
          <input type="time" name="notification_time"
            value="{{ \Carbon\Carbon::parse($settings->notification_time)->format('H:i') }}" required
            class="w-full bg-dark-tertiary border border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:border-accent-primary transition">
          <p class="text-xs text-gray-400 mt-1">Time of day to send reminder emails</p>
        </div>

        <div class="border-t border-gray-700 my-6"></div>

        <div class="bg-blue-900/20 border border-blue-500/50 rounded-lg p-4 mb-6">
          <p class="text-sm text-blue-200">
            ℹ️ <strong>Note:</strong> Email notifications require Microsoft Graph API configuration.
            This will be set up in the next phase.
          </p>
        </div>

        <button type="submit"
          class="w-full bg-accent-primary hover:bg-green-600 text-white px-6 py-3 rounded-lg font-medium transition">
          Save Settings
        </button>
      </form>
    </div>

    <!-- System Info -->
    <div class="mt-6 bg-dark-secondary p-6 rounded-lg border border-gray-700">
      <h3 class="font-bold mb-2">System Information</h3>
      <div class="space-y-1 text-sm text-gray-400">
        <p>Version: 1.0.0</p>
        <p>Laravel: {{ app()->version() }}</p>
        <p>PHP: {{ phpversion() }}</p>
      </div>
    </div>
  </div>
@endsection