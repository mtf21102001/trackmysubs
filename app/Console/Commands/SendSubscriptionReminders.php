<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Models\NotificationSetting;
use App\Models\ReminderSent;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendSubscriptionReminders extends Command
{
  /**
   * The name and signature of the console command.
   */
  protected $signature = 'subscriptions:remind';

  /**
   * The console command description.
   */
  protected $description = 'Check for upcoming renewals and send email reminders';

  /**
   * Execute the console command.
   */
  public function handle()
  {
    $this->info('Starting subscription reminder check...');

    $settings = NotificationSetting::first();
    if (!$settings || empty($settings->email_recipients)) {
      $this->warn('No notification settings or email recipients found. Skipping.');
      return;
    }

    $reminderDays = $settings->reminder_days ?? [7, 3, 1];

    foreach ($reminderDays as $daysBefore) {
      $this->info("Checking for subscriptions renewing in $daysBefore days...");

      // Find subscriptions renewing exactly in X days
      $targetDate = Carbon::today()->addDays($daysBefore);

      $subscriptions = Subscription::active()
        ->whereDate('renewal_date', $targetDate)
        ->get();

      foreach ($subscriptions as $subscription) {
        // Check if we already sent a reminder for this specific 'days_before'
        $alreadySent = ReminderSent::where('subscription_id', $subscription->id)
          ->where('days_before', $daysBefore)
          ->exists();

        if ($alreadySent) {
          $this->line(" - Reminder already sent for {$subscription->name} ($daysBefore days before). Skipping.");
          continue;
        }

        $this->sendReminder($subscription, $daysBefore, $settings->email_recipients);

        // Record that we sent it
        ReminderSent::create([
          'subscription_id' => $subscription->id,
          'days_before' => $daysBefore,
          'sent_at' => now(),
        ]);
      }
    }

    $this->info('Reminder check completed.');
  }

  /**
   * Send the actual reminder using Microsoft Graph API
   */
  protected function sendReminder($subscription, $daysBefore, $recipients)
  {
    $this->info(" >>> Sending reminder for {$subscription->name} to: " . implode(', ', $recipients));

    try {
      \Illuminate\Support\Facades\Mail::to($recipients)
        ->send(new \App\Mail\SubscriptionReminder($subscription, $daysBefore));

      $this->info(" - Email sent via " . config('mail.default') . "!");
      Log::info("Reminder Sent ({$daysBefore} days): {$subscription->name} to " . implode(', ', $recipients));
      return true;
    } catch (\Exception $e) {
      $this->error(" - Failed to send email: " . $e->getMessage());
      Log::error("Email Error: " . $e->getMessage());
      return false;
    }
  }
}
