<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MeterProduksi;
use Illuminate\Support\Facades\Auth;

class MeterProduksiController extends Controller
{
    // 1. Menampilkan daftar tabel
    public function index(Request $request)
    {
        $query = MeterProduksi::query();

        if ($request->has('nama_meteran') && $request->nama_meteran != '') {
            $query->where('nama_meteran', 'like', '%' . $request->nama_meteran . '%');
        }

        $data = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.verifikasi', compact('data'));
    }

    // 2. Menyimpan data baru (input dari form)
    public function store(Request $request)
    {
        $request->validate([
            'periode' => 'required',
            'nama_meteran' => 'required',
            'angka_meter' => 'required|numeric',
            'foto_meteran' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $nama_file_foto = null;
        if ($request->hasFile('foto_meteran')) {
            $nama_file_foto = $request->file('foto_meteran')->store('foto_meteran', 'public');
        }

        MeterProduksi::create([
            'periode' => $request->periode,
            'nama_meteran' => $request->nama_meteran,
            'angka_meter' => $request->angka_meter,
            'foto_meteran' => $nama_file_foto,
            'petugas' => Auth::user()->name,
        ]);

        return back()->with('success', 'Data meteran berhasil ditambahkan!');
    }

    // 3. Mengubah status verifikasi (Tolak / Verifikasi)
    public function updateStatus(Request $request, string $id) 
    {
        $meteran = MeterProduksi::findOrFail($id);
        $meteran->status_verifikasi = $request->status;
        $meteran->save();

        return back()->with('success', 'Status verifikasi berhasil diubah!');
    }

    // 4. Menampilkan halaman detail (INI YANG BARU DITAMBAHKAN)
    public function show(string $id)
    {
        $meteran = MeterProduksi::findOrFail($id);
        return view('admin.detail_meteran', compact('meteran'));
    }
}