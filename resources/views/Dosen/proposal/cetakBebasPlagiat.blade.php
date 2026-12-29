<!DOCTYPE html>
<html>
<head>
    <title>Cetak F3 - Pernyataan Bebas Plagiat</title>
    <style>
        @page { margin: 1.5cm; }
        body { font-family: "Times New Roman", Times, serif; font-size: 12pt; line-height: 1.5; color: #000; }

        /* Header SOP */
        .table-header { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .table-header td { border: 1px solid black; padding: 10px; vertical-align: middle; }
        .logo { width: 15%; text-align: center; }
        .title { width: 55%; text-align: center; font-weight: bold; font-size: 12pt; text-transform: uppercase; }
        .meta { width: 30%; font-size: 9pt; }

        /* Tabel Konten */
        .table-content { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table-content td { border: 1px solid black; padding: 12px; vertical-align: top; }
        .num-col { width: 30px; text-align: center; font-weight: bold; }
        .label-col { width: 180px; font-weight: bold; }

        /* Footer */
        .footer-wrapper { margin-top: 50px; width: 100%; }
        .footer-container { float: right; width: 250px; text-align: center; }
        .spacer { height: 20px; }
        .signature-space { height: 80px; }
        .materai-box {
            margin: 5px auto;
            padding: 15px 5px;
            border: 1px dashed #ccc;
            width: 80px;
            font-size: 7pt;
            color: #777;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

    <table class="table-header">
        <tr>
            <td class="logo" rowspan="3">
                @php
                    $path = public_path('img/lppmlogo.png');
                    $type = pathinfo($path, PATHINFO_EXTENSION);
                    $data = file_get_contents($path);
                    $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                @endphp
                <img src="{{ $base64 }}" style="width: 100px;">
                <br><span style="font-size: 7pt; font-weight: bold;">LPPM AMIK TARUNA</span>
            </td>
            <td class="title" rowspan="3">
                FORMULIR F3<br>
                <span style="font-weight: normal; font-size: 11pt; text-transform: none;">Surat Pernyataan Bebas Plagiat</span>
            </td>
            <td class="meta">Revisi ke : 01</td>
        </tr>
        <tr>
            {{-- Mengambil tanggal hari ini atau tanggal disetujui --}}
            <td class="meta">Tanggal : {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="meta">Halaman : 1 / 1</td>
        </tr>
    </table>

    <p style="text-align: justify;">
        Sebagai persyaratan pengajuan proposal <strong>{{ $proposal->jenis }}</strong>, saya yang bertanda tangan di bawah ini menyatakan dengan sebenarnya bahwa:
    </p>

    <table class="table-content">
        <tr>
            <td class="num-col">1.</td>
            <td class="label-col">Judul {{ ucfirst($proposal->jenis) }}:</td>
            <td><strong style="text-transform: uppercase;">{{ $proposal->judul }}</strong></td>
        </tr>
        <tr>
            <td class="num-col">2.</td>
            <td colspan="2">
                {{ ucfirst($proposal->jenis) }} tersebut di atas adalah benar-benar hasil karya saya sendiri dan <strong>bebas dari tindakan plagiat</strong> atau pengambilan karya orang lain tanpa menyebutkan sumbernya secara benar.
            </td>
        </tr>
        <tr>
            <td class="num-col">3.</td>
            <td colspan="2">
                Apabila di kemudian hari terbukti bahwa informasi yang saya sampaikan tersebut di atas tidak sesuai dengan fakta yang sebenarnya, maka saya bersedia menerima sanksi sesuai dengan ketentuan yang berlaku dan bersedia mengembalikan dana yang telah diterima ke kas lembaga.
            </td>
        </tr>
    </table>

    <div class="footer-wrapper">
        <div class="footer-container">
            Probolinggo, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
            Ketua Tim Peneliti,

            <div class="spacer"></div>
            <div class="materai-box">Materai<br>10.000</div>
            <div class="signature-space"></div>

            ( <strong>{{ $proposal->user->name }}</strong> )<br>
            {{ $proposal->user->role == 'mahasiswa' ? 'NIM' : 'NUPTK' }}: {{ $proposal->user->nidn ?? '................' }}
        </div>
    </div>

</body>
</html>
