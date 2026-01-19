<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationSetting extends Model
{
    protected $fillable = [
        'user_id',
        'email_recipients',
        'reminder_days',
        'notification_time',
        'default_currency',
    ];

    protected $casts = [
        'email_recipients' => 'array',
        'reminder_days' => 'array',
        'user_id' => 'integer',
    ];

    /**
     * Get the user that owns these settings
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
