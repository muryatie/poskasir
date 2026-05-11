<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        
        <!-- selamat datang di dashboard-->
        <div class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
            <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-orange-50 to-orange-100 dark:from-orange-900/30 dark:to-orange-800/20">
                <div class="text-center">
                    <h1 class="text-5xl md:text-6xl font-bold text-orange-600 dark:text-orange-400 mb-4">
                        Selamat Datang
                    </h1>
                    <p class="text-lg md:text-xl text-orange-800 dark:text-orange-300 font-medium">
                        {{ Auth::user()->name }}
                    </p>
                </div>
            </div>
        </div>
        <!-- footer -->
        <footer class="border-t border-neutral-200 dark:border-neutral-700">
            <div class="flex items-center justify-between px-4 py-4">
                <div class="text-center">
                    <div class="border-t border-zinc-100 dark:border-zinc-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-zinc-400 dark:text-zinc-500">
                        <p>&copy; {{ date('Y') }} POS Kasir. Dibuat dengan penuh ❤️ untuk UMKM Indonesia.</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</x-layouts::app>
