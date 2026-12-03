<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LaporanController extends Controller
{
    // ==========================
    // USER
    // ==========================
    public function index()
    {
        $user = Auth::user();

        $laporans = Laporan::where('nama_pengadu', $user->name)
            ->latest()
            ->get();

        return view('laporan.index', compact('laporans'));
    }

    // ==========================
    // ADMIN
    // ==========================
    public function adminIndex()
    {
        $laporans = Laporan::where('status', 'Selesai')
            ->latest()
            ->get();

        return view('admin.laporan.index', compact('laporans'));
    }

    // ==========================
    // PRINT LAPORAN (ADMIN)
    // ==========================
    public function print()
    {
        $laporans = Laporan::where('status', 'Selesai')
            ->latest()
            ->get();

        return view('admin.laporan.laporan_print', compact('laporans'));
    }

    public function adminDestroy($id)
    {
        $laporan = Laporan::findOrFail($id);
        $laporan->delete();

        return redirect()
            ->route('admin.laporan.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }

    // ==========================
    // TEKNISI
    // ==========================
    public function teknisiUpdate(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        // Update status & tindakan
        $pengaduan->status   = $request->status;
        $pengaduan->tindakan = $request->tindakan ?? null;
        $pengaduan->save();

        // JIKA STATUS = SELESAI → MASUK KE LAPORAN
        if ($request->status === 'Selesai') {

            $cek = Laporan::where('pengaduan_id', $pengaduan->id)->first();

            if (!$cek) {

                // 🔥 AMBIL DATA USER (INI KUNCI MASALAH KAMU)
                $user = User::find($pengaduan->user_id);

                Laporan::create([
                    'pengaduan_id' => $pengaduan->id,
                    'judul'        => $pengaduan->judul,

                    // ✅ FIX INFORMASI PENGADU
                    'nama_pengadu' => $pengaduan->nama_pengadu ?? ($user->name ?? '-'),
                    'nim'          => $pengaduan->nim ?? ($user->nim ?? null),
                    'nip'          => $pengaduan->nip ?? ($user->nip ?? null),
                    'jurusan'      => $pengaduan->jurusan ?? ($user->jurusan ?? null),
                    'prodi'        => $pengaduan->prodi ?? ($user->prodi ?? null),
                    'jabatan'      => $pengaduan->jabatan ?? ($user->jabatan ?? null),

                    // DATA PENGADUAN
                    'no_hp'        => $pengaduan->no_hp,
                    'lokasi'       => $pengaduan->lokasi,
                    'jenis_fasilitas' => $pengaduan->jenis_fasilitas,
                    'deskripsi'    => $pengaduan->deskripsi,
                    'foto'         => $pengaduan->foto,
                    'status'       => 'Selesai',
                    'tindakan'     => $pengaduan->tindakan,
                    'tanggal'      => Carbon::now()->format('Y-m-d'),
                ]);
            }
        }

        return redirect()
            ->route('teknisi.laporan')
            ->with('success', 'Status pengaduan berhasil diperbarui.');
    }
}
