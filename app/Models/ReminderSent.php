<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReminderSent extends Model
{
    protected $table = 'reminders_sent';

    protected $fillable = [
        'subscription_id',
        'days_before',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
    ];

    /**
     * Get the subscription for this reminder
     */
    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }
}
