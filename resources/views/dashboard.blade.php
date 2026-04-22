<x-app-layout>
    <div class="space-y-8">
    <!-- Alert Success -->
    @if (session('success'))
        <div x-data="{ show: true }" x-show="show"
            class="p-4 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-between gap-3 text-emerald-800 animate-in fade-in slide-in-from-top-4 duration-500 shadow-sm shadow-emerald-100/50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0 shadow-lg shadow-emerald-500/20">
                    <i class="ri-checkbox-circle-fill text-xl"></i>
                </div>
                <p class="font-bold text-sm">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="p-2 text-emerald-500 hover:text-emerald-700 transition-colors">
                <i class="ri-close-line text-xl"></i>
            </button>
        </div>
    @endif

    <!-- Alert Error (Validasi) -->
    @if ($errors->any())
        <div x-data="{ show: true }" x-show="show"
            class="p-4 rounded-2xl bg-red-50 border border-red-100 flex items-start justify-between gap-3 text-red-800 animate-in fade-in slide-in-from-top-4 duration-500 shadow-sm shadow-red-100/50">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-red-500 text-white flex items-center justify-center shrink-0 shadow-lg shadow-red-500/20 mt-0.5">
                    <i class="ri-error-warning-fill text-xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-red-900 mb-1">Gagal Menyimpan Data</h3>
                    <ul class="list-disc list-outside ml-4 text-sm font-medium text-red-700/90 leading-relaxed">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button @click="show = false" class="p-2 text-red-500 hover:text-red-700 transition-colors shrink-0">
                <i class="ri-close-line text-xl"></i>
            </button>
        </div>
    @endif
    <!-- Alert Success -->
    @if (session('success'))
        <div x-data="{ show: true }" x-show="show"
            class="p-4 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-between gap-3 text-emerald-800 animate-in fade-in slide-in-from-top-4 duration-500 shadow-sm shadow-emerald-100/50">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center shrink-0 shadow-lg shadow-emerald-500/20">
                    <i class="ri-checkbox-circle-fill text-xl"></i>
                </div>
                <p class="font-bold text-sm">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="p-2 text-emerald-500 hover:text-emerald-700 transition-colors">
                <i class="ri-close-line text-xl"></i>
            </button>
        </div>
    @endif

    <!-- Alert Error (Validasi) -->
    @if ($errors->any())
        <div x-data="{ show: true }" x-show="show"
            class="p-4 rounded-2xl bg-red-50 border border-red-100 flex items-start justify-between gap-3 text-red-800 animate-in fade-in slide-in-from-top-4 duration-500 shadow-sm shadow-red-100/50">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-xl bg-red-500 text-white flex items-center justify-center shrink-0 shadow-lg shadow-red-500/20 mt-0.5">
                    <i class="ri-error-warning-fill text-xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-red-900 mb-1">Gagal Menyimpan Data</h3>
                    <ul class="list-disc list-outside ml-4 text-sm font-medium text-red-700/90 leading-relaxed">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button @click="show = false" class="p-2 text-red-500 hover:text-red-700 transition-colors shrink-0">
                <i class="ri-close-line text-xl"></i>
            </button>
        </div>
    @endif
        <!-- Welcome Hero Section -->
        <div class="relative overflow-hidden bg-white rounded-[3rem] shadow-sm border border-slate-200 p-8 sm:p-10">
            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="text-left space-y-4 max-w-xl">
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 leading-tight">
                        Selamat Datang, <span class="text-purple-600">{{ auth()->user()->name }}</span>!
                    </h1>
                    <p class="text-slate-500 text-lg font-medium leading-relaxed">
                        Senang melihat Anda lagi. Hari ini adalah waktu yang tepat untuk mengelola data akademik dengan
                        efisien dan rapi.
                    </p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        <button @click.prevent="openFormModal('{{ route('mahasiswa.create') }}', 'Tambah Mahasiswa')"
                            class="inline-flex items-center px-5 py-2.5 bg-purple-600 text-white rounded-xl font-bold shadow-lg shadow-purple-600/20 hover:bg-slate-900 transition-all hover:-translate-y-1 cursor-pointer">
                            <i class="ri-user-add-line mr-2"></i> Tambah Mahasiswa
                        </button>
                        <a href="{{ route('mahasiswa.index') }}"
                            class="inline-flex items-center px-5 py-2.5 bg-white text-slate-700 border border-slate-200 rounded-xl font-bold hover:bg-slate-50 transition-all hover:-translate-y-1">
                            <i class="ri-list-check mr-2 text-purple-600"></i> Lihat Semua Data
                        </a>
                    </div>
                </div>
                <div class="hidden lg:block w-72 h-72 relative">
                    <img src="{{ asset('images/dashboard-banner.png') }}"
                        class="w-full h-full object-contain mix-blend-multiply opacity-90 drop-shadow-2xl"
                        alt="Academic Illustration">
                </div>
            </div>

            <!-- Background Ornaments -->
            <div
                class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/2 w-64 h-64 bg-purple-100 rounded-full blur-3xl opacity-50">
            </div>
            <div
                class="absolute bottom-0 left-0 translate-y-1/2 -translate-x-1/2 w-48 h-48 bg-pink-100 rounded-full blur-3xl opacity-50">
            </div>
        </div>

        <!-- Quick Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Card 1: Mahasiswa -->
            <div
                class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-slate-100 flex items-center gap-5 hover:shadow-md transition-shadow group">
                <div
                    class="w-16 h-16 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center transition-transform group-hover:scale-110 shadow-sm border border-purple-100">
                    <i class="ri-team-fill text-3xl"></i>
                </div>
                <div>
                    <h3 class="text-slate-500 font-bold text-sm uppercase tracking-wider">Total Mahasiswa</h3>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-extrabold text-slate-900">{{ $count_mahasiswa }}</span>
                        <span class="text-slate-400 font-medium text-xs">Orang</span>
                    </div>
                </div>
            </div>

            <!-- Card 2: Jurusan -->
            <div
                class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-slate-100 flex items-center gap-5 hover:shadow-md transition-shadow group">
                <div
                    class="w-16 h-16 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center transition-transform group-hover:scale-110 shadow-sm border border-purple-100">
                    <i class="ri-building-4-fill text-3xl"></i>
                </div>
                <div>
                    <h3 class="text-slate-500 font-bold text-sm uppercase tracking-wider">Total Jurusan</h3>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-extrabold text-slate-900">{{ $count_jurusan }}</span>
                        <span class="text-slate-400 font-medium text-xs">Program</span>
                    </div>
                </div>
            </div>

            <!-- Card 3: Matakuliah -->
            <div
                class="bg-white p-6 rounded-[2.5rem] shadow-sm border border-slate-100 flex items-center gap-5 hover:shadow-md transition-shadow group">
                <div
                    class="w-16 h-16 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center transition-transform group-hover:scale-110 shadow-sm border border-purple-100">
                    <i class="ri-book-read-fill text-3xl"></i>
                </div>
                <div>
                    <h3 class="text-slate-500 font-bold text-sm uppercase tracking-wider">Total Matakuliah</h3>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-extrabold text-slate-900">{{ $count_matakuliah }}</span>
                        <span class="text-slate-400 font-medium text-xs">Subjek</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- System Status / Info Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div
                class="bg-white rounded-3xl p-8 text-slate-900 relative overflow-hidden shadow-sm border border-slate-200 text-left">
                <div class="relative z-10 space-y-4">
                    <div
                        class="inline-flex px-3 py-1 bg-emerald-50 rounded-lg text-emerald-600 text-xs font-bold uppercase tracking-widest border border-emerald-100">
                        Sistem Aktif
                    </div>
                    <h2 class="text-2xl font-bold">Integritas Data Terjamin</h2>
                    <p class="text-slate-500 leading-relaxed font-medium">
                        Sistem Manajemen Akademik Anda berjalan dengan infrastruktur yang stabil. Semua perubahan data
                        dicatat dan diamankan secara real-time.
                    </p>
                    <div class="pt-4">
                        <div class="flex items-center gap-2 text-sm text-slate-600">
                            <i class="ri-shield-check-line text-emerald-500 text-xl"></i>
                            Koneksi Database Aman
                        </div>
                    </div>
                </div>
                <!-- Dark pattern ornament -->
                <div class="absolute -bottom-10 -right-10 opacity-5 transform rotate-12 pointer-events-none">
                    <i class="ri-database-2-line text-[180px]"></i>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-8 border border-slate-200 shadow-sm text-left flex flex-col min-h-full">
                <div class="flex-1 space-y-6">
                    <h3 class="text-lg font-extrabold text-slate-900 flex items-center">
                        <i class="ri-flashlight-line mr-2 text-purple-600"></i> Akses Cepat
                    </h3>
                    <div class="grid grid-cols-2 gap-4">
                        <a href="{{ route('jurusan.index') }}"
                            class="p-4 rounded-2xl bg-slate-50 border border-slate-100 hover:bg-white hover:border-purple-200 transition-all flex flex-col gap-2 group border-dashed">
                            <i
                                class="ri-settings-4-line text-xl text-slate-400 group-hover:text-purple-600 transition-colors"></i>
                            <span class="font-bold text-slate-800">Kelola Jurusan</span>
                        </a>
                        <a href="{{ route('matakuliah.index') }}"
                            class="p-4 rounded-2xl bg-slate-50 border border-slate-100 hover:bg-white hover:border-purple-200 transition-all flex flex-col gap-2 group border-dashed">
                            <i
                                class="ri-book-3-line text-xl text-slate-400 group-hover:text-purple-600 transition-colors"></i>
                            <span class="font-bold text-slate-800">Mata Kuliah</span>
                        </a>
                    </div>
                </div>

                <!-- Tips Footer to fill space -->
                <div class="mt-8 pt-6 border-t border-slate-100 flex items-start gap-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center flex-shrink-0 border border-amber-100">
                        <i class="ri-lightbulb-flash-line text-xl"></i>
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-1">Tips Akademik</h4>
                        <p class="text-[11px] text-slate-500 font-medium leading-relaxed italic">
                            Pastikan data <strong>Jurusan</strong> sudah lengkap sebelum menambahkan <strong>Mata
                                Kuliah</strong> atau <strong>Mahasiswa</strong> untuk menjaga konsistensi relasi tabel.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>