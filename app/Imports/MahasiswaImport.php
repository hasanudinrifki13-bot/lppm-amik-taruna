<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;

class MahasiswaImport implements ToModel, WithHeadingRow
{
    public $importedCount = 0;
    public $skippedCount = 0;

    public function model(array $row)
    {
        /**
         * Pemetaan header Excel untuk Mahasiswa.
         * Biasanya Excel berisi: NIM, Nama, No.HP, Email, Prodi, dll.
         * Pastikan template excel disesuaikan dengan array key ini.
         */

        $nim = $row['nim'] ?? $row['nidn'] ?? null;
        
        // Jika NIM kosong, lewati baris ini
        if (!$nim) {
            return null;
        }

        // Cek duplikat, jika sudah ada, lewati
        if (User::where('nidn', $nim)->exists()) {
            $this->skippedCount++;
            return null;
        }

        $this->importedCount++;
        return new User([
            'nidn'     => $nim, // Menyimpan NIM di kolom NIDN
            'name'     => $row['nama'] ?? $row['nama_mahasiswa'] ?? null,
            'jabatan'  => 'Mahasiswa',
            'no_hp'    => $row['no_hp'] ?? $row['nohp'] ?? null,
            'email'    => $row['email'] ?? null,
            'prodi'    => $row['prodi'] ?? $row['program_studi'] ?? null,
            'tahun_masuk'=> $row['tahun_masuk'] ?? $row['tahun'] ?? null,
            'password' => Hash::make(($nim ?? '123456') . '123'),
            'role'     => 'mahasiswa',
        ]);
    }
}
