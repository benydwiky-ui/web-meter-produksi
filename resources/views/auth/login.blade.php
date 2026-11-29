<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MeterPro</title>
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
</head>
<body class="bg-[#f6f8fc] h-screen flex items-center justify-center font-sans text-[#26334c]">

    <!-- Card Login -->
    <div class="w-full max-w-md bg-white rounded-xl shadow-lg border border-[#e8edf4] overflow-hidden">
        
        <!-- Header Logo -->
        <div class="bg-primary p-6 text-center">
            <div class="w-16 h-16 bg-white/20 rounded-xl mx-auto flex items-center justify-center mb-3">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
            </div>
            <h1 class="text-white text-2xl font-extrabold tracking-tight">MeterPro.</h1>
            <p class="text-blue-200 text-[10px] font-bold tracking-widest mt-1">PRODUCTION UTILITY</p>
        </div>

        <div class="p-8">
            <h2 class="text-xl font-bold text-[#1c2e4c] mb-1">Selamat Datang</h2>
            <p class="text-[#8b98aa] text-sm mb-6">Silakan masuk untuk mengakses dashboard admin.</p>

            <!-- Pesan Error -->
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg mb-5 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                
                <div>
                    <label class="block text-[12px] font-semibold text-[#6c7b8e] mb-1.5">Email Address</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full px-4 py-2.5 border border-[#e3e8f0] rounded-md focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm">
                </div>

                <div>
                    <label class="block text-[12px] font-semibold text-[#6c7b8e] mb-1.5">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="passwordInput" required
                               class="w-full px-4 py-2.5 border border-[#e3e8f0] rounded-md focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary text-sm pr-10">
                        
                        <!-- Tombol Lihat Password (Mata) -->
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600 focus:outline-none">
                            <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-gray-600">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-primary focus:ring-primary">
                        Ingat Saya
                    </label>
                    <a href="/forgot-password" class="text-sm text-primary font-semibold hover:underline">Lupa Password?</a>
                </div>

                <button type="submit" 
                        class="w-full bg-primary hover:bg-[#1a3d82] text-white font-bold py-2.5 rounded-md text-sm transition duration-300 shadow-md">
                    Masuk ke Dashboard
                </button>
            </form>
        </div>
        
        <!-- Footer (Tanpa Link Daftar) -->
        <div class="bg-gray-50 border-t border-[#e8edf4] p-4 text-center">
            <p class="text-[11px] text-[#8b98aa]">&copy; {{ date('Y') }} MeterPro Production Utility. All rights reserved.</p>
        </div>
    </div>

    <!-- Script untuk Toggle Password -->
    <script>
        function togglePassword() {
            const input = document.getElementById('passwordInput');
            const icon = document.getElementById('eyeIcon');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>';
            } else {
                input.type = 'password';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
            }
        }
    </script>
</body>
</html>