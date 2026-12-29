<!DOCTYPE html>
<html>
<head>
    <title>Cetak F2 - {{ $proposal->judul }}</title>
    <style>
        @page {
            margin: 1.5cm 2cm 1.5cm 2cm;
        }

        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 12pt;
            line-height: 1;
            color: #000;
        }

        /* Header SOP */
        .table-header { width: 100%; border-collapse: collapse; margin-bottom: 20px; table-layout: fixed; }
        .table-header td { border: 1px solid black; padding: 8px; vertical-align: middle; }
        .logo { width: 20%; text-align: center; }
        .title { width: 50%; text-align: center; font-weight: bold; font-size: 13pt; text-transform: uppercase; }
        .meta { width: 30%; font-size: 9pt; }

        /* Main Table */
        .table-main { width: 100%; border-collapse: collapse; margin-top: 5px; table-layout: fixed; }
        .table-main td { border: 1px solid black; padding: 6px 8px; vertical-align: top; word-wrap: break-word; }

        /* Definisi Lebar Kolom agar Konsisten */
        .col-1 { width: 5%; }
        .col-2 { width: 35%; }
        .col-3 { width: 60%; }

        .bg-gray { background-color: #f5f5f5; font-weight: bold; }
        .center { text-align: center; }
        .indent { padding-left: 20px !important; }
        .text-bold { font-weight: bold; }

        /* Footer Tanda Tangan */
        .table-footer { width: 100%; margin-top: 40px; border-collapse: collapse; }
        .table-footer td { border: none; width: 50%; text-align: center; vertical-align: bottom; }
        .spacer { height: 70px; }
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
            </td>
            <td class="title" rowspan="3">
                FORMULIR F2<br>
                <span style="font-weight: normal; font-size: 10pt; text-transform: none;">Pengajuan Proposal Pengabdian Kepada Masyarakat (PkM)</span>
            </td>
            <td class="meta">Revisi ke : 01</td>
        </tr>
        <tr>
            <td class="meta">Tanggal : {{ date('d/m/Y', strtotime($proposal->created_at)) }}</td>
        </tr>
        <tr>
            <td class="meta">Halaman : 1 / 1</td>
        </tr>
    </table>

    <table class="table-main">
        <tr>
            <td class="col-1 center" rowspan="4">1.</td>
            <td class="col-2 bg-gray">Dosen Pengusul (Ketua Tim)</td>
            <td class="col-3 bg-gray"></td>
        </tr>
        <tr>
            <td>Nama Lengkap</td>
            <td class="text-bold">{{ $proposal->user->name }}</td>
        </tr>
        <tr>
            <td>NIDN</td>
            <td>{{ $proposal->user->nidn ?? '-' }}</td>
        </tr>
        <tr>
            <td>Jabatan Fungsional</td>
            <td>{{ $proposal->user->jabatan ?? '-' }}</td>
        </tr>

        @php $listAnggota = $proposal->detail_anggota ?? []; @endphp
        <tr>
            <td class="col-1 center" rowspan="{{ (count($listAnggota) * 3) + 1 }}">2.</td>
            <td class="col-2 bg-gray">Anggota Tim Pengabdian</td>
            <td class="col-3 bg-gray"></td>
        </tr>
        @forelse($listAnggota as $index => $anggota)
            <tr>
                <td class="text-bold">Anggota {{ $index + 1 }}</td>
                <td class="text-bold">{{ $anggota['nama'] }}</td>
            </tr>
            <tr>
                <td class="indent">NIDN</td>
                <td>{{ $anggota['nidn'] ?? '-' }}</td>
            </tr>
            <tr>
                <td class="indent">Jabatan / Prodi</td>
                <td>{{ $anggota['prodi'] ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="2" class="center"><em>(Tidak ada anggota tambahan)</em></td>
            </tr>
        @endforelse

        <tr>
            <td class="col-1 center">3.</td>
            <td class="col-2 bg-gray">Judul Pengabdian Masyarakat</td>
            <td class="col-3 text-bold" style="text-align: justify;">{{ strtoupper($proposal->judul) }}</td>
        </tr>

        <tr>
            <td class="col-1 center">4.</td>
            <td class="col-2">Tahun Akademik / Jangka Waktu</td>
            <td class="col-3">{{ $proposal->tahun }} / {{ $proposal->jangka_waktu }} Bulan</td>
        </tr>

        <tr>
            <td class="col-1 center" rowspan="5">5.</td>
            <td class="col-2 bg-gray">Jumlah Usulan Dana</td>
            <td class="col-3 text-bold">Rp {{ number_format($proposal->dana_usulan, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="indent">a. Dana Mandiri</td>
            <td>Rp {{ number_format($proposal->dana_mandiri, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="indent">b. Dana Internal PT</td>
            <td>Rp {{ number_format($proposal->dana_pt, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="indent">c. Hibah Luar (Total)</td>
            <td>Rp {{ number_format($proposal->dana_hibah, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="col-label indent"><em>Detail Asal Hibah</em></td>
            <td class="col-content">
                @if(!empty($proposal->detail_hibah))
                    @foreach($proposal->detail_hibah as $h)
                        • {{ $h['asal'] }} (Rp {{ number_format($h['nominal'], 0, ',', '.') }})<br>
                    @endforeach
                @else
                    -
                @endif
            </td>
        </tr>
    </table>

    @php
        $ketuaLppm = \App\Models\User::getKetuaLppm();
        $namaKetua = $ketuaLppm ? $ketuaLppm->name : 'Kiky Zulkifli, S.Pd., M.Akun.';
        $nidnKetua = $ketuaLppm && $ketuaLppm->nidn ? $ketuaLppm->nidn : '0709029501';
    @endphp
    <table class="table-footer">
        <tr>
            <td>
                Mengetahui,<br>
                Ketua LPPM AMIK Taruna
                <div class="spacer"></div>
                <strong>( {{ $namaKetua }} )</strong><br>
                NIDN. {{ $nidnKetua }}
            </td>
            <td>
                Probolinggo, {{ date('d F Y') }}<br>
                Ketua Tim Pengabdi
                <div class="spacer"></div>
                <strong>( {{ $proposal->user->name }} )</strong><br>
                NIDN. {{ $proposal->user->nidn ?? '..........' }}
            </td>
        </tr>
    </table>

</body>
</html>
