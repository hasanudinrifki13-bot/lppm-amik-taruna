<?php

namespace App\Http\Controllers;

use App\Models\Proposal;
use Illuminate\Http\Request;

class KakakTangguhController extends Controller
{
    public static function opsi(): array
    {
        return [
            'konsorsium' => [
                'Konsorsium 1 Keluarga Sehat 1000 PHK & Perubahan Perilaku',
                'Konsorsium 2 Lingkungan Sehat, WASH & Dapur Gizi Keluarga',
                'Konsorsium 3 Ekonomi Keluarga Rentan, UMKM Inklusif & Lansia Produktif',
                'Konsorsium 4 Literasi Sosial, Pendidikan Komunitas & Desa Wisata Kreatif',
                'Konsorsium 5 Pendidikan Tangguh & Pembelajaran Sepanjang Hayat',
                'Konsorsium 6 Sustainability Desa: Iklim, Energi & Ekonomi Sirkular',
                'Konsorsium 7 Deteksi Dini, Pencegahan & Eliminasi TB Berbasis Keluarga dan Komunitas',
            ],
            'sdg' => ['Air Bersih dan Sanitasi Layak','Berkurangnya Kesenjangan','Ekosistem Daratan','Ekosistem Lautan','Energi Bersih dan Terjangkau','Industri, Inovasi dan Infrastruktur','Kehidupan Sehat dan Sejahtera','Kemitraan Untuk Mencapai Tujuan','Kesetaraan Gender','Konsumsi dan Produksi yang Bertanggung Jawab','Kota dan Pemukiman yang Berkelanjutan','Pekerjaan Layak dan Pertumbuhan Ekonomi','Penanganan Perubahan Iklim','Pendidikan Berkualitas','Perdamaian, Keadilan dan Kelembagaan yang Tangguh','Tanpa Kelaparan','Tanpa Kemiskinan'],
            'kolaborasi' => ['Ya Ada Kolaborasi dengan Mitra dengan Perjanjian Kerjasama','Ya ada Kolaborasi dengan Mitra tanpa Perjanjian Kerjasama','Tidak ada kolaborasi dengan Mitra'],
            'koridor' => ['Lain-lain','Madura','Mataraman','Pantura','Tapal Kuda'],
            'urgensi' => ['Sedang','Tinggi','Sangat Tinggi'],
            'sumber_dana' => ['Mandiri Perguruan Tinggi','Hibah Kemendiktisaintek','Hibah Kementerian Lain','Join Pendanaan PT dengan Mitra','Mitra (fully funded)'],
            'tipe_mitra' => ['Perguruan Tinggi Negeri','Perguruan Tinggi Swasta','Pemerintah Daerah','NGO','Komunitas/Masyarakat','Swasta','Industri','Diaspora'],
            'kategori_luaran' => ['Publikasi ilmiah','Hak Paten','Paten Sederhana','Hak Cipta','Produk/prototipe','Buku/modul','Kebijakan/SOP','Teknologi tepat guna','Luaran lainnya','Belum Ada'],
            'jenis_publikasi' => ['Scopus Q1','Scopus Q2','Scopus Q3','Scopus Q4','Sinta 1','Sinta 2','WOS','Publikasi Internasional','Publikasi Nasional Sinta 3-5'],
            'satuan' => ['Orang','Rumah tangga/KK','Kelompok','UMKM','Sekolah','Posyandu','Desa/kelurahan','Fasilitas kesehatan','Komunitas','Lainnya'],
            'kelompok' => ['Bayi/balita','Anak usia sekolah','Remaja','Ibu hamil','Ibu menyusui','Perempuan','Kepala keluarga','Lansia','Penyandang disabilitas','Keluarga prasejahtera','Pelaku UMKM','Petani','Nelayan','Guru/tenaga pendidik','Tenaga kesehatan','Kader','Pemerintah desa','Masyarakat umum','Lainnya'],
            'usia' => ['0–5 tahun','6–12 tahun','13–18 tahun','19–25 tahun','26–45 tahun','46–59 tahun','≥60 tahun'],
            'jenis_bukti' => ['Daftar penerima','Foto kegiatan','Hasil survei','Berita acara','Testimoni','Dashboard/data monitoring','Video','Publikasi'],
            'status_penerapan' => ['Belum diterapkan','Uji coba terbatas','Diterapkan sebagian','Diterapkan secara penuh','Direplikasi/diperluas di lokasi lain'],
            'sitasi' => ['0 sitasi','1-100 sitasi','sitasi 100<'],
            'penerima_b' => ['Masyarakat umum','Kelompok masyarakat','UMKM','Pemerintah','Lembaga Pendidikan','Tenaga kesehatan','Industri','Mahasiswa','Dosen/peneliti','Organisasi','Lainnya'],
            'perubahan_b' => ['Peningkatan pengetahuan/keterampilan','Perubahan perilaku','Peningkatan kesehatan/kualitas hidup','Peningkatan pendapatan/produktivitas','Perbaikan lingkungan','Penguatan layanan/kebijakan','Belum ada perubahan','Lainnya'],
            'keilmuan' => ['Menghasilkan temuan atau bukti empiris baru','Menghasilkan/mengembangkan teori, konsep, atau model','Menghasilkan metode, instrumen, protokol, atau dataset','Menjadi rujukan penelitian lain','Digunakan dalam bahan ajar/kurikulum','Menghasilkan penelitian lanjutan, tesis, atau disertasi','Membentuk kolaborasi/jejaring penelitian baru','Menjadi dasar forum ilmiah atau agenda riset baru','Belum terlihat dampak keilmuan','Lainnya'],
        ];
    }

    private function authorizeProposal(Proposal $proposal): void
    {
        $u = auth()->user();
        abort_unless($u->role === 'lppm' || $proposal->user_id === $u->id, 403);
    }

    public function lokasi(Request $request)
    {
        $file = file_exists(storage_path('app/templates/lokasi-kakak-tangguh.json')) ? storage_path('app/templates/lokasi-kakak-tangguh.json') : resource_path('kakak-tangguh/lokasi-kakak-tangguh.json');
        abort_unless(file_exists($file), 404);
        $data = json_decode(file_get_contents($file), true);
        $level = $request->query('level', 'provinsi');
        if ($level === 'provinsi') return response()->json($data['provinsi'] ?? []);
        return response()->json($data[$level][$request->query('key', '')] ?? []);
    }

    public static function kekurangan($proposal): array
    {
        $kt = $proposal->kakak_tangguh_data ?? [];
        $wajib = ['tanggal_mulai'=>'Tanggal Mulai','tanggal_selesai'=>'Tanggal Selesai','tema'=>'Tema',
            'konsorsium'=>'Konsorsium','urgensi'=>'Urgensi','kolaborasi'=>'Kolaborasi Mitra',
            'jumlah_dosen'=>'Jumlah Dosen','jumlah_mahasiswa'=>'Jumlah Mahasiswa','kepakaran'=>'Kepakaran',
            'prodi_mahasiswa'=>'Prodi Mahasiswa','provinsi'=>'Provinsi','kabupaten'=>'Kabupaten/Kota',
            'kecamatan'=>'Kecamatan','desa'=>'Desa/Kelurahan','deskripsi'=>'Deskripsi','url_laporan'=>'URL Laporan'];
        if (($kt['provinsi'] ?? '') === 'Jawa Timur') $wajib['koridor'] = 'Koridor';
        $kurang = [];
        foreach ($wajib as $k => $label) if (empty($kt[$k])) $kurang[] = $label;
        if (empty($kt['sdg'])) $kurang[] = 'SDG';
        $pengabdian = stripos($proposal->jenis ?? '', 'pengabdian') !== false;
        if ($pengabdian) {
            foreach (['penerima_langsung'=>'Penerima Langsung','ringkasan_hasil'=>'Ringkasan Hasil'] as $k=>$label)
                if (empty($kt[$k])) $kurang[] = $label;
            if (empty($kt['kelompok'])) $kurang[] = 'Kelompok Penerima';
        } else {
            if (empty($kt['penerima_b'])) $kurang[] = 'Penerima Manfaat';
            if (empty($kt['keilmuan'])) $kurang[] = 'Kontribusi Keilmuan';
        }
        return $kurang;
    }

    public function form($id)
    {
        $proposal = Proposal::with('user')->findOrFail($id);
        $this->authorizeProposal($proposal);
        return view('kakak-tangguh.form', [
            'proposal' => $proposal,
            'kt' => $proposal->kakak_tangguh_data ?? [],
            'opsi' => self::opsi(),
            'pengabdian' => stripos($proposal->jenis ?? '', 'pengabdian') !== false,
        ]);
    }

    public function store(Request $request, $id)
    {
        $proposal = Proposal::findOrFail($id);
        $this->authorizeProposal($proposal);
        $data = $request->except(['_token']);
        $proposal->update(['kakak_tangguh_data' => $data]);
        return back()->with('success', 'Data Kakak Tangguh berhasil disimpan.');
    }

    public function index()
    {
        abort_unless(auth()->user()->role === 'lppm', 403);
        $proposals = Proposal::with('user')
            ->whereNotNull('file_laporan_akhir')
            ->latest()->get();
        return view('kakak-tangguh.index', compact('proposals'));
    }

    public function export(Request $request)
    {
        abort_unless(auth()->user()->role === 'lppm', 403);
        $ids = $request->input('ids', []);
        $proposals = Proposal::with('user')
            ->when($ids, fn ($q) => $q->whereIn('id', $ids))
            ->whereNotNull('file_laporan_akhir')->get();
        abort_if($proposals->isEmpty(), 404, 'Tidak ada data untuk diekspor.');

        $masalah = [];
        foreach ($proposals as $p) {
            $kurang = self::kekurangan($p);
            if ($kurang) $masalah[] = $p->judul . ' (' . ($p->user->name ?? '-') . '): ' . implode(', ', $kurang);
        }
        if ($masalah) {
            return back()->with('error', 'Belum bisa diekspor, data belum lengkap — ' . implode(' | ', $masalah));
        }

        $template = file_exists(storage_path('app/templates/template-program-dinamis.xlsx')) ? storage_path('app/templates/template-program-dinamis.xlsx') : resource_path('kakak-tangguh/template-program-dinamis.xlsx');
        abort_unless(file_exists($template), 500, 'Template Kakak Tangguh belum ada di storage/app/templates/.');
        $writes = [];
        $rows = ['Program' => 2, 'Sumber Dana' => 2, 'Mitra' => 2, 'Luaran' => 2,
            'Form A' => 2, 'Pilihan A' => 2, 'Bukti A' => 2, 'Form B' => 2, 'Pilihan B' => 2, 'Keilmuan' => 2];
        $sdgCols = self::opsi()['sdg'];

        foreach ($proposals as $i => $p) {
            $kt = $p->kakak_tangguh_data ?? [];
            $ref = 'KT-' . $p->id;
            $pengabdian = stripos($p->jenis ?? '', 'pengabdian') !== false;
            $put = function (string $sheet, array $values) use (&$writes, &$rows) {
                $r = $rows[$sheet]++;
                foreach ($values as $col => $val) {
                    if ($val !== null && $val !== '') $writes[$sheet][$r][$col + 1] = $val;
                }
            };

            $program = [
                $ref,
                $kt['tanggal_mulai'] ?? optional($p->created_at)->format('Y-m-d'),
                $kt['tanggal_selesai'] ?? null,
                $p->judul,
                $kt['tema'] ?? null,
                $kt['konsorsium'] ?? null,
            ];
            foreach ($sdgCols as $sdg) {
                $program[] = in_array($sdg, $kt['sdg'] ?? []) ? 'Yes' : 'No';
            }
            array_push($program,
                $kt['kolaborasi'] ?? null,
                $kt['kerjasama_ptn'] ?? 'Tidak',
                $kt['jumlah_dosen'] ?? null,
                $kt['jumlah_mahasiswa'] ?? null,
                $kt['jumlah_kader'] ?? null,
                $kt['kepakaran'] ?? null,
                $kt['prodi_mahasiswa'] ?? null,
                $kt['provinsi'] ?? 'Jawa Timur',
                ($kt['provinsi'] ?? 'Jawa Timur') === 'Jawa Timur' ? ($kt['koridor'] ?? null) : null,
                $kt['kabupaten'] ?? null,
                $kt['kecamatan'] ?? null,
                $kt['desa'] ?? null,
                $kt['status_kegiatan'] ?? 'Selesai',
                $kt['urgensi'] ?? null,
                $kt['deskripsi'] ?? null,
                $pengabdian ? 'Pengabdian Masyarakat/KKN Tematik/Magang Berdampak'
                    : 'Penelitian / Penelitian Kerjasama Antar Perguruan Tinggi',
                $kt['url_laporan'] ?? $p->gdrive_link,
                $kt['url_dokumentasi'] ?? null,
                $kt['url_mou'] ?? null
            );
            $put('Program', $program);

            $danaList = $kt['sumber_dana_list'] ?? [['jenis' => $kt['sumber_dana'] ?? 'Mandiri Perguruan Tinggi',
                'nilai' => $kt['nilai_dana'] ?? $p->dana_disetujui ?? $p->dana_usulan]];
            foreach ($danaList as $d) {
                if (!empty($d['jenis'])) $put('Sumber Dana', [$ref, $d['jenis'], $d['nilai'] ?? null]);
            }
            $mitraList = $kt['mitra_list'] ?? (!empty($kt['nama_mitra']) ? [['tipe' => $kt['tipe_mitra'] ?? null,
                'nama' => $kt['nama_mitra'], 'peran' => $kt['peran_mitra'] ?? null]] : []);
            foreach ($mitraList as $m) {
                if (!empty($m['nama'])) $put('Mitra', [$ref, $m['tipe'] ?? null, $m['nama'], $m['peran'] ?? null]);
            }
            $luaranList = $kt['luaran_list'] ?? (!empty($kt['kategori_luaran']) ? [['kategori' => $kt['kategori_luaran'],
                'judul' => $kt['judul_luaran'] ?? null, 'jenis_publikasi' => $kt['jenis_publikasi'] ?? null,
                'status_hki' => $kt['status_hki'] ?? null, 'url' => $kt['url_luaran'] ?? null]] : []);
            foreach ($luaranList as $l) {
                if (!empty($l['kategori'])) $put('Luaran', [$ref, $l['kategori'], $l['judul'] ?? null,
                    $l['jenis_publikasi'] ?? null, $l['status_hki'] ?? null, $l['url'] ?? null]);
            }

            if ($pengabdian) {
                $put('Form A', [$ref, $kt['ada_penerima'] ?? 'Ya', $kt['rentang_wilayah'] ?? null,
                    $kt['penerima_langsung'] ?? null, $kt['penerima_tidak_langsung'] ?? null,
                    $kt['satuan'] ?? 'Orang', $kt['jumlah_laki'] ?? null, $kt['jumlah_perempuan'] ?? null,
                    $kt['nilai_sebelum'] ?? null, $kt['nilai_sesudah'] ?? null, $kt['persentase'] ?? null,
                    $kt['ringkasan_hasil'] ?? null, $kt['manfaat_berlanjut'] ?? null]);
                foreach (($kt['kelompok'] ?? []) as $kelompok) {
                    $put('Pilihan A', [$ref, $kelompok, $kt['rentang_usia'] ?? null,
                        $kt['bentuk_manfaat'] ?? null, $kt['indikator_dampak'] ?? null,
                        $kt['mekanisme'] ?? null]);
                }
                if (!empty($kt['url_bukti_a'])) {
                    $put('Bukti A', [$ref, $kt['jenis_bukti'] ?? null, $kt['url_bukti_a']]);
                }
            } else {
                $put('Form B', [$ref, $kt['penerima_langsung'] ?? null, $kt['penerima_tidak_langsung'] ?? null,
                    $kt['skala_dampak'] ?? null, $kt['status_penerapan'] ?? null, $kt['rentang_sitasi'] ?? null,
                    $kt['kolaborasi_konsorsium'] ?? 'tidak']);
                foreach (($kt['penerima_b'] ?? []) as $penerima) {
                    $put('Pilihan B', [$ref, $penerima, $kt['perubahan_utama'] ?? null]);
                }
                foreach (($kt['keilmuan'] ?? []) as $kontribusi) {
                    $put('Keilmuan', [$ref, $kontribusi]);
                }
            }
        }

        $nama = 'kakak-tangguh-' . now()->format('Ymd-His') . '.xlsx';
        $tmp = storage_path('app/' . $nama);
        $this->isiTemplateCepat($template, $tmp, $writes);
        return response()->download($tmp, $nama)->deleteFileAfterSend(true);
    }

    // Isi template dengan mengedit XML sheet data saja. Sheet Referensi
    // (80 ribu baris, sumber dropdown) tidak disentuh sama sekali, jadi
    // validasi tetap utuh dan export tidak perlu memuatnya.
    private function isiTemplateCepat(string $template, string $tmp, array $writes): void
    {
        copy($template, $tmp);
        $zip = new \ZipArchive();
        abort_unless($zip->open($tmp) === true, 500, 'Gagal membuka template Kakak Tangguh.');

        $ns = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        $rels = [];
        $relsDoc = new \DOMDocument();
        $relsDoc->loadXML($zip->getFromName('xl/_rels/workbook.xml.rels'));
        foreach ($relsDoc->getElementsByTagName('Relationship') as $rel) {
            $rels[$rel->getAttribute('Id')] = $rel->getAttribute('Target');
        }
        $wb = new \DOMDocument();
        $wb->loadXML($zip->getFromName('xl/workbook.xml'));
        $sheetFiles = [];
        foreach ($wb->getElementsByTagNameNS($ns, 'sheet') as $sheet) {
            $target = $rels[$sheet->getAttributeNS('http://schemas.openxmlformats.org/officeDocument/2006/relationships', 'id')] ?? '';
            $sheetFiles[$sheet->getAttribute('name')] = str_starts_with($target, 'xl/') ? $target : 'xl/' . ltrim($target, '/');
        }

        $dataSheets = ['Program','Sumber Dana','Mitra','Luaran','Form A','Pilihan A','Bukti A','Form B','Pilihan B','Keilmuan'];
        foreach ($dataSheets as $sheetName) {
            $rowsData = $writes[$sheetName] ?? [];
            $file = $sheetFiles[$sheetName] ?? null;
            if (!$file) continue;
            $doc = new \DOMDocument();
            $doc->preserveWhiteSpace = false;
            $doc->loadXML($zip->getFromName($file));
            $sheetData = $doc->getElementsByTagNameNS($ns, 'sheetData')->item(0);
            $rowEls = [];
            foreach ($sheetData->getElementsByTagNameNS($ns, 'row') as $rowEl) {
                $rowEls[(int) $rowEl->getAttribute('r')] = $rowEl;
            }
            foreach ($rowsData as $r => $cols) {
                $rowEl = $rowEls[$r] ?? null;
                if (!$rowEl) {
                    $rowEl = $doc->createElementNS($ns, 'row');
                    $rowEl->setAttribute('r', (string) $r);
                    $sheetData->appendChild($rowEl);
                    $rowEls[$r] = $rowEl;
                }
                $cellEls = [];
                foreach ($rowEl->getElementsByTagNameNS($ns, 'c') as $cellEl) {
                    $cellEls[$cellEl->getAttribute('r')] = $cellEl;
                }
                foreach ($cols as $col => $val) {
                    $letters = '';
                    for ($n = $col; $n > 0; $n = intdiv($n - 1, 26)) {
                        $letters = chr(65 + ($n - 1) % 26) . $letters;
                    }
                    $ref = $letters . $r;
                    $cell = $cellEls[$ref] ?? null;
                    if (!$cell) {
                        $cell = $doc->createElementNS($ns, 'c');
                        $cell->setAttribute('r', $ref);
                        $inserted = false;
                        foreach ($rowEl->getElementsByTagNameNS($ns, 'c') as $existing) {
                            preg_match('/^([A-Z]+)/', $existing->getAttribute('r'), $m);
                            $existingCol = 0;
                            foreach (str_split($m[1] ?? '') as $ch) $existingCol = $existingCol * 26 + ord($ch) - 64;
                            if ($existingCol > $col) { $rowEl->insertBefore($cell, $existing); $inserted = true; break; }
                        }
                        if (!$inserted) $rowEl->appendChild($cell);
                    }
                    while ($cell->firstChild) $cell->removeChild($cell->firstChild);
                    if (is_numeric($val) && !preg_match('/^0\d/', (string) $val)) {
                        $cell->removeAttribute('t');
                        $v = $doc->createElementNS($ns, 'v'); $v->appendChild($doc->createTextNode((string) $val));
                        $cell->appendChild($v);
                    } else {
                        $cell->setAttribute('t', 'inlineStr');
                        $is = $doc->createElementNS($ns, 'is');
                        $t = $doc->createElementNS($ns, 't'); $t->appendChild($doc->createTextNode((string) $val));
                        $t->setAttribute('xml:space', 'preserve');
                        $is->appendChild($t);
                        $cell->appendChild($is);
                    }
                }
            }
            // Hapus rumus panduan di baris kosong (template mengisinya sampai
            // baris 1000, tampil sebagai "PILIH PROGRAM REF TERLEBIH DAHULU.")
            $lastWritten = $rowsData ? max(array_keys($rowsData)) : 1;
            foreach ($rowEls as $r => $rowEl) {
                if ($r <= $lastWritten) continue;
                foreach (iterator_to_array($rowEl->getElementsByTagNameNS($ns, 'c')) as $cellEl) {
                    if ($cellEl->getElementsByTagNameNS($ns, 'f')->length) {
                        $rowEl->removeChild($cellEl);
                    }
                }
            }
            $zip->addFromString($file, $doc->saveXML());
        }
        $zip->close();
    }
}
