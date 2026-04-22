<x-guest-layout>
    <div class="min-h-screen relative flex items-center justify-center bg-slate-50 overflow-hidden py-12 px-4 sm:px-6 lg:px-8">
        <!-- Abstract Liquid Blobs/Ornaments -->
        <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] rounded-full bg-purple-300 mix-blend-multiply filter blur-3xl opacity-50 animate-pulse" style="animation-duration: 8s;"></div>
        <div class="absolute top-[20%] right-[-10%] w-[400px] h-[400px] rounded-full bg-purple-300 mix-blend-multiply filter blur-3xl opacity-50 animate-pulse" style="animation-duration: 10s;"></div>
        <div class="absolute bottom-[-20%] left-[20%] w-[600px] h-[600px] rounded-full bg-pink-300 mix-blend-multiply filter blur-3xl opacity-50 animate-pulse" style="animation-duration: 12s;"></div>

        <div class="max-w-md w-full relative z-10 glass-panel rounded-3xl p-8 sm:p-10">
            
            @if (session('status'))
                <!-- ================= SUCCESS STATE ================= -->
                <div class="text-center py-4">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-emerald-100 text-emerald-500 mb-6 shadow-lg shadow-emerald-500/20">
                        <i class="ri-mail-check-fill text-4xl"></i>
                    </div>
                    <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight mb-4">Email Terkirim!</h2>
                    <p class="text-slate-500 text-sm font-medium leading-relaxed mb-8">
                        Kami telah mengirimkan instruksi pemulihan ke alamat email Anda. Silakan periksa kotak masuk (atau folder spam).
                    </p>
                    
                    <a href="{{ route('login') }}" class="w-full flex justify-center items-center py-3.5 px-4 rounded-xl shadow-lg shadow-purple-600/20 bg-purple-600 text-sm font-bold text-white hover:bg-slate-900 transition-all hover:-translate-y-0.5">
                        <i class="ri-arrow-left-line mr-2"></i> Kembali ke Login
                    </a>
                </div>
            @else
                <!-- ================= ALAMAT EMAIL FORM ================= -->
                <div class="text-center mb-8">
                    <img src="{{ asset('images/logo.png') }}" class="w-20 h-20 drop-shadow-xl mx-auto mb-5 rounded-2xl object-cover" alt="Academika Logo" />
                    <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Lupa Sandi?</h2>
                    <p class="text-slate-500 mt-3 text-sm font-medium leading-relaxed">
                       Cukup ketik alamat email terdaftar Anda dan kami akan mengirimkan tautan untuk membuat kata sandi baru.
                    </p>
                </div>

                <form method="POST" action="{{ route('password.email') }}" class="space-y-6" x-data="{ loading: false }" @submit="loading = true">
                    @csrf
                    
                    <div>
                        <label for="email" class="block text-sm font-bold text-slate-700 mb-2">Alamat Email</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                <i class="ri-mail-line text-lg"></i>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="Masukkan email Anda"
                                oninvalid="this.setCustomValidity(this.validity.valueMissing ? 'Harap isi kolom Alamat Email terlebih dahulu!' : 'Format penulisan email salah.')" oninput="this.setCustomValidity('')"
                                class="block w-full pl-11 pr-4 py-3 bg-white/60 border rounded-xl transition-all font-medium text-slate-800 placeholder-slate-400 @error('email') border-red-500 ring-2 ring-red-100 animate-shake focus:ring-red-500 @else border-slate-200 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 @enderror">
                        </div>
                        @error('email') 
                            @php
                                $customMessage = $message;
                                if ($message === 'We can\'t find a user with that email address.') {
                                    $customMessage = 'Email tidak terdaftar atau tidak ditemukan.';
                                }
                            @endphp
                            <span class="text-red-500 text-xs font-bold mt-1 block">{{ $customMessage }}</span> 
                        @enderror
                    </div>

                    <button type="submit" :disabled="loading" class="w-full flex justify-center items-center py-3.5 px-4 rounded-xl shadow-lg shadow-purple-600/20 bg-purple-600 text-sm font-bold text-white hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all hover:-translate-y-0.5 disabled:opacity-75 disabled:cursor-not-allowed">
                        <span x-show="!loading" class="flex items-center">
                            Kirim Link Reset Sandi
                            <i class="ri-send-plane-fill ml-2"></i>
                        </span>
                        <span x-show="loading" x-cloak class="flex items-center">
                            <i class="ri-loader-4-line animate-spin mr-2 text-lg"></i>
                            Memproses...
                        </span>
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-slate-200/60 text-center">
                    <a href="{{ route('login') }}" class="text-slate-500 text-sm font-bold hover:text-purple-600 transition flex items-center justify-center gap-1">
                        <i class="ri-arrow-left-s-line"></i> Kembali ke Login
                    </a>
                </div>
            @endif

        </div>
    </div>
</x-guest-layout>
