<?php

namespace App\Mail;

use App\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SubscriptionReminder extends Mailable
{
    use Queueable, SerializesModels;

    public $subscription;
    public $daysBefore;

    public function __construct(Subscription $subscription, int $daysBefore)
    {
        $this->subscription = $subscription;
        $this->daysBefore = $daysBefore;
    }

    public function build()
    {
        return $this->subject("Renewal Reminder: {$this->subscription->name} (in {$this->daysBefore} days)")
            ->view('emails.subscription-reminder');
    }
}
