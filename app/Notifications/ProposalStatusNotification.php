<?php

namespace App\Notifications;

use App\Models\Proposal;
use App\Services\WhatsappService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class ProposalStatusNotification extends Notification
{
    use Queueable;

    protected $proposal;
    protected $type;

    /**
     * Create a new notification instance.
     */
    public function __construct(Proposal $proposal, string $type)
    {
        $this->proposal = $proposal;
        $this->type = $type;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     * Setelah email dibangun, juga kirimkan WA via Fonnte.
     */
    public function toMail($notifiable)
    {
        $mail = new MailMessage;

        // Greeting formal Indonesia
        $mail->greeting('Yth. Bapak/Ibu ' . $notifiable->name . ',');

        switch ($this->type) {
            case 'lppm_approve':
                $mail->subject('Proposal Disetujui LPPM & Surat Tugas Diterbitkan')
                    ->line('Dengan hormat, kami menginformasikan bahwa proposal penelitian/pengabdian Anda telah disetujui oleh LPPM AMIK Taruna.')
                    ->line('**Detail Proposal:**')
                    ->line('• **Judul:** ' . $this->proposal->judul)
                    ->line('• **Tahun:** ' . $this->proposal->tahun)
                    ->line('• **Jenis:** ' . ucwords($this->proposal->jenis))
                    ->line('• **Nomor Surat Tugas:** ' . ($this->proposal->nomor_surat_tugas ?? 'Akan diterbitkan oleh Administrasi'))
                    ->line('**Catatan LPPM:** ' . ($this->proposal->catatan ?? 'Tidak ada catatan khusus.'))
                    ->action('Lihat Dashboard Pelaksanaan', route('dosen.pelaksanaan.index'))
                    ->line('Terima kasih atas dedikasi Anda dalam meningkatkan kualitas penelitian dan pengabdian.');
                break;

            case 'lppm_reject':
                $mail->subject('Proposal Ditinjau LPPM (Ditolak/Perlu Revisi)')
                    ->line('Dengan hormat, kami menginformasikan bahwa proposal Anda telah ditolak atau memerlukan revisi dari LPPM AMIK Taruna.')
                    ->line('**Detail Proposal:**')
                    ->line('• **Judul:** ' . $this->proposal->judul)
                    ->line('• **Tahun:** ' . $this->proposal->tahun)
                    ->line('• **Jenis:** ' . ucwords($this->proposal->jenis))
                    ->line('**Alasan / Catatan LPPM:**')
                    ->line('"' . ($this->proposal->catatan ?? 'Tidak ada rincian catatan.') . '"')
                    ->action('Revisi Proposal', route('proposal.index'))
                    ->line('Silakan lakukan penyesuaian/revisi proposal sesuai dengan catatan di atas.');
                break;

            case 'wadir_approve':
                $mail->subject('Persetujuan Pencairan Dana PT oleh Wadir II')
                    ->line('Kabar baik! Kami menginformasikan bahwa pengajuan pencairan Dana PT untuk proposal Anda telah disetujui oleh Wadir II.')
                    ->line('**Detail Proposal & Pendanaan:**')
                    ->line('• **Judul:** ' . $this->proposal->judul)
                    ->line('• **Dana PT yang Disetujui:** Rp ' . number_format($this->proposal->dana_pt, 0, ',', '.'))
                    ->line('• **Status Keuangan:** Disetujui & Siap Dicairkan')
                    ->action('Lihat Riwayat Pencairan', route('proposal.index'))
                    ->line('Silakan berkoordinasi dengan Bagian Administrasi / Keuangan Wadir II untuk proses pencairan/penyerahan dana.');
                break;

            case 'wadir_reject':
                $mail->subject('Revisi Keuangan Proposal oleh Wadir II')
                    ->line('Dengan hormat, kami menginformasikan bahwa pengajuan keuangan atau pencairan dana untuk proposal Anda memerlukan revisi berdasarkan tinjauan Wadir II.')
                    ->line('**Detail Proposal:**')
                    ->line('• **Judul:** ' . $this->proposal->judul)
                    ->line('**Catatan Revisi Keuangan Wadir II:**')
                    ->line('"' . ($this->proposal->catatan_keuangan ?? 'Tidak ada rincian catatan keuangan.') . '"')
                    ->action('Perbaiki Pengajuan Keuangan', route('proposal.index'))
                    ->line('Mohon segera melakukan perbaikan dokumen atau rincian anggaran yang diminta agar proses pencairan dapat dilanjutkan.');
                break;

            case 'laporan_approve':
                $mail->subject('Laporan Akhir Disetujui - LPPM AMIK Taruna')
                    ->line('Dengan hormat, kami menginformasikan bahwa Laporan Akhir untuk proposal Anda telah resmi disetujui oleh LPPM AMIK Taruna.')
                    ->line('**Detail Proposal:**')
                    ->line('• **Judul:** ' . $this->proposal->judul)
                    ->line('• **Tanda Tangan Digital (QR):** Telah diverifikasi dan diaktifkan.')
                    ->line('**Catatan LPPM:** ' . ($this->proposal->catatan_laporan ?? 'Laporan akhir telah memenuhi standar yang ditentukan.'))
                    ->action('Lihat Status Laporan', route('dosen.laporan.index'))
                    ->line('Selamat atas terselesaikannya seluruh rangkaian kegiatan program penelitian/pengabdian Anda.');
                break;

            case 'laporan_revisi':
                $mail->subject('Revisi Laporan Akhir - LPPM AMIK Taruna')
                    ->line('Dengan hormat, kami menginformasikan bahwa Laporan Akhir yang Anda unggah memerlukan beberapa revisi agar dapat disetujui.')
                    ->line('**Detail Proposal:**')
                    ->line('• **Judul:** ' . $this->proposal->judul)
                    ->line('**Catatan Revisi Laporan Akhir:**')
                    ->line('"' . ($this->proposal->catatan_laporan ?? 'Mohon cek catatan revisi di dashboard.') . '"')
                    ->action('Revisi Laporan Akhir', route('dosen.laporan.index'))
                    ->line('Mohon untuk mengunggah berkas revisi laporan akhir sesegera mungkin agar proses validasi akhir selesai.');
                break;

            default:
                $mail->subject('Pemberitahuan Status Proposal')
                    ->line('Ada perubahan status pada proposal Anda dengan judul: ' . $this->proposal->judul)
                    ->action('Cek Proposal', route('proposal.index'));
        }

        // Penutup formal
        $mail->salutation("Salam Hormat,\nLPPM AMIK Taruna");

        // ─── KIRIM NOTIFIKASI WHATSAPP SETELAH EMAIL ───────────────────────
        $this->sendWhatsapp($notifiable);

        return $mail;
    }

    /**
     * Kirim pesan WhatsApp via Fonnte.
     * Hanya berjalan jika user memiliki nomor HP (no_hp) yang valid.
     */
    protected function sendWhatsapp($notifiable): void
    {
        // Cek apakah ada token Fonnte dan nomor HP tujuan
        if (empty(config('services.fonnte.token'))) {
            return; // Token belum dikonfigurasi, lewati
        }

        $noHp = $notifiable->no_hp ?? null;
        if (empty($noHp)) {
            Log::info("WhatsApp skip: {$notifiable->name} tidak punya nomor HP.");
            return;
        }

        $message = $this->buildWhatsappMessage($notifiable);

        try {
            $wa = new WhatsappService();
            $wa->send($noHp, $message);
        } catch (\Exception $e) {
            Log::error('WhatsApp send failed: ' . $e->getMessage());
        }
    }

    /**
     * Membangun teks pesan WhatsApp sesuai tipe notifikasi.
     */
    protected function buildWhatsappMessage($notifiable): string
    {
        $judul    = $this->proposal->judul;
        $tahun    = $this->proposal->tahun;
        $nama     = $notifiable->name;
        $catatan  = $this->proposal->catatan ?? '-';
        $catatanKeuangan = $this->proposal->catatan_keuangan ?? '-';
        $catatanLaporan  = $this->proposal->catatan_laporan ?? '-';
        $danaPt   = 'Rp ' . number_format($this->proposal->dana_pt ?? 0, 0, ',', '.');
        $nomorSurat = $this->proposal->nomor_surat_tugas ?? 'Akan diterbitkan oleh Administrasi';

        switch ($this->type) {
            case 'lppm_approve':
                return "📋 *LPPM AMIK Taruna*\n\n"
                    . "Yth. Bapak/Ibu _{$nama}_,\n\n"
                    . "✅ Proposal Anda telah *DISETUJUI* oleh LPPM.\n\n"
                    . "📌 *Judul:* {$judul}\n"
                    . "📅 *Tahun:* {$tahun}\n"
                    . "🔖 *Nomor Surat Tugas:* {$nomorSurat}\n"
                    . "📝 *Catatan:* {$catatan}\n\n"
                    . "Silakan cek dashboard untuk memulai logbook pelaksanaan kegiatan.\n\n"
                    . "_Salam Hormat,_\n_LPPM AMIK Taruna_";

            case 'lppm_reject':
                return "📋 *LPPM AMIK Taruna*\n\n"
                    . "Yth. Bapak/Ibu _{$nama}_,\n\n"
                    . "❌ Proposal Anda *DITOLAK / PERLU REVISI* oleh LPPM.\n\n"
                    . "📌 *Judul:* {$judul}\n"
                    . "📅 *Tahun:* {$tahun}\n"
                    . "📝 *Alasan/Catatan LPPM:*\n\"{$catatan}\"\n\n"
                    . "Silakan lakukan revisi dan ajukan kembali melalui dashboard.\n\n"
                    . "_Salam Hormat,_\n_LPPM AMIK Taruna_";

            case 'wadir_approve':
                return "💰 *LPPM AMIK Taruna*\n\n"
                    . "Yth. Bapak/Ibu _{$nama}_,\n\n"
                    . "✅ Pencairan Dana PT untuk proposal Anda telah *DISETUJUI* oleh Wadir II.\n\n"
                    . "📌 *Judul:* {$judul}\n"
                    . "💵 *Dana PT Disetujui:* {$danaPt}\n"
                    . "📊 *Status:* Siap Dicairkan\n\n"
                    . "Silakan koordinasi dengan Bagian Keuangan untuk pencairan dana.\n\n"
                    . "_Salam Hormat,_\n_LPPM AMIK Taruna_";

            case 'wadir_reject':
                return "💰 *LPPM AMIK Taruna*\n\n"
                    . "Yth. Bapak/Ibu _{$nama}_,\n\n"
                    . "⚠️ Pengajuan keuangan proposal Anda *PERLU REVISI* oleh Wadir II.\n\n"
                    . "📌 *Judul:* {$judul}\n"
                    . "📝 *Catatan Revisi Wadir II:*\n\"{$catatanKeuangan}\"\n\n"
                    . "Mohon segera perbaiki dokumen keuangan yang diminta.\n\n"
                    . "_Salam Hormat,_\n_LPPM AMIK Taruna_";

            case 'laporan_approve':
                return "📄 *LPPM AMIK Taruna*\n\n"
                    . "Yth. Bapak/Ibu _{$nama}_,\n\n"
                    . "🎉 Laporan Akhir Anda telah *DISETUJUI* oleh LPPM AMIK Taruna!\n\n"
                    . "📌 *Judul:* {$judul}\n"
                    . "✅ *TTD Digital (QR):* Aktif & Terverifikasi\n"
                    . "📝 *Catatan:* {$catatanLaporan}\n\n"
                    . "Selamat! Seluruh rangkaian kegiatan telah selesai.\n\n"
                    . "_Salam Hormat,_\n_LPPM AMIK Taruna_";

            case 'laporan_revisi':
                return "📄 *LPPM AMIK Taruna*\n\n"
                    . "Yth. Bapak/Ibu _{$nama}_,\n\n"
                    . "⚠️ Laporan Akhir Anda *PERLU DIREVISI* oleh LPPM.\n\n"
                    . "📌 *Judul:* {$judul}\n"
                    . "📝 *Catatan Revisi:*\n\"{$catatanLaporan}\"\n\n"
                    . "Mohon unggah revisi laporan akhir sesegera mungkin melalui dashboard.\n\n"
                    . "_Salam Hormat,_\n_LPPM AMIK Taruna_";

            default:
                return "📋 *LPPM AMIK Taruna*\n\n"
                    . "Yth. Bapak/Ibu _{$nama}_,\n\n"
                    . "Ada pembaruan status pada proposal Anda:\n"
                    . "📌 *Judul:* {$judul}\n\n"
                    . "Silakan cek dashboard LPPM untuk informasi lengkap.\n\n"
                    . "_Salam Hormat,_\n_LPPM AMIK Taruna_";
        }
    }
}
