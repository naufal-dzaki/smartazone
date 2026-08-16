@extends('main-layout')

@section('content')
<div class="bg-white min-h-screen font-sans text-neutral-900 pb-32">
    <div class="bg-[#1B4965] px-6 pt-16 pb-12 rounded-b-[2.5rem] shadow-xl relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
        <div class="relative z-10 text-center mt-4">
            <h1 class="text-3xl font-medium tracking-tight text-white mb-2">Selesaikan Pembayaran</h1>
            <p class="text-sm text-white/70 font-medium">Booking ID: #BRO-2025-{{ str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}</p>
        </div>
    </div>

    <div class="px-6 -mt-8 relative z-20">
        <div class="bg-white rounded-3xl border border-neutral-200 p-6 shadow-lg max-w-sm mx-auto text-center space-y-6">

            <div class="space-y-1">
                <p class="text-[10px] text-neutral-400 font-bold uppercase tracking-widest">Total Pembayaran</p>
                <p class="text-3xl font-bold text-[#1B4965]">Rp {{ number_format($totalPrice, 0, ',', '.') }}</p>
            </div>

            <div class="border-y border-neutral-100 py-6">
                <p class="text-xs text-neutral-500 mb-4">Scan QRIS di bawah ini menggunakan aplikasi M-Banking atau e-Wallet Anda (Gopay, OVO, Dana, dll).</p>

                <div class="w-48 h-48 mx-auto bg-neutral-50 rounded-2xl border border-neutral-200 p-2 shadow-sm">
                    <img src="{{ asset('assets/img/qris.jpg') }}" alt="QRIS Payment" class="w-full h-full object-contain rounded-xl">
                </div>
            </div>

            <div class="space-y-3">
                <p class="text-[10px] text-neutral-400 font-bold uppercase tracking-widest">Sudah Membayar?</p>

                @php
                    $waNumber = "62895413215176";
                    $waText = urlencode("Halo Admin Smartazone,\n\nSaya ingin konfirmasi pembayaran untuk:\nBooking ID: #BRO-2025-" . str_pad($booking->id, 3, '0', STR_PAD_LEFT) . "\nGunung: " . $booking->mountain_name . "\nTotal: Rp " . number_format($totalPrice, 0, ',', '.') . "\n\nBerikut saya lampirkan bukti transfernya.");
                @endphp
                <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}" target="_blank"
                    class="w-full bg-[#25D366] text-white font-bold py-4 px-6 rounded-full transition-all hover:bg-[#1DA851] hover:shadow-lg flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z"/>
                    </svg>
                    <span class="text-xs uppercase tracking-widest">Konfirmasi via WA</span>
                </a>

                <a href="{{ route('booking-history') }}" class="block w-full py-4 text-neutral-500 text-xs font-bold uppercase tracking-widest hover:text-neutral-900 transition-colors">
                    Nanti Saja (Cek Riwayat)
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
