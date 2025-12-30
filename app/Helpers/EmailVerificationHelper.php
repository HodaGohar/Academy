<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Mail;
use App\Models\EmailVerificationCode;
use App\Mail\VerificationCodeMail;
use Carbon\Carbon;

class EmailVerificationHelper {
    public static function sendCode($email, $code, $expiresAt) {
        // $code = rand(100000, 999999);
        // $expiresAt = Carbon::now()->addMinutes(10);

        EmailVerificationCode::updateOrCreate(
            ['email' => $email],
            ['code' => $code, 'expires_at' => $expiresAt]
        );

        // Send the code via email
        Mail::to($email)->queue(new VerificationCodeMail($code));
    }
}
