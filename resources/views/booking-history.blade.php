@extends('main-layout')

@section('content')
    <div class="bg-gray-50 min-h-screen font-sans text-gray-900 pb-32">

        <!-- HEADER SECTION -->
        <section class="bg-[#1B4965] px-5 pb-14 pt-24 text-white sm:px-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
            <div class="mx-auto max-w-6xl relative z-10 animate-enter">
                <a href="/profile" class="mb-6 inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 transition-all border border-white/20 backdrop-blur-md text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.5" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <p class="mb-3 text-sm font-bold uppercase tracking-[.2em] text-white/60">Aktivitas Akun</p>
                <h1 class="font-serif text-4xl font-bold sm:text-5xl">Riwayat Pesanan</h1>
            </div>
        </section>

        <div class="mx-auto max-w-6xl px-5 py-10 sm:px-8">
            
            @php
                $totalBookings = $bookings->count();
                $completedBookings = $bookings->where('status', 'completed')->count();
                $activeBookings = $bookings->whereIn('status', ['active', 'checked_in'])->count();
            @endphp

            <!-- STATS GRID -->
            <div class="grid gap-4 sm:grid-cols-3 opacity-0 animate-enter" style="animation-delay: 0.1s">
                <section class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
                    <p class="text-sm font-bold text-gray-500 uppercase tracking-widest">Total Pesanan</p>
                    <p class="mt-2 font-serif text-4xl font-bold text-[#1B4965]">{{ $totalBookings }}</p>
                </section>
                <section class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
                    <p class="text-sm font-bold text-gray-500 uppercase tracking-widest">Pesanan Selesai</p>
                    <p class="mt-2 font-serif text-4xl font-bold text-[#1B4965]">{{ $completedBookings }}</p>
                </section>
                <section class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100">
                    <p class="text-sm font-bold text-gray-500 uppercase tracking-widest">Pesanan Aktif</p>
                    <p class="mt-2 font-serif text-4xl font-bold text-[#FFD166]">{{ $activeBookings }}</p>
                </section>
            </div>

            @guest
                <div class="flex flex-col items-center justify-center min-h-[40vh] mt-8 text-center opacity-0 animate-enter" style="animation-delay: 0.2s">
                    <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Akses Diperlukan</h2>
                    <p class="text-sm text-gray-500 mb-8 max-w-xs mx-auto leading-relaxed">Silakan masuk untuk melihat riwayat pemesanan Anda.</p>
                    <a href="{{ route('auth') }}" class="py-3.5 px-8 bg-[#1B4965] text-white text-sm font-bold uppercase tracking-wider rounded-xl hover:bg-[#153a51] transition-colors shadow-lg">Masuk</a>
                </div>
            @endguest

            @auth
                <!-- BOOKING LIST -->
                <div class="mt-8 flex flex-col gap-4">
                    @forelse ($bookings as $index => $booking)
                        @php
                            $isPending = $booking->status === 'pending';
                            $isActive = $booking->status === 'active' || $booking->status === 'checked_in';
                            $isCompleted = $booking->status === 'completed';
                            $isCancelled = $booking->status === 'cancelled';

                            $startDate = \Carbon\Carbon::parse($booking->start_time)->format('d M Y');
                            $endDate = \Carbon\Carbon::parse($booking->end_time)->format('d M Y');
                            $nights = \Carbon\Carbon::parse($booking->start_time)->diffInDays(\Carbon\Carbon::parse($booking->end_time));
                            $days = $nights + 1;
                            $durationText = $days . ' Hari ' . $nights . ' Malam';

                            $trackUrl = url('/track?code=' . $booking->qr_code);
                            $waText = "Halo! Pantau perjalanan pendakian saya di {$booking->mountain_name} secara Live.\n\nKode Tracking: *{$booking->qr_code}*\nLink: {$trackUrl}";
                            $waMessage = rawurlencode($waText);
                            
                            $statusLabel = $isPending ? 'Pending' : ($isActive ? 'Aktif' : ($isCompleted ? 'Selesai' : 'Batal'));
                        @endphp

                        <section class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between opacity-0 animate-enter" style="animation-delay: {{ $index * 0.1 + 0.2 }}s">
                            <!-- Left Info -->
                            <div>
                                <div class="flex items-center gap-3">
                                    <h2 class="text-lg font-bold text-gray-900">{{ $booking->mountain_name }}</h2>
                                    @if($isPending)
                                        <span class="rounded-full px-3 py-1 text-[10px] font-bold uppercase tracking-wider bg-orange-100 text-orange-700 border border-orange-200">Pending</span>
                                    @elseif($isActive)
                                        <span class="rounded-full px-3 py-1 text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-700 border border-emerald-200">Aktif</span>
                                    @elseif($isCompleted)
                                        <span class="rounded-full px-3 py-1 text-[10px] font-bold uppercase tracking-wider bg-gray-100 text-gray-600 border border-gray-200">Selesai</span>
                                    @else
                                        <span class="rounded-full px-3 py-1 text-[10px] font-bold uppercase tracking-wider bg-red-100 text-red-700 border border-red-200">Dibatalkan</span>
                                    @endif
                                </div>
                                <p class="mt-3 flex flex-wrap gap-4 text-sm text-gray-500">
                                    <span class="flex items-center gap-2 font-medium">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        {{ $startDate }} — {{ $endDate }}
                                    </span>
                                    <span class="flex items-center gap-1.5 font-medium">
                                        <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                                        {{ $durationText }}
                                    </span>
                                    <span class="flex items-center gap-1.5 font-medium">
                                        <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                                        {{ $booking->team_size }} pendaki
                                    </span>
                                </p>
                                <p class="mt-2 text-xs font-bold text-gray-400 uppercase tracking-widest">ID Booking: #BRO-2025-{{ str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}</p>
                            </div>

                            <!-- Right Actions -->
                            <div class="flex flex-wrap gap-3 mt-2 sm:mt-0">
                                <button onclick="openBookingDetail({{ $booking->id }}, '{{ $booking->mountain_name }}', '{{ $startDate }}', '{{ $endDate }}', '{{ $statusLabel }}', '{{ $durationText }}', {{ $booking->team_size }}, '{{ $booking->qr_code }}', '{{ $waMessage }}')" 
                                    class="flex items-center gap-2 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 px-4 py-2.5 text-xs font-bold text-gray-700 transition-colors uppercase tracking-wider">
                                    Detail <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </button>
                                
                                @if($isPending)
                                    <a href="{{ route('booking.payment', $booking->id) }}" class="flex items-center gap-2 rounded-xl bg-[#FFD166] hover:bg-[#F4C453] px-4 py-2.5 text-xs font-bold text-[#1B4965] shadow-sm transition-colors uppercase tracking-wider">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg> 
                                        Bayar
                                    </a>
                                @elseif($isActive)
                                    <a href="{{ route('booking.ticket', $booking->id) }}" target="_blank" class="flex items-center gap-2 rounded-xl bg-[#1B4965] hover:bg-[#153a51] px-4 py-2.5 text-xs font-bold text-white shadow-sm transition-colors uppercase tracking-wider">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg> 
                                        Tiket QR
                                    </a>
                                @endif
                            </div>
                        </section>
                    @empty
                        <div class="py-20 text-center opacity-0 animate-enter" style="animation-delay: 0.2s">
                            <div class="w-16 h-16 bg-white border border-gray-100 rounded-full flex items-center justify-center mx-auto mb-4 shadow-sm">
                                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-1">Belum Ada Pesanan</h3>
                            <p class="text-sm text-gray-500 mb-6">Mulai petualangan pertama Anda hari ini.</p>
                            <a href="/booking" class="inline-block px-8 py-3.5 bg-[#1B4965] text-white text-xs font-bold uppercase tracking-wider rounded-xl hover:bg-[#153a51] transition-colors shadow-lg">Pesan Sekarang</a>
                        </div>
                    @endforelse
                </div>
            @endauth
        </div>
    </div>

    <div id="bookingDetailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-gray-900/60 p-5 backdrop-blur-sm" onclick="closeBookingDetail()">
        <div class="w-full max-w-lg rounded-3xl bg-white p-8 shadow-2xl transition-all" onclick="event.stopPropagation()">
            
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Detail Booking</p>
                    <h2 id="modalMountainName" class="mt-1 text-2xl font-bold text-gray-900">Gunung Name</h2>
                </div>
                <button onclick="closeBookingDetail()" class="p-2 hover:bg-gray-100 rounded-full transition-colors text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <div class="mt-6 grid gap-4 rounded-2xl bg-gray-50 border border-gray-100 p-6 text-sm">
                <div class="flex justify-between items-center border-b border-gray-200 pb-3">
                    <span class="text-gray-500">ID Booking</span>
                    <strong class="text-gray-900" id="modalBookingId">#BRO-2025-000</strong>
                </div>
                <div class="flex justify-between items-center border-b border-gray-200 pb-3">
                    <span class="text-gray-500">Jadwal</span>
                    <strong class="text-gray-900" id="modalDateRange">DD MM YYYY - DD MM YYYY</strong>
                </div>
                <div class="flex justify-between items-center border-b border-gray-200 pb-3">
                    <span class="text-gray-500">Durasi</span>
                    <strong class="text-gray-900" id="modalDuration">0 Hari</strong>
                </div>
                <div class="flex justify-between items-center pb-1">
                    <span class="text-gray-500">Jumlah Tim</span>
                    <strong class="text-gray-900" id="modalTeamSize">0 Pendaki</strong>
                </div>
            </div>

            <div class="mt-6 text-center" id="qrContainer">
                <p class="text-[10px] text-gray-400 uppercase tracking-widest font-bold mb-3">Kode Tracking & Tiket</p>
                <div class="bg-white p-3 rounded-2xl inline-block border border-gray-200 shadow-sm">
                    <img id="modalQrImage" src="" alt="QR Code" class="w-32 h-32 object-contain mx-auto">
                    <p class="text-sm text-gray-900 font-bold font-mono mt-2 tracking-widest" id="modalQrText"></p>
                </div>
            </div>

            <div class="mt-8 flex flex-col sm:flex-row gap-3">
                <a href="#" id="waShareBtn" target="_blank" class="flex-1 flex items-center justify-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-xs font-bold text-emerald-700 transition hover:bg-emerald-100 uppercase tracking-wider">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z"/></svg> 
                    Bagikan Lacak
                </a>
                <button id="downloadTicketBtn" class="flex-1 flex items-center justify-center gap-2 rounded-xl bg-gray-900 px-5 py-3.5 text-xs font-bold text-white transition hover:bg-gray-800 shadow-md uppercase tracking-wider">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg> 
                    Unduh Tiket
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener("DOMContentLoaded", (event) => {
                if(typeof gsap !== 'undefined') {
                    gsap.to(".animate-enter", { y: 0, opacity: 1, duration: 0.6, stagger: 0.1, ease: "power2.out" });
                }
            });

            function openBookingDetail(id, name, start, end, status, durationText, teamSize, qrCode, waMessage) {
                const modal = document.getElementById('bookingDetailModal');
                const cleanId = String(id).padStart(3, '0');
                
                document.getElementById('modalMountainName').textContent = name;
                document.getElementById('modalBookingId').textContent = `#BRO-2025-${cleanId}`;
                document.getElementById('modalDateRange').textContent = `${start} — ${end}`;
                document.getElementById('modalDuration').textContent = durationText;
                document.getElementById('modalTeamSize').textContent = `${teamSize} Pendaki`;
                
                const qrText = (qrCode && qrCode !== 'null') ? qrCode : `BRO-2025-${cleanId}`;
                document.getElementById('modalQrText').textContent = qrText;
                document.getElementById('modalQrImage').src = `/booking/${id}/qr`;

                const downloadBtn = document.getElementById('downloadTicketBtn');
                const waBtn = document.getElementById('waShareBtn');
                const qrContainer = document.getElementById('qrContainer');

                downloadBtn.onclick = function() { window.open(`/booking/${id}/ticket`, '_blank'); };
                waBtn.href = `https://wa.me/?text=${waMessage}`;

                if(status === 'Pending' || status === 'Batal') {
                    qrContainer.style.display = 'none';
                    downloadBtn.style.display = 'none';
                    waBtn.style.display = 'none';
                } else {
                    qrContainer.style.display = 'block';
                    downloadBtn.style.display = 'flex';
                    waBtn.style.display = 'flex';
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }

            function closeBookingDetail() {
                const modal = document.getElementById('bookingDetailModal');
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.style.overflow = 'auto';
            }
        </script>
        <style> .animate-enter { transform: translateY(20px); } </style>
    @endpush
@endsection