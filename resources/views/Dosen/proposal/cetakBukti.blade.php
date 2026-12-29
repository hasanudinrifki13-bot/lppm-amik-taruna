<!DOCTYPE html>
<html>
<head>
    <title>Bukti Pengajuan - {{ $proposal->judul }}</title>
    <style>
        @page { margin: 1.5cm; }
        body { font-family: "Times New Roman", Times, serif; font-size: 11pt; line-height: 1.4; color: #000; }

        /* Header SOP */
        .table-header { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        .table-header td { border: 1px solid black; padding: 8px; vertical-align: middle; }
        .logo { width: 15%; text-align: center; }
        .title { width: 55%; text-align: center; font-weight: bold; font-size: 11pt; text-transform: uppercase; }
        .meta { width: 30%; font-size: 8pt; }

        /* Detail Table */
        .table-detail { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table-detail th { border: 1px solid black; background-color: #f2f2f2; padding: 8px; font-weight: bold; text-align: left; font-size: 9pt; }
        .table-detail td { border: 1px solid black; padding: 8px; vertical-align: top; font-size: 9pt; }
        .label-detail { width: 25%; font-weight: bold; }
        .content-detail { width: 75%; }

        /* Footer */
        .footer-wrapper { margin-top: 40px; width: 100%; }
        .footer-container { float: right; width: 230px; text-align: center; }
        .signature-space { height: 75px; }
    </style>
</head>
<body>

    {{-- KOP SURAT SOP --}}
    <table class="table-header">
        <tr>
            <td class="logo" rowspan="3" style="width: 20%; text-align: center; border-right: 2px solid black;">
                @php
                    $path = public_path('img/lppmlogo.png');
                    $type = pathinfo($path, PATHINFO_EXTENSION);
                    $data = file_get_contents($path);
                    $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                @endphp
                <img src="{{ $base64 }}" style="width: 100px;">
                <br><span style="font-size: 6pt; font-weight: bold; display: block; margin-top: 2px;">LPPM AMIK TARUNA</span>
            </td>
            <td class="title" rowspan="3">
                BUKTI PENERIMAAN PROPOSAL<br>
                <span style="font-weight: normal; font-size: 9pt; text-transform: none;">Tanda Terima Administrasi Pengajuan Proposal</span>
            </td>
            <td class="meta">No. Bukti : BPK/{{ str_pad($proposal->id, 4, '0', STR_PAD_LEFT) }}/{{ $proposal->tahun }}</td>
        </tr>
        <tr>
            <td class="meta">Tanggal : {{ \Carbon\Carbon::parse($proposal->created_at)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="meta">Halaman : 1 / 1</td>
        </tr>
    </table>

    <p style="text-align: justify; font-size: 10pt; line-height: 1.5; margin-bottom: 15px;">
        Lembaga Penelitian dan Pengabdian kepada Masyarakat (LPPM) AMIK Taruna Probolinggo menerangkan bahwa proposal dengan rincian administrasi di bawah ini telah diterima sistem:
    </p>

    <table class="table-detail">
        <thead>
            <tr>
                <th colspan="2">Rincian Informasi Proposal</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="label-detail">ID Proposal / Registrasi</td>
                <td class="content-detail"><code>PROP-{{ str_pad($proposal->id, 5, '0', STR_PAD_LEFT) }}</code></td>
            </tr>
            <tr>
                <td class="label-detail">Judul Proposal</td>
                <td class="content-detail"><strong>{{ $proposal->judul }}</strong></td>
            </tr>
            <tr>
                <td class="label-detail">Kategori / Kategori Proposal</td>
                <td class="content-detail">{{ $proposal->jenis == 'penelitian' ? 'Penelitian (F1)' : 'Pengabdian Kepada Masyarakat (F2)' }}</td>
            </tr>
            <tr>
                <td class="label-detail">Ketua Pengusul (Dosen)</td>
                <td class="content-detail">{{ $proposal->user->name }} ({{ $proposal->user->role == 'mahasiswa' ? 'NIM' : 'NUPTK' }}: {{ $proposal->user->nidn ?? '-' }})</td>
            </tr>
            <tr>
                <td class="label-detail">Anggota Tim Pengusul</td>
                <td class="content-detail">
                    @if(!empty($proposal->detail_anggota))
                        <ol style="margin: 0; padding-left: 15px;">
                            @foreach($proposal->detail_anggota as $anggota)
                                <li>{{ $anggota['nama'] }} (NUPTK/NIM: {{ $anggota['nidn'] ?? '-' }} / {{ $anggota['prodi'] ?? '-' }})</li>
                            @endforeach
                        </ol>
                    @else
                        -
                    @endif
                </td>
            </tr>
            <tr>
                <td class="label-detail">Sumber Dana</td>
                <td class="content-detail">{{ $proposal->sumber_dana }}</td>
            </tr>
            <tr>
                <td class="label-detail">Jumlah Dana Usulan</td>
                <td class="content-detail">Rp {{ number_format($proposal->dana_usulan, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label-detail">Status Verifikasi Awal</td>
                <td class="content-detail">
                    <span style="font-weight: bold; text-transform: uppercase;">
                        @if($proposal->status == 'pending')
                            DALAM PROSES SELEKSI (PENDING)
                        @elseif($proposal->status == 'disetujui')
                            DISETUJUI LPPM
                        @elseif($proposal->status == 'revisi')
                            PERLU REVISI (REVISI)
                        @elseif($proposal->status == 'ditolak')
                            DITOLAK
                        @else
                            {{ $proposal->status }}
                        @endif
                    </span>
                </td>
            </tr>
            <tr>
                <td class="label-detail">Link Berkas (Google Drive)</td>
                <td class="content-detail"><a href="{{ $proposal->gdrive_link }}" target="_blank" style="color: blue; text-decoration: underline; font-size: 8.5pt;">{{ $proposal->gdrive_link }}</a></td>
            </tr>
        </tbody>
    </table>

    <p style="font-size: 9pt; font-style: italic; margin-top: 15px; color: #555;">
        * Dokumen ini diterbitkan oleh sistem LPPM AMIK Taruna sebagai bukti resmi penerimaan dokumen usulan secara daring/online.
    </p>

    @php
        $ketuaLppm = \App\Models\User::getKetuaLppm();
        $namaKetua = $ketuaLppm ? $ketuaLppm->name : 'Kiky Zulkifli, S.Pd., M.Akun.';
        $nidnKetua = $ketuaLppm && $ketuaLppm->nidn ? $ketuaLppm->nidn : '0709029501';
    @endphp
    <div class="footer-wrapper">
        <div class="footer-container">
            Probolinggo, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
            Penerima Berkas LPPM,

            <div class="signature-space"></div>

            <strong>( {{ $namaKetua }} )</strong><br>
            NIDN: {{ $nidnKetua }}
        </div>
    </div>

</body>
</html>
