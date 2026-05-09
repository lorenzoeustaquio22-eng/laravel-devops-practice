<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use App\Models\Payment;
use Illuminate\Support\Facades\Mail;


class PaymentController extends Controller
{
    public function sendPaymentOtp()
    {
        $otp = random_int(100000, 999999);

        session([
            'payment_otp' => $otp,
            'payment_otp_verified' => false,
            'payment_otp_expires_at' => now()->addMinutes(1)
        ]);

        // send via email
        Mail::raw("Your payment OTP is: $otp", function ($msg) {
            $msg->to(auth()->user()->email)
                ->subject('Payment OTP');
        });

        return back()->with('success', 'OTP sent for payment');
    }

    public function verifyPaymentOtp(Request $request)
    {
        // if ($request->otp == session('payment_otp')) {
        //     session(['payment_otp_verified' => true]);
        //     //return redirect()->route('pay');

        //     return redirect()->route('payment.otp.form')
        //         ->with('verified', true);
        // }
        // return back()->with('error', 'Invalid OTP');

        // Check if OTP expired FIRST

        if (!session('payment_otp_expires_at') || now()->gt(session('payment_otp_expires_at'))) {
            return back()->with('error', 'OTP expired');
        }

        // validate otp
        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        // Check OTP match
        if ((string)$request->otp == (string)session('payment_otp')) {

            // Clear OTP so it can't be reused
            session()->forget([
                'payment_otp',
                'payment_otp_expires_at'
            ]);

            // Mark as verified
            session(['payment_otp_verified' => true]);
            // dd($request);
            return redirect()->route('payment.otp.form')
                ->with('verified', true);
        }

        return back()->with('error', 'Invalid OTP');
    }

    public function pay(Request $request)
    {

        // Check OTP first
        if (!session('payment_otp_verified')) {
            return redirect('/payment-otp')->with('error', 'Verify OTP first');
        }

        // GET PLAN FROM REQUEST
        // $plan = $request->plan;

        // if ($plan === 'premium') {
        //     $amount = 10;
        //     $description = "Premium Plan";
        // } else {
        //     $amount = 5;
        //     $description = "Pro Plan";
        // }

        $request->validate([
            'plan' => 'required|in:pro,premium'
        ]);


        $plan = $request->plan;

        if ($plan === 'premium') {
            $amount = 10;
            $description = "Premium Plan";
        } else {
            $amount = 5;
            $description = "Pro Plan";
        }

        // prevent duplicate
        $existing = Payment::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->first();

        if ($existing) {
            return back()->with('error', 'You already have a pending payment');
        }

        // CREATE PENDING PAYMENT
        $payment = Payment::create([
            'user_id' => auth()->id(),
            'amount' => $amount,
            'type' => 'subscription',
            'description' => $description,
            'status' => 'pending',
        ]);

        // PAYPAL SETUP
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        // CREATE PAYPAL ORDER
        $response = $provider->createOrder([
            'intent' => "CAPTURE",
            "purchase_units" => [
                [
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => $amount
                    ],
                    "description" => $description
                ]
            ],
            "application_context" => [
                "return_url" => route('success', ['payment_id' => $payment->id]),
                "cancel_url" => route('cancel', ['payment_id' => $payment->id]),
            ]
        ]);

        // SAVE PAYPAL ORDER ID
        $payment->update([
            'paypal_order_id' => $response['id']
        ]);

        // REDIRECT
        return redirect($response['links'][1]['href']);
    }

    // after success payment
    public function success(Request $request)
    {
        $payment = Payment::where('id', $request->payment_id)
                 ->where('user_id', auth()->id())
                 ->firstOrFail();

        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        // VERIFY using PayPal
        $response = $provider->capturePaymentOrder($request->token);

        // Prevent double processing
        if ($payment->status === 'paid') {
            return redirect('/dashboard')->with('info', 'Already paid');
        }

        // Check response structure
        if (!isset($response['status'])) {
            return redirect('/dashboard')->with('error', 'Payment verification failed');
        }

        if ($response['status'] === 'COMPLETED') {

            if ($payment->paypal_order_id !== $request->token) {
                abort(403, 'Invalid payment verification');
            }

            // check first then capture
            if (!isset($response['purchase_units'][0]['payments']['captures'][0])) {
                return redirect('/dashboard')->with('error', 'Invalid payment response');
            }

            $capture = $response['purchase_units'][0]['payments']['captures'][0];

            if ((float)$capture['amount']['value'] !== (float)$payment->amount) {
                abort(403, 'Amount mismatch');
            }

            $payment->update([
                'status' => 'paid',
                'transaction_id' => $response['id']
            ]);

            session()->forget('payment_otp_verified');

            return redirect('/dashboard')->with('success', 'Payment successful');
        }

        // FINAL fallback
        $payment->update([
            'status' => 'failed'
        ]);

        return redirect('/dashboard')->with('error', 'Payment not completed');
    }

    // if user cancel
    public function cancel(Request $request)
    {
        if ($request->payment_id) {
            Payment::where('id', $request->payment_id)
                ->update(['status' => 'failed']);
        }

        return redirect('/dashboard')->with('error', 'Payment cancelled.');
    }
}
