<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\MasterSumber;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB; // <-- Tambahan untuk Query Manual

class KelolaPetugasController extends Controller
{
    public function index()
    {
        $petugas = User::where('role', 'petugas')->with('aksesSumber')->get();
        $semuaSumber = MasterSumber::all();

        return view('admin.kelola_petugas', compact('petugas', 'semuaSumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'no_hp' => 'required|string|max:15',
            'password' => 'required|min:6',
            'sumber_akses' => 'required|array', 
        ]);

        // 1. Buat Akun Petugas
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'password' => Hash::make($request->password),
            'role' => 'petugas',
        ]);

        // 2. Simpan Akses Sumber Air (Gunakan Query Manual agar User ID pasti masuk)
        foreach ($request->sumber_akses as $kd) {
            DB::table('tbl_petugas_sumber_akses')->insert([
                'user_id' => $user->id,
                'kd_sumber' => $kd,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', 'Akun Petugas dan Hak Akses berhasil dibuat!');
    }

    public function updateAkses(Request $request, $id)
    {
        $request->validate([
            'sumber_akses' => 'required|array',
        ]);

        $user = User::findOrFail($id);
        
        // 1. Hapus akses lama (Query Manual)
        DB::table('tbl_petugas_sumber_akses')->where('user_id', $user->id)->delete();

        // 2. Simpan akses baru (Query Manual)
        foreach ($request->sumber_akses as $kd) {
            DB::table('tbl_petugas_sumber_akses')->insert([
                'user_id' => $user->id,
                'kd_sumber' => $kd,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', 'Hak akses sumber air berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Hapus akses dan hapus akun
        DB::table('tbl_petugas_sumber_akses')->where('user_id', $user->id)->delete();
        $user->delete();

        return back()->with('success', 'Akun Petugas berhasil dinonaktifkan.');
    }
}