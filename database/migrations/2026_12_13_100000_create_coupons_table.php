<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('code', 50)->unique();
            $table->string('title');
            $table->text('terms')->nullable();
            $table->enum('discount_type', ['PERCENT', 'FIXED']);
            $table->decimal('discount_value', 12, 2);
            $table->decimal('max_discount', 12, 2)->nullable();
            $table->decimal('min_transaction', 14, 2)->default(0);
            $table->string('payment_method', 32)->nullable();
            $table->enum('applies_to', ['ALL', 'DESTINATION', 'TOUR'])->default('ALL');
            $table->unsignedInteger('quota');
            $table->unsignedInteger('claimed_count')->default(0);
            $table->dateTime('valid_from');
            $table->dateTime('valid_until');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
