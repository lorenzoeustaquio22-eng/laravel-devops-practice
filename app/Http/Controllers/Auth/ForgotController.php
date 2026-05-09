<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;

class ForgotController extends Controller
{
    // Show email form
    public function showEmailForm() {
        return view('forgot-password');
    }

    // Send OTP
    public function sendOtp(Request $request) {
        // dd($request->all());
        $request->validate(['email' => 'required|email']);

        // find the user whose email is the same as the one entered in the form / find a user by email
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'Email not found');
        }

        // generate random 6-digit number
        $otp = rand(100000, 999999);
        // $otp = random_int(100000, 999999);

        // Save the otp code to database, if not save check your fillable if you include otp and otp_expires_at.
        $user->update([
            'otp' => $otp,
            'otp_expires_at' => now()->addMinutes(5)
        ]);

        Mail::raw("Your OTP is: $otp", function ($msg) use ($user) {
            $msg->to($user->email)->subject('Password Reset OTP');
        });

        session(['email' => $user->email]);

        return redirect()->route('otp.form');
    }

    // re-send OTP
    public function resendOtp(Request $request)
    {
        // I used the email stored in session
        $email = session('email');

        if (!$email) {
            return back()->with('error', 'Session expired. Try again.');
        }

        $request->merge(['email' => $email]);

        return $this->sendOtp($request);
    }

    // Show OTP form
    public function showOtpForm() {
        return view('verify-otp');
    }

    // Verify OTP
    public function verifyOtp(Request $request) {
        // dd($request->all());
        $request->validate(['otp' => 'required']);

        $user = User::where('email', session('email'))->first();

        if (!$user || $user->otp != $request->otp) {
            return back()->with('error', 'Invalid OTP');
        }

        if (now()->gt($user->otp_expires_at)) {
            return back()->with('error', 'OTP expired');
        }

        return redirect()->route('reset.form');
    }

    // Show reset form
    public function showResetForm() {
        return view('reset-password');
    }

    // Reset password
    public function resetPassword(Request $request) {
        $request->validate([
            'password' => 'required|min:6|confirmed'
        ]);

        $user = User::where('email', session('email'))->first();

        $user->update([
            'password' => Hash::make($request->password),
            'otp' => null,
            'otp_expires_at' => null
        ]);

        return redirect('/login')->with('success', 'Password updated');
    }
}
