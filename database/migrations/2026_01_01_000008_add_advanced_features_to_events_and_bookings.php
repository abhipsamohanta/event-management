<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->foreignId('organizer_id')->nullable()->after('category_id')->constrained('users')->nullOnDelete();
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('ticket_tier_id')->nullable()->after('event_id')->constrained('ticket_tiers')->nullOnDelete();
            $table->foreignId('coupon_id')->nullable()->after('unit_price')->constrained('coupons')->nullOnDelete();
            $table->decimal('discount_amount', 10, 2)->default(0)->after('coupon_id');
            $table->string('payment_id')->nullable()->after('total_price');
            $table->string('payment_method')->default('free')->after('payment_id'); // 'free', 'razorpay'
            $table->string('payment_status')->default('paid')->after('payment_method'); // 'paid', 'pending', 'refunded'
            $table->timestamp('checked_in_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['ticket_tier_id']);
            $table->dropForeign(['coupon_id']);
            $table->dropColumn([
                'ticket_tier_id',
                'coupon_id',
                'discount_amount',
                'payment_id',
                'payment_method',
                'payment_status',
                'checked_in_at'
            ]);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropForeign(['organizer_id']);
            $table->dropColumn('organizer_id');
        });
    }
};
