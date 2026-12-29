<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    protected string $token;
    protected string $apiUrl = 'https://api.fonnte.com/send';

    public function __construct()
    {
        $this->token = config('services.fonnte.token', '');
    }

    /**
     * Normalisasi nomor telepon ke format internasional tanpa '+'
     * Contoh: 08123456789 → 628123456789
     *         +628123456789 → 628123456789
     */
    protected function normalizePhone(string $phone): string
    {
        // Hapus semua karakter non-digit
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // Ganti awalan 0 dengan 62 (kode negara Indonesia)
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        return $phone;
    }

    /**
     * Mengirim pesan WhatsApp ke nomor tujuan via Fonnte API.
     *
     * @param string $to    Nomor HP tujuan (format bebas: 08xx / +628xx)
     * @param string $message Teks pesan yang akan dikirim
     * @return bool True jika berhasil, false jika gagal
     */
    public function send(string $to, string $message): bool
    {
        if (empty($this->token)) {
            Log::warning('WhatsappService: FONNTE_TOKEN belum dikonfigurasi di .env');
            return false;
        }

        $target = $this->normalizePhone($to);

        if (strlen($target) < 10) {
            Log::warning("WhatsappService: Nomor tidak valid setelah normalisasi: {$target}");
            return false;
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'Authorization' => $this->token,
                ])
                ->post($this->apiUrl, [
                    'target'  => $target,
                    'message' => $message,
                    'countryCode' => '62',
                ]);

            $body = $response->json();

            if ($response->successful() && isset($body['status']) && $body['status'] === true) {
                Log::info("WhatsappService: Pesan terkirim ke {$target}");
                return true;
            } else {
                Log::warning("WhatsappService: Gagal kirim ke {$target}. Response: " . json_encode($body));
                return false;
            }
        } catch (\Exception $e) {
            Log::error("WhatsappService: Exception saat kirim WA ke {$target}: " . $e->getMessage());
            return false;
        }
    }
}
