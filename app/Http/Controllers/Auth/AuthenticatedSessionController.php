<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Mail\OtpCodeMail;
use App\Models\Otp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        if (!Auth::attempt($credentials, false)) {
            return back()->withErrors(['email' => trans('auth.failed')]);
        }

        $user = Auth::user();
        Auth::logout();

        $key = 'otp-login:'.$request->ip().':'.$user->email;
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['otp' => 'Terlalu banyak percobaan. Coba lagi nanti.']);
        }
        RateLimiter::hit($key, 60);

        Otp::where('user_id', $user->id)->delete();
        $plain = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $encrypted = Crypt::encryptString($plain);
        Otp::create([
            'user_id' => $user->id,
            'otp_code' => $encrypted,
            'expires_at' => now()->addMinutes(5),
        ]);
        Mail::to($user->email)->send(new OtpCodeMail($plain, 'Login', $user->name));

        return redirect()->route('otp.verify.show', ['email' => $user->email, 'redirect' => route('dashboard', absolute: false)]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
