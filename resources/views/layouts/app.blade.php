<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Sistem Akademik API') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Styles & Scripts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        primary: '#6366f1',
                        secondary: '#a855f7',
                        dark: '#0f172a',
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js Core & Data Logic -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('rootState', () => ({
                showLogoutModal: false,
                showFormModal: false,
                showDeleteModal: false,
                formTitle: '',
                formContent: '',
                isLoadingForm: false,
                deleteAction: '',
                deleteTitle: '',
                deleteMessage: '',
                isSidebarOpen: window.innerWidth > 1024 ? (localStorage.getItem('sidebarOpen') !== 'false') : false,

                toggleSidebar() {
                    this.isSidebarOpen = !this.isSidebarOpen;
                    if (window.innerWidth > 1024) {
                        localStorage.setItem('sidebarOpen', this.isSidebarOpen);
                    }
                },

                openFormModal(url, title) {
                    this.showFormModal = true;
                    this.formTitle = title;
                    this.formContent = '';
                    this.isLoadingForm = true;

                    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                        .then(res => res.text())
                        .then(html => {
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(html, 'text/html');
                            const form = doc.querySelector('main form') || doc.querySelector('form:not([action*="logout"])');
                            if (form) {
                                form.querySelectorAll("a, h1, h2, h3").forEach(el => {
                                    if (el.textContent.includes("Kembali") || el.textContent.includes(title)) el.remove();
                                });
                                this.formContent = form.outerHTML;
                            } else {
                                this.formContent = `<div class="p-8 text-center"><i class="ri-error-warning-line text-4xl text-red-500 mb-2"></i><p class="font-bold text-slate-600">Gagal memuat formulir.</p></div>`;
                            }
                            this.isLoadingForm = false;
                        })
                        .catch(() => {
                            this.formContent = `<div class="p-8 text-center"><i class="ri-wifi-off-line text-4xl text-red-500 mb-2"></i><p class="font-bold text-slate-600">Terjadi kesalahan koneksi.</p></div>`;
                            this.isLoadingForm = false;
                        });
                },

                openDeleteModal(action, title, message) {
                    this.deleteAction = action;
                    this.deleteTitle = title;
                    this.deleteMessage = message;
                    this.showDeleteModal = true;
                }
            }))
        })
    </script>

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
    <script>
        // Mencegah kedipan dan goyangan (FOUC) saat memuat halaman dengan menetapkan state awal instan
        if (localStorage.getItem('sidebarOpen') === 'false' && window.innerWidth > 1024) {
            document.documentElement.classList.add('sidebar-mini');
        }
        // Matikan animasi transisi seluruh halaman selama proses boot pertama
        window.addEventListener('load', () => setTimeout(() => document.body.classList.remove('preload'), 200));
    </script>
    <style>
        .preload * {
            transition: none !important;
        }

        /* Advanced FOUC Geometry Shield (Zero-Specificity) */
        :where(.flex) { display: flex; }
        :where(.flex-col) { flex-direction: column; }
        :where(.flex-1) { flex: 1 1 0%; }
        :where(.items-center) { align-items: center; }
        :where(.justify-center) { justify-content: center; }
        :where(.mx-3) { margin-left: 0.75rem; margin-right: 0.75rem; }
        :where(.mt-5) { margin-top: 1.25rem; }
        :where(.mb-1) { margin-bottom: 0.25rem; }
        :where(.px-4) { padding-left: 1rem; padding-right: 1rem; }
        :where(.px-6) { padding-left: 1.5rem; padding-right: 1.5rem; }
        :where(.pl-\[22px\]) { padding-left: 22px; }
        :where(.pr-4) { padding-right: 1rem; }
        :where(.py-3) { padding-top: 0.75rem; padding-bottom: 0.75rem; }
        :where(.py-4) { padding-top: 1rem; padding-bottom: 1rem; }
        :where(.w-10) { width: 2.5rem; }
        :where(.h-10) { height: 2.5rem; }
        :where(.h-20) { height: 5rem; }
        :where(.h-full) { height: 100%; }
        :where(.w-72) { width: 18rem; }
        :where(.gap-1) { gap: 0.25rem; }
        :where(.shrink-0) { flex-shrink: 0; }
        :where(.text-xl) { font-size: 1.25rem; line-height: 1.75rem; }
        :where(.overflow-hidden) { overflow: hidden; }

        /* JIT Pre-Bake: Mencegah Latency Delay Objek Dinamis Alpine */
        .\!max-w-0 { max-width: 0px !important; }
        .\!max-h-0 { max-height: 0px !important; }
        .opacity-0 { opacity: 0; }
        .\!ml-0 { margin-left: 0px !important; }
        .\!mt-0 { margin-top: 0px !important; }
        .\!mb-0 { margin-bottom: 0px !important; }
        .\!px-0 { padding-left: 0px !important; padding-right: 0px !important; }
        .\!py-0 { padding-top: 0px !important; padding-bottom: 0px !important; }
        .-translate-x-full { transform: translateX(-100%); }
        @media (min-width: 1024px) {
            .lg\:w-\[88px\] { width: 88px; }
            .lg\:translate-x-0 { transform: translateX(0); }
        }

        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            padding: 0;
        }

        /* Struktur Statis Anti-Goyang (Mencegah patahan layout sebelum Tailwind aktif) */
        #layout-wrapper {
            display: flex;
            height: 100vh;
            width: 100%;
            overflow: hidden;
        }

        #main-sidebar {
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            background: white;
            z-index: 60;
            transition: width 0.3s ease, transform 0.3s ease;
        }

        #main-sidebar .flex {
            display: flex;
        }

        #main-sidebar .flex-col {
            flex-direction: column;
        }

        #main-sidebar .flex-1 {
            flex: 1 1 0%;
        }

        #main-sidebar .items-center {
            align-items: center;
        }

        #main-sidebar .gap-3 {
            gap: 0.75rem;
        }

        #main-sidebar .gap-1 {
            gap: 0.25rem;
        }

        #main-sidebar .px-6 {
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }

        #main-sidebar .px-4 {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        #main-sidebar .py-4 {
            padding-top: 1rem;
            padding-bottom: 1rem;
        }

        #main-sidebar .py-3 {
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
        }

        #main-sidebar .mx-3 {
            margin-left: 0.75rem;
            margin-right: 0.75rem;
        }

        #main-sidebar .h-20 {
            height: 5rem;
        }

        #main-sidebar .shrink-0 {
            flex-shrink: 0;
        }

        #main-sidebar .text-xl {
            font-size: 1.25rem;
        }

        #main-sidebar .w-10 {
            width: 2.5rem;
        }

        #main-sidebar .h-10 {
            height: 2.5rem;
        }

        #main-sidebar .justify-center {
            justify-content: center;
        }

        #main-sidebar .whitespace-nowrap {
            white-space: nowrap;
        }

        #main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
            position: relative;
        }

        #main-content>header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 4rem;
            flex-shrink: 0;
            width: 100%;
            padding: 0 1.5rem;
        }

        html.sidebar-mini #main-sidebar {
            width: 88px !important;
        }

        /* Seamless Geometric Lock (No display:none jump) */
        html.sidebar-mini .hideable-text {
            max-width: 0px !important;
            max-height: 0px !important;
            margin: 0px !important;
            padding: 0px !important;
            opacity: 0 !important;
            pointer-events: none !important;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 10px;
        }
    </style>
</head>

<body
    class="preload text-slate-800 antialiased selection:bg-purple-200 selection:text-purple-900 bg-slate-100/70 overflow-hidden"
    x-data="rootState" x-init="document.documentElement.classList.remove('sidebar-mini')">

    <!-- Logout Confirmation Modal -->
    <div x-show="showLogoutModal"
        class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" x-cloak>

        <div class="bg-white rounded-3xl shadow-2xl p-8 max-w-sm w-full text-center transform transition-all"
            @click.away="showLogoutModal = false" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100">

            <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-2xl bg-red-50 text-red-500 mb-6">
                <i class="ri-logout-circle-line text-4xl"></i>
            </div>

            <h3 class="text-2xl font-bold text-slate-900 mb-2">Konfirmasi Keluar</h3>
            <p class="text-slate-500 mb-8 leading-relaxed">Apakah Anda yakin ingin mengakhiri sesi ini?</p>

            <div class="grid grid-cols-2 gap-3" x-data="{ loading: false }">
                <button @click="showLogoutModal = false" :disabled="loading"
                    class="px-5 py-3 rounded-xl bg-slate-100 text-slate-600 font-bold hover:bg-slate-200 transition-colors">
                    Batal
                </button>
                <form method="POST" action="{{ route('logout') }}" class="m-0" @submit="loading = true">
                    @csrf
                    <button type="submit" :disabled="loading"
                        class="w-full px-5 py-3 rounded-xl bg-red-500 text-white font-bold hover:bg-red-600 shadow-lg shadow-red-500/30 transition-all active:scale-95 flex items-center justify-center">
                        <template x-if="!loading">
                            <span>Ya, Keluar</span>
                        </template>
                        <template x-if="loading">
                            <span class="flex items-center">
                                <i class="ri-loader-4-line animate-spin mr-2"></i> Tunggu...
                            </span>
                        </template>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Generic Form Modal (Add / Edit) -->
    <div x-show="showFormModal"
        class="fixed inset-0 z-[90] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" x-cloak>

        <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full overflow-hidden transform transition-all"
            @click.away="showFormModal = false" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100">

            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-white">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                        <i :class="formTitle.includes('Tambah') ? 'ri-add-circle-fill' : 'ri-edit-box-fill'"
                            class="text-xl"></i>
                    </div>
                    <h3 class="text-xl font-extrabold text-slate-800" x-text="formTitle">Formulir Data</h3>
                </div>
                <button @click="showFormModal = false"
                    class="w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center text-slate-400 transition-colors">
                    <i class="ri-close-line text-2xl"></i>
                </button>
            </div>

            <div class="max-h-[80vh] overflow-y-auto custom-scrollbar">
                <template x-if="isLoadingForm">
                    <div class="flex flex-col items-center justify-center py-12">
                        <i class="ri-loader-4-line animate-spin text-4xl text-purple-600 mb-4"></i>
                        <p class="text-sm font-bold text-slate-400">Memuat Formulir...</p>
                    </div>
                </template>
                <div x-html="formContent"></div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div x-show="showDeleteModal"
        class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" x-cloak>

        <div class="bg-white rounded-3xl shadow-2xl p-8 max-w-sm w-full text-center transform transition-all"
            @click.away="showDeleteModal = false" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100">

            <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-2xl bg-red-50 text-red-500 mb-6">
                <i class="ri-delete-bin-fill text-4xl"></i>
            </div>

            <h3 class="text-2xl font-bold text-slate-900 mb-2" x-text="deleteTitle">Hapus Data</h3>
            <p class="text-slate-500 mb-8 leading-relaxed" x-text="deleteMessage"></p>

            <div class="grid grid-cols-2 gap-3" x-data="{ loading: false }">
                <button @click="showDeleteModal = false" :disabled="loading"
                    class="px-5 py-3 rounded-xl bg-slate-100 text-slate-600 font-bold hover:bg-slate-200 transition-colors">
                    Batal
                </button>
                <form :action="deleteAction" method="POST" class="m-0" @submit="loading = true">
                    @csrf
                    @method('DELETE')
                    <button type="submit" :disabled="loading"
                        class="w-full px-5 py-3 rounded-xl bg-red-500 text-white font-bold hover:bg-red-600 shadow-lg shadow-red-500/30 transition-all active:scale-95 flex items-center justify-center">
                        <template x-if="!loading">
                            <span>Ya, Hapus</span>
                        </template>
                        <template x-if="loading">
                            <span class="flex items-center">
                                <i class="ri-loader-4-line animate-spin mr-2"></i> Tunggu...
                            </span>
                        </template>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="flex h-screen w-full" id="layout-wrapper">
        @include('layouts.navigation')

        <div class="flex-1 flex flex-col h-full overflow-hidden relative" id="main-content">
            <header
                class="bg-white/80 backdrop-blur-md border-b border-slate-200 h-16 flex flex-shrink-0 items-center justify-between px-6 sm:px-8 z-20 w-full">
                <div class="flex items-center gap-4">
                    <button @click="toggleSidebar()"
                        class="w-10 h-10 rounded-xl bg-slate-50 text-slate-600 border border-slate-200 flex items-center justify-center hover:bg-purple-600 hover:text-white transition-all hover:shadow-lg hover:shadow-purple-600/20 active:scale-95 group">
                        <i class="ri-menu-line text-2xl transition-transform group-hover:rotate-90"></i>
                    </button>

                    <div class="flex items-center text-slate-500 font-medium text-sm hidden sm:flex">
                        <i class="ri-calendar-line mr-2 text-purple-500"></i> {{ now()->translatedFormat('l, d F Y') }}
                    </div>
                </div>

                <!-- Interactive Profile Dropdown Component -->
                <div class="flex items-center relative" x-data="{ userMenuOpen: false }" @click.away="userMenuOpen = false">
                    <button @click="userMenuOpen = !userMenuOpen"
                        class="flex items-center gap-3 py-1 px-1 pr-3 sm:pr-4 rounded-2xl transition-all hover:bg-slate-50 border border-transparent hover:border-slate-200 group cursor-pointer focus:outline-none focus:ring-2 focus:ring-purple-500/20">
                        <div class="w-10 h-10 rounded-xl bg-purple-600 text-white flex items-center justify-center font-bold text-lg shadow-lg shadow-purple-600/20 group-hover:scale-105 transition-transform">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <div class="text-left hidden sm:block">
                            <p class="text-sm font-bold text-slate-800 leading-none mb-1">{{ Auth::user()->name }}</p>
                            <p class="text-[10px] font-extrabold text-purple-600 uppercase tracking-widest leading-none">
                                {{ Auth::user()->role ?? 'Administrator' }}
                            </p>
                        </div>
                        <i class="ri-arrow-down-s-line text-slate-400 group-hover:text-slate-600 transition-transform hidden sm:block" :class="userMenuOpen ? 'rotate-180' : ''"></i>
                    </button>
                    
                    <!-- Dropdown Options Box -->
                    <div x-show="userMenuOpen"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-3 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-y-3 scale-95"
                         class="absolute right-0 sm:right-0 top-[110%] w-60 bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-100 p-2 z-[70]"
                         style="display: none;">
                        
                        <div class="px-3 py-2.5 border-b border-slate-100 mb-1">
                            <p class="text-[11px] text-slate-400 font-bold uppercase tracking-wider mb-1">Signed in as</p>
                            <p class="text-sm font-semibold text-slate-800 truncate">{{ Auth::user()->email ?? strtolower(str_replace(' ', '', Auth::user()->name)).'@akademika.com' }}</p>
                        </div>
                        
                        <button @click="userMenuOpen = false; showLogoutModal = true" class="w-full flex items-center gap-3 px-3 py-2.5 text-red-500 hover:bg-red-50 rounded-xl transition-colors font-medium text-left mt-1">
                            <i class="ri-logout-box-r-line text-lg shrink-0"></i>
                            Keluar Aplikasi
                        </button>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-4 sm:p-8">
                <div class="max-w-7xl mx-auto w-full">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
</body>

</html>