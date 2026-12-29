<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan untuk LPPM</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .wrapper { max-width: 600px; margin: 30px auto; background: #fff; border-radius: 10px; overflow: hidden; border: 1px solid #ddd; }
        .header { background: #1a5c38; padding: 30px 40px; text-align: center; }
        .header h1 { color: #fff; font-size: 22px; margin: 0; }
        .header p { color: rgba(255,255,255,0.8); font-size: 13px; margin: 6px 0 0; }
        .body { padding: 35px 40px; }
        .label { font-size: 11px; font-weight: bold; text-transform: uppercase; color: #888; letter-spacing: 0.5px; margin-bottom: 4px; }
        .value { font-size: 15px; color: #333; font-weight: 600; margin-bottom: 18px; }
        .pesan-box { background: #f8f8f8; border-left: 4px solid #1a5c38; border-radius: 6px; padding: 16px 20px; font-size: 15px; color: #333; line-height: 1.7; white-space: pre-wrap; }
        .footer { background: #f0f0f0; text-align: center; padding: 18px; font-size: 12px; color: #999; border-top: 1px solid #e0e0e0; }
        .badge { display: inline-block; background: #1a5c38; color: #fff; font-size: 11px; font-weight: bold; padding: 4px 12px; border-radius: 20px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            @if(!empty($logoDataUri))
            <img src="{{ $logoDataUri }}" alt="LPPM AMIK Taruna" style="max-height: 60px; width: auto; margin-bottom: 10px; display: block; margin-left: auto; margin-right: auto;">
            @else
            <div style="color:#fff; font-size:18px; font-weight:bold; margin-bottom:10px;">LPPM AMIK Taruna</div>
            @endif
            <h1>📩 Pesan Baru untuk LPPM</h1>
            <p>LPPM AMIK Taruna Probolinggo — SI-PEKA</p>
        </div>
        <div class="body">
            <span class="badge">Formulir Kontak Website</span>

            <div class="label">Nama Pengirim</div>
            <div class="value">{{ $namaPengirim }}</div>

            <div class="label">Alamat Email Pengirim</div>
            <div class="value"><a href="mailto:{{ $emailPengirim }}" style="color: #1a5c38;">{{ $emailPengirim }}</a></div>

            <div class="label">Isi Pesan</div>
            <div class="pesan-box">{{ $pesanKontak }}</div>
        </div>
        <div class="footer">
            Email ini dikirim secara otomatis dari formulir kontak SI-PEKA &mdash; LPPM AMIK Taruna Probolinggo.<br>
            Balas ke pengirim: <a href="mailto:{{ $emailPengirim }}" style="color: #1a5c38;">{{ $emailPengirim }}</a>
        </div>
    </div>
</body>
</html>
