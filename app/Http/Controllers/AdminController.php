<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\User;
use App\Models\Laporan;
use App\Models\RekanTeknisi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    // =========================
    // DASHBOARD ADMIN
    // =========================
    public function index()
    {
        $totalPengaduan = Pengaduan::count();
        $totalPending = Pengaduan::where('status', 'Pending')->count();
        $totalSelesai = Pengaduan::where('status', 'Selesai')->count();

        $totalMahasiswa = User::where('role', 'mahasiswa')->count();
        $totalDosen = User::where('role', 'dosen')->count();
        $totalKaryawan = User::where('role', 'karyawan')->count();
        $totalTeknisi = User::where('role', 'teknisi')->count();

        $pengaduanTerbaru = Pengaduan::latest()->take(5)->get();

        $tahunAktif = Pengaduan::max(
            DB::raw('YEAR(created_at)')
        ) ?? now()->year;

        $pengaduanPerBulan = Pengaduan::select(
                DB::raw('MONTH(created_at) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('created_at', $tahunAktif)
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->orderBy('bulan')
            ->get();

        $dataBulananLengkap = array_fill(0, 12, 0);

        foreach ($pengaduanPerBulan as $item) {
            $dataBulananLengkap[$item->bulan - 1] = $item->total;
        }

        return view('admin.dashboard', compact(
            'totalPengaduan',
            'totalPending',
            'totalSelesai',
            'totalMahasiswa',
            'totalDosen',
            'totalKaryawan',
            'totalTeknisi',
            'pengaduanTerbaru',
            'dataBulananLengkap',
            'tahunAktif'
        ));
    }

    // =========================
    // LIST SEMUA PENGGUNA
    // =========================
    public function userIndex()
    {
        $users = User::where('role', '!=', 'admin')->get();

        return view('admin.users.index', compact('users'));
    }

    // =========================
    // FORM TAMBAH PENGGUNA
    // =========================
    public function userCreate()
    {
        return view('admin.users.create');
    }

    // =========================
    // SIMPAN PENGGUNA BARU
    // =========================
    public function userStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:mahasiswa,dosen,karyawan,teknisi',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => $request->password,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    // =========================
    // FORM EDIT PENGGUNA
    // =========================
    public function userEdit($id)
    {
        $user = User::findOrFail($id);

        return view('admin.users.edit', compact('user'));
    }

    // =========================
    // UPDATE PENGGUNA
    // =========================
    public function userUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:mahasiswa,dosen,karyawan,teknisi',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'string|min:6|confirmed',
            ]);

            $user->password = $request->password;
        }

        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // =========================
    // HAPUS PENGGUNA
    // =========================
    public function userDestroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    // =========================
    // DETAIL PENGGUNA
    // =========================
    public function userShow($id)
    {
        $user = User::findOrFail($id);

        return view('admin.users.show', compact('user'));
    }

    // =========================
    // LOGOUT ADMIN
    // =========================
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
