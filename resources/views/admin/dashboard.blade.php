<x-app-layout>
    <!-- Header -->
    <div>
        <h3 class="text-3xl font-medium text-gray-700 dark:text-gray-200">Dashboard Utama</h3>
        <div class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Selamat datang di Sistem Informasi Sekolah Terpadu.
        </div>
    </div>

    <!-- Kartu Statistik -->
    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
            <h4 class="text-gray-500 dark:text-gray-400 font-medium">Total Pendaftar PPDB</h4>
            <div class="mt-2 text-3xl font-bold text-gray-800 dark:text-gray-100">0</div>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
            <h4 class="text-gray-500 dark:text-gray-400 font-medium">Total Tunggakan Keuangan</h4>
            <div class="mt-2 text-3xl font-bold text-red-500">Rp 0</div>
        </div>

        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
            <h4 class="text-gray-500 dark:text-gray-400 font-medium">Pengajuan Izin Guru (Pending)</h4>
            <div class="mt-2 text-3xl font-bold text-gray-800 dark:text-gray-100">0</div>
        </div>
    </div>

    <!-- Akses Cepat -->
    <div class="mt-10">
        <h3 class="text-xl font-medium text-gray-700 dark:text-gray-200">Akses Cepat</h3>
        <div class="mt-4 bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-8 text-center">
                <a href="#" class="flex flex-col items-center text-gray-600 dark:text-gray-300 hover:text-blue-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                    <span class="text-sm">Lihat Pendaftar PPDB</span>
                </a>
                <a href="#" class="flex flex-col items-center text-gray-600 dark:text-gray-300 hover:text-blue-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v.01" /></svg>
                    <span class="text-sm">Cek Keuangan Siswa</span>
                </a>
                <a href="#" class="flex flex-col items-center text-gray-600 dark:text-gray-300 hover:text-blue-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                    <span class="text-sm">Input Absensi Siswa</span>
                </a>
                <a href="#" class="flex flex-col items-center text-gray-600 dark:text-gray-300 hover:text-blue-500">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M12 14l9-5-9-5-9 5 9 5z" /><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-9.998 12.078 12.078 0 01.665-6.479L12 14z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0v6" /></svg>
                    <span class="text-sm">Kelola Nilai</span>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
