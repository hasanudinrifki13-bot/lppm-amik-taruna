<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemberitahuan Surat Tugas</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7fa; margin: 0; padding: 20px; color: #333; }
        .email-container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .email-header { background-color: #6777ef; padding: 20px; text-align: center; color: white; }
        .email-header h2 { margin: 0; font-size: 24px; }
        .email-body { padding: 30px; line-height: 1.6; }
        .email-body h3 { color: #6777ef; margin-top: 0; }
        .detail-box { background: #f8f9fa; border-left: 4px solid #6777ef; padding: 15px; margin: 20px 0; border-radius: 4px; }
        .detail-box p { margin: 5px 0; }
        .email-footer { background: #f8f9fa; padding: 20px; text-align: center; font-size: 13px; color: #777; border-top: 1px solid #eaeaea; }
        .btn { display: inline-block; padding: 10px 20px; background-color: #6777ef; color: #ffffff; text-decoration: none; border-radius: 4px; font-weight: bold; margin-top: 15px; }
        .btn:hover { background-color: #5563c1; }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            @if(!empty($logoDataUri))
            <img src="{{ $logoDataUri }}" alt="LPPM AMIK Taruna" style="max-height: 65px; width: auto; margin-bottom: 10px; display: block; margin-left: auto; margin-right: auto;">
            @else
            <div style="color:#fff; font-size:18px; font-weight:bold; margin-bottom:10px;">LPPM AMIK Taruna</div>
            @endif
            <h2>Pemberitahuan Surat Tugas</h2>
        </div>
        
        <div class="email-body">
            <h3>Halo, {{ $proposal->user->name }}!</h3>
            <p>Kami memberitahukan bahwa <strong>Surat Tugas</strong> untuk pengajuan {{ $proposal->jenis }} Anda telah berhasil diterbitkan oleh bagian Administrasi LPPM AMIK Taruna Probolinggo.</p>
            
            <div class="detail-box">
                <p><strong>Judul Proposal:</strong><br>{{ $proposal->judul }}</p>
                <p><strong>Nomor Surat Tugas:</strong><br>{{ $proposal->nomor_surat_tugas }}</p>
                <p><strong>Tanggal Pelaksanaan:</strong><br>{{ $proposal->tanggal_pelaksanaan_tugas ?? '-' }}</p>
            </div>
            
            <p>Silakan login ke sistem SI-PEKA menggunakan akun Anda untuk mengunduh (download) dokumen Surat Tugas resmi tersebut.</p>
            <p>Jangan lupa untuk segera memulai pelaksanaan kegiatan dan rutin mengisi Logbook/Catatan Harian Anda di sistem.</p>
            
            <a href="{{ url('/') }}" class="btn" style="color: white;">Login ke Sistem SI-PEKA</a>
            
            <p style="margin-top: 25px;">Terima kasih,<br><strong>Admin LPPM AMIK Taruna</strong></p>
        </div>
        
        <div class="email-footer">
            &copy; {{ date('Y') }} SI-PEKA LPPM AMIK Taruna Probolinggo. Email ini dihasilkan secara otomatis.
        </div>
    </div>
</body>
</html>
