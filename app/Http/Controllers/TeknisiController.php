<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\RekanTeknisi;
use App\Models\Laporan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\PengaduanSelesaiMail;

class TeknisiController extends Controller
{
    // ==========================
    // DASHBOARD TEKNISI
    // ==========================
    public function index()
    {
        $totalLaporan   = Pengaduan::count();
        $laporanPending = Pengaduan::where('status', 'Pending')->count();
        $laporanSelesai = Pengaduan::where('status', 'Selesai')->count();

        return view('teknisi.dashboard', compact(
            'totalLaporan',
            'laporanPending',
            'laporanSelesai'
        ));
    }

    // ==========================
    // LIST LAPORAN TEKNISI
    // ==========================
    public function laporan(Request $request)
    {
        $query = Pengaduan::query();

        // PENCARIAN LAPORAN
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%$search%")
                  ->orWhere('lokasi', 'like', "%$search%");
            });
        }

        // FILTER STATUS
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // URUTKAN LAPORAN TERBARU
        // Tidak menggunakan kolom prioritas karena
        // kolom tersebut tidak tersedia di tabel pengaduans.
        $laporans = $query->latest()->get();

        return view('teknisi.laporan', compact('laporans'));
    }

    // ==========================
    // EDIT STATUS LAPORAN
    // ==========================
    public function edit($id)
    {
        $laporan = Pengaduan::findOrFail($id);

        return view('teknisi.laporan.edit', compact('laporan'));
    }

    // ==========================
    // UPDATE STATUS LAPORAN
    // ==========================
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,Selesai'
        ]);

        $pengaduan = Pengaduan::findOrFail($id);

        $pengaduan->status = $request->status;
        $pengaduan->save();

        // ==========================
        // JIKA STATUS SELESAI
        // ==========================
        if ($request->status === 'Selesai') {

            // SIMPAN KE TABEL LAPORANS JIKA BELUM ADA
            $cek = Laporan::where(
                'pengaduan_id',
                $pengaduan->id
            )->first();

            if (!$cek) {
    Laporan::create([
        'pengaduan_id'    => $pengaduan->id,
        'judul'           => $pengaduan->judul ?? '-',
        'nama_pengadu'    => $pengaduan->nama_pengadu ?? '-',
        'nim'             => $pengaduan->nim ?? '-',
        'no_hp'            => $pengaduan->no_hp ?? '-',
        'lokasi'           => $pengaduan->lokasi ?? '-',
        'jenis_fasilitas'  => $pengaduan->jenis_fasilitas ?? '-',
        'deskripsi'        => $pengaduan->deskripsi ?? '-',
        'foto'             => $pengaduan->foto ?? null,
        'status'           => 'Selesai',
        'tindakan'         => 'Sudah ditangani teknisi',
        'tanggal'          => now(),
    ]);
}

            // ==========================
            // KIRIM EMAIL KE USER
            // ==========================
            if ($pengaduan->user && $pengaduan->user->email) {
                Mail::to($pengaduan->user->email)
                    ->send(new PengaduanSelesaiMail($pengaduan));
            }
        }

        return redirect()->route('teknisi.laporan')
            ->with('success', 'Status laporan berhasil diperbarui.');
    }

    // ==========================
    // DAFTAR TEKNISI
    // ==========================
    public function daftar()
    {
        $teknisis = RekanTeknisi::all();

        return view('teknisi.daftar', compact('teknisis'));
    }

    // ==========================
    // LOGOUT TEKNISI
    // ==========================
    public function logout(Request $request)
    {
        Auth::guard('teknisi')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('teknisi.login');
    }
}
