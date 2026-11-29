<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MeterPro | @yield('title', 'Admin')</title>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: { primary: '#214da3' }
                }
            }
        }
    </script>
    <!-- CSS Khusus Mode Print -->
    <style>
        @media print {
            aside, header { display: none !important; }
            main { margin-left: 0 !important; padding: 0 !important; }
            body { background-color: white !important; }
            .no-print { display: none !important; }
            .shadow-sm, .border { box-shadow: none !important; border-color: #e5e7eb !important; }
        }
    </style>
</head>
<body class="bg-[#f6f8fc] h-screen overflow-hidden flex font-sans text-[#26334c]">

    <!-- SIDEBAR -->
    <aside class="w-[238px] bg-white border-r border-[#e9edf4] flex flex-col z-30">
        <div class="h-[78px] px-6 flex items-center gap-3 border-b border-[#f0f2f6]">
            <div class="w-[38px] h-[38px] bg-primary text-white rounded-[10px] flex items-center justify-center shadow-md">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <div class="flex flex-col">
                <strong class="text-[#172b50] text-[21px] font-extrabold leading-none tracking-tighter">MeterPro.</strong>
                <small class="text-[#9aa5b6] text-[8px] font-bold tracking-widest mt-1">PRODUCTION UTILITY</small>
            </div>
        </div>

        <div class="p-4 flex-1 overflow-y-auto">
            <span class="block px-3 mb-4 text-[#a0a9b8] text-[10px] font-bold tracking-wider">MENU UTAMA</span>
            <nav class="grid gap-1">
                <!-- MENU DASHBOARD (Baru) -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->is('dashboard') ? 'bg-[#edf3ff] text-primary font-bold' : 'text-[#6e7b90] hover:bg-[#f5f8fe] hover:text-primary font-medium' }} transition text-[12.5px]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    Dashboard
                </a>

                <!-- Menu Verifikasi -->
                <a href="{{ route('verifikasi.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->is('verifikasi-meteran*') ? 'bg-[#edf3ff] text-primary font-bold' : 'text-[#6e7b90] hover:bg-[#f5f8fe] hover:text-primary font-medium' }} transition text-[12.5px]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    Verifikasi Meteran
                    <span class="ml-auto bg-[#dbe8ff] text-[#315fba] text-[10px] font-bold px-2 py-0.5 rounded">
                        {{ \App\Models\PencatatanMeterInduk::where('fk_status_verifikasi', 1)->count() }}
                    </span>
                </a>

                <!-- Menu Kelola Sumber Air -->
                <a href="{{ route('sumber_air.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->is('sumber-air*') ? 'bg-[#edf3ff] text-primary font-bold' : 'text-[#6e7b90] hover:bg-[#f5f8fe] hover:text-primary font-medium' }} transition text-[12.5px]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    Kelola Sumber Air
                </a>
                
                <!-- Menu Harga Beli -->
                <a href="{{ route('harga_beli.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->is('harga-beli*') ? 'bg-[#edf3ff] text-primary font-bold' : 'text-[#6e7b90] hover:bg-[#f5f8fe] hover:text-primary font-medium' }} transition text-[12.5px]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Kelola Harga Beli
                </a>

                <!-- Menu Laporan -->
                <a href="{{ route('laporan.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->is('laporan*') ? 'bg-[#edf3ff] text-primary font-bold' : 'text-[#6e7b90] hover:bg-[#f5f8fe] hover:text-primary font-medium' }} transition text-[12.5px]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    Laporan
                </a>

                <!-- Menu Kelola Petugas -->
                <a href="{{ route('petugas.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->is('kelola-petugas*') ? 'bg-[#edf3ff] text-primary font-bold' : 'text-[#6e7b90] hover:bg-[#f5f8fe] hover:text-primary font-medium' }} transition text-[12.5px]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Kelola Petugas
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-[#edf0f5]">
            <div class="bg-[#f8faff] border border-[#edf2fa] rounded-lg p-3 flex items-center gap-3 mb-4">
                <div class="w-8 h-8 rounded-md bg-[#e8f0ff] text-[#4774cb] flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <div>
                    <strong class="block text-[#344560] text-[11px]">9 Meteran Produksi</strong>
                    <p class="text-[#8996a9] text-[10px]">Terhubung ke sistem</p>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-xs">DA</div>
                    <div>
                        <strong class="block text-[#253750] text-[11.5px]">{{ auth()->user()->name ?? 'Admin' }}</strong>
                        <span class="text-[#96a1b2] text-[10.5px]">Administrator</span>
                    </div>
                </div>
                <div class="w-2 h-2 rounded-full bg-green-500"></div>
            </div>
        </div>
    </aside>

    <!-- KONTEN UTAMA -->
    <div class="flex-1 flex flex-col h-full overflow-hidden relative">
        <!-- TOPBAR -->
        <header class="h-[68px] bg-white border-b border-[#e9edf4] flex items-center justify-between px-8">
            <div class="text-[#a0aabc] text-[11.5px] flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span>/</span>
                <strong class="text-[#4b5b73] font-semibold">@yield('title', 'Dashboard')</strong>
            </div>
            
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-2 text-[#7d8ba0] text-[11.5px] font-medium">
                    <svg class="w-4 h-4 text-[#91a0b3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
                </div>
                <div class="w-px h-6 bg-[#e9edf2]"></div>
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center font-bold text-xs">DA</div>
                    <div class="flex flex-col">
                        <strong class="text-[#394962] text-[11px]">{{ auth()->user()->name ?? 'Admin' }}</strong>
                        <span class="text-[#a1acba] text-[10px]">Administrator</span>
                    </div>
                </div>
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="flex items-center gap-2 px-3 py-1.5 border border-[#e7ebf1] rounded-md text-[#7b8798] text-[10.5px] font-semibold hover:border-[#f0d3d3] hover:text-[#c65358] hover:bg-[#fff8f8] transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Logout
                    </button>
                </form>
            </div>
        </header>

        <!-- ISI HALAMAN -->
        <main class="flex-1 overflow-y-auto p-8">
            <div class="max-w-[1400px] mx-auto">
                @yield('content')
            </div>
        </main>
    </div>

</body>
</html>