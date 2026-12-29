<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // 1. AKUN STRUKTURAL (Login via Email Jabatan - Fleksibel & Tanpa NIDN)
        $structuralAccounts = [
            [
                'name'     => 'Yusril Firmansyah Akbar, M.E.',
                'email'    => 'lppm.amik.taruna.probolinggo@gmail.com', // email akun LPPM yang sudah ada di database
                'role'     => 'lppm',
                'jabatan'  => 'Ketua Lembaga Penelitian & Pengabdian Masyarakat',
            ],
            [
                'name'     => 'Ir. Bambang Hariyadi, MBA.',
                'email'    => 'wadir2@amik.ac.id',
                'role'     => 'wadir_ii',
                'jabatan'  => 'Wakil Direktur II - Bidang Administrasi & Keuangan',
            ],
            [
                'name'     => 'Staf Administrasi',
                'email'    => 'admin@amik.ac.id',
                'role'     => 'administrasi',
                'jabatan'  => 'Staff Administrasi Akademik',
            ],
        ];

        foreach ($structuralAccounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']], // Unik berdasarkan email jabatan
                [
                    'name'     => $account['name'],
                    'nidn'     => null, // Staf tidak perlu mencantumkan NIDN
                    'role'     => $account['role'],
                    'jabatan'  => $account['jabatan'],
                    'password' => Hash::make('password123'),
                ]
            );
        }

        // 2. AKUN DOSEN (Login via NIDN - Berdasarkan Data Excel)
        $lecturers = [
            ['nidn' => '0704047304', 'name' => 'Jamal, S.E., M.Kom.', 'jabatan' => 'Wakil Direktur I Bidang Akademik', 'email' => 'tanpade@gmail.com'],
            ['nidn' => '0709029501', 'name' => 'Kiky Zulkifli, S.Pd., M.Akun.', 'jabatan' => 'Ketua Program Studi Sistem Informasi Akuntansi', 'role' => 'kaprodi', 'prodi' => 'Sistem Informasi Akuntansi', 'email' => 'kikyzulkifli19@gmail.com'],
            ['nidn' => '0717097001', 'name' => 'Heri Susanto, S.E., M.Kom.', 'jabatan' => 'Ketua Program Studi Sistem Informasi', 'role' => 'kaprodi', 'prodi' => 'Sistem Informasi', 'email' => 'heri.sn70@gmail.com'],
            ['nidn' => '0713047401', 'name' => 'Dwi Yanto, M.Kom.', 'jabatan' => 'Wakil Direktur III Bidang Kemahasiswaan & Alumni', 'email' => 'dwiyanto.rafires@gmail.com'],
            ['nidn' => '0729066301', 'name' => 'Ir. Choirul Anam, M.Kom.', 'jabatan' => 'Direktur AMIK Taruna', 'email' => 'ch.a6.rowi@gmail.com'],
            ['nidn' => '0721026401', 'name' => 'Ir. Bambang Hariyadi, MBA.', 'jabatan' => 'Wakil Direktur II Bidang Administrasi & Keuangan', 'email' => 'bhariyadi2764@gmail.com'],
            ['nidn' => '0711087101', 'name' => 'Ninanesia Rusdiana, S.E., M.ST.', 'jabatan' => 'Kepala Bagian Administrasi Umum & Keuangan', 'email' => '1amiktaruna@gmail.com'],
            ['nidn' => '0721106704', 'name' => 'Ir. Sihtjaturiman', 'jabatan' => 'Kaprod Teknologi Informasi', 'email' => '4iman.lee@gmail.com'],
            ['nidn' => 'PH-2301', 'name' => 'Lamsadi, S.Si., M.Kom.', 'jabatan' => 'Ketua Program Studi Teknologi Informasi', 'role' => 'kaprodi', 'prodi' => 'Teknologi Informasi', 'email' => 'lamsadisindetlami@gmail.com'],
            ['nidn' => 'PK-1101', 'name' => 'Mohammad Edi, M.Kom.', 'jabatan' => 'Kepala Bagian Administrasi Akademik', 'email' => '1amiktaruna@gmail.com'],
            ['nidn' => 'TA-171', 'name' => 'Khusnul Arifin, S.Kom.', 'jabatan' => 'Staf Administrasi Akademik', 'email' => 'khusnularifinxmia4@gmail.com'],
            ['nidn' => 'PA-175', 'name' => 'Fiqri Romadhonal Gupron, S.Kom.', 'jabatan' => 'Dosen', 'email' => 'fiqrirg57@gmail.com'],
            ['nidn' => 'ufi1995', 'name' => 'Khadijah Nur Fiddien, S.Kom.', 'jabatan' => 'Dosen', 'email' => 'khadijahfd09@gmail.com'],
        ];

        foreach ($lecturers as $lecturer) {
            $dataDosen = [
                    'name'     => $lecturer['name'],
                    'role'     => $lecturer['role'] ?? 'dosen',
                    'jabatan'  => $lecturer['jabatan'],
                    'email'    => $lecturer['email'], // Email duplikat (seperti 1amiktaruna@gmail.com) aman karena NIDN unik
                    'password' => Hash::make($lecturer['nidn'] . '123'),
            ];
            if (!empty($lecturer['prodi'])) {
                $dataDosen['prodi'] = $lecturer['prodi'];
            }
            User::updateOrCreate(['nidn' => $lecturer['nidn']], $dataDosen);
        }

        // 2b. AKUN BARU DARI DOKUMEN STRUKTURAL/DOSEN (login email institusi, NIDN menyusul)
        // NIDN belum ada di dokumen, jadi dikosongkan (kolom nidn nullable);
        // lengkapi NIDN/email asli lewat Manajemen User bila datanya sudah ada.
        $newAccounts = [
            ['name' => 'Himmatur Rizal, S.Ag., M.Pd.', 'email' => 'himmatur.rizal@amik.ac.id', 'role' => 'dosen', 'jabatan' => 'Ketua Pusat Penjaminan Mutu'],
            ['name' => 'Luluk Khoiriyah, S.S., M.Pd.', 'email' => 'luluk.khoiriyah@amik.ac.id', 'role' => 'dosen', 'jabatan' => 'Dosen'],
            ['name' => 'Nur Edy Sabilliat, S.Kom.', 'email' => 'nur.edy.sabilliat@amik.ac.id', 'role' => 'dosen', 'jabatan' => 'Dosen'],
            ['name' => 'Yusril Firmansyah Akbar, M.E.', 'email' => 'yusril.firmansyah@amik.ac.id', 'role' => 'dosen', 'jabatan' => 'Ketua Lembaga Penelitian & Pengabdian Masyarakat'],
            ['name' => 'Ir. Kariyono, M.T.', 'email' => 'kariyono@amik.ac.id', 'role' => 'dosen', 'jabatan' => 'Dosen'],
            ['name' => 'Heri Darmanto, M.Kom.', 'email' => 'heri.darmanto@amik.ac.id', 'role' => 'dosen', 'jabatan' => 'Dosen'],
            ['name' => 'Muhammad Izha Mahendra, A.Md.Kom.', 'email' => 'izha.mahendra@amik.ac.id', 'role' => 'dosen', 'jabatan' => 'Staf Alumni & Pusat Karir'],
            ['name' => 'Lutfiatul Badriyah, S.Kom.', 'email' => 'lutfiatul.badriyah@amik.ac.id', 'role' => 'administrasi', 'jabatan' => 'Staf Pusat Penjaminan Mutu'],
            ['name' => 'Nabila Belinda Divaris Lana, A.Md.S.I.Ak.', 'email' => 'nabila.belinda@amik.ac.id', 'role' => 'administrasi', 'jabatan' => 'Staf Administrasi Umum & Keuangan'],
            ['name' => 'Anshori Abdulloh, A.Md.Kom.', 'email' => 'anshori.abdulloh@amik.ac.id', 'role' => 'administrasi', 'jabatan' => 'Staf SI, Humas & Layanan'],
            ['name' => 'Mutia Syafira Febrianti, S.Kom.', 'email' => 'mutia.syafira@amik.ac.id', 'role' => 'administrasi', 'jabatan' => 'Staf Perpustakaan & Kearsipan'],
        ];

        foreach ($newAccounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name'     => $account['name'],
                    'nidn'     => null,
                    'role'     => $account['role'],
                    'jabatan'  => $account['jabatan'],
                    'password' => Hash::make('password123'),
                ]
            );
        }

        // 3. AKUN MAHASISWA (Login via NIM)
        $students = [
            ['nim' => '220101001', 'name' => 'Budi Santoso', 'prodi' => 'Sistem Informasi', 'email' => 'budi22@mhs.amik.ac.id'],
            ['nim' => '220101002', 'name' => 'Siti Aminah', 'prodi' => 'Teknologi Informasi', 'email' => 'siti22@mhs.amik.ac.id'],
            ['nim' => '220101003', 'name' => 'Andi Darmawan', 'prodi' => 'Sistem Informasi', 'email' => 'andi22@mhs.amik.ac.id'],
        ];

        foreach ($students as $student) {
            User::updateOrCreate(
                ['nidn' => $student['nim']], // Mahasiswa menggunakan kolom nidn untuk menyimpan NIM
                [
                    'name'     => $student['name'],
                    'role'     => 'mahasiswa',
                    'jabatan'  => 'Mahasiswa',
                    'email'    => $student['email'],
                    'password' => Hash::make($student['nim'] . '123'),
                ]
            );
        }
    }
}
