@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-dark-bg border-gray-800 focus:border-accent-primary focus:ring-accent-primary rounded-lg shadow-sm text-gray-100 w-full px-4 py-2']) }}>