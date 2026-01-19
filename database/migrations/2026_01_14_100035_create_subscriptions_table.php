<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Service name (e.g., "Spotify", "Netflix")
            $table->text('description')->nullable(); // Optional description
            $table->decimal('cost', 10, 2); // Subscription cost
            $table->string('currency', 3)->default('USD'); // ISO currency code
            $table->enum('billing_cycle', ['monthly', 'yearly', 'quarterly'])->default('monthly');
            $table->date('renewal_date'); // Next renewal date
            $table->string('payment_method', 100)->nullable(); // Credit Card, PayPal, etc.
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');
            $table->text('license_key')->nullable(); // Activation keys (will be encrypted)
            $table->boolean('is_archived')->default(false); // Archive status
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};
