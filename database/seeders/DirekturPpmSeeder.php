<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DirekturPpmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seeder untuk Direktur
        User::updateOrCreate(
            ['email' => 'direktur@amik.ac.id'],
            [
                'name' => 'Ir. Choirul Anam, M.Kom.',
                'password' => Hash::make('password'),
                'role' => 'direktur',
                'nidn' => 'DIR-001',
                'no_hp' => '080000000001'
            ]
        );

        // Seeder untuk PPM
        User::updateOrCreate(
            ['email' => 'ppm@amik.ac.id'],
            [
                'name' => 'Himmatur Rizal, S.Ag., M.Pd.',
                'password' => Hash::make('password'),
                'role' => 'ppm',
                'nidn' => 'PPM-001',
                'no_hp' => '080000000002'
            ]
        );
    }
}
