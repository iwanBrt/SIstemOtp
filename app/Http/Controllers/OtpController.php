<?php

namespace App\Http\Controllers;

use App\Mail\OtpCodeMail;
use App\Models\Otp;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class OtpController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $email = $request->query('email');
        if (!$email) {
            return redirect()->route('login');
        }
        return view('auth.otp-verify', [
            'email' => $email,
        ]);
    }

    private function generateAndSendOtp(User $user, string $purpose): void
    {
        Otp::where('user_id', $user->id)->delete();

        $plain = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $encrypted = Crypt::encryptString($plain);

        Otp::create([
            'user_id' => $user->id,
            'otp_code' => $encrypted,
            'expires_at' => CarbonImmutable::now()->addMinutes(5),
        ]);

        Mail::to($user->email)->send(new OtpCodeMail($plain, $purpose, $user->name));
    }

    public function resend(Request $request): RedirectResponse
    {
        $email = $request->input('email');
        if (!$email) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.']);
        }
        $key = 'otp-resend:'.$request->ip().':'.$email;
        if (RateLimiter::tooManyAttempts($key, 3)) {
            return back()->withErrors(['otp' => 'Terlalu banyak permintaan. Coba lagi nanti.']);
        }
        RateLimiter::hit($key, 60);

        $user = User::where('email', $email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak terdaftar.']);
        }
        $this->generateAndSendOtp($user, 'Verifikasi');
        return back()->with('status', 'OTP telah dikirim ulang.');
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required','email'],
            'otp' => ['required','digits:6'],
            'redirect' => ['nullable','string'],
        ]);

        $email = $request->input('email');
        $otpInput = $request->input('otp');
        $redirect = $request->input('redirect');

        $throttleKey = 'otp-verify:'.$request->ip().':'.$email;
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            return back()->withErrors(['otp' => 'Terlalu banyak percobaan. Coba lagi dalam 1 menit.']);
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak terdaftar.']);
        }

        $otp = Otp::where('user_id', $user->id)->latest()->first();
        if (!$otp) {
            return back()->withErrors(['otp' => 'OTP tidak ditemukan.']);
        }
        if (now()->greaterThan($otp->expires_at)) {
            return back()->withErrors(['otp' => 'OTP kadaluarsa.']);
        }
        try {
            $decrypted = Crypt::decryptString($otp->otp_code);
        } catch (\Throwable $e) {
            return back()->withErrors(['otp' => 'OTP tidak valid.']);
        }
        if ($decrypted !== $otpInput) {
            RateLimiter::hit($throttleKey, 60);
            return back()->withErrors(['otp' => 'OTP salah.']);
        }

        // OTP valid - hapus dan tetapkan verified jika perlu
        $otp->delete();
        RateLimiter::clear($throttleKey);

        if (is_null($user->email_verified_at)) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        // Login user dan arahkan
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->intended($redirect ?: route('dashboard', absolute: false));
    }
}


