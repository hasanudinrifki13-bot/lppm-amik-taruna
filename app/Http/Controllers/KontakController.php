<?php

namespace App\Http\Controllers;

use App\Mail\KontakLppmMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class KontakController extends Controller
{
    /**
     * Kirim pesan kontak dari form welcome page ke email LPPM.
     */
    public function kirim(Request $request)
    {
        $request->validate([
            'nama'  => 'required|string|min:2|max:100',
            'email' => 'required|email|max:100',
            'pesan' => 'required|string|min:10|max:3000',
        ], [
            'nama.required'  => 'Nama lengkap wajib diisi.',
            'nama.min'       => 'Nama minimal 2 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'pesan.required' => 'Isi pesan wajib diisi.',
            'pesan.min'      => 'Pesan minimal 10 karakter.',
        ]);

        try {
            // Kirim ke email LPPM (dari konfigurasi MAIL_TO_LPPM di .env)
            $tujuan = config('mail.lppm_address', env('MAIL_TO_LPPM', 'lppm.amik.taruna.probolinggo@gmail.com'));

            Mail::to($tujuan)->send(new KontakLppmMail(
                $request->nama,
                $request->email,
                $request->pesan,
            ));

            return back()
                ->with('kontak_success', 'Pesan Anda berhasil dikirim! Kami akan segera menghubungi Anda.')
                ->withInput(['nama' => '', 'email' => '', 'pesan' => '']);

        } catch (\Exception $e) {
            \Log::error('Gagal kirim email kontak LPPM: ' . $e->getMessage());

            return back()
                ->with('kontak_error', 'Maaf, pesan gagal terkirim. Silakan coba beberapa saat lagi atau hubungi kami langsung via email.')
                ->withInput($request->only('nama', 'email', 'pesan'));
        }
    }
}
