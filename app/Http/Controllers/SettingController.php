<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        $gdrive_folders = json_decode($settings['gdrive_folder_list'] ?? '[]', true);
        return view('Admin.settings.index', compact('settings', 'gdrive_folders'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'active_storage' => 'required|in:local,gdrive',
            'gdrive_client_id' => 'nullable|string',
            'gdrive_client_secret' => 'nullable|string',
            'gdrive_refresh_token' => 'nullable|string',
            'gdrive_folder_id' => 'nullable|string',
        ]);

        $data = $request->only([
            'active_storage', 'gdrive_client_id', 'gdrive_client_secret', 'gdrive_refresh_token', 'gdrive_folder_id'
        ]);

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->back()->with('success', 'Pengaturan sistem berhasil disimpan.');
    }

    public function addFolder(Request $request)
    {
        $request->validate([
            'folder_name' => 'required|string',
            'folder_id' => 'required|string',
        ]);

        $folders = json_decode(Setting::where('key', 'gdrive_folder_list')->value('value') ?? '[]', true);
        
        $folders[] = [
            'id' => uniqid(),
            'name' => $request->folder_name,
            'folder_id' => $request->folder_id,
        ];

        Setting::updateOrCreate(
            ['key' => 'gdrive_folder_list'],
            ['value' => json_encode($folders)]
        );

        return redirect()->back()->with('success', 'Folder Drive berhasil ditambahkan.');
    }

    public function deleteFolder($id)
    {
        $folders = json_decode(Setting::where('key', 'gdrive_folder_list')->value('value') ?? '[]', true);
        
        $folders = array_filter($folders, function($folder) use ($id) {
            return $folder['id'] !== $id;
        });

        Setting::updateOrCreate(
            ['key' => 'gdrive_folder_list'],
            ['value' => json_encode(array_values($folders))]
        );

        // Jika folder yang dihapus sedang aktif, kosongkan
        if (Setting::where('key', 'gdrive_folder_id')->value('value') == $id) {
            Setting::where('key', 'gdrive_folder_id')->update(['value' => null]);
        }

        return redirect()->back()->with('success', 'Folder Drive berhasil dihapus.');
    }
}
