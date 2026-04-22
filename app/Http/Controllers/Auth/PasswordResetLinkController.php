<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'whatsapp' => ['required', 'string'],
        ]);

        $user = \App\Models\User::where('whatsapp', $request->whatsapp)->first();

        if (!$user) {
            return back()->withInput($request->only('whatsapp'))
                ->withErrors(['whatsapp' => 'Nomor WhatsApp tidak terdaftar dalam sistem kami.']);
        }

        // Generate manual URL Token untuk simulasi
        $token = Password::broker()->getRepository()->create($user);
        
        $resetUrl = url(route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ], false));

        // Format pesan simulasi hijau
        $message = "Simulasi WA Terkirim ke {$user->whatsapp}! [Buka Link Reset Ini Untuk Melanjutkan: {$resetUrl}]";

        return back()->with('status', $message);
    }
}
