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
        Schema::table('payments', function (Blueprint $table) {
            $table->string('payment_otp')->nullable()->after('status');
            $table->timestamp('payment_otp_expires_at')->nullable()->after('payment_otp');
            $table->string('type'); // subscription, feature, etc.
            $table->string('description'); // Pro Plan, Premium, etc.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['payment_otp', 'payment_otp_expires_at', 'type', 'description']);
        });
    }
};
