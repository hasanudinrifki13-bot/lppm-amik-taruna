<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Announcement;
use Illuminate\Support\Facades\Storage;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $query = Announcement::latest();
        
        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        $announcements = $query->get();
        return view('Admin.Announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('Admin.Announcements.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'  => 'required|string|max:255',
            'konten' => 'required|string',
            'penulis'=> 'required|string|max:255',
            'tipe'   => 'required|in:pengumuman,berita',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'file_pdf' => 'nullable|mimes:pdf|max:5120',
        ]);

        $data = $request->only(['judul', 'konten', 'penulis', 'tipe']);
        $data['created_by'] = auth()->id();
        $data['is_active']  = $request->has('is_active');

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('announcements', 'public');
        }
        
        if ($request->has('sertakan_pdf') && $request->hasFile('file_pdf')) {
            $data['file_pdf'] = $request->file('file_pdf')->store('announcements/pdf', 'public');
        }

        Announcement::create($data);

        return redirect()->route('announcements.index')->with('success', 'Berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $announcement = Announcement::findOrFail($id);
        return view('Admin.Announcements.form', compact('announcement'));
    }

    public function update(Request $request, $id)
    {
        $announcement = Announcement::findOrFail($id);

        $request->validate([
            'judul'  => 'required|string|max:255',
            'konten' => 'required|string',
            'penulis'=> 'required|string|max:255',
            'tipe'   => 'required|in:pengumuman,berita',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'file_pdf' => 'nullable|mimes:pdf|max:5120',
        ]);

        $data = $request->only(['judul', 'konten', 'penulis', 'tipe']);
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('gambar')) {
            if ($announcement->gambar) {
                Storage::disk('public')->delete($announcement->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('announcements', 'public');
        }
        
        // Handle PDF
        if ($request->has('sertakan_pdf')) {
            if ($request->hasFile('file_pdf')) {
                if ($announcement->file_pdf) {
                    Storage::disk('public')->delete($announcement->file_pdf);
                }
                $data['file_pdf'] = $request->file('file_pdf')->store('announcements/pdf', 'public');
            }
        } else {
            // Jika checkbox tidak dicentang, hapus pdf jika ada
            if ($announcement->file_pdf) {
                Storage::disk('public')->delete($announcement->file_pdf);
                $data['file_pdf'] = null;
            }
        }

        $announcement->update($data);

        return redirect()->route('announcements.index')->with('success', 'Berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $announcement = Announcement::findOrFail($id);
        
        if ($announcement->gambar) {
            Storage::disk('public')->delete($announcement->gambar);
        }
        
        if ($announcement->file_pdf) {
            Storage::disk('public')->delete($announcement->file_pdf);
        }
        
        $announcement->delete();

        return redirect()->route('announcements.index')->with('success', 'Berita/Pengumuman berhasil dihapus!');
    }

    public function toggle($id)
    {
        $announcement = Announcement::findOrFail($id);
        $announcement->is_active = !$announcement->is_active;
        $announcement->save();

        return redirect()->back()->with('success', 'Status Berita/Pengumuman berhasil diubah!');
    }
}
