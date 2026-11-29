<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HargaBeli;
use App\Models\MasterSumber;
use Carbon\Carbon;

class HargaBeliController extends Controller
{
    public function index()
    {
        $data = HargaBeli::with('masterSumber')->orderBy('created_at', 'desc')->get();
        return view('admin.harga_beli', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'fk_master_sumber' => 'required',
            'harga_beli_per_m3' => 'required|numeric',
            'tgl_mulai_berlaku' => 'required|date',
            'tgl_akhir_berlaku' => 'required|date|after_or_equal:tgl_mulai_berlaku',
        ]);

        $kodeSumber = trim($request->fk_master_sumber);
        $hariIni = Carbon::now()->toDateString();

        // 1. Cek apakah ada harga yang MASIH AKTIF untuk sumber ini
        $hargaAktif = HargaBeli::where('fk_master_sumber', $kodeSumber)
            ->where('tgl_mulai_berlaku', '<=', $hariIni)
            ->where('tgl_akhir_berlaku', '>=', $hariIni)
            ->first();

        if ($hargaAktif) {
            return back()->withErrors([
                'fk_master_sumber' => "Sumber $kodeSumber masih memiliki harga yang AKTIF hingga " . Carbon::parse($hargaAktif->tgl_akhir_berlaku)->format('d M Y') . ". Anda tidak bisa menambah harga baru sampai masa aktifnya habis."
            ])->withInput();
        }

        // 2. Cek apakah sumber ini pernah dihapus (SoftDeletes)
        $cekTerhapus = HargaBeli::onlyTrashed()->where('fk_master_sumber', $kodeSumber)->first();
        if ($cekTerhapus) {
            // Pulihkan data yang terhapus agar tidak error Unique
            $cekTerhapus->restore();
            $cekTerhapus->update([
                'harga_beli_per_m3' => $request->harga_beli_per_m3,
                'tgl_mulai_berlaku' => $request->tgl_mulai_berlaku,
                'tgl_akhir_berlaku' => $request->tgl_akhir_berlaku,
                'fk_status_harga_beli' => 1,
            ]);
            return back()->with('success', 'Data lama yang terhapus berhasil dipulihkan dengan harga baru!');
        }

        // 3. Cek apakah sumber sudah punya riwayat data sama sekali (jika unique constraint berlaku mutlak)
        $cekAda = HargaBeli::where('fk_master_sumber', $kodeSumber)->first();
        if ($cekAda) {
            // Jika ada tapi sudah kadaluarsa, kita tidak bisa INSERT (karena unique), 
            // jadi kita harus mengedit data yang ada (menggantikan riwayat lama).
            $cekAda->update([
                'harga_beli_per_m3' => $request->harga_beli_per_m3,
                'tgl_mulai_berlaku' => $request->tgl_mulai_berlaku,
                'tgl_akhir_berlaku' => $request->tgl_akhir_berlaku,
            ]);
            return back()->with('success', 'Harga kadaluarsa berhasil diperbarui dengan tarif baru!');
        }

        // 4. Jika benar-benar baru, buat data baru
        HargaBeli::create([
            'fk_master_sumber' => $kodeSumber,
            'harga_beli_per_m3' => $request->harga_beli_per_m3,
            'tgl_mulai_berlaku' => $request->tgl_mulai_berlaku,
            'tgl_akhir_berlaku' => $request->tgl_akhir_berlaku,
            'fk_status_harga_beli' => 1, 
        ]);

        return back()->with('success', 'Harga beli baru berhasil ditambahkan!');
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'harga_beli_per_m3' => 'required|numeric',
            'tgl_mulai_berlaku' => 'required|date',
            'tgl_akhir_berlaku' => 'required|date|after_or_equal:tgl_mulai_berlaku',
        ]);

        $harga = HargaBeli::findOrFail($id);
        $harga->update([
            'harga_beli_per_m3' => $request->harga_beli_per_m3,
            'tgl_mulai_berlaku' => $request->tgl_mulai_berlaku,
            'tgl_akhir_berlaku' => $request->tgl_akhir_berlaku,
        ]);

        return back()->with('success', 'Harga beli berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $harga = HargaBeli::findOrFail($id);
        $harga->delete();

        return back()->with('success', 'Harga beli berhasil dinonaktifkan (dihapus)!');
    }
}