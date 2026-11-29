<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PencatatanMeterInduk;
use App\Models\MasterMeterInduk;
use App\Models\HargaBeli;
use App\Models\MasterSumber;
use App\Models\User; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class PencatatanMeterController extends Controller
{
    // FUNGSI BANTUAN UNTUK MENCARI HARGA (Mencocokkan semua format)
    private function hitungTotalBiaya($item)
    {
        // 1. Cari Meteran berdasarkan no_meteran (MTR-012), nm_master (GU1.1.12), atau ID
        $meterInduk = MasterMeterInduk::where('no_meteran', $item->fk_n_engine)
            ->orWhere('nm_master_meter_induk', $item->fk_n_engine)
            ->orWhere('id_master_meter_induk', $item->fk_n_engine)
            ->first();
        
        // Jika tidak ketemu dan isinya hanya angka (misal "12"), ubah jadi "MTR-012"
        if (!$meterInduk && is_numeric($item->fk_n_engine)) {
            $formatted = 'MTR-' . str_pad($item->fk_n_engine, 3, '0', STR_PAD_LEFT);
            $meterInduk = MasterMeterInduk::where('no_meteran', $formatted)->first();
        }

        // 2. Jika meteran ditemukan, cari Sumber Air berdasarkan fk_master_sumber
        if ($meterInduk) {
            $sumberAir = MasterSumber::where('id_sumber', $meterInduk->fk_master_sumber)
                ->orWhere('kd_sumber', $meterInduk->fk_master_sumber)
                ->first();
            
            if ($sumberAir) {
                $tglBaca = Carbon::parse($item->tgl_baca_meter)->toDateString();
                
                // 3. Cari Harga di tabel harga_beli berdasarkan kd_sumber atau id_sumber
                $hargaAktif = HargaBeli::where(function($q) use ($sumberAir) {
                        $q->where('fk_master_sumber', $sumberAir->id_sumber)
                          ->orWhere('fk_master_sumber', $sumberAir->kd_sumber);
                    })
                    ->where('tgl_mulai_berlaku', '<=', $tglBaca)
                    ->where('tgl_akhir_berlaku', '>=', $tglBaca)
                    ->first();

                // Fallback jika tanggal tidak pas, ambil harga terakhir
                if (!$hargaAktif) {
                    $hargaAktif = HargaBeli::where(function($q) use ($sumberAir) {
                            $q->where('fk_master_sumber', $sumberAir->id_sumber)
                              ->orWhere('fk_master_sumber', $sumberAir->kd_sumber);
                        })
                        ->orderBy('tgl_akhir_berlaku', 'desc')->first();
                }

                // 4. Hitung Total Biaya
                if ($hargaAktif) {
                    return $item->m3_produksi * $hargaAktif->harga_beli_per_m3;
                }
            }
        }
        return 0; // Jika benar-benar tidak ada relasi yang cocok
    }

    public function index(Request $request)
    {
        $query = PencatatanMeterInduk::with(['pembuat', 'meterInduk'])
            ->orderBy('tgl_baca_meter', 'desc');

        // Filter Pencarian Teks
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('fk_n_engine', 'like', '%' . $request->search . '%')
                  ->orWhereHas('pembuat', function($sub) use ($request) {
                      $sub->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }

        // Filter Periode
        if ($request->has('periode') && $request->periode != '') {
            $periode = $request->periode; 
            $tahun = substr($periode, 0, 4);
            $bulan = substr($periode, 5, 2);
            $query->whereYear('tgl_baca_meter', $tahun)->whereMonth('tgl_baca_meter', $bulan);
        }

        // Filter Petugas
        if ($request->has('petugas') && $request->petugas != '') {
            $query->whereHas('pembuat', function($q) use ($request) {
                $q->where('id', $request->petugas);
            });
        }

        $data = $query->paginate(10)->appends($request->all());

        // LOGIKA HITUNG ULANG BIAYA OTOMATIS
        foreach ($data as $item) {
            if ($item->fk_status_verifikasi == 2) {
                $totalBaru = $this->hitungTotalBiaya($item);
                
                // Simpan jika ada perubahan nominal
                if ($totalBaru > 0 && $item->total_biaya != $totalBaru) {
                    $item->total_biaya = $totalBaru;
                    $item->save();
                }
            }
        }

        $daftarPetugas = User::where('role', 'petugas')->get();
        return view('admin.verifikasi', compact('data', 'daftarPetugas'));
    }

    public function show(string $id)
    {
        $pencatatan = PencatatanMeterInduk::with(['meterInduk', 'pembuat'])->findOrFail($id);

        $sumber = null;
        if ($pencatatan->meterInduk) {
            $sumber = MasterSumber::where('id_sumber', $pencatatan->meterInduk->fk_master_sumber)
                ->orWhere('kd_sumber', $pencatatan->meterInduk->fk_master_sumber)
                ->first();
        }

        $fotoSebelumnya = PencatatanMeterInduk::where('fk_n_engine', $pencatatan->fk_n_engine)
            ->where('id_pencatatan_meter_induk', '<', $pencatatan->id_pencatatan_meter_induk)
            ->whereNotNull('foto_meteran')
            ->orderBy('tgl_baca_meter', 'desc')
            ->first();

        return view('admin.detail_meteran', compact('pencatatan', 'fotoSebelumnya', 'sumber'));
    }

    public function updateStatus(Request $request, string $id)
    {
        $pencatatan = PencatatanMeterInduk::findOrFail($id);
        
        if ($request->status == 'TERVERIFIKASI') {
            $pencatatan->fk_status_verifikasi = 2; 
            
            // --- PERUBAHAN LOGIKA M3 PRODUKSI SESUAI FLUTTER ---
            $m3_angkat = $pencatatan->m3_angkat;
            if (!empty($m3_angkat) && $m3_angkat > 0) {
                $pencatatan->m3_produksi = ($m3_angkat - $pencatatan->m3_awal) + $pencatatan->m3_akhir;
            } else {
                $pencatatan->m3_produksi = $pencatatan->m3_akhir - $pencatatan->m3_awal;
            }
            // ----------------------------------------------------

            // Hitung Biaya pakai fungsi bantuan
            $pencatatan->total_biaya = $this->hitungTotalBiaya($pencatatan);
            
            $pencatatan->verified_by = Auth::id();
            $pencatatan->verified_at = Carbon::now();
        } else {
            $pencatatan->fk_status_verifikasi = 3; 
            $pencatatan->m3_produksi = null;
            $pencatatan->total_biaya = null;
            $pencatatan->verified_by = Auth::id();
            $pencatatan->verified_at = Carbon::now();
        }

        $pencatatan->save();
        return back()->with('success', 'Status verifikasi berhasil diubah!');
    }

    public function updatePencatatan(Request $request, string $id)
    {
        $request->validate([
            'm3_awal' => 'required|numeric',
            'm3_akhir' => 'required|numeric',
            'm3_angkat' => 'required|numeric',
            'foto_meteran' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $pencatatan = PencatatanMeterInduk::findOrFail($id);
        
        $pencatatan->m3_awal = $request->m3_awal;
        $pencatatan->m3_akhir = $request->m3_akhir;
        $pencatatan->m3_angkat = $request->m3_angkat;

        // TAMBAHAN: Kembalikan status ke Menunggu (1) setiap kali data diedit
        $pencatatan->fk_status_verifikasi = 1; 

        if ($pencatatan->fk_status_verifikasi == 2) {
            // --- PERUBAHAN LOGIKA M3 PRODUKSI SESUAI FLUTTER ---
            $m3_angkat = $request->m3_angkat;
            if (!empty($m3_angkat) && $m3_angkat > 0) {
                $pencatatan->m3_produksi = ($m3_angkat - $request->m3_awal) + $request->m3_akhir;
            } else {
                $pencatatan->m3_produksi = $request->m3_akhir - $request->m3_awal;
            }
            // ----------------------------------------------------

            // Hitung Biaya pakai fungsi bantuan
            $pencatatan->total_biaya = $this->hitungTotalBiaya($pencatatan);
        }

        if ($request->hasFile('foto_meteran')) {
            if ($pencatatan->foto_meteran && Storage::disk('public')->exists($pencatatan->foto_meteran)) {
                Storage::disk('public')->delete($pencatatan->foto_meteran);
            }
            $nama_file_foto = $request->file('foto_meteran')->store('foto_meteran', 'public');
            $pencatatan->foto_meteran = $nama_file_foto;
        }

        $pencatatan->save();
        return back()->with('success', 'Data pencatatan berhasil diperbarui!');
    }
}