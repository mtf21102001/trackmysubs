<?php

namespace App\Observers;

use App\Models\Subscription;
use App\Services\ActivityLogger;
use Illuminate\Support\Facades\Auth;

class SubscriptionObserver
{
    /**
     * Handle the Subscription "created" event.
     */
    public function created(Subscription $subscription): void
    {
        ActivityLogger::log('Created', "Subscription: {$subscription->name}", $subscription->toArray());
    }

    /**
     * Handle the Subscription "updated" event.
     */
    public function updated(Subscription $subscription): void
    {
        $changes = $subscription->getChanges();
        $original = $subscription->getOriginal();

        // Filter out timestamp changes if they are the only changes
        if (count($changes) === 1 && isset($changes['updated_at'])) {
            return;
        }

        ActivityLogger::log('Updated', "Subscription: {$subscription->name}", [
            'changes' => $changes,
            'original' => array_intersect_key($original, $changes),
        ]);
    }

    /**
     * Handle the Subscription "deleted" event.
     */
    public function deleted(Subscription $subscription): void
    {
        ActivityLogger::log('Deleted', "Subscription: {$subscription->name}", ['id' => $subscription->id]);
    }

    /**
     * Handle the Subscription "restored" event.
     */
    public function restored(Subscription $subscription): void
    {
        ActivityLogger::log('Restored', "Subscription: {$subscription->name}", ['id' => $subscription->id]);
    }

    /**
     * Handle the Subscription "force deleted" event.
     */
    public function forceDeleted(Subscription $subscription): void
    {
        ActivityLogger::log('Force Deleted', "Subscription: {$subscription->name}", ['id' => $subscription->id]);
    }
}
