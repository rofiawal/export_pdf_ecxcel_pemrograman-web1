<x-app-layout>
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
        <div class="max-w-xl">
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Kurikulum Matakuliah</h1>
            <p class="text-slate-500 text-sm mt-1 font-medium leading-relaxed">Kelola kurikulum, bobot SKS, dan pemetaan mata kuliah tiap jurusan.</p>
        </div>
        <div class="flex flex-wrap sm:flex-nowrap items-center gap-3 shrink-0 w-full md:w-auto justify-start md:justify-end">
            <a href="{{ route('matakuliah.print') }}" target="_blank"
                class="inline-flex items-center justify-center py-3 px-5 rounded-2xl bg-red-50 hover:bg-red-600 text-red-600 hover:text-white font-bold border border-red-200/60 text-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-red-600/20 active:scale-95 shrink-0">
                <i class="ri-file-pdf-fill mr-2 text-lg"></i> Export PDF
            </a>
            <a href="{{ route('matakuliah.export-excel') }}" target="_blank"
                class="inline-flex items-center justify-center py-3 px-5 rounded-2xl bg-emerald-50 hover:bg-emerald-600 text-emerald-600 hover:text-white font-bold border border-emerald-200/60 text-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-emerald-600/20 active:scale-95 shrink-0">
                <i class="ri-file-excel-fill mr-2 text-lg"></i> Export Excel
            </a>
            <button @click.prevent="openFormModal('{{ route('matakuliah.create') }}', 'Tambah Matakuliah')"
                class="inline-flex items-center justify-center py-3 px-6 rounded-2xl bg-purple-600 hover:bg-slate-900 text-white font-bold shadow-xl shadow-purple-600/20 transition-all duration-300 hover:-translate-y-0.5 active:scale-95 shrink-0">
                <i class="ri-add-line mr-2 text-xl"></i> Tambah Matakuliah
            </button>
        </div>
    </div>
    <!-- Alert Success -->
    @if (session('success'))
        <div x-data="{ show: true }" x-show="show"
            class="mb-8 p-4 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center justify-between gap-3 text-emerald-800 animate-in fade-in slide-in-from-top-4 duration-500 shadow-sm shadow-emerald-100/50">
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
            class="mb-8 p-4 rounded-2xl bg-red-50 border border-red-100 flex items-start justify-between gap-3 text-red-800 animate-in fade-in slide-in-from-top-4 duration-500 shadow-sm shadow-red-100/50">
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


    <!-- Data Table Card -->
    <div class="bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-100 overflow-hidden"
        x-data="{
            search(query) {
                let url = new URL(window.location.href);
                url.searchParams.set('search', query);
                url.searchParams.set('page', 1);
                
                fetch(url, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(response => response.text())
                .then(html => {
                    let parser = new DOMParser();
                    let doc = parser.parseFromString(html, 'text/html');
                    let newTable = doc.getElementById('data-table');
                    if (newTable) {
                        document.getElementById('data-table').innerHTML = newTable.innerHTML;
                    }
                    window.history.replaceState(null, '', url);
                });
            }
         }">

        <!-- Table Toolbar -->
        <div class="p-8 border-b border-slate-50 flex flex-col lg:flex-row justify-between items-center gap-6 bg-white">
            <div>
                <h5 class="font-extrabold text-slate-800 text-lg leading-tight">Kurikulum Matakuliah</h5>
            </div>

            <div class="w-full lg:w-96 group">
                <div class="relative">
                    <div
                        class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-purple-600 transition-colors">
                        <i class="ri-search-2-line text-lg"></i>
                    </div>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari matakuliah..."
                        @input.debounce.500ms="search($event.target.value)"
                        class="block w-full pl-12 pr-4 py-3.5 border border-slate-100 rounded-[1.25rem] leading-5 bg-slate-50/50 placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-4 focus:ring-purple-500/10 focus:border-purple-500 sm:text-sm transition-all font-semibold">
                </div>
            </div>
        </div>

        <div id="data-table">
            <div class="px-8 pt-6 pb-4">
                <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">Total
                    {{ $matakuliahs->total() }} Data
                </p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead>
                        <tr class="bg-slate-50/50">
                            <th scope="col"
                                class="px-8 py-5 text-left text-[11px] font-bold text-slate-500 uppercase tracking-[0.2em] w-20">
                                No.</th>
                            <th scope="col"
                                class="px-8 py-5 text-left text-[11px] font-bold text-slate-500 uppercase tracking-[0.2em]">
                                Nama Matakuliah</th>
                            <th scope="col"
                                class="px-8 py-5 text-center text-[11px] font-bold text-slate-500 uppercase tracking-[0.2em] w-32">
                                SKS</th>
                            <th scope="col"
                                class="px-8 py-5 text-center text-[11px] font-bold text-slate-500 uppercase tracking-[0.2em] w-64">
                                Jurusan</th>
                            <th scope="col"
                                class="px-8 py-5 text-center text-[11px] font-bold text-slate-500 uppercase tracking-[0.2em]">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-100">
                        @forelse ($matakuliahs as $index => $item)
                            <tr class="hover:bg-slate-50 transition-all duration-200 group">
                                <td class="px-8 py-6 whitespace-nowrap">
                                    <span
                                        class="text-sm font-bold text-slate-400 group-hover:text-purple-600 transition-colors">
                                        {{ $matakuliahs->firstItem() + $index }}
                                    </span>
                                </td>
                                <td class="px-8 py-6 whitespace-nowrap">
                                    <div class="text-sm font-bold text-slate-800 tracking-tight">
                                        {{ $item->nama_matakuliah }}</div>
                                </td>
                                <td class="px-8 py-6 whitespace-nowrap text-center">
                                    <span
                                        class="inline-flex items-center px-4 py-1.5 rounded-xl text-xs font-black bg-slate-100 text-slate-900 border border-slate-200 shadow-sm">
                                        {{ $item->sks }} SKS
                                    </span>
                                </td>
                                <td class="px-8 py-6 whitespace-nowrap text-center">
                                    <span
                                        class="text-sm font-bold text-slate-600 group-hover:text-purple-700 transition-colors">
                                        {{ $item->jurusan->nama_jurusan ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-8 py-6 whitespace-nowrap text-right">
                                    <div
                                        class="flex items-center justify-center gap-3 opacity-50 group-hover:opacity-100 transition-opacity">
                                        <button
                                            @click.prevent="openFormModal('{{ route('matakuliah.edit', $item->id_matakuliah) }}', 'Edit Matakuliah')"
                                            class="w-10 h-10 flex items-center justify-center rounded-xl text-purple-600 bg-purple-50 hover:bg-purple-600 hover:text-white transition-all hover:shadow-lg hover:shadow-purple-600/20 active:scale-95"
                                            title="Edit Data">
                                            <i class="ri-pencil-fill text-lg"></i>
                                        </button>
                                        <button
                                            @click.prevent="openDeleteModal('{{ route('matakuliah.destroy', $item->id_matakuliah) }}', 'Hapus Matakuliah', 'Apakah Anda yakin ingin menghapus matakuliah {{ $item->nama_matakuliah }}?')"
                                            class="w-10 h-10 flex items-center justify-center rounded-xl text-red-600 bg-red-50 hover:bg-red-600 hover:text-white transition-all hover:shadow-lg hover:shadow-red-600/20 active:scale-95"
                                            title="Hapus Data">
                                            <i class="ri-delete-bin-6-fill text-lg"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-8 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div
                                            class="w-20 h-20 rounded-[2rem] bg-slate-50 flex items-center justify-center mb-4">
                                            <i class="ri-book-3-line text-4xl text-slate-200"></i>
                                        </div>
                                        <h4 class="text-slate-900 font-bold mb-1">Data Kosong</h4>
                                        <p class="text-slate-400 text-sm font-medium">Belum ada data matakuliah yang bisa
                                            ditampilkan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination Footer -->
            <div
                class="px-8 py-6 border-t border-slate-50 bg-slate-50/30 flex flex-col md:flex-row items-center justify-between gap-4">
                <span class="text-xs text-slate-500 font-bold uppercase tracking-widest whitespace-nowrap">
                    Menampilkan <span class="text-purple-600">{{ $matakuliahs->firstItem() ?? 0 }} -
                        {{ $matakuliahs->lastItem() ?? 0 }}</span> dari {{ $matakuliahs->total() }} Data
                </span>
                <div class="flex justify-center">
                    {{ $matakuliahs->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>