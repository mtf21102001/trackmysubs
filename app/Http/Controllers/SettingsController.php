<?php

namespace App\Http\Controllers;

use App\Models\NotificationSetting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /**
     * Display settings page
     */
    public function index()
    {
        // Get or create settings for the specific user
        $settings = auth()->user()->notificationSetting()->firstOrCreate(
            ['user_id' => auth()->id()],
            [
                'email_recipients' => [],
                'reminder_days' => [7, 3, 1],
                'notification_time' => '08:00:00',
                'default_currency' => 'USD',
            ]
        );

        return view('settings.index', compact('settings'));
    }

    /**
     * Update settings
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'email_recipients' => 'nullable|string',
            'reminder_days' => 'nullable|string',
            'notification_time' => 'required|date_format:H:i',
            'default_currency' => 'required|string|max:3',
        ]);

        $settings = auth()->user()->notificationSetting;
        if (!$settings) {
            $settings = auth()->user()->notificationSetting()->create([
                'user_id' => auth()->id(),
                'email_recipients' => [],
                'reminder_days' => [7, 3, 1],
                'notification_time' => '08:00:00',
                'default_currency' => 'USD',
            ]);
        }

        // Convert comma-separated emails to array
        $emailRecipients = $validated['email_recipients']
            ? array_map('trim', explode(',', $validated['email_recipients']))
            : [];

        // Convert comma-separated days to array of integers
        $reminderDays = $validated['reminder_days']
            ? array_map('intval', explode(',', $validated['reminder_days']))
            : [7, 3, 1];

        $settings->update([
            'email_recipients' => $emailRecipients,
            'reminder_days' => $reminderDays,
            'notification_time' => $validated['notification_time'],
            'default_currency' => $validated['default_currency'],
        ]);

        return redirect()->route('settings.index')
            ->with('success', 'Settings updated successfully!');
    }
}
