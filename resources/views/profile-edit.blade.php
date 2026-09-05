@extends('main-layout')

@section('content')
    <div class="bg-gray-50 min-h-screen font-sans text-gray-900 pb-32">

        <!-- HEADER SECTION -->
        <section class="bg-[#1B4965] px-5 py-14 text-white sm:px-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
            <div class="mx-auto max-w-3xl relative z-10 animate-enter">
                <a href="{{ route('profile') }}" class="mb-6 inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 transition-all border border-white/20 backdrop-blur-md text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.5" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <p class="mb-3 text-sm font-bold uppercase tracking-[.2em] text-white/60">Akun Pendaki</p>
                <h1 class="font-serif text-4xl font-bold sm:text-5xl">Edit Profil</h1>
            </div>
        </section>

        <!-- FORM CONTENT -->
        <div class="mx-auto max-w-3xl px-5 py-10 sm:px-8 opacity-0 animate-enter" style="animation-delay: 0.1s">
            <section class="rounded-3xl bg-white p-6 shadow-sm border border-gray-100 sm:p-8">
                
                <form action="{{ route('profile.update') }}" method="POST" class="flex flex-col gap-6">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-5 sm:grid-cols-2">
                        <!-- Nama Lengkap -->
                        <div class="flex flex-col gap-2">
                            <label for="name" class="text-sm font-semibold text-gray-700">Nama lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                                class="rounded-xl border border-gray-200 bg-gray-50 px-4 py-3.5 text-sm font-medium outline-none transition focus:border-[#1B4965] focus:bg-white focus:ring-2 focus:ring-[#1B4965]/20 @error('name') border-red-300 bg-red-50 @enderror" />
                            @error('name')
                                <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="flex flex-col gap-2">
                            <label for="email" class="text-sm font-semibold text-gray-700">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                                class="rounded-xl border border-gray-200 bg-gray-50 px-4 py-3.5 text-sm font-medium outline-none transition focus:border-[#1B4965] focus:bg-white focus:ring-2 focus:ring-[#1B4965]/20 @error('email') border-red-300 bg-red-50 @enderror" />
                            @error('email')
                                <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Nomor Telepon -->
                        <div class="flex flex-col gap-2">
                            <label for="phone" class="text-sm font-semibold text-gray-700">Nomor telepon</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx"
                                class="rounded-xl border border-gray-200 bg-gray-50 px-4 py-3.5 text-sm font-medium outline-none transition focus:border-[#1B4965] focus:bg-white focus:ring-2 focus:ring-[#1B4965]/20 @error('phone') border-red-300 bg-red-50 @enderror" />
                            @error('phone')
                                <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- NIK -->
                        <div class="flex flex-col gap-2">
                            <label for="nik" class="text-sm font-semibold text-gray-700">NIK (KTP)</label>
                            <input type="number" id="nik" name="nik" value="{{ old('nik', $user->nik) }}" placeholder="16 digit NIK"
                                class="rounded-xl border border-gray-200 bg-gray-50 px-4 py-3.5 text-sm font-medium outline-none transition focus:border-[#1B4965] focus:bg-white focus:ring-2 focus:ring-[#1B4965]/20 @error('nik') border-red-300 bg-red-50 @enderror" />
                            @error('nik')
                                <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kontak Darurat (Full Width) -->
                        <div class="flex flex-col gap-2 sm:col-span-2">
                            <label for="emergency_contact" class="text-sm font-semibold text-gray-700">Kontak darurat</label>
                            <input type="text" id="emergency_contact" name="emergency_contact" value="{{ old('emergency_contact', $user->emergency_contact) }}" placeholder="Nama dan nomor kontak darurat"
                                class="rounded-xl border border-gray-200 bg-gray-50 px-4 py-3.5 text-sm font-medium outline-none transition focus:border-[#1B4965] focus:bg-white focus:ring-2 focus:ring-[#1B4965]/20 @error('emergency_contact') border-red-300 bg-red-50 @enderror" />
                            @error('emergency_contact')
                                <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 border-t border-gray-100 pt-6 mt-2">
                        <a href="{{ route('profile') }}" 
                            class="rounded-xl border border-gray-200 bg-white px-8 py-3.5 text-center text-sm font-bold text-gray-700 transition-colors hover:bg-gray-50">
                            Batal
                        </a>
                        <button type="submit" 
                            class="rounded-xl bg-[#1B4965] px-8 py-3.5 text-center text-sm font-bold text-white shadow-lg shadow-[#1B4965]/20 transition-all hover:-translate-y-0.5 hover:bg-[#153a51]">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>
            </section>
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
            input[type=number]::-webkit-inner-spin-button, 
            input[type=number]::-webkit-outer-spin-button { 
                -webkit-appearance: none; 
                margin: 0; 
            }
        </style>
    @endpush
@endsection