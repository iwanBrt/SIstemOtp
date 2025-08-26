<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpCodeMail;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        // Generate OTP untuk verifikasi email
        Otp::where('user_id', $user->id)->delete();
        $plain = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $encrypted = Crypt::encryptString($plain);
        Otp::create([
            'user_id' => $user->id,
            'otp_code' => $encrypted,
            'expires_at' => now()->addMinutes(5),
        ]);
        Mail::to($user->email)->send(new OtpCodeMail($plain, 'Verifikasi Email', $user->name));

        return redirect()->route('otp.verify.show', ['email' => $user->email, 'redirect' => route('dashboard', absolute: false)]);
    }
}
