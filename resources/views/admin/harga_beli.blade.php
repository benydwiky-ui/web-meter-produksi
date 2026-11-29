@extends('layouts.admin')

@section('title', 'Kelola Harga Beli')

@section('content')
    <!-- Header Halaman -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <div class="text-[#8192ac] text-[9px] font-bold tracking-[1.1px] mb-1">MASTER DATA</div>
            <h1 class="text-[25px] font-bold text-[#1c2e4c] tracking-tight">Kelola Harga Beli</h1>
            <p class="text-[#8b98aa] text-[12.5px] mt-1">Atur tarif harga beli air per m³ berdasarkan sumber.</p>
        </div>
    </div>

    <!-- Pesan Sukses / Error -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 text-sm">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Input Harga Baru -->
    <div class="bg-white p-5 rounded-xl border border-[#e8edf4] shadow-sm mb-6">
        <h3 class="text-[14px] font-bold text-[#243550] mb-4 border-b pb-2">Tambah Harga Beli Baru</h3>
        <form method="POST" action="{{ route('harga_beli.store') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            @csrf
            
            <div>
                <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1.5">Pilih Sumber</label>
                <select name="fk_master_sumber" required class="w-full px-3 py-2 border border-[#e3e8f0] rounded-md focus:outline-none focus:border-[#95b0e8] text-[12px] text-gray-700">
                    <option value="">-- Pilih Sumber --</option>
                    @foreach(\App\Models\MasterSumber::all() as $sumber)
                        <option value="{{ $sumber->kd_sumber }}" {{ old('fk_master_sumber') == $sumber->kd_sumber ? 'selected' : '' }}>
                            {{ $sumber->nm_sumber }} ({{ $sumber->kd_sumber }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1.5">Harga / m³ (Rp)</label>
                <input type="number" name="harga_beli_per_m3" value="{{ old('harga_beli_per_m3') }}" required placeholder="Contoh: 5000" class="w-full px-3 py-2 border border-[#e3e8f0] rounded-md focus:outline-none focus:border-[#95b0e8] text-[12px]">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1.5">Mulai Berlaku</label>
                <input type="date" name="tgl_mulai_berlaku" value="{{ old('tgl_mulai_berlaku') }}" required class="w-full px-3 py-2 border border-[#e3e8f0] rounded-md focus:outline-none focus:border-[#95b0e8] text-[12px]">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1.5">Akhir Berlaku</label>
                <input type="date" name="tgl_akhir_berlaku" value="{{ old('tgl_akhir_berlaku') }}" required class="w-full px-3 py-2 border border-[#e3e8f0] rounded-md focus:outline-none focus:border-[#95b0e8] text-[12px]">
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full bg-[#2858b3] hover:bg-[#1e499d] text-white px-4 py-2 rounded-md text-[12px] font-semibold transition">Simpan Harga</button>
            </div>
        </form>
    </div>

    <!-- Tabel Harga Beli -->
    <div class="bg-white rounded-xl border border-[#e8edf4] shadow-sm overflow-hidden">
        <div class="p-4 border-b border-[#edf0f5] bg-gray-50">
            <h2 class="text-[14px] font-bold text-[#243550]">Daftar Harga Beli</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="bg-[#f8fafc] text-[#8795a8] text-[10px] font-bold tracking-[0.32px] border-b border-[#edf0f5]">
                        <th class="p-4 py-3 pl-6">NO</th>
                        <th class="p-4 py-3">SUMBER AIR</th>
                        <th class="p-4 py-3">HARGA / m³</th>
                        <th class="p-4 py-3">MULAI BERLAKU</th>
                        <th class="p-4 py-3">AKHIR BERLAKU</th>
                        <th class="p-4 py-3 text-center">STATUS</th> <!-- KOLOM BARU -->
                        <th class="p-4 py-3 pr-6 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $index => $item)
                        @php
                            $hariIni = \Carbon\Carbon::now()->toDateString();
                            $isAktif = ($item->tgl_mulai_berlaku <= $hariIni && $item->tgl_akhir_berlaku >= $hariIni);
                        @endphp
                        <!-- Jika kadaluarsa, beri warna latar merah tipis -->
                        <tr class="border-b border-[#f0f3f7] transition {{ $isAktif ? 'hover:bg-[#fafcff]' : 'bg-red-50' }}">
                            <td class="p-4 py-4 pl-6 text-[10.5px] font-semibold text-[#a0adbd]">{{ $loop->iteration }}</td>
                            <td class="p-4 py-4">
                                <div class="text-[#2457a5] font-bold text-[12px]">{{ $item->masterSumber->nm_sumber ?? 'Tidak Diketahui' }}</div>
                                <div class="text-[#a0abb9] text-[10.5px]">Kode: {{ $item->fk_master_sumber }}</div>
                            </td>
                            <td class="p-4 py-4 text-[13px] font-bold {{ $isAktif ? 'text-green-600' : 'text-gray-400 line-through' }}">
                                Rp {{ number_format($item->harga_beli_per_m3, 0, ',', '.') }}
                            </td>
                            <td class="p-4 py-4 text-[11.5px] text-[#3c4c64]">{{ \Carbon\Carbon::parse($item->tgl_mulai_berlaku)->format('d M Y') }}</td>
                            <td class="p-4 py-4 text-[11.5px] text-[#3c4c64]">{{ \Carbon\Carbon::parse($item->tgl_akhir_berlaku)->format('d M Y') }}</td>
                            
                            <!-- INDIKATOR STATUS BARU -->
                            <td class="p-4 py-4 text-center">
                                @if($isAktif)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-[#e9f8ef] text-[#279b6b] text-[10px] font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#279b6b]"></span> AKTIF
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-red-100 text-red-600 text-[10px] font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span> KADALUARSA
                                    </span>
                                @endif
                            </td>
                            
                            <td class="p-4 py-4 pr-6 text-center">
                                <div class="flex items-center justify-center gap-3">
                                    <!-- Tombol Edit (Memanggil JS) -->
                                    <button onclick="openEditModal(
                                        {{ $item->id_harga_beli }}, 
                                        '{{ $item->masterSumber->nm_sumber ?? 'Tidak Diketahui' }}', 
                                        {{ $item->harga_beli_per_m3 }}, 
                                        '{{ $item->tgl_mulai_berlaku }}', 
                                        '{{ $item->tgl_akhir_berlaku }}'
                                    )" class="text-blue-500 hover:text-blue-700 text-[11px] font-semibold">
                                        Edit
                                    </button>

                                    <span class="text-gray-300">|</span>

                                    <!-- Tombol Hapus -->
                                    <form method="POST" action="{{ route('harga_beli.destroy', $item->id_harga_beli) }}" onsubmit="return confirm('Yakin ingin menghapus data ini?')" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 text-[11px] font-semibold">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-gray-500 text-sm">Belum ada data harga beli.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- MODAL EDIT HARGA (HTML & JS MURNI)         -->
    <!-- ========================================== -->
    <div id="editModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
            
            <!-- Header Modal -->
            <div class="flex justify-between items-center p-5 border-b">
                <h2 class="text-lg font-bold text-gray-800">Edit Harga Beli</h2>
                <button onclick="closeEditModal()" class="text-gray-500 hover:text-red-500 text-2xl font-bold">&times;</button>
            </div>

            <!-- Form Modal -->
            <form id="formEdit" method="POST" class="p-5">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-[12px] font-semibold text-gray-600 mb-1">Sumber Air</label>
                    <input type="text" id="editSumber" readonly class="w-full px-3 py-2 bg-gray-100 border rounded text-sm text-gray-600 outline-none">
                </div>

                <div class="mb-4">
                    <label class="block text-[12px] font-semibold text-gray-600 mb-1">Harga / m³ (Rp)</label>
                    <input type="number" name="harga_beli_per_m3" id="editHarga" required class="w-full px-3 py-2 border rounded text-sm outline-none focus:border-blue-500">
                </div>

                <div class="grid grid-cols-2 gap-3 mb-6">
                    <div>
                        <label class="block text-[12px] font-semibold text-gray-600 mb-1">Mulai Berlaku</label>
                        <input type="date" name="tgl_mulai_berlaku" id="editMulai" required class="w-full px-3 py-2 border rounded text-sm outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-[12px] font-semibold text-gray-600 mb-1">Akhir Berlaku</label>
                        <input type="date" name="tgl_akhir_berlaku" id="editAkhir" required class="w-full px-3 py-2 border rounded text-sm outline-none focus:border-blue-500">
                    </div>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 border rounded text-sm font-semibold text-gray-600 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-[#2858b3] text-white rounded text-sm font-semibold hover:bg-[#1e499d]">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script Modal Murni -->
    <script>
        function openEditModal(id, sumber, harga, mulai, akhir) {
            // Isi data ke dalam form modal
            document.getElementById('editSumber').value = sumber;
            document.getElementById('editHarga').value = harga;
            document.getElementById('editMulai').value = mulai;
            document.getElementById('editAkhir').value = akhir;

            // Ubah action URL form agar mengarah ke route update
            document.getElementById('formEdit').action = `/harga-beli/update/${id}`;

            // Tampilkan Modal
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