<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CurrencyService
{
    protected $baseUrl = 'https://api.exchangerate-api.com/v4/latest/';

    /**
     * Get exchange rates for a base currency
     */
    public function getRates($base = 'USD')
    {
        return Cache::remember("exchange_rates_{$base}", now()->addHours(12), function () use ($base) {
            try {
                $response = Http::get($this->baseUrl . $base);

                if ($response->successful()) {
                    return $response->json()['rates'];
                }

                Log::error("Failed to fetch exchange rates for {$base}");
                return null;
            } catch (\Exception $e) {
                Log::error("Currency API Error: " . $e->getMessage());
                return null;
            }
        });
    }

    /**
     * Convert an amount from one currency to another
     */
    public function convert($amount, $from, $to)
    {
        if ($from === $to) {
            return $amount;
        }

        $rates = $this->getRates($from);

        if ($rates && isset($rates[$to])) {
            return $amount * $rates[$to];
        }

        // Fallback or log error
        Log::warning("Could not convert from {$from} to {$to}. Returning original amount.");
        return $amount;
    }
}
