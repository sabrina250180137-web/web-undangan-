<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\WeddingHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'required|string|max:20|unique:users,phone',
            'password' => 'required|min:8|confirmed',
        ], [
            'email.unique' => 'Email sudah terdaftar.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.unique' => 'Nomor WhatsApp sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // BR-01 / FR-AUTH-02: Akun registrasi mandiri memiliki kuota awal 0
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => $validated['password'],
            'role' => 'customer',
            'quota' => 0,
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        WeddingHelper::logActivity('Registrasi customer', "Customer baru terdaftar: {$user->name} ({$user->email})", $user->id);

        return redirect()->route('customer.dashboard')->with('success', 'Registrasi berhasil! Saldo kuota awal Anda adalah 0.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !$user->is_active) {
            return back()->withErrors([
                'email' => 'Akun tidak ditemukan atau sedang dinonaktifkan.',
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            WeddingHelper::logActivity('Login', "User {$user->name} ({$user->role}) berhasil login", $user->id);

            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('customer.dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            WeddingHelper::logActivity('Logout', "User {$user->name} keluar dari sistem", $user->id);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $validated['email'])->first();
        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan dalam sistem.'])->onlyInput('email');
        }

        $plainToken = Str::random(64);
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            [
                'token' => Hash::make($plainToken),
                'created_at' => now(),
            ]
        );

        $resetUrl = route('password.reset', ['token' => $plainToken, 'email' => $user->email]);

        try {
            Mail::raw(
                "Halo {$user->name},\n\nKlik tautan berikut untuk mereset password akun OurWedding Anda:\n{$resetUrl}\n\nTautan ini berlaku selama 60 menit.",
                function ($message) use ($user) {
                    $message->to($user->email)->subject('Reset Password Akun OurWedding');
                }
            );
        } catch (\Throwable) {
            // Safely fallback when mail transport is log/disabled
        }

        WeddingHelper::logActivity('Request reset password', "Permintaan reset password untuk {$user->email}", $user->id);

        return back()->with('status', 'Instruksi reset password telah dikirim ke email Anda (periksa inbox atau log mail lokal).');
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'token' => 'required|string',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $validated['email'])->first();
        if (!$record || !Hash::check($validated['token'], $record->token)) {
            return back()->withErrors(['email' => 'Token reset password tidak valid atau sudah kedaluwarsa.']);
        }

        if ($record->created_at && now()->diffInMinutes($record->created_at) > 60) {
            return back()->withErrors(['email' => 'Token reset password sudah kedaluwarsa. Silakan ajukan ulang.']);
        }

        $user = User::where('email', $validated['email'])->firstOrFail();
        $user->update(['password' => Hash::make($validated['password'])]);

        DB::table('password_reset_tokens')->where('email', $validated['email'])->delete();

        WeddingHelper::logActivity('Reset password', "Password akun {$user->email} berhasil direset", $user->id);

        return redirect()->route('login')->with('success', 'Password berhasil direset! Silakan login dengan password baru.');
    }
}
