<!DOCTYPE html>
<html>
<head>
    <title>Cetak Logbook Pelaksanaan Kegiatan</title>
    <style>
        @page { margin: 1.5cm; }
        body { font-family: "Times New Roman", Times, serif; font-size: 11pt; line-height: 1.4; color: #000; }

        /* Header SOP */
        .table-header { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table-header td { border: 1px solid black; padding: 8px; vertical-align: middle; }
        .logo { width: 15%; text-align: center; }
        .title { width: 55%; text-align: center; font-weight: bold; font-size: 11pt; text-transform: uppercase; }
        .meta { width: 30%; font-size: 8pt; }

        /* Detail Proposal Table */
        .table-detail { width: 100%; border-collapse: collapse; margin-top: 10px; margin-bottom: 20px; }
        .table-detail td { padding: 4px 8px; vertical-align: top; }
        .label-detail { width: 150px; font-weight: bold; }
        .colon-detail { width: 10px; text-align: center; }

        /* Tabel Konten */
        .table-content { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table-content th { border: 1px solid black; background-color: #f2f2f2; padding: 8px; font-weight: bold; text-align: center; font-size: 9pt; }
        .table-content td { border: 1px solid black; padding: 8px; vertical-align: top; font-size: 9pt; }
        
        /* Footer */
        .footer-wrapper { margin-top: 40px; width: 100%; }
        .footer-container { float: right; width: 230px; text-align: center; }
        .spacer { height: 15px; }
        .signature-space { height: 70px; }
    </style>
</head>
<body>

    {{-- KOP SURAT SOP --}}
    <table class="table-header">
        <tr>
            <td class="logo" rowspan="3">
                <img src="{{ public_path('img/lppmlogo.png') }}" style="width: 55px;">
                <br><span style="font-size: 6pt; font-weight: bold; display: block; margin-top: 2px;">LPPM AMIK TARUNA</span>
            </td>
            <td class="title" rowspan="3">
                LAPORAN LOGBOOK KEGIATAN<br>
                <span style="font-weight: normal; font-size: 9pt; text-transform: none;">Catatan Harian Pelaksanaan Penelitian / Pengabdian</span>
            </td>
            <td class="meta">Revisi ke : 01</td>
        </tr>
        <tr>
            <td class="meta">Tanggal : {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="meta">Halaman : 1 / 1</td>
        </tr>
    </table>

    <h4 style="margin-top: 15px; margin-bottom: 5px; text-transform: uppercase; border-bottom: 1px solid #000; padding-bottom: 3px;">I. Identitas Usulan</h4>
    <table class="table-detail">
        <tr>
            <td class="label-detail">Judul Kegiatan</td>
            <td class="colon-detail">:</td>
            <td><strong>{{ $proposal->judul }}</strong></td>
        </tr>
        <tr>
            <td class="label-detail">Jenis Usulan</td>
            <td class="colon-detail">:</td>
            <td>{{ $proposal->jenis == 'penelitian' ? 'Penelitian (F1)' : 'Pengabdian Masyarakat (F2)' }}</td>
        </tr>
        <tr>
            <td class="label-detail">Ketua Tim Pengusul</td>
            <td class="colon-detail">:</td>
            <td>{{ $proposal->user->name }} ({{ $proposal->user->role == 'mahasiswa' ? 'NIM' : 'NUPTK' }}: {{ $proposal->user->nidn }})</td>
        </tr>
        <tr>
            <td class="label-detail">Tahun Akademik</td>
            <td class="colon-detail">:</td>
            <td>Tahun {{ $proposal->tahun }}</td>
        </tr>
        <tr>
            <td class="label-detail">Nomor Surat Tugas</td>
            <td class="colon-detail">:</td>
            <td><code>{{ $proposal->nomor_surat_tugas ?? '-' }}</code></td>
        </tr>
    </table>

    <h4 style="margin-top: 15px; margin-bottom: 5px; text-transform: uppercase; border-bottom: 1px solid #000; padding-bottom: 3px;">II. Catatan Logbook Pelaksanaan</h4>
    <table class="table-content">
        <thead>
            <tr>
                <th style="width: 5%">No</th>
                <th style="width: 15%">Tanggal</th>
                <th style="width: 15%">Jenis</th>
                <th style="width: 40%">Uraian Kegiatan</th>
                <th style="width: 10%">Progres</th>
                <th style="width: 15%">Kendala</th>
            </tr>
        </thead>
        <tbody>
            @forelse($proposal->pelaksanaans as $index => $item)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td style="text-align: center;">{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                <td style="text-align: center;">{{ $item->jenis ?? 'Rutin' }}</td>
                <td>{{ $item->uraian }}</td>
                <td style="text-align: center;">{{ $item->capaian }}%</td>
                <td>{{ $item->kendala ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 20px; color: #777; font-style: italic;">Belum ada catatan pelaksanaan kegiatan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @php
        $total_capaian = min($proposal->pelaksanaans->sum('capaian'), 100);
        $ketuaLppm = \App\Models\User::getKetuaLppm();
        $namaKetua = $ketuaLppm ? $ketuaLppm->name : 'Kiky Zulkifli, S.Pd., M.Akun.';
        $nidnKetua = $ketuaLppm && $ketuaLppm->nidn ? $ketuaLppm->nidn : '0709029501';
    @endphp
    <p style="margin-top: 15px; font-weight: bold;">Total Akumulasi Capaian Kinerja: <span style="color: green;">{{ $total_capaian }}%</span></p>

    <div class="footer-wrapper">
        <div class="footer-container">
            Probolinggo, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
            Ketua LPPM AMIK Taruna,

            <div class="signature-space"></div>

            <strong>( {{ $namaKetua }} )</strong><br>
            NIDN: {{ $nidnKetua }}
        </div>
    </div>

</body>
</html>
