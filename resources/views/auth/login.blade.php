<x-guest-layout>
    <div
        class="min-h-screen relative flex items-center justify-center bg-slate-50 overflow-hidden py-12 px-4 sm:px-6 lg:px-8">
        <!-- Abstract Liquid Blobs/Ornaments -->
        <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] rounded-full bg-purple-300 mix-blend-multiply filter blur-3xl opacity-50 animate-pulse"
            style="animation-duration: 8s;"></div>
        <div class="absolute top-[20%] right-[-10%] w-[400px] h-[400px] rounded-full bg-purple-300 mix-blend-multiply filter blur-3xl opacity-50 animate-pulse"
            style="animation-duration: 10s;"></div>
        <div class="absolute bottom-[-20%] left-[20%] w-[600px] h-[600px] rounded-full bg-pink-300 mix-blend-multiply filter blur-3xl opacity-50 animate-pulse"
            style="animation-duration: 12s;"></div>

        <div class="max-w-md w-full relative z-10 glass-panel rounded-3xl p-8 sm:p-10">
            <div class="text-center mb-8">
                <img src="{{ asset('images/logo.png') }}"
                    class="w-20 h-20 drop-shadow-xl mx-auto mb-5 rounded-2xl object-cover" alt="Academika Logo" />
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Portal Masuk</h2>
                <p class="text-slate-500 mt-2 text-sm font-medium">Sistem Manajemen Akademik</p>
            </div>

            @if (session('status'))
                <!-- Success Modal Overlay -->
                <div x-data="{ showModal: true }" 
                     x-show="showModal" 
                     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     x-cloak>
                    
                    <div class="bg-white rounded-2xl shadow-xl p-8 max-w-md w-full text-center transform transition-all relative"
                         @click.away="showModal = false"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-4 scale-95"
                         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-y-4 scale-95">
                         
                        <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full border-[4px] border-[#a5dc86] mb-6 bg-white">
                            <i class="ri-check-line text-6xl text-[#a5dc86] font-light"></i>
                        </div>
                        <h3 class="text-3xl font-semibold text-[#545454] mb-3 leading-none">Berhasil!</h3>
                        <p class="text-[#545454] mb-8 text-base">{{ session('status') }}</p>
                        
                        <button @click="showModal = false" type="button" class="inline-flex justify-center px-8 py-2.5 bg-purple-600 hover:bg-slate-900 text-white rounded-md font-bold text-lg shadow-lg shadow-purple-600/20 transition-all hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                            OK
                        </button>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6" novalidate x-data="{ loading: false }" @submit="loading = true">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-bold text-slate-700 mb-2">Email</label>
                    <div class="relative">
                        <div
                            class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <i class="ri-mail-line text-lg"></i>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            placeholder="Masukkan alamat email Anda"
                            oninvalid="this.setCustomValidity(this.validity.valueMissing ? 'Harap isi kolom Alamat Email terlebih dahulu!' : 'Format penulisan email salah.')"
                            oninput="this.setCustomValidity('')"
                            class="block w-full pl-11 pr-4 py-3 bg-white/60 border rounded-xl transition-all font-medium text-slate-800 placeholder-slate-400 @error('email') border-red-500 ring-2 ring-red-100 animate-shake focus:ring-red-500 @else border-slate-200 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @enderror">
                    </div>
                    @error('email') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password with Show/Hide toggle via AlpineJS -->
                <div x-data="{ show: false }">
                    <label for="password" class="block text-sm font-bold text-slate-700 mb-2">Kata Sandi</label>
                    <div class="relative">
                        <div
                            class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <i class="ri-lock-line text-lg"></i>
                        </div>
                        <input id="password" :type="show ? 'text' : 'password'" name="password" required
                            placeholder="Masukkan kata sandi Anda"
                            oninvalid="this.setCustomValidity('Harap isi kolom Kata Sandi terlebih dahulu!')"
                            oninput="this.setCustomValidity('')"
                            class="block w-full pl-11 pr-12 py-3 bg-white/60 border rounded-xl transition-all font-medium text-slate-800 placeholder-slate-400 @error('password') border-red-500 ring-2 ring-red-100 animate-shake focus:ring-red-500 @else border-slate-200 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @enderror">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center cursor-pointer text-slate-400 hover:text-purple-600 transition"
                            @click="show = !show">
                            <i class="text-xl" :class="{'ri-eye-off-line': show, 'ri-eye-line': !show}"></i>
                        </div>
                    </div>
                    @error('password') <span class="text-red-500 text-xs font-bold mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-end">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                            class="text-sm font-semibold text-purple-600 hover:text-purple-500 transition">Lupa kata
                            sandi?</a>
                    @endif
                </div>

                <button type="submit" :disabled="loading"
                    class="w-full flex justify-center items-center py-3.5 px-4 rounded-xl shadow-lg shadow-purple-600/20 bg-purple-600 text-sm font-bold text-white hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all hover:-translate-y-0.5 disabled:opacity-75 disabled:cursor-not-allowed">
                    <span x-show="!loading" class="flex items-center">
                        Masuk Sekarang
                        <i class="ri-arrow-right-line ml-2"></i>
                    </span>
                    <span x-show="loading" x-cloak class="flex items-center">
                        <i class="ri-loader-4-line animate-spin mr-2 text-lg"></i>
                        Memproses...
                    </span>
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-slate-200/60 text-center">
                <p class="text-slate-400 text-xs font-medium italic leading-relaxed px-4">
                    <i class="ri-information-line mr-1 text-purple-400"></i> Pendaftaran akun baru saat ini hanya dapat dilakukan melalui Administrator Sistem.
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>