<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengelola_profiles', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('business_name');
            $t->string('phone', 30)->nullable();
            $t->text('address')->nullable();
            $t->text('description')->nullable();
            $t->timestamps();
        });
        Schema::create('destination_tickets', function (Blueprint $t) {
            $t->id();
            $t->foreignId('owner_id')->constrained('users')->restrictOnDelete();
            $t->string('name');
            $t->text('description');
            $t->string('location');
            $t->decimal('price', 12, 2);
            $t->string('image_path')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('destination_ticket_schedules', function (Blueprint $t) {
            $t->id();
            $t->foreignId('destination_ticket_id')->constrained()->cascadeOnDelete();
            $t->date('visit_date')->index();
            $t->time('open_time');
            $t->time('close_time');
            $t->unsignedInteger('quota');
            $t->unsignedInteger('remaining_quota');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('tour_packages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('owner_id')->constrained('users')->restrictOnDelete();
            $t->string('name');
            $t->text('description');
            $t->decimal('price', 12, 2);
            $t->string('duration');
            $t->string('guide_name');
            $t->longText('itinerary');
            $t->string('image_path')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('tour_schedules', function (Blueprint $t) {
            $t->id();
            $t->foreignId('tour_package_id')->constrained()->cascadeOnDelete();
            $t->date('start_date')->index();
            $t->date('end_date');
            $t->time('departure_time');
            $t->unsignedInteger('quota');
            $t->unsignedInteger('remaining_quota');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->string('booking_code')->unique();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->morphs('bookable');
            $t->morphs('schedule');
            $t->unsignedInteger('quantity');
            $t->decimal('total_price', 14, 2);
            $t->enum('status', ['PENDING', 'PAID', 'CANCELLED'])->default('PENDING')->index();
            $t->timestamps();
        });
        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('booking_id')->unique()->constrained()->cascadeOnDelete();
            $t->enum('payment_method', ['QRIS', 'DANA', 'OVO', 'GOPAY', 'TRANSFER_BANK'])->default('QRIS');
            $t->decimal('amount', 14, 2);
            $t->enum('status', ['UNPAID', 'PAID', 'FAILED'])->default('UNPAID');
            $t->timestamp('paid_at')->nullable();
            $t->timestamps();
        });
        Schema::create('reviews', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->morphs('reviewable');
            $t->unsignedTinyInteger('rating');
            $t->text('comment')->nullable();
            $t->timestamps();
            $t->unique(['user_id', 'reviewable_type', 'reviewable_id'], 'review_user_item_unique');
        });
    }

    public function down(): void
    {
        foreach (['reviews', 'payments', 'bookings', 'tour_schedules', 'tour_packages', 'destination_ticket_schedules', 'destination_tickets', 'pengelola_profiles'] as $name) {
            Schema::dropIfExists($name);
        }
    }
};
