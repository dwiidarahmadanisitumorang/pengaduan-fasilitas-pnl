<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use Illuminate\Support\Str;

class PengaduanController extends Controller
{
    // ==========================
    // USER METHODS
    // ==========================
    public function index()
    {
        $pengaduans = Pengaduan::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('pengaduan.index', compact('pengaduans'));
    }

    public function create()
    {
        return view('pengaduan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'lokasi' => 'required|string|max:255',
            'jenis_fasilitas' => 'required|string',
            'jenis_fasilitas_lain' => 'nullable|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($validated['jenis_fasilitas'] === 'Lainnya' && $request->jenis_fasilitas_lain) {
            $validated['jenis_fasilitas'] = $request->jenis_fasilitas_lain;
        }

        if (!file_exists(public_path('uploads/pengaduan'))) {
            mkdir(public_path('uploads/pengaduan'), 0777, true);
        }

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $cleanName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
            $filename = time() . '_' . $cleanName . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/pengaduan'), $filename);
            $validated['foto'] = $filename;
        }

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'Belum Diproses';

        Pengaduan::create($validated);

        return redirect()
            ->route('pengaduan.index')
            ->with('success', 'Pengaduan berhasil dikirim!');
    }

    // 🔔 TAMBAHAN: tandai notif dibaca
    public function show($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        if ($pengaduan->tanggapan && !$pengaduan->is_read) {
            $pengaduan->is_read = true;
            $pengaduan->save();
        }

        return view('pengaduan.show', compact('pengaduan'));
    }

    public function edit($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        return view('pengaduan.edit', compact('pengaduan'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'lokasi' => 'required|string|max:255',
            'jenis_fasilitas' => 'required|string',
            'jenis_fasilitas_lain' => 'nullable|string|max:255',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($validated['jenis_fasilitas'] === 'Lainnya' && $request->jenis_fasilitas_lain) {
            $validated['jenis_fasilitas'] = $request->jenis_fasilitas_lain;
        }

        $pengaduan = Pengaduan::findOrFail($id);

        if ($request->hasFile('foto')) {
            $oldPath = public_path('uploads/pengaduan/' . $pengaduan->foto);
            if ($pengaduan->foto && file_exists($oldPath)) {
                unlink($oldPath);
            }

            $file = $request->file('foto');
            $cleanName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
            $filename = time() . '_' . $cleanName . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/pengaduan'), $filename);
            $validated['foto'] = $filename;
        }

        $pengaduan->update($validated);

        return redirect()
            ->route('pengaduan.show', $pengaduan->id)
            ->with('success', 'Perubahan berhasil disimpan!');
    }

    public function destroy($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        if ($pengaduan->foto && file_exists(public_path('uploads/pengaduan/' . $pengaduan->foto))) {
            unlink(public_path('uploads/pengaduan/' . $pengaduan->foto));
        }

        $pengaduan->delete();

        return redirect()
            ->route('pengaduan.index')
            ->with('success', 'Pengaduan berhasil dihapus.');
    }

    // ==========================
    // ADMIN METHODS
    // ==========================
    public function adminIndex()
    {
        $pengaduans = Pengaduan::latest()->get();
        return view('admin.pengaduan.index', compact('pengaduans'));
    }

    public function adminShow($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    public function adminDestroy($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        if ($pengaduan->foto && file_exists(public_path('uploads/pengaduan/' . $pengaduan->foto))) {
            unlink(public_path('uploads/pengaduan/' . $pengaduan->foto));
        }

        $pengaduan->delete();

        return redirect()
            ->route('admin.pengaduan.index')
            ->with('success', 'Pengaduan berhasil dihapus!');
    }

    public function teruskanKeTeknisi($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->status = 'Pending';
        $pengaduan->save();

        return redirect()
            ->route('admin.pengaduan.index')
            ->with('success', 'Pengaduan berhasil diteruskan ke teknisi!');
    }

    // ==========================
    // ADMIN TANGGAPAN
    // ==========================
    public function tanggapan($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        return view('admin.pengaduan.tanggapan', compact('pengaduan'));
    }

    // 🔔 TAMBAHAN NOTIFIKASI
    public function simpanTanggapan(Request $request, $id)
    {
        $request->validate([
            'tanggapan' => 'required|string',
            'status' => 'required|in:Pending,Selesai',
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->tanggapan = $request->tanggapan;
        $pengaduan->status = $request->status;
        $pengaduan->is_read = false; // notif baru
        $pengaduan->save();

        return redirect()
            ->route('admin.pengaduan.index')
            ->with('success', 'Tanggapan admin berhasil disimpan.');
    }
}
