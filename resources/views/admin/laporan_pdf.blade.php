<!DOCTYPE html>
<html>
<head>
    <title>Laporan Pencatatan Meter Produksi</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; }
        
        /* ========================================== */
        /* STYLE UNTUK KOP SURAT                      */
        /* ========================================== */
        .kop-surat { width: 100%; margin-bottom: 5px; }
        .kop-surat td { vertical-align: middle; }
        
        .kolom-logo { width: 15%; text-align: center; }
        .kolom-teks { width: 85%; text-align: center; padding-left: 10px; }
        
        .kop-teks-1 { font-size: 18px; font-weight: bold; letter-spacing: 0.5px; margin: 0; line-height: 1.2; color: #333; }
        .kop-teks-2 { font-size: 20px; font-weight: bold; margin: 2px 0; line-height: 1.2; color: #000; }
        .kop-teks-3 { font-size: 11px; margin: 2px 0; line-height: 1.2; color: #555; }
        
        /* Garis Ganda di Bawah Kop */
        .garis-ganda { border-top: 3px solid #000; border-bottom: 1px solid #000; height: 2px; width: 100%; margin-bottom: 20px; }

        /* ========================================== */
        /* STYLE UNTUK JUDUL LAPORAN                  */
        /* ========================================== */
        .judul-laporan { text-align: center; margin-bottom: 15px; }
        .judul-laporan h2 { margin: 0; font-size: 16px; font-weight: bold; text-decoration: underline; }
        .judul-laporan p { margin: 5px 0; font-size: 12px; color: #555; }

        /* ========================================== */
        /* STYLE UNTUK TABEL DATA                     */
        /* ========================================== */
        table.data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.data-table th, table.data-table td { border: 1px solid #000; padding: 5px; }
        table.data-table th { background-color: #f0f0f0; text-align: center; font-weight: bold; font-size: 10px; }
        table.data-table td { vertical-align: middle; font-size: 10px; }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-bold { font-weight: bold; }
    </style>
</head>
<body>

    <!-- ========================================== -->
    <!-- BAGIAN KOP SURAT                           -->
    <!-- ========================================== -->
    <table class="kop-surat">
        <tr>
            <!-- Kolom Kiri: Logo -->
            <td class="kolom-logo">
                <!-- Pastikan file logo ada di public/images/logo-pdam.jpeg -->
                <img src="{{ public_path('images/logo-pdam.jpeg') }}" alt="Logo Tirta Sago" style="width: 80px; height: auto;">
            </td>
            
            <!-- Kolom Kanan: Teks Kop -->
            <td class="kolom-teks">
                <p class="kop-teks-1">PERUMDA AIR MINUM TIRTA SAGO</p>
                <p class="kop-teks-2">KOTA PAYAKUMBUH</p>
                <p class="kop-teks-3">Jl. Prof. M. Yamin, SH No. 21 Telp. 92359</p>
            </td>
        </tr>
    </table>
    
    <!-- Garis Ganda Kop Surat -->
    <div class="garis-ganda"></div>

    <!-- ========================================== -->
    <!-- BAGIAN JUDUL LAPORAN                       -->
    <!-- ========================================== -->
    <div class="judul-laporan">
        <h2>LAPORAN PENCATATAN METER PRODUKSI</h2>
        <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
        @if($namaSumber)
            <p>Sumber Air: <strong>{{ $namaSumber }}</strong></p>
        @endif
    </div>

    <!-- ========================================== -->
    <!-- TABEL DATA                                 -->
    <!-- ========================================== -->
    <table class="data-table">
        <thead>
            <tr>
                <th width="3%">NO</th>
                <th width="10%">TANGGAL</th>
                <th width="20%">PETUGAS / METERAN</th>
                <th width="15%">SUMBER AIR</th>
                <th width="7%">M3 AWAL</th>
                <th width="7%">M3 AKHIR</th>
                <th width="8%">PEMAKAIAN</th>
                <th width="12%">TOTAL BIAYA</th>
                <th width="8%">STATUS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($item->tgl_baca_meter)->format('d-m-Y') }}</td>
                    <td>
                        <strong>{{ $item->pembuat->name ?? 'Petugas' }}</strong><br>
                        Engine: {{ is_numeric($item->fk_n_engine) ? 'MTR-' . str_pad($item->fk_n_engine, 3, '0', STR_PAD_LEFT) : $item->fk_n_engine }}
                    </td>
                    <td>
                        {{ $item->meterInduk->sumberAir->nm_sumber ?? '-' }}<br>
                        <span style="font-size: 9px; color: #555;">{{ $item->meterInduk->sumberAir->alamat ?? '-' }}</span>
                    </td>
                    <td class="text-right">{{ $item->m3_awal }}</td>
                    <td class="text-right">{{ $item->m3_akhir }}</td>
                    <td class="text-center text-bold">{{ $item->m3_produksi ?? '-' }}</td>
                    <td class="text-right text-bold">Rp {{ number_format($item->total_biaya ?? 0, 0, ',', '.') }}</td>
                    <td class="text-center">
                        {{ $item->fk_status_verifikasi == 2 ? 'Terverifikasi' : 'Menunggu' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data pencatatan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6" class="text-right text-bold" style="background-color: #f0f0f0;">TOTAL KESELURUHAN</td>
                <td class="text-center text-bold" style="background-color: #f0f0f0;">{{ $totalPemakaian }} m³</td>
                <td class="text-right text-bold" style="background-color: #f0f0f0;">Rp {{ number_format($totalBiaya, 0, ',', '.') }}</td>
                <td style="background-color: #f0f0f0;"></td>
            </tr>
        </tfoot>
    </table>

    <!-- ========================================== -->
    <!-- BAGIAN TANDA TANGAN (OPSIONAL)             -->
    <!-- ========================================== -->
    <table style="width: 100%; margin-top: 30px; page-break-inside: avoid;">
        <tr>
            <td style="width: 70%;"></td>
            <td style="width: 30%; text-align: center;">
                <p style="margin-bottom: 60px;">Payakumbuh, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>Admin,</p>
                <p style="font-weight: bold; text-decoration: underline;">( .................................... )</p>
            </td>
        </tr>
    </table>

</body>
</html>