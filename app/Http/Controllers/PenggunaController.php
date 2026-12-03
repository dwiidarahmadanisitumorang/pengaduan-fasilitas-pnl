<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengguna;
use Yajra\DataTables\Facades\DataTables;

class PenggunaController extends Controller
{
    // Tampilkan halaman index
    public function index()
    {
        return view('pengguna.index');
    }

    // Data untuk DataTables
    public function data()
    {
        $query = Pengguna::query()->orderBy('name', 'asc');

        return DataTables::of($query)
            ->addIndexColumn()
            ->make(true);
    }

    // Form tambah pengguna
    public function create()
    {
        return view('pengguna.create');
    }

    // Simpan pengguna baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:penggunas,email',
            'password' => 'required|confirmed|min:6',
            'role' => 'required|in:mahasiswa,dosen,karyawan,admin,teknisi',
        ]);

        $pengguna = new Pengguna();
        $pengguna->name = $request->name;
        $pengguna->email = $request->email;
        $pengguna->password = bcrypt($request->password);
        $pengguna->role = $request->role;
        $pengguna->nim = $request->nim ?? null;
        $pengguna->nip = $request->nip ?? null;
        $pengguna->jurusan = $request->jurusan ?? null;
        $pengguna->prodi = $request->prodi ?? null;
        $pengguna->save();

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    // Form edit pengguna
    public function edit($id)
    {
        $pengguna = Pengguna::findOrFail($id);
        return view('pengguna.edit', compact('pengguna'));
    }

    // Update pengguna
    public function update(Request $request, $id)
    {
        $pengguna = Pengguna::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:penggunas,email,' . $pengguna->id,
            'password' => 'nullable|confirmed|min:6',
            'role' => 'required|in:mahasiswa,dosen,karyawan,admin,teknisi',
        ]);

        $pengguna->name = $request->name;
        $pengguna->email = $request->email;
        if ($request->password) {
            $pengguna->password = bcrypt($request->password);
        }
        $pengguna->role = $request->role;
        $pengguna->nim = $request->nim ?? null;
        $pengguna->nip = $request->nip ?? null;
        $pengguna->jurusan = $request->jurusan ?? null;
        $pengguna->prodi = $request->prodi ?? null;
        $pengguna->save();

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    // Hapus pengguna
    public function destroy($id)
    {
        $pengguna = Pengguna::findOrFail($id);
        $pengguna->delete();

        // Kalau dipanggil via AJAX, return JSON
        if(request()->ajax()){
            return response()->json(['success' => 'Pengguna berhasil dihapus.']);
        }

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }

    // Tampilkan detail pengguna
    public function show($id)
    {
        $pengguna = Pengguna::findOrFail($id);
        return view('pengguna.show', compact('pengguna'));
    }
}
