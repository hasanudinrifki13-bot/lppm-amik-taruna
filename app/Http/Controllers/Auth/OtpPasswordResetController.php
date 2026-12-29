<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Carbon\Carbon;
use App\Mail\SendOtpMail;

class OtpPasswordResetController extends Controller
{
    // 1. Tampilkan form untuk memasukkan email
    public function create()
    {
        return view('auth.forgot-password-otp');
    }

    // 2. Proses pengiriman OTP ke email
    public function store(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Respons generik: jangan bocorkan email mana yang terdaftar
        if (!User::where('email', $request->email)->exists()) {
            return redirect()->route('password.otp.verifyForm')
                             ->with('email', $request->email)
                             ->with('success', 'Jika email terdaftar, kode OTP 6-digit telah dikirim ke email Anda.');
        }

        $otp = random_int(100000, 999999);

        // Hapus OTP lama jika ada
        DB::table('password_reset_otps')->where('email', $request->email)->delete();

        // Simpan OTP baru
        DB::table('password_reset_otps')->insert([
            'email' => $request->email,
            'otp' => Hash::make($otp),
            'created_at' => Carbon::now()
        ]);

        // Kirim email
        Mail::to($request->email)->send(new SendOtpMail($otp));

        // Redirect ke halaman verifikasi OTP dengan membawa email di session
        return redirect()->route('password.otp.verifyForm')
                         ->with('email', $request->email)
                         ->with('success', 'Jika email terdaftar, kode OTP 6-digit telah dikirim ke email Anda.');
    }

    // 3. Tampilkan form untuk memasukkan OTP
    public function verifyForm(Request $request)
    {
        $email = session('email') ?? $request->email;
        if (!$email) {
            return redirect()->route('password.request');
        }
        return view('auth.verify-otp', ['email' => $email]);
    }

    // 4. Proses verifikasi OTP
    public function verify(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6'
        ]);

        $record = DB::table('password_reset_otps')->where('email', $request->email)->first();

        if (!$record) {
            return back()->with('error', 'Silakan request ulang OTP.')->withInput();
        }

        // Cek kedaluwarsa (misal 15 menit)
        if (Carbon::parse($record->created_at)->addMinutes(15)->isPast()) {
            DB::table('password_reset_otps')->where('email', $request->email)->delete();
            return back()->with('error', 'Kode OTP sudah kadaluarsa. Silakan request ulang.')->withInput();
        }

        if (Hash::check($request->otp, $record->otp)) {
            // Berhasil verifikasi, kirim ke halaman ganti password
            return redirect()->route('password.otp.resetForm')->with('email', $request->email)->with('otp_verified', true);
        }

        return back()->with('error', 'Kode OTP salah.')
                     ->with('email', $request->email)
                     ->withInput();
    }

    // 5. Tampilkan form password baru
    public function resetForm(Request $request)
    {
        if (!session('otp_verified') || !session('email')) {
            return redirect()->route('password.request');
        }
        return view('auth.reset-password-otp', ['email' => session('email')]);
    }

    // 6. Proses update password baru
    public function update(Request $request)
    {
        // Wajib sudah verifikasi OTP di sesi ini, dan email harus sama
        if (!session('otp_verified') || session('email') !== $request->email) {
            return redirect()->route('password.request')
                             ->with('error', 'Silakan verifikasi kode OTP terlebih dahulu.');
        }

        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed'
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->with('error', 'User tidak ditemukan.');
        }

        $user->forceFill([
            'password' => Hash::make($request->password)
        ])->save();

        // Hapus token OTP dan status verifikasi sesi
        DB::table('password_reset_otps')->where('email', $request->email)->delete();
        session()->forget(['otp_verified', 'email']);

        return redirect()->route('login')->with('status', 'Password berhasil diubah. Silakan login dengan password baru Anda.');
    }
}
