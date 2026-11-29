<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Meter Produksi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-800">

    <div class="flex h-screen overflow-hidden">
        
        <!-- SIDEBAR -->
        <aside class="w-64 bg-gray-900 text-white flex flex-col hidden md:flex">
            <div class="flex items-center justify-center h-16 border-b border-gray-800">
                <span class="text-xl font-bold tracking-wider text-blue-500">METER PRODUKSI</span>
            </div>
            
                        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">
                <!-- Menu Khusus Petugas -->
                <a href="/verifikasi-meteran" class="block px-4 py-3 rounded-lg bg-blue-600 text-white font-medium">
                    Input & Verifikasi Meteran
                </a>
            </nav>

            <div class="p-4 border-t border-gray-800">
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-red-400 hover:text-red-300 font-medium">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <div class="flex-1 flex flex-col overflow-hidden">
            
            <!-- NAVBAR -->
            <header class="flex items-center justify-between px-6 py-4 bg-white border-b border-gray-200 shadow-sm">
                <h2 class="text-xl font-semibold text-gray-800">@yield('title', 'Dashboard')</h2>
                
                <div class="flex items-center space-x-4">
                    <span class="text-sm font-medium text-gray-600">
                        Halo, <b>{{ auth()->user()->name }}</b>
                    </span>
                </div>
            </header>

            <!-- ISI HALAMAN -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>