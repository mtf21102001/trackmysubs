# Cron Job Setup Guide

## What is the Cron Job?
The **Subscription Reminder System** uses Laravel's Task Scheduler to automatically send email reminders for upcoming renewals at **9:00 AM every day**.

## Laravel Scheduler Configuration ✅
**Already configured** in `routes/console.php`:
```php
Schedule::command('subscriptions:remind')->dailyAt('09:00');
```

## System-Level Cron Job Setup

### For Linux/macOS (Production Servers)

1. **Open the crontab editor:**
   ```bash
   crontab -e
   ```

2. **Add this line** (replace `/path/to/trackmysubs` with your actual project path):
   ```
   * * * * * cd /path/to/trackmysubs && php artisan schedule:run >> /dev/null 2>&1
   ```

3. **Save and exit** (`:wq` in vim, or Ctrl+X in nano)

### For Windows (Local Development)

**Option 1: Task Scheduler (Recommended for Production-like Testing)**

1. Open **Task Scheduler** (`taskschd.msc`)
2. Click **Create Basic Task**
3. **Name:** Laravel Scheduler
4. **Trigger:** Daily, repeat every **1 minute** (or every 5 minutes)
5. **Action:** Start a Program
   - **Program:** `C:\path\to\php.exe` (e.g., `C:\xampp\php\php.exe`)
   - **Arguments:** `artisan schedule:run`
   - **Start in:** `D:\Z-programs\trackmysubs`

**Option 2: Manual Trigger (for Development/Testing)**

Run this command manually whenever you want to test:
```bash
php artisan schedule:run
```

Or trigger the reminder command directly:
```bash
php artisan subscriptions:remind
```

## Verification

### Check Scheduled Tasks
```bash
php artisan schedule:list
```

You should see:
```
0 9 * * *  php artisan subscriptions:remind   Next Due: X hours from now
```

### Test Scheduler Manually
```bash
php artisan schedule:test
```

This simulates the scheduler and shows which commands would run.

## How It Works

1. **Every Day at 9:00 AM**, Laravel's scheduler triggers `subscriptions:remind`
2. The command checks all active subscriptions for upcoming renewals (7, 3, 1 day before)
3. Emails are sent via **Gmail SMTP** to `m.anwar@egyptexpresstvl.com` and `web.dev@egyptexpresstvl.com`
4. Each reminder is logged in the `reminder_sent` table to prevent duplicates
 
## Troubleshooting--

### Scheduler Not Running?
- **Linux/macOS:** Check if the crontab entry exists (`crontab -l`)
- **Windows:** Verify the Task Scheduler task is enabled and not paused

### No Emails Sent?
- Check `.env` for correct SMTP credentials (`MAIL_USERNAME`, `MAIL_PASSWORD`)
- Run manually: `php artisan subscriptions:remind` and check for errors
- Verify Gmail App Password is valid

### Check Logs
```bash
tail -f storage/logs/laravel.log
```

Look for entries like:
```
>>> Sending reminder for [Subscription] to: [Recipients]
- Email sent via smtp!
```

## Production Deployment Checklist

- [ ] System cron job configured (Linux/macOS) or Task Scheduler (Windows)
- [ ] `.env` has correct SMTP settings
- [ ] Tested manually with `php artisan subscriptions:remind`
- [ ] Verified emails are received by recipients
- [ ] Checked `php artisan schedule:list` shows the task

---

**Need Help?** Run `php artisan schedule:work` to monitor the scheduler in real-time (development only).
