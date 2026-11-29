@extends('layouts.admin')

@section('title', 'Kelola Petugas')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <div class="text-[#8192ac] text-[9px] font-bold tracking-[1.1px] mb-1">MANAJEMEN USER</div>
            <h1 class="text-[25px] font-bold text-[#1c2e4c] tracking-tight">Kelola Petugas & Akses Sumber</h1>
            <p class="text-[#8b98aa] text-[12.5px] mt-1">Atur akun petugas dan tentukan sumber air mana saja yang boleh mereka kelola.</p>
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

    <!-- Form Tambah Petugas Baru -->
    <div class="bg-white p-5 rounded-xl border border-[#e8edf4] shadow-sm mb-6">
        <h3 class="text-[14px] font-bold text-[#243550] mb-4 border-b pb-2">Tambah Petugas Baru</h3>
        <form method="POST" action="{{ route('petugas.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1.5">Nama Lengkap</label>
                <input type="text" name="name" required placeholder="Nama Petugas" class="w-full px-3 py-2 border border-[#e3e8f0] rounded-md focus:outline-none focus:border-[#95b0e8] text-[12px]">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1.5">Email Login</label>
                <input type="email" name="email" required placeholder="email@contoh.com" class="w-full px-3 py-2 border border-[#e3e8f0] rounded-md focus:outline-none focus:border-[#95b0e8] text-[12px]">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1.5">No. HP</label>
                <input type="text" name="no_hp" required placeholder="08123..." class="w-full px-3 py-2 border border-[#e3e8f0] rounded-md focus:outline-none focus:border-[#95b0e8] text-[12px]">
            </div>
            <div>
                <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1.5">Password Awal</label>
                <input type="text" name="password" required value="password123" class="w-full px-3 py-2 border border-[#e3e8f0] rounded-md focus:outline-none focus:border-[#95b0e8] text-[12px]">
            </div>
            <div class="md:col-span-2">
                <label class="block text-[11px] font-semibold text-[#6c7b8e] mb-1.5">Beri Akses Sumber Air (Bisa pilih lebih dari satu):</label>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-2 p-3 border rounded bg-gray-50">
                    @foreach($semuaSumber as $sumber)
                        <label class="flex items-center gap-2 text-[12px]">
                            <input type="checkbox" name="sumber_akses[]" value="{{ $sumber->kd_sumber }}" class="rounded border-gray-300">
                            {{ $sumber->nm_sumber }}
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="md:col-span-2 flex justify-end">
                <button type="submit" class="bg-[#2858b3] hover:bg-[#1e499d] text-white px-6 py-2 rounded-md text-[12px] font-semibold transition">Buat Akun Petugas</button>
            </div>
        </form>
    </div>

    <!-- Tabel Daftar Petugas -->
    <div class="bg-white rounded-xl border border-[#e8edf4] shadow-sm overflow-hidden">
        <div class="p-4 border-b border-[#edf0f5] bg-gray-50">
            <h2 class="text-[14px] font-bold text-[#243550]">Daftar Petugas Aktif</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="bg-[#f8fafc] text-[#8795a8] text-[10px] font-bold tracking-[0.32px] border-b border-[#edf0f5]">
                        <th class="p-4 py-3 pl-6">NAMA / EMAIL</th>
                        <th class="p-4 py-3">NO. HP</th>
                        <th class="p-4 py-3">AKSES SUMBER AIR</th>
                        <th class="p-4 py-3 pr-6 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($petugas as $item)
                        <tr class="border-b border-[#f0f3f7] hover:bg-[#fafcff] transition">
                            <td class="p-4 py-4 pl-6">
                                <div class="text-[#2457a5] font-bold text-[12px]">{{ $item->name }}</div>
                                <div class="text-[#a0abb9] text-[10.5px]">{{ $item->email }}</div>
                            </td>
                            <td class="p-4 py-4 text-[11.5px] text-[#5b6b80]">{{ $item->no_hp ?? '-' }}</td>
                            <td class="p-4 py-4">
                                <div class="flex flex-wrap gap-1">
                                    @forelse($item->aksesSumber as $akses)
                                        <!-- Menampilkan Nama Sumber dan Kode -->
                                        <span class="bg-blue-100 text-blue-700 text-[10px] px-2 py-0.5 rounded border border-blue-200">
                                            {{ $akses->nm_sumber ?? $akses->kd_sumber }}
                                        </span>
                                    @empty
                                        <span class="text-red-500 text-[10px] italic">Belum ada akses</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="p-4 py-4 pr-6 text-center">
                                <!-- Data JSON aman menggunakan addslashes -->
                                <button onclick="openAksesModal({{ $item->id }}, '{{ addslashes($item->name) }}', '{{ addslashes(json_encode($item->aksesSumber->pluck('kd_sumber'))) }}')" class="text-blue-500 hover:text-blue-700 text-[11px] font-semibold mr-3">Atur Akses</button>
                                
                                <form method="POST" action="{{ route('petugas.destroy', $item->id) }}" onsubmit="return confirm('Hapus petugas ini?')" class="inline-block">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 text-[11px] font-semibold">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-8 text-center text-gray-500 text-sm">Belum ada data petugas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL ATUR AKSES -->
    <div id="aksesModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
            <div class="flex justify-between items-center p-5 border-b">
                <h2 class="text-lg font-bold text-gray-800" id="modalNamaPetugas">Atur Akses</h2>
                <button onclick="closeAksesModal()" class="text-gray-500 hover:text-red-500 text-2xl font-bold">&times;</button>
            </div>
            <form id="formAkses" method="POST" class="p-5">
                @csrf
                <div class="mb-4">
                    <label class="block text-[12px] font-semibold text-gray-600 mb-2">Centang Sumber Air yang boleh dikelola:</label>
                    <div class="grid grid-cols-2 gap-2 p-3 border rounded bg-gray-50 max-h-60 overflow-y-auto">
                        @foreach($semuaSumber as $sumber)
                            <label class="flex items-center gap-2 text-[12px]">
                                <input type="checkbox" name="sumber_akses[]" value="{{ $sumber->kd_sumber }}" class="sumber-checkbox rounded border-gray-300">
                                {{ $sumber->nm_sumber }}
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeAksesModal()" class="px-4 py-2 border rounded text-sm font-semibold text-gray-600 hover:bg-gray-50">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-[#2858b3] text-white rounded text-sm font-semibold hover:bg-[#1e499d]">Simpan Akses</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAksesModal(id, nama, aksesArrayString) {
            document.getElementById('modalNamaPetugas').innerText = 'Akses: ' + nama;
            document.getElementById('formAkses').action = `/kelola-petugas/update-akses/${id}`;
            
            // Reset semua checkbox terlebih dahulu
            document.querySelectorAll('.sumber-checkbox').forEach(cb => cb.checked = false);
            
            try {
                // Parse data array yang dikirim dari PHP
                let aksesArray = JSON.parse(aksesArrayString);
                
                // Centang kotak yang sesuai dengan data dari database
                if (Array.isArray(aksesArray)) {
                    aksesArray.forEach(kd => {
                        let cb = document.querySelector(`.sumber-checkbox[value="${kd}"]`);
                        if(cb) cb.checked = true;
                    });
                }
            } catch (e) {
                console.error("Gagal membaca data akses:", e);
            }

            const modal = document.getElementById('aksesModal');
            modal.style.display = 'flex';
            setTimeout(() => modal.classList.remove('hidden'), 10);
        }
        
        function closeAksesModal() {
            const modal = document.getElementById('aksesModal');
            modal.classList.add('hidden');
            setTimeout(() => modal.style.display = 'none', 300);
        }
    </script>
@endsection