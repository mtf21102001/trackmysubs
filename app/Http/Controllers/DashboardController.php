<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\NotificationSetting;
use App\Services\CurrencyService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $currencyService;

    public function __construct(CurrencyService $currencyService)
    {
        $this->currencyService = $currencyService;
    }

    public function index()
    {
        $subscriptions = Subscription::with('category')
            ->active()
            ->orderBy('renewal_date', 'asc')
            ->get();

        $settings = NotificationSetting::first();
        $baseCurrency = $settings->default_currency ?? 'USD';

        // Calculate total costs in base currency and top spenders
        $totalMonthly = 0;
        $processedSubs = count($subscriptions);

        foreach ($subscriptions as $sub) {
            $costInBase = $this->currencyService->convert($sub->cost, $sub->currency, $baseCurrency);

            $monthlyEquivalent = 0;
            if ($sub->billing_cycle === 'monthly') $monthlyEquivalent = $costInBase;
            elseif ($sub->billing_cycle === 'yearly') $monthlyEquivalent = $costInBase / 12;
            elseif ($sub->billing_cycle === 'quarterly') $monthlyEquivalent = $costInBase / 3;

            $sub->monthly_equivalent_base = $monthlyEquivalent;
            $totalMonthly += $monthlyEquivalent;

            // Estimate lifetime spend based on created_at and cycle
            $monthsActive = max(1, $sub->created_at->diffInMonths(now()));
            $sub->lifetime_spend_base = $monthlyEquivalent * $monthsActive;
        }

        // Top 5 Spenders
        $topSpenders = $subscriptions->sortByDesc('monthly_equivalent_base')->take(5);

        // Calculate Monthly Trend (Projected Spend for next 6 months)
        $months = [];
        $trendData = [];
        for ($i = 0; $i < 6; $i++) {
            $date = now()->addMonths($i);
            $monthName = $date->format('M Y');
            $months[] = $monthName;

            $monthSpend = 0;
            foreach ($subscriptions as $sub) {
                // Simplified projection: all active subs contribute their monthly equivalent
                $monthSpend += $sub->monthly_equivalent_base;
            }
            $trendData[] = round($monthSpend, 2);
        }

        // Get upcoming renewals (next 30 days)
        // Get upcoming renewals (next 30 days)
        $upcomingRenewals = $subscriptions->filter(function ($sub) {
            $renewalDate = \Carbon\Carbon::parse($sub->renewal_date);
            // Calculate days *until* renewal (future dates should be positive)
            $diff = now()->diffInDays($renewalDate, false);
            return $diff >= 0 && $diff <= 30;
        })->take(5);

        // Group by category for chart (also in base currency)
        $byCategory = $subscriptions->groupBy('category.name')->map(function ($items) use ($baseCurrency) {
            return $items->sum(function ($item) use ($baseCurrency) {
                return $this->currencyService->convert($item->cost, $item->currency, $baseCurrency);
            });
        });

        return view('dashboard.index', compact(
            'subscriptions',
            'totalMonthly',
            'upcomingRenewals',
            'byCategory',
            'baseCurrency',
            'topSpenders',
            'months',
            'trendData'
        ));
    }
}
