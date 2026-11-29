@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <!-- Header Halaman -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-[25px] font-bold text-[#1c2e4c] tracking-tight">Ringkasan Dashboard</h1>
            <p class="text-[#8b98aa] text-[12.5px] mt-1">Pantau aktivitas pencatatan dan status meteran produksi.</p>
        </div>
        <div class="text-sm text-[#8b98aa]">
            Hari ini: <b>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</b>
        </div>
    </div>

    <!-- Kartu Statistik Utama -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <!-- Total Pencatatan -->
        <div class="bg-white p-5 rounded-xl border border-[#e8edf4] shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[#728198] text-[11.5px] font-semibold">Total Pencatatan</span>
                <div class="text-[28px] font-bold text-[#1d2e4a] mt-1 mb-1 leading-none">{{ $totalPencatatan }}</div>
                <p class="text-[#a0aaba] text-[10.5px]">Data masuk dari petugas</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-[#f0f5ff] text-[#4b77d0] flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
        </div>

        <!-- Menunggu Verifikasi -->
        <div class="bg-white p-5 rounded-xl border border-[#e8edf4] shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[#728198] text-[11.5px] font-semibold">Menunggu Verifikasi</span>
                <div class="text-[28px] font-bold text-[#1d2e4a] mt-1 mb-1 leading-none">{{ $menungguVerifikasi }}</div>
                <p class="text-[#a0aaba] text-[10.5px]">Perlu ditinjau oleh Admin</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-[#fff6e5] text-[#e3a22b] flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>

        <!-- Terverifikasi -->
        <div class="bg-white p-5 rounded-xl border border-[#e8edf4] shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[#728198] text-[11.5px] font-semibold">Terverifikasi</span>
                <div class="text-[28px] font-bold text-[#1d2e4a] mt-1 mb-1 leading-none">{{ $terverifikasi }}</div>
                <p class="text-[#a0aaba] text-[10.5px]">Data telah divalidasi</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-[#e9f8f1] text-[#2baf7b] flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>

        <!-- Total Pemakaian Air -->
        <div class="bg-white p-5 rounded-xl border border-[#e8edf4] shadow-sm flex items-center justify-between">
            <div>
                <span class="text-[#728198] text-[11.5px] font-semibold">Total Pemakaian</span>
                <div class="text-[28px] font-bold text-[#1d2e4a] mt-1 mb-1 leading-none">{{ number_format($totalKeseluruhan, 0, ',', '.') }} <span class="text-sm">m³</span></div>
                <p class="text-[#a0aaba] text-[10.5px]">Air terpakai (terverifikasi)</p>
            </div>
            <div class="w-12 h-12 rounded-lg bg-[#e9f8f1] text-[#2baf7b] flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
        </div>
    </div>

    <!-- AREA GRAFIK CHART.JS -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
        <!-- Grafik Batang Per Sumber -->
        <div class="bg-white p-5 rounded-xl border border-[#e8edf4] shadow-sm">
            <h2 class="text-[14px] font-bold text-[#243550] mb-4 border-b pb-2">Total Pemakaian Air Per Sumber</h2>
            <div class="relative h-72 w-full">
                <canvas id="chartPerSumber"></canvas>
            </div>
        </div>

        <!-- Grafik Donat Proporsi Sumber -->
        <div class="bg-white p-5 rounded-xl border border-[#e8edf4] shadow-sm">
            <h2 class="text-[14px] font-bold text-[#243550] mb-4 border-b pb-2">Proporsi Pemakaian Per Sumber</h2>
            <div class="relative h-72 w-full flex justify-center">
                <canvas id="chartPieSumber"></canvas>
            </div>
        </div>
    </div>

    <!-- Statistik Tambahan & Aktivitas Terbaru -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        
        <!-- Sisi Kiri: Aktivitas Terbaru -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-[#e8edf4] shadow-sm p-5">
            <div class="flex justify-between items-center mb-4 border-b pb-2">
                <h2 class="text-[14px] font-bold text-[#243550]">Aktivitas Pencatatan Terbaru</h2>
                <a href="{{ route('verifikasi.index') }}" class="text-[11px] text-blue-600 hover:underline">Lihat Semua</a>
            </div>
            
            <div class="space-y-4">
                @forelse($recentActivities as $act)
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3 last:border-0">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs uppercase">
                                {{ substr($act->fk_petugas_sumber ?? 'XX', 0, 2) }}
                            </div>
                            <div>
                                <p class="text-[12px] font-bold text-gray-800">Pencatatan Engine: {{ $act->fk_n_engine }}</p>
                                <p class="text-[10px] text-gray-500">
                                    Oleh Petugas {{ $act->pembuat->name ?? $act->fk_petugas_sumber }} pada 
                                    {{ $act->created_at ? $act->created_at->format('d M Y, H:i') : '-' }}
                                </p>
                            </div>
                        </div>
                        <div>
                            @if($act->fk_status_verifikasi == 2)
                                <span class="text-[10px] font-bold text-green-600 bg-green-50 px-2 py-1 rounded">Terverifikasi</span>
                            @else
                                <span class="text-[10px] font-bold text-orange-500 bg-orange-50 px-2 py-1 rounded">Menunggu</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500 text-sm py-4">Belum ada aktivitas pencatatan.</p>
                @endforelse
            </div>
        </div>

        <!-- Sisi Kanan: Info Sistem & Panduan -->
        <div class="space-y-4">
            <!-- Info Sistem -->
            <div class="bg-white rounded-xl border border-[#e8edf4] shadow-sm p-5">
                <h2 class="text-[14px] font-bold text-[#243550] mb-4 border-b pb-2">Informasi Sistem</h2>
                <div class="space-y-3">
                    <div class="flex justify-between text-[12px]">
                        <span class="text-gray-500">Total Sumber Air</span>
                        <span class="font-bold text-gray-800">{{ $totalSumber }}</span>
                    </div>
                    <div class="flex justify-between text-[12px]">
                        <span class="text-gray-500">Petugas Terdaftar</span>
                        <span class="font-bold text-gray-800">{{ $totalPetugas }}</span>
                    </div>
                    <div class="flex justify-between text-[12px]">
                        <span class="text-gray-500">Status Server</span>
                        <span class="font-bold text-green-600">Online</span>
                    </div>
                </div>
            </div>

            <!-- Panduan Singkat -->
            <div class="bg-blue-50 rounded-xl border border-blue-100 shadow-sm p-5">
                <h2 class="text-[14px] font-bold text-blue-800 mb-2">Panduan Singkat</h2>
                <ul class="text-[11px] text-blue-700 space-y-2 list-disc pl-4">
                    <li>Petugas menginput data melalui aplikasi Flutter.</li>
                    <li>Data akan masuk ke menu <b>Verifikasi Meteran</b>.</li>
                    <li>Admin memeriksa dan memverifikasi data tersebut.</li>
                    <li>Data yang sudah diverifikasi akan masuk ke Laporan.</li>
                </ul>
            </div>
        </div>

    </div>

    <!-- SCRIPT CHART.JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Ambil data dari Controller
            const labels = {!! json_encode($labels) !!};
            const dataPemakaian = {!! json_encode($dataPemakaian) !!};

            // 1. Konfigurasi Grafik Batang (Bar Chart)
            const ctxBar = document.getElementById('chartPerSumber').getContext('2d');
            new Chart(ctxBar, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Total m³',
                        data: dataPemakaian,
                        backgroundColor: 'rgba(40, 88, 179, 0.7)',
                        borderColor: 'rgba(40, 88, 179, 1)',
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { callback: function(value) { return value + ' m³'; } }
                        }
                    },
                    plugins: {
                        legend: { display: false }
                    }
                }
            });

            // 2. Konfigurasi Grafik Donat (Doughnut Chart)
            const ctxPie = document.getElementById('chartPieSumber').getContext('2d');
            new Chart(ctxPie, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: dataPemakaian,
                        backgroundColor: [
                            '#2858b3', '#2baf7b', '#e3a22b', '#d9534f', '#8b98aa', '#4b77d0'
                        ],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom' }
                    },
                    cutout: '60%'
                }
            });
        });
    </script>
@endsection