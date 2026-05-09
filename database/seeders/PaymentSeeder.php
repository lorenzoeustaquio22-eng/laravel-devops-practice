<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payment;
use App\Models\User;

class PaymentSeeder extends Seeder
{
    public function run(): void
    {
        // get a user (or create one if none exists)
        $user = User::first() ?? User::factory()->create();

        // create multiple fake payments
        Payment::insert([
            [
                'user_id' => $user->id,
                'amount' => 5.00,
                'status' => 'pending',
                'transaction_id' => null,
                'payment_otp' => '123456',
                'payment_otp_expires_at' => now()->addMinutes(10),
                'type' => 'subscription',
                'description' => 'Monthly Pro Plan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $user->id,
                'amount' => 15.00,
                'status' => 'paid',
                'transaction_id' => 'PAYPAL123456',
                'payment_otp' => null,
                'payment_otp_expires_at' => null,
                'type' => 'feature',
                'description' => 'Premium Dashboard Access',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $user->id,
                'amount' => 5.00,
                'status' => 'failed',
                'transaction_id' => null,
                'payment_otp' => '654321',
                'payment_otp_expires_at' => now()->subMinutes(5), // Already expired
                'type' => 'subscription',
                'description' => 'Yearly Starter Plan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
