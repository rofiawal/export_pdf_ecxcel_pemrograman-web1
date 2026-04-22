<x-app-layout>
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('jurusan.index') }}" class="inline-flex items-center text-sm font-semibold text-slate-500 hover:text-purple-600 transition-colors mb-3">
                <i class="ri-arrow-left-s-line mr-1"></i> Kembali ke Data
            </a>
            <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-2">
                <i class="ri-edit-box-fill text-purple-500"></i> Edit Jurusan
            </h3>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-2xl shadow-[0_2px_10px_rgba(0,0,0,0.02)] border border-slate-100 overflow-hidden">
            <form action="{{ route('jurusan.update', $jurusan->id_jurusan) }}" method="POST" x-data="{ loading: false }" @submit="loading = true">
                @csrf
                @method('PUT')

                <div class="p-6 sm:p-8 space-y-6">
                    

                    
                    <div>
                        <label for="nama_jurusan" class="block text-sm font-bold text-slate-700 mb-2">Nama Jurusan</label>
                        <input type="text" name="nama_jurusan" id="nama_jurusan" value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}" required
                            class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:bg-white transition-colors font-medium text-slate-800">
                        @error('nama_jurusan') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="akreditasi" class="block text-sm font-bold text-slate-700 mb-2">Akreditasi</label>
                        <input type="text" name="akreditasi" id="akreditasi" value="{{ old('akreditasi', $jurusan->akreditasi) }}" required
                            class="block w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:bg-white transition-colors font-medium text-slate-800">
                        @error('akreditasi') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                </div>
                
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('jurusan.index') }}" class="px-5 py-2.5 rounded-xl font-bold text-slate-600 bg-white border border-slate-200 hover:bg-slate-100 transition-colors">Batal</a>
                    <button type="submit" :disabled="loading" class="px-6 py-2.5 rounded-xl font-bold text-white bg-purple-600 hover:bg-purple-700 shadow-lg shadow-purple-600/20 transition-all flex items-center justify-center min-w-[140px] disabled:opacity-70 disabled:cursor-not-allowed">
                        <template x-if="!loading">
                            <span class="flex items-center">
                                <i class="ri-save-3-line mr-1"></i> Perbarui Data
                            </span>
                        </template>
                        <template x-if="loading">
                            <span class="flex items-center">
                                <i class="ri-loader-4-line animate-spin mr-2 text-lg"></i> Tunggu...
                            </span>
                        </template>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
