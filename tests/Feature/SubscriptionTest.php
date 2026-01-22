<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubscriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_own_subscriptions()
    {
        $user = User::factory()->create();
        $subscription = Subscription::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get(route('subscriptions.index'));

        $response->assertStatus(200);
        $response->assertSee($subscription->name);
    }

    public function test_user_cannot_view_others_subscriptions()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $subscription = Subscription::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($user)->get(route('subscriptions.show', $subscription));

        $response->assertStatus(403);
    }

    public function test_user_can_create_subscription()
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $data = [
            'name' => 'Netflix',
            'cost' => 15.99,
            'currency' => 'USD',
            'billing_cycle' => 'monthly',
            'renewal_date' => now()->addMonth()->format('Y-m-d'),
            'category_id' => $category->id,
        ];

        $response = $this->actingAs($user)->post(route('subscriptions.store'), $data);

        $response->assertRedirect(route('subscriptions.index'));
        $this->assertDatabaseHas('subscriptions', [
            'name' => 'Netflix',
            'user_id' => $user->id,
        ]);
    }

    public function test_user_cannot_update_others_subscription()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $subscription = Subscription::factory()->create(['user_id' => $otherUser->id]);

        $data = [
            'name' => 'Updated Name',
            'cost' => 20,
            'currency' => 'USD',
            'billing_cycle' => 'monthly',
            'renewal_date' => now()->format('Y-m-d'),
        ];

        $response = $this->actingAs($user)->put(route('subscriptions.update', $subscription), $data);

        $response->assertStatus(403);
    }

    public function test_user_cannot_delete_others_subscription()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $subscription = Subscription::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($user)->delete(route('subscriptions.destroy', $subscription));

        $response->assertStatus(403);
    }

    public function test_validation_rules()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('subscriptions.store'), []);

        $response->assertSessionHasErrors(['name', 'cost', 'currency', 'billing_cycle', 'renewal_date']);
    }
}
