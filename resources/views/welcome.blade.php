<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>POS Kasir - Modern Point of Sale</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
</head>

<body class="antialiased font-sans text-zinc-900 bg-zinc-50 dark:bg-zinc-950 dark:text-zinc-100 min-h-full flex flex-col">

   

    <!-- Loading overlay -->
    <div id="loading" class="fixed inset-0 flex items-center justify-center bg-white dark:bg-zinc-900 z-50">
        
        <svg class="animate-spin h-12 w-12 text-orange-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="6" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-6v8H4z"></path>
        </svg>
    </div>
    

    <!-- Navbar Card -->
    <div class="sticky top-4 z-50 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full">
        <nav class="bg-white/80 dark:bg-zinc-900/80 backdrop-blur-md hover:shadow-md transition-all duration-500 px-6 mt-3">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}" class="flex items-center gap-x-4 group">
                        <img src="{{ asset('kasier1.png') }}" alt="POS Kasir" class="h-10 w-10 transition-transform group-hover:scale-110" />
                        <span class="text-xl font-bold text-gray-800 dark:text-gray-200 tracking-tight px-3">
                            POS<span class="text-orange-600">Kasir</span>
                        </span>
                    </a>
                </div>
                <div class="flex items-center gap-4">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ route('dashboard') }}" class="px-5 py-2.5 text-sm font-semibold text-zinc-700 dark:text-zinc-300 hover:text-zinc-900 dark:hover:text-white transition-colors">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-5 py-2.5 text-sm font-semibold text-zinc-700 dark:text-zinc-300 hover:text-zinc-900 dark:hover:text-white transition-colors">
                                Log in
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </nav>
    </div>

    <!-- Hero Section Card -->
    <main class="max-w-7xl mx-auto w-full mt-6 mb-8 px-4 sm:px-6 lg:px-8 ">
        <div class="flex flex-col items-center justify-center py-24 bg-white dark:bg-zinc-900 rounded-[2.5rem] shadow-sm hover:shadow-xl hover:shadow-orange-900/5 hover:-translate-y-1 transition-all duration-500 border border-zinc-200 dark:border-zinc-800 px-6 sm:px-12 text-center relative overflow-hidden">
            <!-- Decorative background blob -->
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-2xl h-full bg-orange-50 dark:bg-orange-900/10 blur-3xl rounded-full opacity-60 -z-10 pointer-events-none"></div>
            
            <div class="mb-8 inline-block animate-fade-in-up pt-4">
                <div class="p-5 bg-orange-100 dark:bg-orange-900/30 rounded-3xl shadow-inner border border-orange-200 dark:border-orange-800/50 mt-4">
                    <img src="{{ asset('kasier1.png') }}" alt="POS Kasir Logo" class="h-24 w-24 drop-shadow-md">
                </div>
            </div>
            
            <h1 class="text-5xl sm:text-7xl font-extrabold tracking-tight text-zinc-900 dark:text-white mb-6 mt-3">
                POS<span class="text-orange-600">Kasir</span>
            </h1>
            
            <p class="text-xl text-zinc-600 dark:text-zinc-400 mb-10 max-w-2xl mx-auto leading-relaxed py-4">
                Kelola transaksi bisnis Anda dengan lebih efisien, cepat, dan modern.
                Sistem Point of Sale yang dirancang untuk kemudahan operasional harian Anda.
            </p>
            
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 w-full sm:w-auto py-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="w-full sm:w-auto px-10 py-4 text-lg font-semibold -orange-600 hover:bg-orange-700 rounded-xl shadow-lg shadow-orange-600/30 transition-all hover:-translate-y-1">
                        Buka Dashboard
                    </a>
                @else
                <button>
                    <a href="{{ route('login') }}" class="w-full sm:w-auto px-10 py-4 text-lg font-semibold text-orange-600 dark:text-zinc-300 bg-zinc-100 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 hover:bg-zinc-200 dark:hover:bg-zinc-700 rounded-sm transition-all hover:-translate-y-1 shadow-sm">
                        Mulai Sekarang
                    </a>
                </button>
                <button>
                    <a href="#features" class="w-full sm:w-auto px-10 py-4 text-lg font-semibold text-zinc-700 dark:text-zinc-300 bg-zinc-100 dark:bg-zinc-800 border border-zinc-200 dark:border-zinc-700 hover:bg-zinc-200 dark:hover:bg-zinc-700 rounded-sm transition-all hover:-translate-y-1 shadow-sm">
                        Pelajari Fitur
                    </a>
                </button>
                @endauth
            </div>
        </div>
    </main>

    <!-- Features Section Card -->
    <section id="features" class="max-w-7xl mx-auto w-full mb-8 px-4 sm:px-6 lg:px-8 mt-3">
        <div class="py-20 px-8 sm:px-12 lg:px-16 bg-white dark:bg-zinc-900 rounded-[2.5rem] shadow-sm hover:shadow-xl hover:shadow-orange-900/5 hover:-translate-y-1 transition-all duration-500 border border-zinc-200 dark:border-zinc-800">
            <div class="text-center mb-16 mt-3">
                <h2 class="text-3xl sm:text-4xl font-bold text-zinc-900 dark:text-white">Mengapa Memilih POS Kasir?</h2>
                <div class="mt-4 h-1 w-24 bg-orange-600 mx-auto rounded-full"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <a href="{{ route('dashboard') }}">   
                <div class="group p-8 bg-zinc-50 dark:bg-zinc-950 rounded-3xl border border-zinc-100 dark:border-zinc-800 transition-all duration-300 hover:border-orange-200 dark:hover:border-orange-900/50 hover:shadow-xl hover:shadow-orange-600/5 hover:-translate-y-1 flex flex-col items-center text-center animate-pulse">

                    <div class="h-16 w-16 bg-orange-100 dark:bg-orange-900/40 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-orange-600 transition-all duration-300 shadow-sm">
                        <svg class="h-8 w-8 text-orange-600 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-zinc-900 dark:text-white mb-3">Cepat & Responsif</h3>
                    <p class="text-zinc-600 dark:text-zinc-400 leading-relaxed">Antarmuka yang dioptimalkan untuk kecepatan transaksi tinggi tanpa hambatan.</p>
                </div>
                </a>
                
                <!-- Feature 2 -->
                <div class="group p-8 bg-zinc-50 dark:bg-zinc-950 rounded-3xl border border-zinc-100 dark:border-zinc-800 transition-all duration-300 hover:border-orange-200 dark:hover:border-orange-900/50 hover:shadow-xl hover:shadow-orange-600/5 hover:-translate-y-1 flex flex-col items-center text-center animate-pulse">
                    <div class="h-16 w-16 bg-orange-100 dark:bg-orange-900/40 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-orange-600 transition-all duration-300 shadow-sm">
                        <svg class="h-8 w-8 text-orange-600 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-zinc-900 dark:text-white mb-3">Laporan Real-time</h3>
                    <p class="text-zinc-600 dark:text-zinc-400 leading-relaxed">Pantau performa penjualan, stok barang, dan profit secara langsung dan akurat.</p>
                </div>
                
                <!-- Feature 3 -->
                <div class="group p-8 bg-zinc-50 dark:bg-zinc-950 rounded-3xl border border-zinc-100 dark:border-zinc-800 transition-all duration-300 hover:border-orange-200 dark:hover:border-orange-900/50 hover:shadow-xl hover:shadow-orange-600/5 hover:-translate-y-1 flex flex-col items-center text-center animate-pulse">
                    <div class="h-16 w-16 bg-orange-100 dark:bg-orange-900/40 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-orange-600 transition-all duration-300 shadow-sm">
                        <svg class="h-8 w-8 text-orange-600 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-zinc-900 dark:text-white mb-3">Keamanan Data</h3>
                    <p class="text-zinc-600 dark:text-zinc-400 leading-relaxed">Data Anda terenkripsi dan tersimpan dengan aman, memberikan ketenangan pikiran dalam berbisnis.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Card -->
    <footer class="max-w-7xl mx-auto w-full mb-8 px-4 sm:px-6 lg:px-8 mt-auto">
        <div class="bg-white dark:bg-zinc-900 rounded-[2.5rem] shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-500 border border-zinc-200 dark:border-zinc-800 pt-12 pb-8 px-8 sm:px-12 lg:px-16">
            <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-6">
                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" class="flex items-center gap-x-4 group">
                    <img src="{{ asset('kasier1.png') }}" alt="POS Kasir" class="h-8 w-8  hover:grayscale-0 hover:opacity-100 transition-all" />
                    <span class="text-xl font-bold text-zinc-400 ">POS<span class="text-zinc-300 dark:text-zinc-600">Kasir</span></span>
                </div>
                <div class="flex gap-8 text-sm font-medium text-zinc-500 dark:text-zinc-400">
                    <a href="#" class="hover:text-orange-600 transition-colors">Tentang Kami</a>
                    <a href="#" class="hover:text-orange-600 transition-colors">Bantuan</a>
                    <a href="#" class="hover:text-orange-600 transition-colors">Privasi</a>
                    <a href="#" class="hover:text-orange-600 transition-colors">Syarat</a>
                </div>
            </div>
            <div class="border-t border-zinc-100 dark:border-zinc-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-zinc-400 dark:text-zinc-500">
                <p>&copy; {{ date('Y') }} POS Kasir. Dibuat dengan penuh ❤️ untuk UMKM Indonesia.</p>
                <p>Versi 1.0.0</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var loading = document.getElementById('loading');
            if (loading) {
                setTimeout(function() {
                    loading.style.opacity = '0';
                    loading.style.transition = 'opacity 0.5s ease';
                    setTimeout(function() {
                        loading.style.display = 'none';
                    }, 500);
                }, 1500);
            }
        });
    </script>
</body>
</html>