@extends('layouts.admin')

@section('title', 'Detail Verifikasi Meteran')

@section('content')
    <div class="mb-4">
        <a href="{{ route('verifikasi.index') }}" class="text-[#337ab7] hover:underline font-semibold flex items-center gap-1 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar
        </a>
    </div>

    <!-- Info Pelanggan (Mirip Referensi) -->
    <div class="bg-white p-4 rounded-lg border border-[#e8edf4] shadow-sm mb-4">
        <h2 class="text-[16px] font-bold text-[#333] mb-3 border-b pb-2">Detail Pencatatan Meter</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div class="flex gap-2">
                <span class="text-gray-500 w-36">Nama Petugas</span>
                <span class="font-bold text-gray-800">: {{ $pencatatan->pembuat->name ?? 'Nama Tidak Ditemukan' }}</span>
            </div>
            <div class="flex gap-2">
                <span class="text-gray-500 w-36">Sumber Air</span>
                <span class="font-bold text-[#2457a5]">: {{ $sumber->nm_sumber ?? 'Sumber Tidak Ditemukan' }} ({{ $sumber->kd_sumber ?? '-' }})</span>
            </div>
            <div class="flex gap-2">
                <span class="text-gray-500 w-36">Alamat Sumber</span>
                <span class="font-bold text-gray-800">: {{ $sumber->alamat ?? 'Alamat belum diatur' }}</span>
            </div>
            <div class="flex gap-2">
                <span class="text-gray-500 w-36">Engine / Meteran</span>
                <span class="font-bold text-gray-800">: {{ $pencatatan->fk_n_engine }}</span>
            </div>
            <div class="flex gap-2">
                <span class="text-gray-500 w-36">Tanggal Baca</span>
                <span class="font-bold text-gray-800">: {{ \Carbon\Carbon::parse($pencatatan->tgl_baca_meter)->format('d-m-Y H:i') }}</span>
            </div>
            <div class="flex gap-2">
                <span class="text-gray-500 w-36">Status Verifikasi</span>
                <span class="font-bold 
                    @if($pencatatan->fk_status_verifikasi == 2) text-green-600 
                    @elseif($pencatatan->fk_status_verifikasi == 3) text-red-600 
                    @else text-orange-500 @endif">
                    : 
                    @if($pencatatan->fk_status_verifikasi == 2) Terverifikasi
                    @elseif($pencatatan->fk_status_verifikasi == 3) Baca Ulang
                    @else Menunggu @endif
                </span>
            </div>
        </div>
    </div>

    <!-- Area Foto & Form (Grid 2 Kolom) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        
        <!-- Sisi Kiri: Dokumentasi Foto -->
        <div class="bg-white p-4 rounded-lg border border-[#e8edf4] shadow-sm">
            <h3 class="text-sm font-bold text-[#333] mb-3">Dokumentasi Foto Meteran</h3>
            
            <div class="grid grid-cols-2 gap-4">
                <!-- Foto Sebelumnya -->
                <div>
                    <p class="text-xs font-semibold text-gray-500 mb-2 text-center">Foto Sebelumnya</p>
                    <div class="w-full h-48 bg-gray-100 border border-gray-300 rounded flex items-center justify-center overflow-hidden">
                        @if($fotoSebelumnya && $fotoSebelumnya->foto_meteran)
                            <a href="{{ asset('storage/' . $fotoSebelumnya->foto_meteran) }}" target="_blank">
                                <img src="{{ asset('storage/' . $fotoSebelumnya->foto_meteran) }}" class="w-full h-full object-cover hover:opacity-90 transition">
                            </a>
                        @else
                            <span class="text-gray-400 text-xs">Tidak ada foto sebelumnya</span>
                        @endif
                    </div>
                </div>

                <!-- Foto Hari Ini (Dari Flutter) -->
                <div>
                    <p class="text-xs font-semibold text-[#337ab7] mb-2 text-center">Foto Hari Ini</p>
                    <div class="w-full h-48 bg-gray-100 border-2 border-[#337ab7] rounded overflow-hidden">
                        @if($pencatatan->foto_meteran)
                            <a href="{{ asset('storage/' . $pencatatan->foto_meteran) }}" target="_blank">
                                <img src="{{ asset('storage/' . $pencatatan->foto_meteran) }}" class="w-full h-full object-cover hover:opacity-90 transition">
                            </a>
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400 text-xs">Tidak ada foto</div>
                        @endif
                    </div>
                </div>
            </div>
            
            <p class="text-[10px] text-gray-500 mt-3 text-center italic">*Klik foto untuk memperbesar</p>
        </div>

        <!-- Sisi Kanan: Tabel Data & Form -->
        <div class="bg-white p-4 rounded-lg border border-[#e8edf4] shadow-sm">
            <div class="flex justify-between items-center mb-3 border-b pb-2">
                <h3 class="text-sm font-bold text-[#333]">Riwayat & Input Angka</h3>
                <!-- Tombol Edit Data -->
                <button onclick="openEditModal()" class="bg-blue-100 text-blue-700 hover:bg-blue-200 px-3 py-1 rounded text-[11px] font-bold transition flex items-center gap-1">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    Edit Data
                </button>
            </div>
            
            <table class="w-full text-sm text-left border-collapse mb-4">
                <thead>
                    <tr class="bg-gray-100 text-gray-600 text-xs">
                        <th class="p-2 border border-gray-200">Parameter</th>
                        <th class="p-2 border border-gray-200">Angka</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="p-2 border border-gray-200 text-gray-500">M3. Awal</td>
                        <td class="p-2 border border-gray-200 font-bold">{{ $pencatatan->m3_awal }} m³</td>
                    </tr>
                    <tr>
                        <td class="p-2 border border-gray-200 text-gray-500">M3. Akhir</td>
                        <td class="p-2 border border-gray-200 font-bold">{{ $pencatatan->m3_akhir }} m³</td>
                    </tr>
                    <tr>
                        <td class="p-2 border border-gray-200 text-gray-500">M3. Angkat</td>
                        <td class="p-2 border border-gray-200 font-bold">{{ $pencatatan->m3_angkat }} m³</td>
                    </tr>
                    
                    @php
                        // PERHITUNGAN LANGSUNG DI VIEW UNTUK MEMASTIKAN ANGKA BENAR
                        $m3_angkat = $pencatatan->m3_angkat;
                        if (!empty($m3_angkat) && $m3_angkat > 0) {
                            $m3_produksi_view = ($m3_angkat - $pencatatan->m3_awal) + $pencatatan->m3_akhir;
                        } else {
                            $m3_produksi_view = $pencatatan->m3_akhir - $pencatatan->m3_awal;
                        }
                    @endphp

                    <tr class="bg-blue-50">
                        <td class="p-2 border border-gray-200 text-blue-700 font-bold">Pemakaian (M3 Produksi)</td>
                        <td class="p-2 border border-gray-200 text-blue-700 font-bold text-lg">
                            {{ $m3_produksi_view }} m³
                        </td>
                    </tr>
                    <!-- TOTAL BIAYA -->
                    <tr class="bg-green-50">
                        <td class="p-2 border border-gray-200 text-green-700 font-bold">Total Biaya</td>
                        <td class="p-2 border border-gray-200 text-green-700 font-bold text-lg">
                            @if($pencatatan->total_biaya)
                                Rp {{ number_format($pencatatan->total_biaya, 0, ',', '.') }}
                            @else
                                Belum Dihitung
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- Form Aksi Verifikasi: HANYA MUNCUL JIKA STATUS BELUM TERVERIFIKASI (2) -->
            @if($pencatatan->fk_status_verifikasi != 2)
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <p class="text-xs font-semibold text-gray-500 mb-2">Aksi Verifikasi:</p>
                    <!-- Sesuaikan route name menjadi 'verifikasi.update' -->
                    <form method="POST" action="{{ route('verifikasi.update', $pencatatan->id_pencatatan_meter_induk) }}" class="flex gap-2">
                        @csrf
                        @method('PUT') <!-- Tambahkan ini -->
                        <button type="submit" name="status" value="BACA ULANG" class="flex-1 bg-[#d9534f] hover:bg-[#c9302c] text-white font-bold py-2 rounded text-xs transition">
                            Tolak / Baca Ulang
                        </button>
                        <button type="submit" name="status" value="TERVERIFIKASI" class="flex-1 bg-[#5cb85c] hover:bg-[#449d44] text-white font-bold py-2 rounded text-xs transition">
                            Verifikasi Data
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL EDIT DATA PENCATATAN                 -->
    <!-- ========================================== -->
    <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
            
            <div class="flex justify-between items-center p-5 border-b">
                <h2 class="text-lg font-bold text-gray-800">Edit Data Pencatatan</h2>
                <button onclick="closeEditModal()" class="text-gray-500 hover:text-red-500 text-2xl font-bold">&times;</button>
            </div>

            <!-- Sesuaikan route name menjadi 'verifikasi.edit' -->
            <form action="{{ route('verifikasi.edit', $pencatatan->id_pencatatan_meter_induk) }}" method="POST" enctype="multipart/form-data" class="p-5">
                @csrf
                @method('PUT') <!-- Tambahkan ini -->
                
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <div>
                        <label class="block text-[12px] font-semibold text-gray-600 mb-1">M3 Awal</label>
                        <input type="number" name="m3_awal" value="{{ $pencatatan->m3_awal }}" required class="w-full px-3 py-2 border rounded text-sm outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-[12px] font-semibold text-gray-600 mb-1">M3 Akhir</label>
                        <input type="number" name="m3_akhir" value="{{ $pencatatan->m3_akhir }}" required class="w-full px-3 py-2 border rounded text-sm outline-none focus:border-blue-500">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-[12px] font-semibold text-gray-600 mb-1">M3 Angkat</label>
                    <input type="number" name="m3_angkat" value="{{ $pencatatan->m3_angkat }}" required class="w-full px-3 py-2 border rounded text-sm outline-none focus:border-blue-500">
                </div>

                <div class="mb-6">
                    <label class="block text-[12px] font-semibold text-gray-600 mb-1">Ganti Foto (Opsional)</label>
                    <input type="file" name="foto_meteran" accept="image/*" class="w-full px-2 py-1.5 border rounded text-sm outline-none">
                    <p class="text-[10px] text-gray-400 mt-1">*Biarkan kosong jika tidak ingin mengganti foto.</p>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 border rounded text-sm font-semibold text-gray-600 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-[#2858b3] text-white rounded text-sm font-semibold hover:bg-[#1e499d]">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal() {
            const modal = document.getElementById('editModal');
            modal.style.display = 'flex';
            setTimeout(() => modal.classList.remove('hidden'), 10);
        }
        function closeEditModal() {
            const modal = document.getElementById('editModal');
            modal.classList.add('hidden');
            setTimeout(() => modal.style.display = 'none', 300);
        }
    </script>
@endsection