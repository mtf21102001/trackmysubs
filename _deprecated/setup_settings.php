<?php
use App\Models\NotificationSetting;

// Clean up old settings to avoid duplicates
NotificationSetting::truncate();

$setting = NotificationSetting::create([
    'user_id' => 1, 
    'email_recipients' => ['mohamed.anwer@eet.com'], 
    'reminder_days' => [7, 3, 1]
]);

echo "Settings Created: " . json_encode($setting->toArray()) . "\n";
