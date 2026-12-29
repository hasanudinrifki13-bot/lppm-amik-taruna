<!DOCTYPE html>
<html>
<head>
    <title>Kuitansi Pembayaran - PROP-{{ str_pad($proposal->id, 5, '0', STR_PAD_LEFT) }}</title>
    <style>
        @page {
            size: a5 landscape;
            margin: 0.8cm;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 10pt;
            line-height: 1.3;
            color: #000;
            background-color: #fff;
        }

        .border-container {
            border: 2px solid #000;
            padding: 12px;
            height: 98%;
            box-sizing: border-box;
            position: relative;
        }

        /* Kop/Header */
        .header-table {
            width: 100%;
            border-bottom: 2px double #000;
            padding-bottom: 8px;
            margin-bottom: 12px;
        }

        .header-logo {
            width: 50px;
            vertical-align: middle;
        }

        .header-text {
            vertical-align: middle;
            padding-left: 8px;
        }

        .header-title {
            font-size: 11pt;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .header-subtitle {
            font-size: 7pt;
            font-weight: normal;
        }

        .voucher-title {
            text-align: right;
            vertical-align: middle;
            font-size: 11pt;
            font-weight: bold;
            text-decoration: underline;
        }

        /* Detail Form */
        .form-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        .form-table td {
            padding: 4px 6px;
            vertical-align: top;
        }

        .label-col {
            width: 120px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .colon-col {
            width: 10px;
            text-align: center;
        }

        .value-col {
            border-bottom: 1px dashed #000;
        }

        .amount-box {
            border: 2px solid #000;
            background-color: #f5f5f5;
            padding: 6px 12px;
            font-size: 11pt;
            font-weight: bold;
            display: inline-block;
            margin-top: 5px;
        }

        /* Signatures block */
        .signature-table {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
        }

        .signature-table td {
            text-align: center;
            vertical-align: bottom;
            width: 33.33%;
            padding-bottom: 5px;
        }

        .sig-line {
            width: 130px;
            border-bottom: 1px solid #000;
            margin: 0 auto 3px auto;
            height: 45px;
        }

        .footer-note {
            position: absolute;
            bottom: 5px;
            left: 12px;
            font-size: 6pt;
            color: #555;
            font-style: italic;
        }
    </style>
</head>
<body>

    @php
        function terbilang($angka) {
            $angka = abs((float)$angka);
            $baca = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
            $terbilang = "";
            
            if ($angka < 12) {
                $terbilang = " " . $baca[$angka];
            } else if ($angka < 20) {
                $terbilang = terbilang($angka - 10) . " belas";
            } else if ($angka < 100) {
                $terbilang = terbilang(floor($angka / 10)) . " puluh" . terbilang($angka % 10);
            } else if ($angka < 200) {
                $terbilang = " seratus" . terbilang($angka - 100);
            } else if ($angka < 1000) {
                $terbilang = terbilang(floor($angka / 100)) . " ratus" . terbilang($angka % 100);
            } else if ($angka < 2000) {
                $terbilang = " seribu" . terbilang($angka - 1000);
            } else if ($angka < 1000000) {
                $terbilang = terbilang(floor($angka / 1000)) . " ribu" . terbilang($angka % 1000);
            } else if ($angka < 1000000000) {
                $terbilang = terbilang(floor($angka / 1000000)) . " juta" . terbilang($angka % 1000000);
            } else if ($angka < 1000000000000) {
                $terbilang = terbilang(floor($angka / 1000000000)) . " milyar" . terbilang(fmod($angka, 1000000000));
            } else if ($angka < 1000000000000000) {
                $terbilang = terbilang(floor($angka / 1000000000000)) . " trilyun" . terbilang(fmod($angka, 1000000000000));
            }
            
            return $terbilang;
        }

        $terbilangNominal = ucwords(trim(terbilang($proposal->dana_pt))) . " Rupiah";
        $ketuaLppm = \App\Models\User::getKetuaLppm();
        $namaKetua = $ketuaLppm ? $ketuaLppm->name : 'Kiky Zulkifli, S.Pd., M.Akun.';
        $nidnKetua = $ketuaLppm && $ketuaLppm->nidn ? $ketuaLppm->nidn : '0709029501';

        $direkturActive = \App\Models\User::getDirektur();
        $namaDirektur = $direkturActive ? $direkturActive->name : 'Nama Direktur';
        $nidnDirektur = $direkturActive && $direkturActive->nidn ? $direkturActive->nidn : '-';
    @endphp

    <div class="border-container">
        {{-- Header Kuitansi SOP --}}
        <table class="header-table">
            <tr>
                <td style="width: 60%; vertical-align: middle;">
                    <table>
                        <tr>
                            <td style="padding: 0;"><img src="{{ public_path('img/lppmlogo.png') }}" class="header-logo"></td>
                            <td class="header-text">
                                <div class="header-title">AMIK TARUNA PROBOLINGGO</div>
                                <div class="header-subtitle">Lembaga Penelitian & Pengabdian Masyarakat (LPPM)</div>
                            </td>
                        </tr>
                    </table>
                </td>
                <td class="voucher-title">BUKTI PERSETUJUAN PENDANAAN</td>
            </tr>
        </table>

        {{-- Form Details --}}
        <table class="form-table">
            <tr>
                <td class="label-col">No. Voucher</td>
                <td class="colon-col">:</td>
                <td class="value-col" style="font-weight: bold; font-family: monospace;">KAS-{{ date('Y', strtotime($proposal->updated_at)) }}-{{ str_pad($proposal->id, 5, '0', STR_PAD_LEFT) }}</td>
            </tr>
            <tr>
                <td class="label-col">Sudah Terima Dari</td>
                <td class="colon-col">:</td>
                <td class="value-col">Direktur AMIK Taruna Probolinggo</td>
            </tr>
            <tr>
                <td class="label-col">Dibayarkan Kepada</td>
                <td class="colon-col">:</td>
                <td class="value-col"><strong>{{ $proposal->user->name }}</strong> ({{ $proposal->user->role == 'mahasiswa' ? 'NIM' : 'NUPTK' }}: {{ $proposal->user->nidn ?? '-' }})</td>
            </tr>
            <tr>
                <td class="label-col">Banyaknya Uang</td>
                <td class="colon-col">:</td>
                <td class="value-col" style="font-style: italic; background-color: #f9f9f9; font-weight: bold; border: 1px dashed #000; padding: 4px 6px;">
                    *** {{ $terbilangNominal }} ***
                </td>
            </tr>
            <tr>
                <td class="label-col">Untuk Pembayaran</td>
                <td class="colon-col">:</td>
                <td class="value-col">
                    Persetujuan pendanaan internal PT untuk proposal {{ $proposal->jenis }} dengan judul:<br>
                    <strong>"{{ $proposal->judul }}"</strong> (Tahun Akademik: {{ $proposal->tahun }})
                </td>
            </tr>
        </table>

        <div class="amount-box">
            RP. {{ number_format($proposal->dana_pt, 0, ',', '.') }},-
        </div>

        {{-- Signatures block --}}
        <table class="signature-table">
            <tr>
                <td>
                    Menyetujui Pendanaan,<br>
                    Ketua LPPM AMIK Taruna
                    <div class="sig-line"></div>
                    <strong>{{ $namaKetua }}</strong><br>
                    NIDN. {{ $nidnKetua }}
                </td>
                <td>
                    Disetujui Oleh,<br>
                    Direktur AMIK Taruna
                    <div class="sig-line"></div>
                    <strong>{{ $namaDirektur }}</strong><br>
                    NUPTK. {{ $nidnDirektur }}
                </td>
                <td>
                    Probolinggo, {{ \Carbon\Carbon::parse($proposal->updated_at)->translatedFormat('d F Y') }}<br>
                    Penerima Uang,
                    <div class="sig-line"></div>
                    <strong>{{ $proposal->user->name }}</strong>
                </td>
            </tr>
        </table>

        <div class="footer-note">
            * Lembar 1: LPPM (Arsip Keuangan) | Lembar 2: Penerima (Dosen) | Dibuat otomatis oleh Sistem Informasi LPPM AMIK Taruna
        </div>
    </div>

</body>
</html>
