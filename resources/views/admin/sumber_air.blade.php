@extends('layouts.admin')

@section('title', 'Kelola Sumber Air')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <div class="text-[#8192ac] text-[9px] font-bold tracking-[1.1px] mb-1">MASTER DATA</div>
            <h1 class="text-[25px] font-bold text-[#1c2e4c] tracking-tight">Kelola Sumber Air</h1>
            <p class="text-[#8b98aa] text-[12.5px] mt-1">Daftar sumber air beserta alamat dan status aktifnya.</p>
        </div>
    </div>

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

    <!-- Form Input Sumber Baru -->
    <div class="bg-white p-5 rounded-xl border border-[#e8edf4] shadow-sm mb-6">
        <h3 class="text-[14px] font-bold text-[#243550] mb-4 border-b pb-2">Tambah Sumber Air Baru</h3>
        <form method="POST" action="{{ route('sumber_air.store') }}" class="grid grid-cols-1 md:grid-cols-6 gap-4">
            @csrf
            <div>
                <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1.5">Kode Sumber</label>
                <input type="text" name="kd_sumber" required placeholder="Contoh: GU3" class="w-full px-3 py-2 border border-[#e3e8f0] rounded-md focus:outline-none focus:border-[#95b0e8] text-[12px] uppercase">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1.5">Nama Sumber</label>
                <input type="text" name="nm_sumber" required placeholder="Sumber Air..." class="w-full px-3 py-2 border border-[#e3e8f0] rounded-md focus:outline-none focus:border-[#95b0e8] text-[12px]">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1.5">Alamat</label>
                <input type="text" name="alamat" placeholder="Jl. Raya..." class="w-full px-3 py-2 border border-[#e3e8f0] rounded-md focus:outline-none focus:border-[#95b0e8] text-[12px]">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1.5">Keterangan</label>
                <input type="text" name="desc_sumber" placeholder="Desc..." class="w-full px-3 py-2 border border-[#e3e8f0] rounded-md focus:outline-none focus:border-[#95b0e8] text-[12px]">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1.5">Status Aktif</label>
                <select name="fk_status_gudang" required class="w-full px-3 py-2 border border-[#e3e8f0] rounded-md focus:outline-none focus:border-[#95b0e8] text-[12px]">
                    <option value="">-- Pilih --</option>
                    @foreach($statusList as $status)
                        <option value="{{ $status->id_status_sumber }}">{{ $status->nm_status_sumber }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-[#2858b3] hover:bg-[#1e499d] text-white px-4 py-2 rounded-md text-[12px] font-semibold transition">Simpan</button>
            </div>
        </form>
    </div>

    <!-- Tabel Data Sumber Air -->
    <div class="bg-white rounded-xl border border-[#e8edf4] shadow-sm overflow-hidden">
        <div class="p-4 border-b border-[#edf0f5] bg-gray-50">
            <h2 class="text-[14px] font-bold text-[#243550]">Daftar Sumber Air</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="bg-[#f8fafc] text-[#8795a8] text-[10px] font-bold tracking-[0.32px] border-b border-[#edf0f5]">
                        <th class="p-4 py-3 pl-6">NO</th>
                        <th class="p-4 py-3">KODE</th>
                        <th class="p-4 py-3">NAMA SUMBER</th>
                        <th class="p-4 py-3">ALAMAT</th>
                        <th class="p-4 py-3">KETERANGAN</th>
                        <th class="p-4 py-3">STATUS</th>
                        <th class="p-4 py-3 pr-6 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $index => $item)
                        <tr class="border-b border-[#f0f3f7] hover:bg-[#fafcff] transition">
                            <td class="p-4 py-4 pl-6 text-[10.5px] font-semibold text-[#a0adbd]">{{ $loop->iteration }}</td>
                            <td class="p-4 py-4 font-bold text-[#2457a5] text-[12px]">{{ $item->kd_sumber }}</td>
                            <td class="p-4 py-4 text-[12px] text-[#2f4663] font-semibold">{{ $item->nm_sumber }}</td>
                            <td class="p-4 py-4 text-[11.5px] text-[#5b6b80]">{{ $item->alamat ?? '-' }}</td>
                            <td class="p-4 py-4 text-[11.5px] text-[#5b6b80]">{{ $item->desc_sumber ?? '-' }}</td>
                            <td class="p-4 py-4">
                                @if($item->fk_status_gudang == 1)
                                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-[10px] font-bold">Aktif (Utama)</span>
                                @else
                                    <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded text-[10px] font-bold">Cadangan</span>
                                @endif
                            </td>
                            <td class="p-4 py-4 pr-6 text-center">
                                <!-- Tombol Edit -->
                                <button type="button" onclick="openEditModal({{ json_encode($item) }})" class="text-blue-600 hover:text-blue-800 text-[11px] font-semibold mr-3">Edit</button>

                                <!-- Tombol Hapus -->
                                <form method="POST" action="{{ route('sumber_air.destroy', $item->id_sumber) }}" onsubmit="return confirm('Yakin ingin menonaktifkan sumber ini?')" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 text-[11px] font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-gray-500 text-sm">Belum ada data sumber air.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL EDIT SUMBER AIR -->
    <div id="editModal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-50 flex items-center justify-center">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl mx-4 overflow-hidden">
            <div class="flex justify-between items-center p-4 border-b bg-gray-50">
                <h3 class="text-[14px] font-bold text-[#243550]">Edit Sumber Air</h3>
                <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>
            <form id="editForm" method="POST" class="p-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1.5">Kode Sumber</label>
                    <input type="text" name="kd_sumber" id="edit_kd_sumber" required class="w-full px-3 py-2 border border-[#e3e8f0] rounded-md focus:outline-none focus:border-[#95b0e8] text-[12px] uppercase" readonly>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1.5">Nama Sumber</label>
                    <input type="text" name="nm_sumber" id="edit_nm_sumber" required class="w-full px-3 py-2 border border-[#e3e8f0] rounded-md focus:outline-none focus:border-[#95b0e8] text-[12px]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1.5">Alamat</label>
                    <input type="text" name="alamat" id="edit_alamat" class="w-full px-3 py-2 border border-[#e3e8f0] rounded-md focus:outline-none focus:border-[#95b0e8] text-[12px]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1.5">Keterangan</label>
                    <input type="text" name="desc_sumber" id="edit_desc_sumber" class="w-full px-3 py-2 border border-[#e3e8f0] rounded-md focus:outline-none focus:border-[#95b0e8] text-[12px]">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1.5">Status Aktif</label>
                    <select name="fk_status_gudang" id="edit_fk_status_gudang" required class="w-full px-3 py-2 border border-[#e3e8f0] rounded-md focus:outline-none focus:border-[#95b0e8] text-[12px]">
                        @foreach($statusList as $status)
                            <option value="{{ $status->id_status_sumber }}">{{ $status->nm_status_sumber }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2 flex justify-end gap-2 mt-4">
                    <button type="button" onclick="closeEditModal()" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-md text-[12px] font-semibold">Batal</button>
                    <button type="submit" class="bg-[#2858b3] hover:bg-[#1e499d] text-white px-4 py-2 rounded-md text-[12px] font-semibold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script untuk Modal -->
    <script>
        function openEditModal(data) {
            // URL diarahkan ke rute update yang baru
            document.getElementById('editForm').action = `/sumber-air/update/${data.id_sumber}`;
            document.getElementById('edit_kd_sumber').value = data.kd_sumber;
            document.getElementById('edit_nm_sumber').value = data.nm_sumber;
            document.getElementById('edit_alamat').value = data.alamat || '';
            document.getElementById('edit_desc_sumber').value = data.desc_sumber || '';
            document.getElementById('edit_fk_status_gudang').value = data.fk_status_gudang;
            
            document.getElementById('editModal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>
@endsection