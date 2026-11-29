<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PencatatanMeterInduk;
use App\Models\MasterSumber;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Ambil Statistik Data
        $totalPencatatan = PencatatanMeterInduk::count();
        $menungguVerifikasi = PencatatanMeterInduk::where('fk_status_verifikasi', 1)->count();
        $terverifikasi = PencatatanMeterInduk::where('fk_status_verifikasi', 2)->count();
        
        // 2. Ambil Data Lain
        $totalSumber = MasterSumber::count();
        $totalPetugas = User::where('role', 'petugas')->count();

        // 3. Ambil 5 aktivitas pencatatan terbaru
        $recentActivities = PencatatanMeterInduk::orderBy('created_at', 'desc')->take(5)->get();

        // 4. LOGIKA UNTUK GRAFIK
        // A. Total Keseluruhan (Hanya yang terverifikasi)
        $totalKeseluruhan = PencatatanMeterInduk::where('fk_status_verifikasi', 2)->sum('m3_produksi');

        // B. Data Per Sumber
        $sumberAir = MasterSumber::all();
        $labels = [];
        $dataPemakaian = [];

        foreach ($sumberAir as $sumber) {
            $labels[] = $sumber->nm_sumber;
            
            // Hitung total m3 untuk sumber ini (mencocokkan ID atau Kode Sumber)
            $total = PencatatanMeterInduk::where('fk_status_verifikasi', 2)
                ->whereHas('meterInduk', function($q) use ($sumber) {
                    $q->where('fk_master_sumber', $sumber->id_sumber)
                      ->orWhere('fk_master_sumber', $sumber->kd_sumber);
                })->sum('m3_produksi');
                
            $dataPemakaian[] = (int) $total;
        }

        return view('admin.dashboard', compact(
            'totalPencatatan', 
            'menungguVerifikasi', 
            'terverifikasi',
            'totalSumber',
            'totalPetugas',
            'recentActivities',
            'totalKeseluruhan',
            'labels',
            'dataPemakaian'
        ));
    }
}