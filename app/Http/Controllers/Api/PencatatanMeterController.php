<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PencatatanMeterInduk;
use App\Models\MasterMeterInduk; 
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class PencatatanMeterController extends Controller
{
    // 1. Endpoint untuk menerima data dari Flutter (Sinkronisasi)
    public function sync(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fk_petugas_sumber' => 'required',
            'fk_n_engine' => 'required', 
            'm3_awal' => 'required|integer',
            'm3_akhir' => 'required|integer',
            'm3_angkat' => 'required|integer',
            'tgl_baca_meter' => 'required|date',
            'foto_meteran' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // Cek Duplikat
        $cekDuplikat = PencatatanMeterInduk::where('fk_petugas_sumber', $request->fk_petugas_sumber)
            ->where('fk_n_engine', $request->fk_n_engine)
            ->where('m3_awal', $request->m3_awal)
            ->where('m3_akhir', $request->m3_akhir)
            ->where('tgl_baca_meter', $request->tgl_baca_meter)
            ->first();

        if ($cekDuplikat) {
            return response()->json([
                'message' => 'Data ini sudah pernah disinkronisasi sebelumnya.',
                'data' => $cekDuplikat
            ], 200);
        }

        $nama_file_foto = null;
        if ($request->hasFile('foto_meteran')) {
            $nama_file_foto = $request->file('foto_meteran')->store('foto_meteran', 'public');
        }

        $user = Auth::user()->id;
        
        $pencatatan = PencatatanMeterInduk::create([
            'fk_petugas_sumber' => $request->fk_petugas_sumber,
            'fk_n_engine' => $request->fk_n_engine, 
            'm3_awal' => $request->m3_awal,
            'm3_akhir' => $request->m3_akhir,
            'm3_angkat' => $request->m3_angkat,
            'foto_meteran' => $nama_file_foto,
            'm3_produksi' => $request->m3_akhir - $request->m3_awal, 
            'tgl_baca_meter' => $request->tgl_baca_meter,
            'fk_status_pembacaan' => 1, 
            'fk_status_verifikasi' => 1, 
            'created_by' => $user,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return response()->json([
            'message' => 'Data berhasil disinkronisasi',
            'data' => $pencatatan
        ], 201);
    }

    // 2. Endpoint untuk Riwayat Pencatatan
    public function riwayat(Request $request)
    {
        $riwayat = PencatatanMeterInduk::with(['meterInduk.sumberAir'])
            ->where('created_by', Auth::id())
            ->orderBy('tgl_baca_meter', 'desc')
            ->get();

        $data = $riwayat->map(function ($item) {
            $itemArray = $item->toArray();
            
            // PERBAIKAN 1: Pastikan ID Pencatatan terkirim ke Flutter
            $itemArray['id'] = $item->id_pencatatan_meter_induk;

            // PERBAIKAN 2: Ambil data dari relasi meterInduk
            if ($item->meterInduk) {
                $itemArray['no_meteran'] = $item->meterInduk->no_meteran;
                
                if ($item->meterInduk->sumberAir) {
                    $itemArray['nm_sumber'] = $item->meterInduk->sumberAir->nm_sumber;
                    $itemArray['kd_sumber'] = $item->meterInduk->sumberAir->kd_sumber;
                } else {
                    $itemArray['nm_sumber'] = 'Sumber Tidak Diketahui';
                    $itemArray['kd_sumber'] = '-';
                }
            } else {
                // Fallback jika relasi tidak ditemukan
                $itemArray['no_meteran'] = $item->fk_n_engine;
                $itemArray['nm_sumber'] = 'Sumber Tidak Diketahui';
                $itemArray['kd_sumber'] = '-';
            }

            // PERBAIKAN 3: Kirim M3 Pakai
            $itemArray['m3_pakai'] = $item->m3_produksi; 
            
            return $itemArray;
        });

        return response()->json([
            'message' => 'Riwayat pencatatan berhasil diambil',
            'data' => $data
        ], 200);
    }
}