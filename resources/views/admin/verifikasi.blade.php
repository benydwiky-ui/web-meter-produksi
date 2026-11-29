@extends('layouts.admin')

@section('title', 'Verifikasi Pencatatan')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-[22px] font-bold text-[#1c2e4c]">Verifikasi Pencatatan Meter</h1>
            <p class="text-[#8b98aa] text-[12px] mt-1">Riwayat pencatatan meteran produksi air dari petugas.</p>
        </div>
    </div>

    <!-- Kotak Filter -->
    <div class="bg-white p-4 rounded-lg border border-[#e8edf4] shadow-sm mb-4">
        <form method="GET" action="{{ route('verifikasi.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            
            <!-- Filter Periode -->
            <div class="flex flex-col gap-1">
                <label class="text-[11px] font-semibold text-[#6c7b8e]">Periode (Bulan / Tahun)</label>
                <input type="month" name="periode" value="{{ request('periode') }}" class="border border-[#e3e8f0] rounded-md px-3 py-2 text-sm outline-none focus:border-blue-500">
            </div>

            <!-- Filter Petugas -->
            <div class="flex flex-col gap-1">
                <label class="text-[11px] font-semibold text-[#6c7b8e]">Pilih Petugas</label>
                <select name="petugas" class="border border-[#e3e8f0] rounded-md px-3 py-2 text-sm outline-none focus:border-blue-500">
                    <option value="">-- Semua Petugas --</option>
                    @foreach($daftarPetugas as $p)
                        <option value="{{ $p->id }}" {{ request('petugas') == $p->id ? 'selected' : '' }}>
                            {{ $p->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Pencarian Teks -->
            <div class="flex flex-col gap-1">
                <label class="text-[11px] font-semibold text-[#6c7b8e]">Cari Meteran / Engine</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik meteran..." class="border border-[#e3e8f0] rounded-md px-3 py-2 text-sm outline-none focus:border-blue-500">
            </div>

            <!-- Tombol Aksi -->
            <div class="flex gap-2">
                <button type="submit" class="bg-[#337ab7] hover:bg-[#286090] text-white px-4 py-2 rounded-md text-sm font-semibold flex items-center justify-center gap-2 w-full">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg> Filter
                </button>
                <a href="{{ route('verifikasi.index') }}" class="bg-[#444] hover:bg-[#333] text-white px-4 py-2 rounded-md text-sm font-semibold flex items-center justify-center w-full">Reset</a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-lg border border-[#e8edf4] shadow-sm">
        <div class="p-4 border-b border-[#edf0f5]">
            <h2 class="text-[16px] font-bold text-[#333]">Riwayat Pencatatan Meteran Produksi</h2>
        </div>

        <div class="overflow-x-auto p-2">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-gray-100 text-gray-700 border-b border-gray-300">
                        <th class="p-2 border border-gray-300 text-center font-semibold">NO</th>
                        <!-- Mengubah Judul Kolom -->
                        <th class="p-2 border border-gray-300 font-semibold">PETUGAS / METERAN / SUMBER AIR</th>
                        <th class="p-2 border border-gray-300 font-semibold">TANGGAL BACA</th>
                        <th class="p-2 border border-gray-300 text-center font-semibold">S. AWAL (m³)</th>
                        <th class="p-2 border border-gray-300 text-center font-semibold">S. AKHIR (m³)</th>
                        <th class="p-2 border border-gray-300 text-center font-semibold">S. ANGKAT (m³)</th>
                        <th class="p-2 border border-gray-300 text-center font-semibold">M3 PAKAI</th>
                        <th class="p-2 border border-gray-300 text-center font-semibold">TOTAL BIAYA</th>
                        <th class="p-2 border border-gray-300 text-center font-semibold">FOTO</th>
                        <th class="p-2 border border-gray-300 text-center font-semibold">STATUS</th>
                        <th class="p-2 border border-gray-300 text-center font-semibold">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $index => $item)
                        <tr class="hover:bg-gray-50 border-b border-gray-200">
                            <td class="p-2 border border-gray-300 text-center">{{ $data->firstItem() + $index }}</td>
                            
                            <td class="p-2 border border-gray-300">
                                <!-- Nama Petugas -->
                                <div class="font-bold text-[12px] text-[#2457a5]">
                                    {{ $item->pembuat->name ?? 'Petugas' }}
                                </div>
                                <!-- Nomor Meteran -->
                                <div class="text-[10.5px] text-gray-500 mt-1">
                                    No. Meteran: 
                                    {{ is_numeric($item->fk_n_engine) ? 'MTR-' . str_pad($item->fk_n_engine, 3, '0', STR_PAD_LEFT) : $item->fk_n_engine }}
                                </div>
                                <!-- Sumber Air -->
                                <div class="text-[10.5px] text-teal-600 mt-1 font-medium">
                                    Sumber: {{ $item->meterInduk->sumberAir->nm_sumber ?? 'Tidak Diketahui' }}
                                </div>
                                <!-- ALAMAT SUMBER AIR (Tambahan Baru) -->
                                <div class="text-[10px] text-gray-500 italic mt-0.5">
                                    Alamat: {{ $item->meterInduk->sumberAir->alamat ?? '-' }}
                                </div>
                            </td>
                            
                            <td class="p-2 border border-gray-300 text-center text-xs">
                                {{ \Carbon\Carbon::parse($item->tgl_baca_meter)->format('d-m-Y H:i') }}
                            </td>
                            
                            <td class="p-2 border border-gray-300 text-center">{{ $item->m3_awal }}</td>
                            <td class="p-2 border border-gray-300 text-center">{{ $item->m3_akhir }}</td>
                            <td class="p-2 border border-gray-300 text-center">{{ $item->m3_angkat }}</td>
                            
                            <td class="p-2 border border-gray-300 text-center font-bold">
                                {{ $item->m3_produksi ?? '-' }}
                            </td>

                            <td class="p-2 border border-gray-300 text-center font-bold text-green-600">
                                @if($item->total_biaya)
                                    Rp {{ number_format($item->total_biaya, 0, ',', '.') }}
                                @else
                                    <span class="text-gray-400 font-normal italic text-xs">Belum Dihitung</span>
                                @endif
                            </td>
                            
                            <td class="p-2 border border-gray-300 text-center">
                                <a href="{{ route('verifikasi.show', $item->id_pencatatan_meter_induk) }}" class="inline-block bg-[#337ab7] hover:bg-[#286090] text-white text-xs px-2 py-1 rounded">
                                    Tersedia
                                </a>
                            </td>
                            
                            <td class="p-2 border border-gray-300 text-center text-xs font-semibold
                                @if($item->fk_status_verifikasi == 2) text-green-600 
                                @elseif($item->fk_status_verifikasi == 3) text-red-600 
                                @else text-orange-500 @endif">
                                @if($item->fk_status_verifikasi == 2) TERVERIFIKASI
                                @elseif($item->fk_status_verifikasi == 3) BACA ULANG
                                @else MENUNGGU @endif
                            </td>
                            
                            <td class="p-2 border border-gray-300 text-center">
                                <a href="{{ route('verifikasi.show', $item->id_pencatatan_meter_induk) }}" class="text-blue-600 hover:underline text-xs font-semibold">Lihat Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="p-4 text-center text-gray-500 border border-gray-300">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-4 border-t border-[#f0f3f7]">
            {{ $data->links() }}
        </div>
    </div>
@endsection