<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->string('country_code', 2);
            $table->string('region');
            $table->string('tagline');
            $table->text('description');
            $table->string('image');
            $table->string('currency');
            $table->string('best_season');
            $table->json('highlights');
            $table->boolean('featured')->default(false);
            $table->timestamps();
        });

        Schema::create('inventory_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('destination_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type');
            $table->string('provider');
            $table->string('title');
            $table->string('origin')->nullable();
            $table->string('destination');
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('ends_at')->nullable();
            $table->unsignedInteger('price');
            $table->string('image')->nullable();
            $table->json('meta')->nullable();
            $table->unsignedInteger('capacity')->default(20);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('trip_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('destination');
            $table->unsignedTinyInteger('days');
            $table->unsignedInteger('budget');
            $table->text('prompt')->nullable();
            $table->json('itinerary');
            $table->string('share_token')->unique();
            $table->timestamps();
        });

        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('inventory_item_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('trip_plan_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reference')->unique();
            $table->string('status')->default('confirmed');
            $table->string('contact_name');
            $table->string('contact_email');
            $table->string('contact_phone')->nullable();
            $table->date('travel_date');
            $table->date('return_date')->nullable();
            $table->unsignedTinyInteger('traveller_count');
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('tax');
            $table->unsignedInteger('total');
            $table->string('payment_method');
            $table->json('details')->nullable();
            $table->timestamps();
        });

        Schema::create('travellers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('nationality')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('travellers');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('trip_plans');
        Schema::dropIfExists('inventory_items');
        Schema::dropIfExists('destinations');
    }
};
