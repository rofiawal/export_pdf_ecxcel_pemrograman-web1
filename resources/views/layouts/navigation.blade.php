<!-- Sidebar Mobile Overlay -->
<div x-show="isSidebarOpen" @click="isSidebarOpen = false"
    class="fixed inset-0 bg-slate-900/40 backdrop-blur-sm z-50 lg:hidden"
    x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" x-cloak>
</div>

<aside id="main-sidebar" :class="isSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0 lg:w-[88px]'"
    class="fixed lg:relative bg-white border-r border-slate-200 flex flex-col h-full shrink-0 shadow-[4px_0_24px_rgba(0,0,0,0.02)] z-[60] transform w-72 transition-all duration-300">

    <!-- Header Logo -->
    <div class="h-20 flex items-center shrink-0 px-6">
        <a href="{{ route('dashboard') }}" class="flex items-center overflow-hidden" title="Akademika">
            <div
                class="w-10 h-10 shrink-0 rounded-xl bg-purple-600 text-white flex items-center justify-center shadow-lg shadow-purple-600/30">
                <i class="ri-graduation-cap-fill text-xl"></i>
            </div>
            <span
                class="ml-3 max-w-[200px] hideable-text text-xl font-extrabold text-slate-900 tracking-tight whitespace-nowrap overflow-hidden transition-all duration-300"
                :class="!isSidebarOpen ? '!max-w-0 opacity-0 !ml-0' : 'opacity-100'">Akademika</span>
        </a>
    </div>

    <!-- Navigation Links -->
    <div class="flex-1 overflow-y-auto overflow-x-hidden py-4 flex flex-col gap-1">

        @php
            $dashActive = request()->routeIs('dashboard');
            $jurActive = request()->routeIs('jurusan.*');
            $mhsActive = request()->routeIs('mahasiswa.*');
            $mkActive = request()->routeIs('matakuliah.*');
        @endphp

        <div class="px-4 mb-1 max-h-[40px] text-[11px] font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap overflow-hidden transition-all duration-300 hideable-text"
            :class="!isSidebarOpen ? '!max-h-0 opacity-0 !mb-0 !px-0' : 'opacity-100'">Main Menu</div>

        <a href="{{ route('dashboard') }}" title="Dashboard" class="flex items-center pl-[22px] pr-4 py-3 mx-3 rounded-xl font-semibold overflow-hidden transition-all duration-300 {{ $dashActive ? 'bg-purple-50 text-purple-600' : 'text-slate-600 hover:bg-slate-50 hover:text-purple-600' }}">
            <i class=" text-xl shrink-0 {{ $dashActive ? 'ri-dashboard-fill text-purple-600' : 'ri-dashboard-line text-slate-400' }}"></i>
            <span class="ml-3 max-w-[200px] whitespace-nowrap overflow-hidden transition-all duration-300 hideable-text" :class="!isSidebarOpen ? '!max-w-0 opacity-0 !ml-0' : 'opacity-100'">Dashboard</span>
        </a>

        <div class="px-4 mt-5 mb-1 py-1 max-h-[40px] text-[11px] font-bold text-slate-400 uppercase tracking-wider whitespace-nowrap overflow-hidden transition-all duration-300 hideable-text"
            :class="!isSidebarOpen ? '!max-h-0 opacity-0 !mt-0 !mb-0 !py-0 !px-0' : 'opacity-100'">Master Data</div>

        <a href="{{ route('jurusan.index') }}" title="Data Jurusan" class="flex items-center pl-[22px] pr-4 py-3 mx-3 rounded-xl font-semibold overflow-hidden transition-all duration-300 {{ $jurActive ? 'bg-purple-50 text-purple-600' : 'text-slate-600 hover:bg-slate-50 hover:text-purple-600' }}">
            <i class="text-xl shrink-0 {{ $jurActive ? 'ri-bank-fill text-purple-600' : 'ri-bank-line text-slate-400' }}"></i> 
            <span class="ml-3 max-w-[200px] whitespace-nowrap overflow-hidden transition-all duration-300 hideable-text" :class="!isSidebarOpen ? '!max-w-0 opacity-0 !ml-0' : 'opacity-100'">Data Jurusan</span>
        </a>

        <a href="{{ route('mahasiswa.index') }}" title="Data Mahasiswa"
            class="flex items-center pl-[22px] pr-4 py-3 mx-3 rounded-xl font-semibold overflow-hidden transition-all duration-300 {{ $mhsActive ? 'bg-purple-50 text-purple-600' : 'text-slate-600 hover:bg-slate-50 hover:text-purple-600' }}">
            <i class="text-xl shrink-0 {{ $mhsActive ? 'ri-group-fill text-purple-600' : 'ri-group-line text-slate-400' }}"></i>
            <span class="ml-3 max-w-[200px] whitespace-nowrap overflow-hidden transition-all duration-300 hideable-text" :class="!isSidebarOpen ? '!max-w-0 opacity-0 !ml-0' : 'opacity-100'">Data Mahasiswa</span> </a>

                <a href="{{ route('matakuliah.index') }}" title="Data Matakuliah"
                    class="flex items-center pl-[22px] pr-4 py-3 mx-3 rounded-xl font-semibold overflow-hidden transition-all duration-300 {{ $mkActive ? 'bg-purple-50 text-purple-600' : 'text-slate-600 hover:bg-slate-50 hover:text-purple-600' }}">
                    <i class="text-xl shrink-0 {{ $mkActive ? 'ri-book-open-fill text-purple-600' : 'ri-book-open-line text-slate-400' }}"></i>
                    <span class="ml-3 max-w-[200px] whitespace-nowrap overflow-hidden transition-all duration-300 hideable-text" :class="!isSidebarOpen ? '!max-w-0 opacity-0 !ml-0' : 'opacity-100'">Data Matakuliah</span>
                </a>
    </div>
</aside>