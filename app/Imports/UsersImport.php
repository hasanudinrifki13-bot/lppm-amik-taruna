<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;

class UsersImport implements ToModel, WithHeadingRow
{
    public $importedCount = 0;
    public $skippedCount = 0;

    public function model(array $row)
    {
        /**
         * Penjelasan Mapping:
         * Template excel hanya memiliki 4 kolom: NUPTK, Nama, No HP, Email.
         * NUPTK akan digunakan dan disimpan sebagai NIDN (sebagai ID Login).
         */
         
        $nidn = $row['nuptk'] ?? null;
        if (!$nidn) {
            return null;
        }

        // Cek duplikat
        if (User::where('nidn', $nidn)->exists()) {
            $this->skippedCount++;
            return null;
        }

        $this->importedCount++;
        return new User([
            'nidn'     => $nidn, // Menyimpan NUPTK ke dalam kolom NIDN
            'name'     => $row['nama'] ?? null,
            'jabatan'  => '-',
            'no_hp'    => $row['no_hp'] ?? $row['nohp'] ?? null,
            'email'    => $row['email'] ?? null,
            'password' => Hash::make(($nidn ?? '123456') . '123'),
            'role'     => 'dosen',
        ]);
    }
}
