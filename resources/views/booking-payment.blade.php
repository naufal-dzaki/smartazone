@extends('main-layout')

@section('content')
    <div class="bg-gray-50 min-h-screen font-sans text-gray-900 pb-32">

        <!-- HEADER SECTION -->
        <section class="bg-[#1B4965] px-5 pb-14 pt-24 text-white sm:px-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
            <div class="mx-auto max-w-6xl relative z-10 animate-enter">
                <button onclick="window.history.back()" class="mb-6 inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 transition-all border border-white/20 backdrop-blur-md text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.5" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <p class="mb-3 text-sm font-bold uppercase tracking-[.2em] text-white/60">Pembayaran Booking</p>
                <h1 class="font-serif text-4xl font-bold sm:text-5xl">Selesaikan Pembayaran</h1>
            </div>
        </section>

        <!-- MAIN PAYMENT CONTENT -->
        <div class="mx-auto max-w-6xl px-5 py-10 sm:px-8">
            <div class="grid gap-6 lg:grid-cols-[1fr_.8fr] items-start">
                
                <section class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100 sm:p-8 text-center opacity-0 animate-enter" style="animation-delay: 0.1s">
                    <div class="mx-auto flex w-16 h-16 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 mb-6">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                    </div>
                    
                    <h2 class="text-2xl font-bold text-gray-900">Scan QRIS untuk membayar</h2>
                    <p class="mt-2 text-sm text-gray-500">Pastikan nominal yang dimasukkan sesuai tagihan di bawah.</p>
                    
                    <div class="mx-auto mt-7 flex aspect-square max-w-[280px] items-center justify-center rounded-3xl border border-gray-100 bg-white p-4 shadow-inner">
                        <img src="{{ asset('assets/img/qris.jpg') }}" alt="QRIS Payment" class="w-full h-full object-contain rounded-xl">
                    </div>
                    
                    <div class="mt-8 space-y-2">
                        <p class="text-sm font-bold uppercase tracking-widest text-gray-400">Total Tagihan</p>
                        <p class="font-serif text-5xl font-bold text-[#1B4965]">Rp {{ number_format($totalPrice, 0, ',', '.') }}</p>
                    </div>

                    <a href="{{ asset('assets/img/qris.jpg') }}" download="QRIS-SmartAzone.jpg" class="mt-8 inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-6 py-3 text-sm font-bold text-gray-700 shadow-sm hover:-translate-y-0.5 hover:bg-gray-50 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" /></svg>
                        Unduh QRIS
                    </a>
                </section>

                <div class="flex flex-col gap-6 opacity-0 animate-enter" style="animation-delay: 0.2s">
                    
                    <section class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100 sm:p-8">
                        <h2 class="text-xl font-bold text-gray-900">Ringkasan Pesanan</h2>
                        <div class="mt-6 flex flex-col gap-5 text-sm">
                            <div>
                                <span class="text-gray-500 uppercase tracking-wider text-[10px] font-bold">Booking ID</span>
                                <p class="font-bold text-gray-900 text-base mt-1">#BRO-2025-{{ str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500 uppercase tracking-wider text-[10px] font-bold">Tujuan Gunung</span>
                                <p class="font-bold text-gray-900 mt-1">{{ $booking->mountain_name }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500 uppercase tracking-wider text-[10px] font-bold">Jadwal Pendakian</span>
                                <p class="font-bold text-gray-900 mt-1">
                                    {{ \Carbon\Carbon::parse($booking->hike_date)->format('d M Y') }} - 
                                    {{ \Carbon\Carbon::parse($booking->return_date)->format('d M Y') }}
                                </p>
                            </div>
                            <div>
                                <span class="text-gray-500 uppercase tracking-wider text-[10px] font-bold">Jumlah Tim</span>
                                <p class="font-bold text-gray-900 mt-1">{{ $booking->team_size }} Pendaki</p>
                            </div>
                        </div>
                    </section>

                    <section class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100 sm:p-8">
                        <h2 class="text-xl font-bold text-gray-900">Cara Pembayaran</h2>
                        <ol class="mt-5 flex flex-col gap-4 text-sm text-gray-600">
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span>Buka aplikasi e-Wallet atau M-Banking (Gopay, OVO, Dana, BCA, dll).</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span>Scan QRIS dan <strong>ketikkan manual</strong> nominal tagihan di atas.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <span>Selesaikan pembayaran, lalu wajib konfirmasi ke Admin via WhatsApp.</span>
                            </li>
                        </ol>

                        @php
                            $waNumber = "62895413215176";
                            $waText = "Halo Admin SmartAzone,\n\nSaya ingin konfirmasi pembayaran untuk:\nBooking ID: #BRO-2025-" . str_pad($booking->id, 3, '0', STR_PAD_LEFT) . "\nGunung: " . $booking->mountain_name . "\nTotal: Rp " . number_format($totalPrice, 0, ',', '.') . "\n\nBerikut saya lampirkan bukti transfernya.";
                        @endphp

                        <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode($waText) }}" target="_blank" rel="noreferrer" 
                           class="mt-8 flex items-center justify-center gap-2.5 rounded-xl bg-green-500 px-5 py-4 text-sm font-bold text-white shadow-lg shadow-green-500/30 hover:-translate-y-0.5 hover:bg-green-600 transition-all uppercase tracking-widest">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z"/>
                            </svg>
                            Konfirmasi via WhatsApp
                        </a>

                        <a href="{{ route('booking-history') }}" class="mt-4 block text-center text-sm font-bold text-gray-400 hover:text-gray-900 transition-colors">
                            Nanti Saja (Cek Riwayat)
                        </a>
                    </section>
                </div>
                
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if(typeof gsap !== 'undefined') {
                gsap.to(".animate-enter", { y: 0, opacity: 1, duration: 0.8, stagger: 0.1, ease: "power2.out" });
            }
        });
    </script>
    <style> .animate-enter { transform: translateY(20px); } </style>
    @endpush
@endsection