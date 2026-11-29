@extends('layouts.admin')

@section('title', 'Laporan Pencatatan')

@section('content')
    <!-- ============================================== -->
    <!-- CSS KHUSUS UNTUK CETAK (PDF/PRINT)            -->
    <!-- ============================================== -->
    <style>
        @media print {
            /* 1. Sembunyikan elemen web yang tidak perlu dicetak */
            .no-print, nav, header, aside, form, button, .pagination {
                display: none !important;
            }

            /* 2. Pengaturan Kertas (Landscape/A4) */
            @page {
                size: A4 landscape;
                margin: 1cm;
            }

            /* 3. Paksa warna background tetap muncul */
            body {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                background-color: white !important;
                font-family: Arial, sans-serif !important;
            }

            /* 4. Sembunyikan kolom foto */
            .foto-col {
                display: none !important;
            }

            /* 5. BUKA SEMUA SCROLL & CONTAINER AGAR TABEL MEMANJANG */
            .overflow-x-auto {
                overflow: visible !important;
                height: auto !important;
            }
            .overflow-hidden {
                overflow: visible !important;
            }

            /* 6. Pengaturan Tabel Anti Terpotong */
            table {
                width: 100% !important;
                font-size: 9.5px !important;
                border-collapse: collapse !important;
                page-break-inside: auto !important;
            }
            th, td {
                border: 1px solid #000 !important;
                padding: 5px !important;
                vertical-align: middle !important;
            }

            /* Judul kolom (thead) berulang di halaman baru */
            thead {
                display: table-header-group !important;
            }

            /* Baris tabel tidak terpotong di tengah */
            tr {
                page-break-inside: avoid !important;
                page-break-after: auto !important;
            }

            /* 7. Kartu Statistik Sejajar */
            .print-stats {
                display: flex !important;
                flex-direction: row !important;
                justify-content: space-between !important;
                gap: 15px !important;
                margin-bottom: 15px !important;
                page-break-inside: avoid !important;
            }
            .print-stats > div {
                border: 1px solid #ccc !important;
                padding: 10px !important;
                width: 33% !important;
                background: white !important;
            }
            .print-stats h2, .print-stats span, .print-stats p {
                color: #000 !important;
            }
        }
    </style>

    <!-- HEADER KHUSUS CETAK (Hanya muncul saat dicetak) -->
    <div class="hidden print:block text-center mb-6">
        <h1 class="text-2xl font-bold uppercase">Laporan Pencatatan Meter Produksi</h1>
        <p class="text-sm">Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</p>
        @if(request('sumber'))
            <p class="text-sm font-semibold">Sumber Air: {{ $daftarSumber->where('id_sumber', request('sumber'))->first()->nm_sumber ?? '' }}</p>
        @endif
    </div>

    <!-- Header Halaman (Web) -->
    <div class="flex items-center justify-between mb-6 no-print">
        <div>
            <h1 class="text-[25px] font-bold text-[#1c2e4c] tracking-tight">Laporan Pencatatan</h1>
            <p class="text-[#8b98aa] text-[12.5px] mt-1">Rekapitulasi data meteran dan bukti foto dari petugas.</p>
        </div>
    </div>

    <!-- Form Filter (no-print agar tidak tercetak) -->
    <div class="bg-white p-4 rounded-xl border border-[#e8edf4] shadow-sm mb-6 no-print">
        <form method="GET" action="{{ route('laporan.index') }}" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" class="border border-[#e3e8f0] rounded-md px-3 py-2 text-sm outline-none focus:border-blue-500">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" class="border border-[#e3e8f0] rounded-md px-3 py-2 text-sm outline-none focus:border-blue-500">
            </div>
            
            <!-- Dropdown Pilih Sumber Air -->
            <div class="min-w-[200px]">
                <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1">Pilih Sumber Air</label>
                <select name="sumber" class="w-full border border-[#e3e8f0] rounded-md px-3 py-2 text-sm outline-none focus:border-blue-500">
                    <option value="">-- Semua Sumber (Laporan Keseluruhan) --</option>
                    @foreach($daftarSumber as $s)
                        <option value="{{ $s->id_sumber }}" {{ request('sumber') == $s->id_sumber ? 'selected' : '' }}>
                            {{ $s->nm_sumber }} ({{ $s->kd_sumber }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-[#2858b3] hover:bg-[#1e499d] text-white px-5 py-2 rounded-md text-sm font-semibold flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Filter Laporan
                </button>
                <!-- TOMBOL CETAK PDF YANG SUDAH DIPERBAIKI (Memanggil Rute) -->
                <a href="{{ route('laporan.pdf', request()->all()) }}" target="_blank" class="bg-[#d9534f] hover:bg-[#c9302c] text-white px-5 py-2 rounded-md text-sm font-semibold flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Cetak PDF
                </a>
            </div>
        </form>
    </div>

    <!-- Kartu Statistik Laporan -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 print-stats">
        <!-- Total Pemakaian Air -->
        <div class="bg-white p-5 rounded-xl border border-[#e8edf4] shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[#728198] text-[11.5px] font-semibold">Total Pemakaian Air</span>
                <div class="text-[27px] font-bold text-[#1d2e4a] mt-1 mb-1 leading-none">{{ $totalPemakaian ?? 0 }} <span class="text-sm">m³</span></div>
                <p class="text-[#a0aaba] text-[10.5px]">Berdasarkan data terverifikasi</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-[#e9f8f1] text-[#2baf7b] flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
        </div>

        <!-- Total Biaya -->
        <div class="bg-white p-5 rounded-xl border border-[#e8edf4] shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[#728198] text-[11.5px] font-semibold">Total Biaya Pengeluaran</span>
                <div class="text-[27px] font-bold text-[#1d2e4a] mt-1 mb-1 leading-none">
                    <span class="text-lg">Rp</span> {{ number_format($totalBiaya ?? 0, 0, ',', '.') }}
                </div>
                <p class="text-[#a0aaba] text-[10.5px]">Berdasarkan harga per m³</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-[#f0f5ff] text-[#4b77d0] flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>

        <!-- Total Data -->
        <div class="bg-white p-5 rounded-xl border border-[#e8edf4] shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[#728198] text-[11.5px] font-semibold">Total Data Pencatatan</span>
                <div class="text-[27px] font-bold text-[#1d2e4a] mt-1 mb-1 leading-none">{{ $totalData }}</div>
                <p class="text-[#a0aaba] text-[10.5px]">Data dalam rentang tanggal</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-[#fff6e5] text-[#e3a22b] flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            </div>
        </div>
    </div>

    <!-- Tabel Laporan -->
    <div class="bg-white rounded-xl border border-[#e8edf4] shadow-sm overflow-hidden">
        <div class="p-4 border-b border-[#edf0f5] bg-gray-50 flex justify-between items-center no-print">
            <h2 class="text-[14px] font-bold text-[#243550]">
                @if(request('sumber'))
                    Rekap Meteran Sumber: {{ $daftarSumber->where('id_sumber', request('sumber'))->first()->nm_sumber ?? '' }}
                @else
                    Rekap Semua Meteran Produksi
                @endif
            </h2>
            <span class="text-[11px] text-gray-500">Menampilkan {{ $data->firstItem() ?? 0 }} - {{ $data->lastItem() ?? 0 }} dari {{ $data->total() }} data</span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[1000px]">
                <thead>
                    <tr class="bg-[#f8fafc] text-[#8795a8] text-[10px] font-bold tracking-[0.32px] border-b border-[#edf0f5]">
                        <th class="p-4 py-3 pl-6">NO</th>
                        <th class="p-4 py-3">TANGGAL</th>
                        <th class="p-4 py-3">PETUGAS / METERAN / SUMBER</th>
                        <th class="p-4 py-3 text-center">M3 AWAL</th>
                        <th class="p-4 py-3 text-center">M3 AKHIR</th>
                        <th class="p-4 py-3 text-center">PEMAKAIAN</th>
                        <th class="p-4 py-3 text-right">TOTAL BIAYA</th>
                        <!-- TAMBAHAN: Class foto-col agar disembunyikan saat dicetak -->
                        <th class="p-4 py-3 text-center foto-col">FOTO METERAN</th>
                        <th class="p-4 py-3 pr-6 text-center">STATUS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $index => $item)
                        <tr class="border-b border-[#f0f3f7] hover:bg-[#fafcff] transition">
                            <td class="p-4 py-4 pl-6 text-[11px] font-semibold text-[#a0adbd]">{{ $data->firstItem() + $index }}</td>
                            
                            <td class="p-4 py-4 text-[11.5px] text-[#3c4c64]">
                                {{ \Carbon\Carbon::parse($item->tgl_baca_meter)->format('d M Y') }}
                            </td>
                            
                            <!-- KOLOM PETUGAS / METERAN / SUMBER -->
                            <td class="p-4 py-4">
                                <div class="font-bold text-[12px] text-[#2457a5]">
                                    {{ $item->pembuat->name ?? 'Petugas' }}
                                </div>
                                <div class="text-[10.5px] text-[#a0abb9] mt-1">
                                    Engine: {{ is_numeric($item->fk_n_engine) ? 'MTR-' . str_pad($item->fk_n_engine, 3, '0', STR_PAD_LEFT) : $item->fk_n_engine }}
                                </div>
                                <div class="text-[10.5px] text-teal-600 mt-0.5 font-medium">
                                    Sumber: {{ $item->meterInduk->sumberAir->nm_sumber ?? 'Tidak Diketahui' }}
                                </div>
                                <div class="text-[10px] text-gray-400 italic mt-0.5">
                                    Alamat: {{ $item->meterInduk->sumberAir->alamat ?? '-' }}
                                </div>
                            </td>
                            
                            <td class="p-4 py-4 text-center text-[12px] font-bold text-[#2f4663]">{{ $item->m3_awal }} m³</td>
                            <td class="p-4 py-4 text-center text-[12px] font-bold text-[#2f4663]">{{ $item->m3_akhir }} m³</td>
                            
                            <td class="p-4 py-4 text-center">
                                @if($item->m3_produksi)
                                    <span class="font-bold text-[13px] text-green-600">+{{ $item->m3_produksi }} m³</span>
                                @else
                                    <span class="text-gray-400 text-[11px] italic">Belum Dihitung</span>
                                @endif
                            </td>
                            
                            <!-- KOLOM TOTAL BIAYA -->
                            <td class="p-4 py-4 text-right">
                                @if($item->total_biaya)
                                    <span class="font-bold text-[12px] text-green-600">Rp {{ number_format($item->total_biaya, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-gray-400 text-[11px] italic">Belum Dihitung</span>
                                @endif
                            </td>

                            <!-- TAMBAHAN: Class foto-col agar disembunyikan saat dicetak -->
                            <td class="p-4 py-4 text-center foto-col">
                                @if($item->foto_meteran)
                                    <a href="{{ asset('storage/' . $item->foto_meteran) }}" target="_blank" class="inline-block relative group">
                                        <img src="{{ asset('storage/' . $item->foto_meteran) }}" alt="Foto Meteran" class="w-16 h-12 object-cover rounded shadow-sm border border-gray-200 group-hover:opacity-75 transition">
                                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                                            <svg class="w-5 h-5 text-white drop-shadow-md" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                        </div>
                                    </a>
                                @else
                                    <span class="text-gray-400 text-[10px] italic">Tidak ada foto</span>
                                @endif
                            </td>
                            
                            <td class="p-4 py-4 pr-6 text-center">
                                @if($item->fk_status_verifikasi == 2)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-[#e9f8ef] text-[#279b6b] text-[10.5px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#279b6b]"></span> Terverifikasi
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-[#fff6e2] text-[#c28b1f] text-[10.5px] font-semibold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#c28b1f]"></span> Menunggu
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="p-8 text-center text-gray-500 text-sm">
                                Tidak ada data pencatatan pada rentang tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Paginasi (no-print) -->
        <div class="p-4 border-t border-[#f0f3f7] no-print">
            {{ $data->links() }}
        </div>
    </div>
@endsection