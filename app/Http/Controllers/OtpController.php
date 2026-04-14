<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Mail; 

class OtpController extends Controller
{
    public function sendRegisterOtp(Request $request)
    {
        $request->validate(['email' => ['required','email']]);
        $email = $request->email;
        $otp = random_int(100000, 999999);

        // Simpan OTP di session
        session([
            'register_email' => $email,
            'register_otp' => $otp,
            'register_otp_expires_at' => now()->addMinutes(5),
        ]);

        // Kirim email via mailable
        Mail::to($email)->send(new OtpMail($otp));

        return response()->json(['success' => true]);
    }

    public function verifyOtp(Request $request)
{
    $request->validate(['email' => 'required|email', 'otp' => 'required']);

    if (
        session('register_email') !== $request->email ||
        session('register_otp') != $request->otp ||
        now()->gt(session('register_otp_expires_at'))
    ) {
        return response()->json(['success' => false, 'message' => 'OTP salah atau sudah kadaluarsa']);
    }

    return response()->json(['success' => true]);
}

}