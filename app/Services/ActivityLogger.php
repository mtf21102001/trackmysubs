<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    /**
     * Log an activity.
     *
     * @param string $action The action performed (e.g., 'Created', 'Updated').
     * @param string $subject Based on what? (e.g., 'Subscription: Netflix').
     * @param array $payload Detailed changes or data.
     * @param int|null $userId Optional user ID, defaults to auth user.
     */
    public static function log(string $action, string $subject, array $payload = [], ?int $userId = null)
    {
        ActivityLog::create([
            'user_id' => $userId ?? Auth::id(),
            'action' => $action,
            'subject' => $subject,
            'payload' => $payload,
        ]);
    }
}
