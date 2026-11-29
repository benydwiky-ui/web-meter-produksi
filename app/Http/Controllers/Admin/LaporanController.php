<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PencatatanMeterInduk;
use App\Models\MasterMeterInduk;
use App\Models\MasterSumber;
use App\Models\HargaBeli;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // ... (Kode index Anda sebelumnya tetap sama, tidak perlu diubah) ...
        
        // Default filter: Bulan ini
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $query = PencatatanMeterInduk::with(['pembuat', 'meterInduk.sumberAir'])
            ->whereBetween('tgl_baca_meter', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        if ($request->has('sumber') && $request->sumber != '') {
            $query->whereHas('meterInduk.sumberAir', function($q) use ($request) {
                $q->where('id_sumber', $request->sumber);
            });
        }

        // ... (Kode perhitungan otomatis biaya Anda tetap sama) ...
        $dataUntukCek = (clone $query)->where('fk_status_verifikasi', 2)->where('total_biaya', 0)->get();
        foreach ($dataUntukCek as $item) {
            $meterInduk = MasterMeterInduk::where('no_meteran', $item->fk_n_engine)
                ->orWhere('nm_master_meter_induk', $item->fk_n_engine)
                ->orWhere('id_master_meter_induk', $item->fk_n_engine)->first();
            if (!$meterInduk && is_numeric($item->fk_n_engine)) {
                $formatted = 'MTR-' . str_pad($item->fk_n_engine, 3, '0', STR_PAD_LEFT);
                $meterInduk = MasterMeterInduk::where('no_meteran', $formatted)->first();
            }
            if ($meterInduk) {
                $sumberAir = MasterSumber::where('id_sumber', $meterInduk->fk_master_sumber)
                    ->orWhere('kd_sumber', $meterInduk->fk_master_sumber)->first();
                if ($sumberAir) {
                    $tglBaca = Carbon::parse($item->tgl_baca_meter)->toDateString();
                    $hargaAktif = HargaBeli::where(function($q) use ($sumberAir) {
                            $q->where('fk_master_sumber', $sumberAir->id_sumber)
                              ->orWhere('fk_master_sumber', $sumberAir->kd_sumber);
                        })->where('tgl_mulai_berlaku', '<=', $tglBaca)->where('tgl_akhir_berlaku', '>=', $tglBaca)->first();
                    if (!$hargaAktif) {
                        $hargaAktif = HargaBeli::where(function($q) use ($sumberAir) {
                                $q->where('fk_master_sumber', $sumberAir->id_sumber)
                                  ->orWhere('fk_master_sumber', $sumberAir->kd_sumber);
                            })->orderBy('tgl_akhir_berlaku', 'desc')->first();
                    }
                    if ($hargaAktif) {
                        $item->total_biaya = $item->m3_produksi * $hargaAktif->harga_beli_per_m3;
                        $item->save();
                    }
                }
            }
        }

        $totalPemakaian = (clone $query)->sum('m3_produksi');
        $totalBiaya = (clone $query)->sum('total_biaya');
        $totalData = (clone $query)->count();
        $data = (clone $query)->orderBy('tgl_baca_meter', 'desc')->paginate(10)->appends($request->all());
        $daftarSumber = MasterSumber::orderBy('nm_sumber', 'asc')->get();

        return view('admin.laporan', compact('data', 'startDate', 'endDate', 'totalPemakaian', 'totalBiaya', 'totalData', 'daftarSumber'));
    }

    // ==========================================
    // TAMBAHAN FUNGSI BARU UNTUK CETAK PDF
    // ==========================================================
    public function cetakPdf(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->toDateString());

        $query = PencatatanMeterInduk::with(['pembuat', 'meterInduk.sumberAir'])
            ->whereBetween('tgl_baca_meter', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        if ($request->has('sumber') && $request->sumber != '') {
            $query->whereHas('meterInduk.sumberAir', function($q) use ($request) {
                $q->where('id_sumber', $request->sumber);
            });
        }

        // Ambil SEMUA data (tanpa paginasi)
        $data = $query->orderBy('tgl_baca_meter', 'desc')->get();

        $totalPemakaian = $data->sum('m3_produksi');
        $totalBiaya = $data->sum('total_biaya');

        $namaSumber = null;
        if ($request->has('sumber') && $request->sumber != '') {
            $sumber = MasterSumber::find($request->sumber);
            $namaSumber = $sumber ? $sumber->nm_sumber : null;
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.laporan_pdf', compact(
            'data', 'startDate', 'endDate', 'totalPemakaian', 'totalBiaya', 'namaSumber'
        ))->setPaper('a4', 'landscape');

        // UBAH BAGIAN INI:
        // Dari ->download() menjadi ->stream()
        return $pdf->stream('Laporan-Pencatatan-' . $startDate . '.pdf');
    }
}