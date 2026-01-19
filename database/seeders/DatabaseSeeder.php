<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Create the Admin User
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@webops.com',
            'password' => bcrypt('password'),
        ]);

        // Create the User requested by the user
        $userMohamed = User::factory()->create([
            'name' => 'Mohamed Anwer',
            'email' => 'mohamed.anwer@eet.com',
            'password' => bcrypt('password'), // Or any default password, user can reset later if needed, but for demo 'password' is easiest
        ]);

        // Call Category Seeder first
        $this->call(CategorySeeder::class);

        // Fetch categories to map them correctly
        $categories = \App\Models\Category::all()->pluck('id', 'name');

        // Helper to get category ID safely
        $getCatId = fn($name) => $categories[$name] ?? $categories['Other'] ?? 1;

        $subscriptions = [
            ['name' => 'Netflix Premium', 'cost' => 15.99, 'currency' => 'USD', 'billing_cycle' => 'monthly', 'category' => 'Entertainment'],
            ['name' => 'Spotify Duo', 'cost' => 12.99, 'currency' => 'USD', 'billing_cycle' => 'monthly', 'category' => 'Entertainment'],
            ['name' => 'Adobe Creative Cloud', 'cost' => 54.99, 'currency' => 'USD', 'billing_cycle' => 'monthly', 'category' => 'Software/SaaS'],
            ['name' => 'AWS Hosting', 'cost' => 35.00, 'currency' => 'USD', 'billing_cycle' => 'monthly', 'category' => 'Cloud Services'],
            ['name' => 'ChatGPT Plus', 'cost' => 20.00, 'currency' => 'USD', 'billing_cycle' => 'monthly', 'category' => 'Software/SaaS'],
            ['name' => 'GitHub Copilot', 'cost' => 10.00, 'currency' => 'USD', 'billing_cycle' => 'monthly', 'category' => 'Software/SaaS'],
            ['name' => 'YouTube Premium', 'cost' => 11.99, 'currency' => 'USD', 'billing_cycle' => 'monthly', 'category' => 'Entertainment'],
            ['name' => 'DigitalOcean Droplet', 'cost' => 6.00, 'currency' => 'USD', 'billing_cycle' => 'monthly', 'category' => 'Cloud Services'],
            ['name' => 'Namecheap Domains', 'cost' => 15.00, 'currency' => 'USD', 'billing_cycle' => 'yearly', 'category' => 'Cloud Services'],
            ['name' => 'Apple One', 'cost' => 19.95, 'currency' => 'USD', 'billing_cycle' => 'monthly', 'category' => 'Entertainment'],
            ['name' => 'Microsoft 365', 'cost' => 6.99, 'currency' => 'USD', 'billing_cycle' => 'monthly', 'category' => 'Software/SaaS'],
            ['name' => 'PlayStation Plus', 'cost' => 59.99, 'currency' => 'USD', 'billing_cycle' => 'yearly', 'category' => 'Entertainment'],
            ['name' => 'Discord Nitro', 'cost' => 9.99, 'currency' => 'USD', 'billing_cycle' => 'monthly', 'category' => 'Software/SaaS'],
            ['name' => 'Notion Personal', 'cost' => 4.00, 'currency' => 'USD', 'billing_cycle' => 'monthly', 'category' => 'Software/SaaS'],
            ['name' => 'Vercel Pro', 'cost' => 20.00, 'currency' => 'USD', 'billing_cycle' => 'monthly', 'category' => 'Software/SaaS'],
        ];

        // Assign subscriptions to Admin
        foreach ($subscriptions as $sub) {
            \App\Models\Subscription::create([
                'user_id' => $admin->id,
                'name' => $sub['name'],
                'cost' => $sub['cost'],
                'currency' => $sub['currency'],
                'billing_cycle' => $sub['billing_cycle'],
                'renewal_date' => now()->addDays(rand(1, 30)),
                'category_id' => $getCatId($sub['category']),
                'custom_properties' => ['status' => 'active'],
                'description' => 'Demo subscription for Admin.',
            ]);
        }

        // Assign subscriptions to Mohamed
        foreach ($subscriptions as $sub) {
            \App\Models\Subscription::create([
                'user_id' => $userMohamed->id,
                'name' => $sub['name'],
                'cost' => $sub['cost'],
                'currency' => $sub['currency'],
                'billing_cycle' => $sub['billing_cycle'],
                'renewal_date' => now()->addDays(rand(1, 30)),
                'category_id' => $getCatId($sub['category']),
                'custom_properties' => ['status' => 'active'],
                'description' => 'Demo subscription for Mohamed.',
            ]);
        }

        // Create Notification Settings for Admin
        \App\Models\NotificationSetting::create([
            'user_id' => $admin->id,
            'email_recipients' => ['m.anwar@egyptexpresstvl.com', 'web.dev@egyptexpresstvl.com'],
            'reminder_days' => [7, 3, 1]
        ]);

        // Create Notification Settings for Mohamed
        \App\Models\NotificationSetting::create([
            'user_id' => $userMohamed->id,
            'email_recipients' => ['m.anwar@egyptexpresstvl.com', 'web.dev@egyptexpresstvl.com'],
            'reminder_days' => [7, 3, 1]
        ]);
    }
}
