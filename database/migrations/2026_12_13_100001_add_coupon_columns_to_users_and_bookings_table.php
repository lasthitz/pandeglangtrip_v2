<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('coupon_id')
                ->nullable()
                ->after('address')
                ->constrained('coupons')
                ->nullOnDelete();
            $table->enum('coupon_status', ['CLAIMED', 'USED'])
                ->nullable()
                ->after('coupon_id');
            $table->timestamp('coupon_claimed_at')
                ->nullable()
                ->after('coupon_status');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('coupon_id')
                ->nullable()
                ->after('user_id')
                ->constrained('coupons')
                ->nullOnDelete();
            $table->decimal('subtotal_price', 14, 2)
                ->default(0)
                ->after('quantity');
            $table->decimal('discount_amount', 14, 2)
                ->default(0)
                ->after('subtotal_price');
        });

        DB::table('bookings')
            ->where('subtotal_price', 0)
            ->update(['subtotal_price' => DB::raw('total_price')]);
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('coupon_id');
            $table->dropColumn(['subtotal_price', 'discount_amount']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('coupon_id');
            $table->dropColumn(['coupon_status', 'coupon_claimed_at']);
        });
    }
};
