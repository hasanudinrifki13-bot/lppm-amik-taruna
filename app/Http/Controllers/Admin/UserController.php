<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Imports\UsersImport;
use App\Imports\MahasiswaImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\File;

class UserController extends Controller
{
    public function index() {
        $users = User::latest()->get();

        // Daftar prodi master AMIK Taruna (statis agar selalu muncul meski belum ada user)
        $prodiMaster = collect([
            'Sistem Informasi',
            'Teknologi Informasi',
        ]);

        // Gabungkan dengan prodi dari DB (normalisasi: hapus akhiran kelas " A", " B", "-A", "-B")
        $rawProdi = User::whereNotNull('prodi')->where('prodi', '!=', '')->distinct()->pluck('prodi');
        $prodiFromDB = $rawProdi->map(function ($prodi) {
            $normalized = preg_replace('/[\s\-]+[A-Z]$/i', '', trim($prodi));
            return $normalized ?: $prodi;
        });

        // Gabung & urutkan, hilangkan duplikat
        $prodiList = $prodiMaster->merge($prodiFromDB)->unique()->sort()->values();

        return view('Lppm.ManagementUser', compact('users', 'prodiList'));
    }


    // Administrasi hanya boleh mengelola dosen & mahasiswa
    private function guardAdministrasi($roleBaru = null, $target = null)
    {
        if (auth()->user()->role !== 'administrasi') {
            return;
        }
        $boleh = ['dosen', 'mahasiswa'];
        if (($roleBaru && !in_array($roleBaru, $boleh)) || ($target && !in_array($target->role, $boleh))) {
            abort(403, 'Administrasi hanya dapat mengelola akun dosen dan mahasiswa.');
        }
    }

    public function store(Request $request) {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email',
            'nidn'        => 'nullable|numeric|unique:users,nidn',
            'no_hp'       => 'nullable|string|max:20',
            'prodi'       => 'nullable|string|max:100',
            'tahun_masuk' => 'nullable|string|max:4',
            'password'    => 'required|min:6',
            'role'        => 'required|in:lppm,dosen,mahasiswa,administrasi,wadir_ii,kaprodi,direktur,ppm'
        ]);

        $this->guardAdministrasi($request->role);

        User::create([
            'name'        => $request->name,
            'email'       => $request->email,
            'nidn'        => $request->nidn,
            'no_hp'       => $request->no_hp,
            'prodi'       => $request->prodi,
            'tahun_masuk' => $request->tahun_masuk,
            'password'    => Hash::make($request->password),
            'role'        => $request->role,
        ]);

        return back()->with('success', 'User berhasil ditambahkan!');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048'
        ]);

        try {
            $import = new UsersImport;
            Excel::import($import, $request->file('file'));
            return redirect()->route('users.index')->with('success', "Data Dosen berhasil diimport! Baru: {$import->importedCount} data, Dilewati (sudah ada): {$import->skippedCount} data.");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengimport data: ' . $e->getMessage());
        }
    }

    public function importMahasiswa(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:5120'
        ]);

        try {
            $import = new MahasiswaImport;
            Excel::import($import, $request->file('file_excel'));
            return redirect()->route('users.index')->with('success', "Data Mahasiswa berhasil diimport! Baru: {$import->importedCount} data, Dilewati (sudah ada): {$import->skippedCount} data.");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengimport data mahasiswa: ' . $e->getMessage());
        }
    }

    public function update(Request $request, User $user) {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|unique:users,email,' . $user->id,
            'nidn'        => 'nullable|numeric|unique:users,nidn,' . $user->id,
            'no_hp'       => 'nullable|string|max:20',
            'prodi'       => 'nullable|string|max:100',
            'tahun_masuk' => 'nullable|string|max:4',
            'role'        => 'required|in:lppm,dosen,mahasiswa,administrasi,wadir_ii,kaprodi,direktur,ppm',
            'password'    => 'nullable|min:6'
        ]);

        $this->guardAdministrasi($request->role, $user);

        $data = [
            'name'        => $request->name,
            'email'       => $request->email,
            'role'        => $request->role,
            'nidn'        => $request->nidn,
            'no_hp'       => $request->no_hp,
            'prodi'       => $request->prodi,
            'tahun_masuk' => $request->tahun_masuk,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'Data user berhasil diperbarui!');
    }

    public function destroy(User $user) {
        $this->guardAdministrasi(null, $user);
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri!');
        }
        $user->delete();
        return back()->with('success', 'User berhasil dihapus!');
    }

    public function toggleActive(User $user) {
        $this->guardAdministrasi(null, $user);
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri!');
        }
        $user->is_active = !$user->is_active;
        $user->save();

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Akun {$user->name} berhasil {$status}!");
    }

    public function bulkToggleActive(Request $request) {
        $request->validate([
            'user_ids' => 'required|array',
            'action'   => 'required|in:active,inactive'
        ]);

        $status = $request->action === 'active' ? true : false;
        
        // Dapatkan semua user ID kecuali akun admin yang sedang login
        $userIds = array_diff($request->user_ids, [auth()->id()]);

        User::whereIn('id', $userIds)->when(auth()->user()->role === 'administrasi', fn($q) => $q->whereIn('role', ['dosen', 'mahasiswa']))->update(['is_active' => $status]);

        $msg = $status ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', count($userIds) . " user berhasil " . $msg . " secara massal!");
    }

    public function bulkDelete(Request $request) {
        $request->validate([
            'user_ids' => 'required|array',
        ]);

        // Jangan bisa hapus akun yang sedang login
        $userIds = array_diff($request->user_ids, [auth()->id()]);
        $count = count($userIds);

        User::whereIn('id', $userIds)->when(auth()->user()->role === 'administrasi', fn($q) => $q->whereIn('role', ['dosen', 'mahasiswa']))->delete();

        return back()->with('success', "{$count} user berhasil dihapus secara permanen!");
    }
}
