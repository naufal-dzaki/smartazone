@extends('main-layout')

@section('content')
    <div class="bg-gray-50 min-h-screen font-sans text-gray-900 pb-32">

        <!-- HEADER SECTION -->
        <section class="bg-[#1B4965] px-5 pb-14 pt-24 text-white sm:px-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
            <div class="mx-auto max-w-6xl relative z-10 animate-enter">
                <p class="mb-3 text-sm font-bold uppercase tracking-[.2em] text-white/60">Akun Pendaki</p>
                <h1 class="font-serif text-4xl font-bold sm:text-5xl">Profil Saya</h1>
            </div>
        </section>

        <!-- MAIN PROFILE CONTENT -->
        <div class="mx-auto max-w-6xl px-5 py-10 sm:px-8">
            
            @guest
                <!-- GUEST PROMPT -->
                <div class="flex flex-col items-center justify-center min-h-[40vh] mt-8 text-center opacity-0 animate-enter" style="animation-delay: 0.1s">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Akses Diperlukan</h2>
                    <p class="text-sm text-gray-500 mb-8 max-w-xs mx-auto leading-relaxed">Silakan masuk atau daftar untuk melihat profil Anda dan mengelola pemesanan.</p>
                    <div class="flex flex-col gap-3 w-full max-w-xs">
                        <a href="{{ route('auth') }}" class="w-full py-3.5 px-8 bg-[#1B4965] text-white text-sm font-bold uppercase tracking-wider rounded-xl hover:bg-[#153a51] transition-colors shadow-lg">Masuk</a>
                        <a href="{{ route('auth') }}" class="w-full py-3.5 px-8 bg-white text-[#1B4965] border border-gray-200 text-sm font-bold uppercase tracking-wider rounded-xl hover:bg-gray-50 transition-colors">Daftar</a>
                    </div>
                </div>
            @endguest

            @auth
                <div class="grid gap-6 lg:grid-cols-[.8fr_1.2fr] opacity-0 animate-enter" style="animation-delay: 0.1s">
                    
                    <!-- KIRI: Foto & Identitas Singkat -->
                    <section class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100 sm:p-8 flex flex-col items-center text-center">
                        <div class="flex w-24 h-24 items-center justify-center rounded-full bg-[#1B4965] text-3xl font-bold text-white shadow-lg">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <h2 class="mt-5 text-2xl font-bold text-gray-900">{{ Auth::user()->name }}</h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Bergabung sejak {{ $user?->created_at ? $user->created_at->format('F Y') : '-' }}
                        </p>
                        <a href="{{ route('profile.edit') }}" class="mt-6 flex items-center gap-2 rounded-xl border border-gray-200 px-5 py-3 text-sm font-bold text-gray-700 hover:bg-gray-50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg> 
                            Edit Profile
                        </a>
                    </section>

                    <section class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100 sm:p-8">
                        <h2 class="text-xl font-bold text-gray-900">Informasi Pribadi</h2>
                        <div class="mt-8 grid gap-8 sm:grid-cols-2">
                            
                            <!-- Email -->
                            <div class="flex gap-4">
                                <span class="text-[#1B4965] bg-[#1B4965]/10 p-2.5 rounded-xl h-fit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </span>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Email</p>
                                    <p class="mt-1 font-medium text-gray-900 truncate">{{ $user->email ?? 'Belum diisi' }}</p>
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="flex gap-4">
                                <span class="text-[#1B4965] bg-[#1B4965]/10 p-2.5 rounded-xl h-fit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                </span>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Nomor Telepon</p>
                                    <p class="mt-1 font-medium text-gray-900">{{ $user->phone ?? 'Belum diisi' }}</p>
                                </div>
                            </div>

                            <!-- NIK -->
                            <div class="flex gap-4">
                                <span class="text-[#1B4965] bg-[#1B4965]/10 p-2.5 rounded-xl h-fit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5zm6-10.125a1.875 1.875 0 11-3.75 0 1.875 1.875 0 013.75 0zm1.294 6.336a6.721 6.721 0 01-3.17.789 6.721 6.721 0 01-3.168-.789 3.376 3.376 0 016.338 0z"/></svg>
                                </span>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-gray-400">NIK (KTP)</p>
                                    @php
                                        $nik = $user->nik;
                                        $maskedNik = $nik ? substr($nik, 0, 4) . str_repeat('•', max(0, strlen($nik) - 8)) . substr($nik, -4) : 'Belum diisi';
                                    @endphp
                                    <p class="mt-1 font-medium text-gray-900">{{ $maskedNik }}</p>
                                </div>
                            </div>

                            <div class="flex gap-4">
                                <span class="text-red-600 bg-red-50 p-2.5 rounded-xl h-fit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                </span>
                                <div>
                                    <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Kontak Darurat</p>
                                    <p class="mt-1 font-medium text-gray-900 truncate">{{ $user->emergency_contact ?? 'Belum diisi' }}</p>
                                </div>
                            </div>

                        </div>
                    </section>

                    <section class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100 sm:p-8 lg:col-span-2 opacity-0 animate-enter" style="animation-delay: 0.2s">
                        <h2 class="text-xl font-bold text-gray-900">Menu Akun</h2>
                        <div class="mt-6 grid gap-4 sm:grid-cols-3">
                            
                            <a href="/booking-history" class="flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-4 text-sm font-semibold text-gray-700 hover:border-[#1B4965] hover:text-[#1B4965] hover:bg-blue-50/50 transition-all">
                                <svg class="w-5 h-5 text-[#1B4965]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Riwayat Pemesanan
                            </a>
                            
                            <a href="{{ route('help-support') }}" class="flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-4 text-sm font-semibold text-gray-700 hover:border-[#1B4965] hover:text-[#1B4965] hover:bg-blue-50/50 transition-all">
                                <svg class="w-5 h-5 text-[#1B4965]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Bantuan & Dukungan
                            </a>
                            
                            <form action="{{ route('logout') }}" method="POST" class="m-0 h-full">
                                @csrf
                                <button type="submit" class="flex w-full h-full items-center justify-center gap-2 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-bold text-red-600 hover:bg-red-100 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                                    Keluar Akun
                                </button>
                            </form>
                            
                        </div>
                    </section>

                </div>
            @endauth
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener("DOMContentLoaded", (event) => {
                if(typeof gsap !== 'undefined') {
                    gsap.to(".animate-enter", { y: 0, opacity: 1, duration: 0.6, stagger: 0.1, ease: "power2.out" });
                }
            });
        </script>
        <style>
            .animate-enter { transform: translateY(20px); }
        </style>
    @endpush
@endsection