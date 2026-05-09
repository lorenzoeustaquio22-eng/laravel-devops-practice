<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\ForgotController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Mail;


Route::get('/', function () {
    return redirect('/login');
});

// login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// email form
Route::get('/forgot-password', [ForgotController::class,'showEmailForm'])->name('forgot.form');
Route::post('/forgot-password', [ForgotController::class,'sendOtp'])->name('send.otp');

// OTP
Route::get('/verify-otp', [ForgotController::class, 'showOtpForm'])->name('otp.form');
Route::post('/verify-otp', [ForgotController::class, 'verifyOtp'])->name('otp.verify');

// resend OTP
Route::post('/resend-otp', [ForgotController::class,'resendOtp'])->name('resend.otp');

// Reset Password
Route::get('/reset-password', [ForgotController::class, 'showResetForm'])->name('reset.form');
Route::post('/reset-password', [ForgotController::class, 'resetPassword'])->name('reset.password');

// testing mail
// Route::get('/test-mail', function () {
//     Mail::raw('Test email working!', function ($msg) {
//         $msg->to('your_email@gmail.com')
//             ->subject('Test Mail');
//     });

//     return 'Email sent!';
// });

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    });

    Route::resource('users', UserController::class);

    // Paypal payment gateway
    Route::post('/pay', [PaymentController::class,'pay'])->name('pay');
    Route::get('/success', [PaymentController::class,'success'])->name('success');
    Route::get('/cancel', [PaymentController::class,'cancel'])->name('cancel');

    Route::get('/payment-otp', function () {
    return view('payment.otp.form');
        })->name('payment.otp.form');

    Route::post('/payment-otp/send', [PaymentController::class,'sendPaymentOtp'])->name('payment.otp.send');
    Route::post('/payment-otp/verify', [PaymentController::class,'verifyPaymentOtp'])->name('payment.otp.verify');
});

//sample only, delete later
Route::get('/profile/{id}', [UserController::class,'profile']);
