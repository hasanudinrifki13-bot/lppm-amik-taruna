<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Tugas - {{ $nomor_surat }}</title>
    <style>
        @page {
            size: A4;
            margin: 1.2cm 2cm 1.2cm 2cm;
        }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 11pt;
            line-height: 1.4;
            color: black;
            margin: 0;
            padding: 0;
        }

        /* Kop Surat */
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3.5px double black;
            padding-bottom: 5px;
            margin-bottom: 20px;
        }
        .logo-col {
            width: 75px;
            vertical-align: middle;
            padding-bottom: 5px;
        }
        .logo-col img {
            width: 100px;
            height: auto;
        }
        .teks-kop {
            text-align: center;
            vertical-align: middle;
            padding-left: 10px;
            padding-bottom: 5px;
        }
        .teks-kop h4 {
            margin: 0;
            padding: 0;
            font-size: 10pt;
            font-weight: bold;
            text-transform: uppercase;
            font-family: "Times New Roman", Times, serif;
            letter-spacing: 0.2px;
        }
        .teks-kop h5 {
            text-align: center;
            margin: 1px 0 0 0;
            padding: 0;
            font-size: 16pt;
            font-weight: bold;
            font-family: "Times New Roman", Times, serif;
        }
        .teks-kop p {
            text-align: center;
            margin: 2px 0 0 0;
            padding: 0;
            font-size: 8.5pt;
            line-height: 1.2;
            font-family: "Times New Roman", Times, serif;
        }

        /* Judul Surat */
        .judul-surat {
            text-align: center;
            margin-top: 15px;
            margin-bottom: 20px;
        }
        .judul-surat h4 {
            letter-spacing: 3px;
            text-decoration: underline;
            margin: 0;
            font-size: 13pt;
            text-transform: uppercase;
            font-weight: bold;
        }
        .judul-surat p {
            margin: 3px 0 0 0;
            font-size: 11pt;
            text-align: center;
        }

        /* Detail List */
        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin-left: 20px;
            margin-bottom: 15px;
        }
        .detail-table td {
            border: none;
            padding: 2px 0;
            vertical-align: top;
        }

        /* Paragraphs */
        p {
            margin: 0 0 10px 0;
            text-align: justify;
        }
    </style>
</head>
<body>

    @php
        $logoPath = public_path('img/lppmlogo.png');
        if(file_exists($logoPath)){
            $logoData = base64_encode(file_get_contents($logoPath));
            $logoSrc = 'data:image/png;base64,' . $logoData;
        } else {
            $logoSrc = "";
        }

        // Academic period dates helper (Fallback if not set by admin)
        $createdAt = $proposal->created_at ?? now();
        $month = $createdAt->month;
        $year = $proposal->tahun ?? $createdAt->year;
        if ($month >= 3 && $month <= 8) {
            $fallback_tanggal = "16 Februari – 19 Juni " . $year;
        } else {
            $fallback_tanggal = "16 September – 19 Januari " . ($year + 1);
        }

        $tanggal_tugas = $proposal->tanggal_pelaksanaan_tugas ?? $fallback_tanggal;
        $tempat_tugas = $proposal->tempat_pelaksanaan_tugas ?? "AMIK Taruna Probolinggo";
    @endphp

    <table class="kop-table">
        <tr>
            <td class="logo-col">
                @if($logoSrc)
                    <img src="{{ $logoSrc }}" alt="Logo">
                @endif
            </td>
            <td class="teks-kop">
                <h4>LEMBAGA PENELITIAN DAN PENGABDIAN KEPADA MASYARAKAT (LPPM)</h4>
                <h5>AMIK TARUNA</h5>
                <p>Jl. Raya Leces No. A3, Leces, Probolinggo</p>
                <p>Telp. (0335) 681497, Fax. (0335) 680505, email : lppm.amik.taruna.probolinggo@gmail.com</p>
            </td>
        </tr>
    </table>

    <div class="judul-surat">
        <h4>S U R A T   T U G A S</h4>
        <p>Nomor: {{ $nomor_surat }}</p>
    </div>

    <p style="margin-bottom: 5px;">Yang bertanda tangan di bawah ini :</p>
    <table class="detail-table">
        <tr>
            <td style="width: 100px;">N a m a</td>
            <td style="width: 15px;">:</td>
            <td style="font-weight: bold;">{{ $nama_ttd }}</td>
        </tr>
        <tr>
            <td>NUPTK</td>
            <td>:</td>
            <td>{{ $nidn_ttd }}</td>
        </tr>
        <tr>
            <td>Jabatan</td>
            <td>:</td>
            <td>Ketua LPPM AMIK Taruna</td>
        </tr>
    </table>

    <p style="margin-bottom: 5px;">Dengan ini memberi tugas kepada :</p>
    <table class="detail-table">
        <!-- Ketua Tim -->
        <tr>
            <td style="width: 25px;">1.</td>
            <td style="width: 75px;">N a m a</td>
            <td style="width: 15px;">:</td>
            <td style="font-weight: bold;">{{ $proposal->user->name }}</td>
        </tr>
        <tr>
            <td></td>
            <td>{{ $proposal->user->role == 'mahasiswa' ? 'NIM' : 'NUPTK' }}</td>
            <td>:</td>
            <td>{{ $proposal->user->nidn ?? '-' }}</td>
        </tr>

        <!-- Anggota Tim -->
        @if(!empty($proposal->detail_anggota))
            @foreach($proposal->detail_anggota as $index => $anggota)
                @php
                    $person = \App\Models\User::where('nidn', $anggota['nidn'])->first();
                    $isMhs = $person && $person->role == 'mahasiswa';
                    $label = $isMhs ? 'NIM' : 'NUPTK';

                    // Bersihkan nama dari redundant "(NIM: ...)" jika ada
                    $cleanNama = preg_replace('/\s*\(NIM:\s*[\d-]+\)\s*/i', '', $anggota['nama']);
                    $cleanNama = preg_replace('/\s*\(NUPTK:\s*[\d-]+\)\s*/i', '', $cleanNama);
                @endphp
                <tr>
                    <td style="padding-top: 8px;">{{ $index + 2 }}.</td>
                    <td style="padding-top: 8px;">N a m a</td>
                    <td style="padding-top: 8px;">:</td>
                    <td style="font-weight: bold; padding-top: 8px;">{{ $cleanNama }}</td>
                </tr>
                <tr>
                    <td></td>
                    <td>{{ $label }}</td>
                    <td>:</td>
                    <td>{{ $anggota['nidn'] ?? '-' }}</td>
                </tr>
            @endforeach
        @endif
    </table>

    <p style="margin-bottom: 5px;">Untuk melakukan {{ $proposal->jenis }} dengan judul <strong>“{{ $proposal->judul }}”</strong>, pada:</p>
    <table class="detail-table">
        <tr>
            <td style="width: 100px;">Tanggal</td>
            <td style="width: 15px;">:</td>
            <td>{{ $tanggal_tugas }}</td>
        </tr>
        <tr>
            <td>Tempat</td>
            <td>:</td>
            <td>{{ $tempat_tugas }}</td>
        </tr>
    </table>

    <p style="margin-bottom: 25px;">Demikian Surat Tugas ini dibuat untuk dilaksanakan dengan penuh rasa tanggung jawab.</p>

    <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
        <tr>
            <td style="width: 50%; border: none;"></td>
            <td style="width: 50%; text-align: center; border: none;">
                Probolinggo, {{ \Carbon\Carbon::parse($proposal->updated_at)->translatedFormat('d F Y') }}<br>
                Ketua LPPM AMIK Taruna

                <div style="margin: 8px 0;">
                    @if($proposal->barcode_ttd)
                        <img src="{{ $barcode }}" alt="QR Code Verifikasi" style="width: 95px; height: 95px;">
                    @else
                        <div style="height: 95px; border: 1px dashed #ccc; line-height: 95px; font-size: 8pt; color: red;">
                            DRAFT - BELUM VALID
                        </div>
                    @endif
                </div>

                <strong style="text-decoration: underline;">{{ $nama_ttd }}</strong><br>
                NUPTK. {{ $nidn_ttd }}
            </td>
        </tr>
    </table>

</body>
</html>
