<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MasterStatusSumber;
use App\Models\MasterSumber;
use App\Models\MasterMeterInduk;
use App\Models\MasterPetugasSumber;
use App\Models\PencatatanMeterInduk;
use App\Models\HargaBeli; // <-- Tambahan import Model HargaBeli
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // Bersihkan tabel sebelum diisi (Opsional, agar tidak duplikat jika dijalankan ulang)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        MasterStatusSumber::truncate();
        MasterSumber::truncate();
        MasterMeterInduk::truncate();
        MasterPetugasSumber::truncate();
        PencatatanMeterInduk::truncate();
        HargaBeli::truncate(); // <-- Tambahan pembersihan tabel Harga Beli
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ==========================================
        // 1. ISI TBL_MASTER_STATUS_SUMBER
        // ==========================================
        MasterStatusSumber::insert([
            ['id_status_sumber' => 1, 'nm_status_sumber' => 'Gudang Utama', 'desc_status_sumber' => 'Sumber air dari gudang utama'],
            ['id_status_sumber' => 2, 'nm_status_sumber' => 'Gudang Cadangan', 'desc_status_sumber' => 'Sumber air dari gudang cadangan'],
        ]);

        // ==========================================
        // 2. ISI TBL_MASTER_SUMBER
        // ==========================================
        MasterSumber::insert([
            ['id_sumber' => 1, 'kd_sumber' => 'GU1', 'nm_sumber' => 'Sumber Utama 1', 'desc_sumber' => 'Sumber air utama lini 1', 'fk_status_gudang' => 1],
            ['id_sumber' => 2, 'kd_sumber' => 'GU2', 'nm_sumber' => 'Sumber Utama 2', 'desc_sumber' => 'Sumber air utama lini 2', 'fk_status_gudang' => 1],
            ['id_sumber' => 3, 'kd_sumber' => 'GC1', 'nm_sumber' => 'Sumber Cadangan 1', 'desc_sumber' => 'Sumber air cadangan', 'fk_status_gudang' => 2],
        ]);

        // ==========================================
        // 3. ISI TBL_MASTER_METER_INDUK (9 Meteran)
        // ==========================================
        $meters = [];
        for ($i = 1; $i <= 9; $i++) {
            $meters[] = [
                'id_master_meter_induk' => $i,
                'nm_master_meter_induk' => 'GU1.1.' . $i,
                'no_meteran' => 'MTR-00' . $i,
                'kapasitas_id' => 100, // Contoh kapasitas
                'fk_master_sumber' => ($i <= 5) ? 1 : 2, // 5 meter dari sumber 1, 4 dari sumber 2
                'fk_status_meter_induk' => 1,
            ];
        }
        MasterMeterInduk::insert($meters);

        // ==========================================
        // 4. ISI TBL_MASTER_PETUGAS_SUMBER
        // ==========================================
        MasterPetugasSumber::insert([
            ['id_petugas_sumber' => 1, 'fk_meter_induk' => 'GU1.1.1', 'fk_n_engine' => 1001, 'tgl_mulai_berlaku' => '2026-01-01', 'tgl_selesai_berlaku' => '2026-12-31', 'fk_status_petugas' => 1],
            ['id_petugas_sumber' => 2, 'fk_meter_induk' => 'GU1.1.2', 'fk_n_engine' => 1002, 'tgl_mulai_berlaku' => '2026-01-01', 'tgl_selesai_berlaku' => '2026-12-31', 'fk_status_petugas' => 1],
            ['id_petugas_sumber' => 3, 'fk_meter_induk' => 'GU1.1.3', 'fk_n_engine' => 1003, 'tgl_mulai_berlaku' => '2026-01-01', 'tgl_selesai_berlaku' => '2026-12-31', 'fk_status_petugas' => 1],
        ]);

        // ==========================================
        // 5. ISI TBL_PENCATATAN_METER_INDUK
        // ==========================================
        PencatatanMeterInduk::insert([
            [
                'id_pencatatan_meter_induk' => 1,
                'fk_petugas_sumber' => 'GU1.1.1',
                'fk_n_engine' => 1001,
                'm3_awal' => 1200,
                'm3_akhir' => 1250,
                'm3_angkut' => 50,
                'm3_produksi' => null, 
                'tgl_baca_meter' => Carbon::now()->subDays(2),
                'fk_status_pembacaan' => 1,
                'fk_status_verifikasi' => 1, // 1 = Menunggu
                'verified_by' => null,
                'verified_at' => null,
            ],
            [
                'id_pencatatan_meter_induk' => 2,
                'fk_petugas_sumber' => 'GU1.1.2',
                'fk_n_engine' => 1002,
                'm3_awal' => 800,
                'm3_akhir' => 840,
                'm3_angkut' => 40,
                'm3_produksi' => 40, 
                'tgl_baca_meter' => Carbon::now()->subDays(1),
                'fk_status_pembacaan' => 1,
                'fk_status_verifikasi' => 2, // 2 = Terverifikasi
                'verified_by' => 1,
                'verified_at' => Carbon::now(),
            ],
            [
                'id_pencatatan_meter_induk' => 3,
                'fk_petugas_sumber' => 'GU1.1.3',
                'fk_n_engine' => 1003,
                'm3_awal' => 500,
                'm3_akhir' => 520,
                'm3_angkut' => 20,
                'm3_produksi' => null,
                'tgl_baca_meter' => Carbon::now(),
                'fk_status_pembacaan' => 1,
                'fk_status_verifikasi' => 1, // 1 = Menunggu
                'verified_by' => null,
                'verified_at' => null,
            ],
        ]);

        // ==========================================
        // 6. ISI TBL_HARGA_BELI
        // ==========================================
        HargaBeli::insert([
            [
                'id_harga_beli' => 1, 
                'fk_master_sumber' => 'GU1', 
                'harga_beli_per_m3' => 5000, 
                'tgl_mulai_berlaku' => '2026-01-01', 
                'tgl_akhir_berlaku' => '2026-12-31',
                'fk_status_harga_beli' => 1
            ],
            [
                'id_harga_beli' => 2, 
                'fk_master_sumber' => 'GU2', 
                'harga_beli_per_m3' => 4500, 
                'tgl_mulai_berlaku' => '2026-01-01', 
                'tgl_akhir_berlaku' => '2026-12-31',
                'fk_status_harga_beli' => 1
            ]
        ]);
    }
}