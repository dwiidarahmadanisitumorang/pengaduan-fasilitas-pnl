<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    // ===============================
    // INDEX
    // ===============================
    public function index()
    {
        return view('user.index');
    }

    // ===============================
    // DATATABLES
    // ===============================
    public function data()
    {
        $query = User::orderBy('id','desc');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('aksi', function($row){
                return '
                    <a href="'.route('pengguna.edit',$row->id).'" class="btn btn-success btn-sm">Edit</a>
                    <form id="delete-form-'.$row->id.'" action="'.route('pengguna.destroy',$row->id).'" method="POST" class="d-inline">
                        '.csrf_field().method_field('DELETE').'
                        <button type="button" class="btn btn-danger btn-sm btn-delete" data-id="'.$row->id.'">Hapus</button>
                    </form>';
            })
            ->editColumn('tanggal', function($row){
                return $row->tanggal ? $row->tanggal->format('d-m-Y') : '-';
            })
            ->make(true);
    }

    // ===============================
    // CREATE
    // ===============================
    public function create()
    {
        return view('user.create');
    }

    // ===============================
    // STORE
    // ===============================
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'nim'      => 'nullable|string|max:50|unique:users',
            'nip'      => 'nullable|string|max:50',
            'no_hp'    => 'required|string|max:20',
            'email'    => 'required|string|email|max:255|unique:users',
            'role'     => 'required|string',
            'keahlian' => 'nullable|string|max:255',
            'jabatan'  => 'nullable|string|max:255',
            'tanggal'  => 'nullable|date',
            'password' => 'required|string|min:6|confirmed'
        ]);

        User::create([
            'name'     => $request->name,
            'nim'      => $request->nim,
            'nip'      => $request->nip,
            'no_hp'    => $request->no_hp,
            'email'    => $request->email,
            'role'     => $request->role,

            // ✅ KONDISIONAL
            'keahlian' => $request->role === 'teknisi' ? $request->keahlian : null,
            'jabatan'  => in_array($request->role, ['dosen','karyawan']) ? $request->jabatan : null,

            'tanggal'  => $request->tanggal,
            'password' => $request->password
        ]);

        return redirect()->route('pengguna.index')
            ->with('success','Pengguna berhasil ditambahkan.');
    }

    // ===============================
    // EDIT
    // ===============================
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('user.edit', compact('user'));
    }

    // ===============================
    // UPDATE
    // ===============================
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'     => 'required|string|max:255',
            'nim'      => 'nullable|string|max:50|unique:users,nim,'.$user->id,
            'nip'      => 'nullable|string|max:50',
            'no_hp'    => 'required|string|max:20',
            'email'    => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'role'     => 'required|string',
            'keahlian' => 'nullable|string|max:255',
            'jabatan'  => 'nullable|string|max:255',
            'tanggal'  => 'nullable|date',
            'password' => 'nullable|string|min:6|confirmed'
        ]);

        $user->name    = $request->name;
        $user->nim     = $request->nim;
        $user->nip     = $request->nip;
        $user->no_hp   = $request->no_hp;
        $user->email   = $request->email;
        $user->role    = $request->role;
        $user->tanggal = $request->tanggal;

        // ✅ LOGIKA AMAN
        $user->keahlian = $request->role === 'teknisi'
            ? $request->keahlian
            : null;

        $user->jabatan = in_array($request->role, ['dosen','karyawan'])
            ? $request->jabatan
            : null;

        if ($request->password) {
            $user->password = $request->password;
        }

        $user->save();

        return redirect()->route('pengguna.index')
            ->with('success','Pengguna berhasil diperbarui.');
    }

    // ===============================
    // DELETE
    // ===============================
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('pengguna.index')
            ->with('success','Pengguna berhasil dihapus.');
    }
}
