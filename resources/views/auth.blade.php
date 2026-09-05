@extends('main-layout')

@section('content')
    <div class="bg-gray-50 min-h-screen font-sans text-gray-900 pb-32">
        
        <!-- WRAPPER UTAMA (Memastikan Header & Card sejajar dan berada persis di tengah) -->
        <div class="w-full max-w-5xl mx-auto px-5 sm:px-8 pt-24">
            
            <!-- Header (Link Kembali) -->
            <div class="flex items-center justify-between mb-6 opacity-0 animate-enter">
                <a href="/" class="flex items-center gap-2 text-sm font-bold text-gray-500 transition hover:text-[#1B4965]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg> 
                    Kembali ke beranda
                </a>
            </div>

            <!-- MAIN AUTH CARD -->
            <div class="w-full overflow-hidden rounded-[2rem] border border-gray-100 bg-white shadow-2xl shadow-gray-900/5 lg:grid lg:grid-cols-[.85fr_1.15fr] opacity-0 animate-enter" style="animation-delay: 0.1s">
                
                <!-- LEFT COLUMN (Hero Image) -->
                <section class="relative hidden overflow-hidden bg-[#1B4965] p-10 text-white lg:flex lg:flex-col lg:justify-between">
                    <!-- Background Image Overlay -->
                    <div class="absolute inset-0 bg-cover bg-center opacity-20" style="background-image: url('{{ asset('assets/img/backgrounds/bukit-premium.webp') }}')"></div>
                    <div class="absolute inset-0 bg-gradient-to-b from-[#1B4965]/50 to-[#1B4965]/90"></div>
                    
                    <div class="relative z-10">
                        <p class="text-sm font-bold uppercase tracking-[.2em] text-white/60">Portal Pendaki</p>
                        <h1 class="mt-6 font-serif text-5xl font-bold leading-tight">Satu akun untuk setiap perjalanan.</h1>
                        <p class="mt-6 max-w-sm leading-relaxed text-white/80">Kelola booking, simpan data pendaki, dan dapatkan informasi pendakian SmartAzone dengan lebih mudah.</p>
                    </div>
                    
                    <div class="relative z-10 flex items-center gap-3 text-sm font-medium text-white/80">
                        <svg class="w-6 h-6 text-[#FFD166]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                        Data akun aman dan tersinkronisasi
                    </div>
                </section>

                <!-- RIGHT COLUMN (Forms) -->
                <section class="p-6 sm:p-12 relative bg-white">
                    
                    <div class="mb-8">
                        <p class="text-xs font-bold uppercase tracking-[.18em] text-[#1B4965]" id="formEyebrow">Selamat datang</p>
                        <h2 class="mt-2 font-serif text-3xl sm:text-4xl font-bold text-gray-900" id="formTitle">Masuk ke akun</h2>
                        <p class="mt-3 text-sm text-gray-500" id="formSubtitle">Lanjutkan perjalanan pendakianmu bersama kami.</p>
                    </div>

                    <!-- Global Errors -->
                    @if ($errors->any())
                        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-600 flex items-start gap-2">
                            <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <ul class="list-disc list-inside">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- TABS SWITCHER -->
                    <div class="mb-8 grid grid-cols-2 rounded-xl bg-gray-100 p-1.5 relative">
                        <button type="button" onclick="switchTab('login')" id="tabLoginBtn" class="relative z-10 rounded-lg px-4 py-3 text-sm font-bold transition-all text-[#1B4965]">
                            Login
                        </button>
                        <button type="button" onclick="switchTab('register')" id="tabRegisterBtn" class="relative z-10 rounded-lg px-4 py-3 text-sm font-bold transition-all text-gray-500 hover:text-gray-900">
                            Register
                        </button>
                        <div id="tabBg" class="absolute top-1.5 left-1.5 bottom-1.5 w-[calc(50%-6px)] bg-white rounded-lg shadow-sm transition-transform duration-300 ease-out"></div>
                    </div>

                    <!-- LOGIN FORM -->
                    <form id="loginForm" method="POST" action="{{ route('auth.login') }}" class="flex flex-col gap-5">
                        @csrf
                        <label class="flex flex-col gap-2 text-sm font-semibold text-gray-700">
                            Email
                            <input required type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" 
                                class="rounded-xl border border-gray-200 bg-white px-4 py-3.5 font-normal outline-none transition placeholder:text-gray-400 focus:border-[#1B4965] focus:ring-2 focus:ring-[#1B4965]/20" />
                        </label>
                        <label class="flex flex-col gap-2 text-sm font-semibold text-gray-700">
                            Password
                            <div class="relative">
                                <input required type="password" name="password" id="loginPassword" placeholder="••••••••" minlength="6" 
                                    class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3.5 pr-12 font-normal outline-none transition placeholder:text-gray-400 focus:border-[#1B4965] focus:ring-2 focus:ring-[#1B4965]/20" />
                                <button type="button" onclick="togglePassword('loginPassword')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors focus:outline-none">
                                    <svg class="w-5 h-5 eye-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    <svg class="w-5 h-5 eye-off-icon hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                                </button>
                            </div>
                        </label>
                        <div class="flex justify-between items-center mt-1">
                            <label class="flex items-center gap-2 cursor-pointer group">
                                <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-[#1B4965] focus:ring-[#1B4965]/20 transition-colors">
                                <span class="text-sm font-medium text-gray-500 group-hover:text-gray-700">Ingat saya</span>
                            </label>
                            <a href="#" class="text-sm font-bold text-[#1B4965] hover:text-[#153a51]">Lupa password?</a>
                        </div>
                        
                        <button type="submit" class="mt-4 rounded-xl bg-[#1B4965] px-5 py-4 text-sm font-bold text-white shadow-lg shadow-[#1B4965]/20 transition-all hover:-translate-y-0.5 hover:bg-[#153a51]">
                            Masuk Sekarang
                        </button>
                        
                        <p class="mt-4 text-center text-sm text-gray-500">
                            Belum punya akun? <button type="button" onclick="switchTab('register')" class="font-bold text-[#1B4965] hover:underline">Daftar di sini</button>
                        </p>
                    </form>

                    <!-- REGISTER FORM -->
                    <form id="registerForm" method="POST" action="{{ route('auth.register') }}" class="hidden flex-col gap-5">
                        @csrf
                        <input type="hidden" name="user_type" value="pendaki" />
                        
                        <label class="flex flex-col gap-2 text-sm font-semibold text-gray-700">
                            Nama lengkap
                            <input required type="text" name="name" value="{{ old('name') }}" placeholder="Sesuai identitas KTP" 
                                class="rounded-xl border border-gray-200 bg-white px-4 py-3.5 font-normal outline-none transition placeholder:text-gray-400 focus:border-[#1B4965] focus:ring-2 focus:ring-[#1B4965]/20" />
                        </label>
                        <label class="flex flex-col gap-2 text-sm font-semibold text-gray-700">
                            Email
                            <input required type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" 
                                class="rounded-xl border border-gray-200 bg-white px-4 py-3.5 font-normal outline-none transition placeholder:text-gray-400 focus:border-[#1B4965] focus:ring-2 focus:ring-[#1B4965]/20" />
                        </label>
                        <label class="flex flex-col gap-2 text-sm font-semibold text-gray-700">
                            Nomor telepon
                            <input required type="tel" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx" 
                                class="rounded-xl border border-gray-200 bg-white px-4 py-3.5 font-normal outline-none transition placeholder:text-gray-400 focus:border-[#1B4965] focus:ring-2 focus:ring-[#1B4965]/20" />
                        </label>
                        <label class="flex flex-col gap-2 text-sm font-semibold text-gray-700">
                            Password
                            <div class="relative">
                                <input required type="password" name="password" id="registerPassword" placeholder="Minimal 6 karakter" minlength="6" 
                                    class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3.5 pr-12 font-normal outline-none transition placeholder:text-gray-400 focus:border-[#1B4965] focus:ring-2 focus:ring-[#1B4965]/20" />
                                <button type="button" onclick="togglePassword('registerPassword')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition-colors focus:outline-none">
                                    <svg class="w-5 h-5 eye-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    <svg class="w-5 h-5 eye-off-icon hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                                </button>
                            </div>
                        </label>

                        <button type="submit" class="mt-4 rounded-xl bg-[#1B4965] px-5 py-4 text-sm font-bold text-white shadow-lg shadow-[#1B4965]/20 transition-all hover:-translate-y-0.5 hover:bg-[#153a51]">
                            Buat Akun Baru
                        </button>
                        
                        <p class="mt-4 text-center text-sm text-gray-500">
                            Sudah punya akun? <button type="button" onclick="switchTab('login')" class="font-bold text-[#1B4965] hover:underline">Masuk di sini</button>
                        </p>
                    </form>

                </section>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function switchTab(tabName) {
                const loginForm = document.getElementById('loginForm');
                const registerForm = document.getElementById('registerForm');
                const btnLogin = document.getElementById('tabLoginBtn');
                const btnRegister = document.getElementById('tabRegisterBtn');
                const tabBg = document.getElementById('tabBg');
                
                const title = document.getElementById('formTitle');
                const subtitle = document.getElementById('formSubtitle');
                const eyebrow = document.getElementById('formEyebrow');

                if (tabName === 'login') {
                    eyebrow.textContent = "Selamat datang";
                    title.textContent = "Masuk ke akun";
                    subtitle.textContent = "Lanjutkan perjalanan pendakianmu bersama kami.";
                    
                    loginForm.classList.remove('hidden');
                    loginForm.classList.add('flex');
                    registerForm.classList.add('hidden');
                    registerForm.classList.remove('flex');
                    
                    tabBg.style.transform = 'translateX(0)';
                    
                    btnLogin.classList.replace('text-gray-500', 'text-[#1B4965]');
                    btnRegister.classList.replace('text-[#1B4965]', 'text-gray-500');
                } else {
                    eyebrow.textContent = "Bergabung sekarang";
                    title.textContent = "Buat akun baru";
                    subtitle.textContent = "Daftar untuk mulai melakukan booking pendakian.";
                    
                    registerForm.classList.remove('hidden');
                    registerForm.classList.add('flex');
                    loginForm.classList.add('hidden');
                    loginForm.classList.remove('flex');
                    
                    tabBg.style.transform = 'translateX(100%)';
                    
                    btnRegister.classList.replace('text-gray-500', 'text-[#1B4965]');
                    btnLogin.classList.replace('text-[#1B4965]', 'text-gray-500');
                }
            }

            function togglePassword(inputId) {
                const input = document.getElementById(inputId);
                const btn = input.nextElementSibling;
                const eyeIcon = btn.querySelector('.eye-icon');
                const eyeOffIcon = btn.querySelector('.eye-off-icon');

                if (input.type === 'password') {
                    input.type = 'text';
                    eyeIcon.classList.add('hidden');
                    eyeOffIcon.classList.remove('hidden');
                } else {
                    input.type = 'password';
                    eyeIcon.classList.remove('hidden');
                    eyeOffIcon.classList.add('hidden');
                }
            }

            document.addEventListener("DOMContentLoaded", () => {
                if(typeof gsap !== 'undefined') {
                    gsap.to(".animate-enter", { y: 0, opacity: 1, duration: 0.8, stagger: 0.1, ease: "power2.out" });
                }

                @if(old('name') || old('phone') || $errors->has('name') || $errors->has('phone'))
                    switchTab('register');
                @endif
            });
        </script>
        <style>
            .animate-enter { transform: translateY(20px); }
        </style>
    @endpush
@endsection