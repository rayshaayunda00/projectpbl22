<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // ❗ CEK APAKAH AKUN AKTIF
            if (!Auth::user()->is_active) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun Anda saat ini dinonaktifkan. Silakan hubungi admin.'
                ]);
            }

            // ✅ SIMPAN WAKTU LOGIN (WIB)
            Auth::user()->update([
                'last_login_at' => Carbon::now('Asia/Jakarta')
            ]);

            session()->flash('success', 'Selamat datang, ' . Auth::user()->name . '!');

            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('home');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required',
            'city' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'city' => $request->city,
            'password' => Hash::make($request->password),
            'role' => 'pengguna',
        ]);

        // ✅ Setelah register, arahkan ke login
        return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan login untuk melanjutkan.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

   public function redirectToGoogle()
{
    return Socialite::driver('google')
        ->redirectUrl(env('GOOGLE_REDIRECT_URI')) // Tambahkan ini
        ->redirect();
}


    public function handleGoogleCallback()
    {
       try {
        $googleUser = Socialite::driver('google')
            ->redirectUrl(env('GOOGLE_REDIRECT_URI')) // Tambahkan ini juga
            ->stateless()
            ->user();
            
            // Log untuk debugging
            \Log::info('Google Login Attempt', [
                'id' => $googleUser->getId(),
                'email' => $googleUser->getEmail(),
                'name' => $googleUser->getName(),
            ]);

            // Cari user berdasarkan email atau google_id
            $user = User::where('email', $googleUser->getEmail())
                        ->orWhere('google_id', $googleUser->getId())
                        ->first();

            if ($user) {
                // Update user existing dengan data Google terbaru
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'photo' => $googleUser->getAvatar() ?? $user->photo,
                    'provider' => 'google',
                    'provider_token' => $googleUser->token,
                    'provider_refresh_token' => $googleUser->refreshToken,
                    'email_verified_at' => now(),
                ]);
            } else {
                // Buat user baru dari Google
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'photo' => $googleUser->getAvatar(),
                    'provider' => 'google',
                    'provider_token' => $googleUser->token,
                    'provider_refresh_token' => $googleUser->refreshToken,
                    'password' => Hash::make(Str::random(24)),
                    'phone' => 'Belum diisi',
                    'city' => 'Belum diisi',
                    'address' => '-',
                    'role' => 'pengguna',
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]);
            }

            // Login user
            Auth::login($user, true);

            // Cek apakah akun aktif
            if (!$user->is_active) {
                Auth::logout();
                return redirect()->route('login')
                    ->withErrors(['email' => 'Akun Anda saat ini dinonaktifkan.']);
            }

            // ✅ SIMPAN WAKTU LOGIN (WIB) untuk Google login juga
            $user->update([
                'last_login_at' => Carbon::now('Asia/Jakarta')
            ]);

            // Set success message
            session()->flash('success', 'Selamat datang, ' . $user->name . '!');

            // Check if user needs to complete profile
            if ($user->isGoogleUser() && 
                ($user->phone === 'Belum diisi' || $user->city === 'Belum diisi')) {
                return redirect()->route('profile.complete')
                    ->with('info', 'Silakan lengkapi profil Anda terlebih dahulu.');
            }

            // Redirect berdasarkan role
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('home');

        } catch (Exception $e) {
            \Log::error('Google Auth Error: ', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            
            return redirect()->route('login')
                ->with('error', 'Login dengan Google gagal: ' . $e->getMessage());
        }
    }
    
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'Email tidak ditemukan!');
        }

        // Generate token reset
        $token = Str::random(60);

        // Simpan ke tabel password_resets
        DB::table('password_resets')->updateOrInsert(
            ['email' => $user->email],
            ['token' => $token, 'created_at' => now()]
        );

        // Kirim email (kamu bisa ganti dengan tampilan link di halaman jika belum aktif mail)
        Mail::raw("Klik link berikut untuk reset password Anda: " . url("/password/reset/$token"), function ($message) use ($user) {
            $message->to($user->email);
            $message->subject('Reset Password Anda');
        });

        return back()->with('success', 'Link reset password telah dikirim ke email Anda!');
    }

    public function showResetForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|confirmed|min:6',
            'token' => 'required'
        ]);

        $reset = DB::table('password_resets')->where('email', $request->email)->where('token', $request->token)->first();

        if (!$reset) {
            return back()->with('error', 'Token tidak valid atau sudah kadaluarsa.');
        }

        // Update password user
        User::where('email', $request->email)->update([
            'password' => Hash::make($request->password)
        ]);

        // Hapus token reset
        DB::table('password_resets')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Password berhasil direset. Silakan login kembali.');
    }
}