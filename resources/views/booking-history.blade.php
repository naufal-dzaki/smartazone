@extends('main-layout')

@section('content')
    <div class="bg-white min-h-screen font-sans text-neutral-900 pb-32">
        <!-- Header - Solid Brand Color -->
        <div class="bg-[#1B4965] px-6 pt-16 pb-12 rounded-b-[2.5rem] shadow-xl shadow-[#1B4965]/10 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none">
            </div>

            <a href="/profile" class="absolute left-6 top-6 w-10 h-10 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 transition-all border border-white/20 backdrop-blur-md z-20">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.5" d="M15 19l-7-7 7-7" />
                </svg>
            </a>

            <div class="relative z-10 text-center mt-4 opacity-0 animate-enter">
                <h1 class="text-3xl font-medium tracking-tight text-white mb-2">
                    Pesanan Saya
                </h1>
                <p class="text-sm text-white/70 font-medium tracking-wide">
                    Riwayat petualangan Anda
                </p>
            </div>
        </div>

        <!-- Stats Bar -->
        <div class="px-6 -mt-8 relative z-20 opacity-0 animate-enter" style="animation-delay: 0.1s">
            <div class="bg-white rounded-2xl shadow-lg shadow-neutral-100 border border-neutral-100 p-6 flex justify-between items-center">
                @php
                    $totalBookings = $bookings->count();
                    $completedBookings = $bookings->where('status', 'completed')->count();
                    $activeBookings = $bookings->whereIn('status', ['active', 'checked_in'])->count();
                @endphp
                <div class="text-center flex-1">
                    <p class="text-2xl font-semibold text-[#1B4965]">{{ $totalBookings }}</p>
                    <p class="text-[10px] text-neutral-400 uppercase tracking-widest font-bold mt-1">Total</p>
                </div>
                <div class="w-px h-8 bg-neutral-100"></div>
                <div class="text-center flex-1">
                    <p class="text-2xl font-semibold text-[#1B4965]">{{ $completedBookings }}</p>
                    <p class="text-[10px] text-neutral-400 uppercase tracking-widest font-bold mt-1">Selesai</p>
                </div>
                <div class="w-px h-8 bg-neutral-100"></div>
                <div class="text-center flex-1">
                    <p class="text-2xl font-semibold text-[#FFD166]">{{ $activeBookings }}</p>
                    <p class="text-[10px] text-neutral-400 uppercase tracking-widest font-bold mt-1">Aktif</p>
                </div>
            </div>
        </div>

        @guest
            <div class="flex flex-col items-center justify-center min-h-[60vh] px-6 text-center">
                <div class="w-20 h-20 bg-neutral-100 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-10 h-10 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.5"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-neutral-900 mb-2">Akses Diperlukan</h2>
                <p class="text-sm text-neutral-500 mb-8 max-w-xs mx-auto leading-relaxed">
                    Silakan masuk atau daftar untuk melihat riwayat pemesanan Anda.
                </p>
                <div class="flex flex-col gap-3 w-full max-w-xs">
                    <a href="{{ route('auth') }}"
                        class="w-full py-3.5 bg-[#1B4965] text-white text-sm font-bold uppercase tracking-wider rounded-full hover:bg-[#153a51] transition-colors shadow-lg shadow-[#1B4965]/20">
                        Masuk
                    </a>
                    <a href="{{ route('auth') }}"
                        class="w-full py-3.5 bg-white text-[#1B4965] border border-[#1B4965]/20 text-sm font-bold uppercase tracking-wider rounded-full hover:bg-neutral-50 transition-colors">
                        Daftar
                    </a>
                </div>
            </div>
        @endguest

        @auth
            <!-- Booking List -->
            <div class="px-6 mt-8 space-y-6">
                @forelse ($bookings as $index => $booking)
                    @php
                        $isPending = $booking->status === 'pending';
                        $isActive = $booking->status === 'active';
                        $isCompleted = $booking->status === 'completed';
                        $isCancelled = $booking->status === 'cancelled';
                        $isCheckedIn = $booking->status === 'checked_in';

                        $startDate = \Carbon\Carbon::parse($booking->start_time)->format('d M Y');
                        $endDate = \Carbon\Carbon::parse($booking->end_time)->format('d M Y');

                        $start = \Carbon\Carbon::parse($booking->start_time);
                        $end = \Carbon\Carbon::parse($booking->end_time);
                        $nights = $start->diffInDays($end);
                        $days = $nights + 1;
                        $durationText = $days . ' Hari ' . $nights . ' Malam';

                        $trackUrl = url('/track?code=' . $booking->qr_code);
                        $waText = "Halo! Pantau perjalanan pendakian saya di {$booking->mountain_name} secara Live.\n\nKode Tracking: *{$booking->qr_code}*\nLink: {$trackUrl}";
                        $waMessage = rawurlencode($waText);
                    @endphp

                    <div class="group bg-white rounded-2xl border border-neutral-200 p-6 hover:border-[#1B4965] transition-all duration-100 opacity-0 animate-enter cursor-pointer shadow-sm hover:shadow-md"
                        style="animation-delay: {{ $index * 0.1 + 0.2 }}s;"
                        onclick="openBookingDetail({{ $booking->id }}, '{{ $booking->mountain_name }}', '{{ $startDate }}', '{{ $endDate }}', '{{ $booking->status }}', '{{ $durationText }}', {{ $booking->avg_rating ?? 0 }}, {{ $booking->team_size }}, '{{ $booking->qr_code }}')">

                        <!-- Header: Name & Status -->
                        <div class="flex justify-between items-start mb-6">
                            <div>
                                <h3 class="text-lg font-bold text-neutral-900 group-hover:text-[#1B4965] transition-colors">
                                    {{ $booking->mountain_name }}
                                </h3>
                                <p class="text-[10px] text-neutral-400 font-bold uppercase tracking-widest mt-1">
                                    Booking ID: #BRO-2025-{{ str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}
                                </p>
                            </div>
                            @if ($isPending)
                                <span class="px-3 py-1 bg-blue-50 text-blue-600 text-[10px] font-bold uppercase tracking-wider rounded-full border border-blue-200 shadow-sm">
                                    Pending
                                </span>
                            @elseif ($isActive || $isCheckedIn)
                                <span class="px-3 py-1 bg-[#FFD166]/10 text-[#FFD166] text-[10px] font-bold uppercase tracking-wider rounded-full border border-[#FFD166]/20">
                                    Aktif
                                </span>
                            @elseif ($isCompleted)
                                <span class="px-3 py-1 bg-[#1B4965]/10 text-[#1B4965] text-[10px] font-bold uppercase tracking-wider rounded-full border border-[#1B4965]/20">
                                    Selesai
                                </span>
                            @elseif ($isCancelled)
                                <span class="px-3 py-1 bg-neutral-100 text-neutral-500 text-[10px] font-bold uppercase tracking-wider rounded-full border border-neutral-200">
                                    Dibatalkan
                                </span>
                            @endif
                        </div>

                        <!-- Info Grid -->
                        <div class="grid grid-cols-3 gap-4 mb-6 border-y border-neutral-100 py-4">
                            <!-- Date -->
                            <div class="space-y-1">
                                <p class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider">Tanggal</p>
                                <p class="text-xs font-semibold text-neutral-900">{{ $startDate }}</p>
                            </div>

                            <!-- Duration -->
                            <div class="space-y-1">
                                <p class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider">Durasi</p>
                                <p class="text-xs font-semibold text-neutral-900">
                                    {{ $durationText }}
                                </p>
                            </div>

                            <!-- Team -->
                            <div class="space-y-1">
                                <p class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider">Tim</p>
                                <div class="flex items-center gap-1.5">
                                    <svg class="w-3.5 h-3.5 text-[#1B4965]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.5"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    <p class="text-xs font-semibold text-neutral-900">{{ $booking->team_size }} Pendaki</p>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex gap-3 pt-4 border-t border-neutral-100">
                            <button class="flex-1 py-2.5 bg-neutral-50 text-neutral-600 text-[10px] font-bold uppercase tracking-wider rounded-xl hover:bg-neutral-100 transition-colors"
                                onclick="event.stopPropagation(); openBookingDetail({{ $booking->id }}, '{{ $booking->mountain_name }}', '{{ $startDate }}', '{{ $endDate }}', '{{ $booking->status }}', '{{ $durationText }}', {{ $booking->avg_rating ?? 0 }}, {{ $booking->team_size }}, '{{ $booking->qr_code }}')">
                                Lihat Detail
                            </button>

                            @if ($isPending)
                                <a href="{{ route('booking.payment', $booking->id) }}"
                                    onclick="event.stopPropagation()"
                                    class="flex-1 py-2.5 bg-[#FFD166] text-[#1B4965] text-[10px] font-bold uppercase tracking-wider rounded-xl hover:bg-[#F4C453] transition-colors text-center">
                                    Selesaikan Pembayaran
                                </a>
                            @elseif ($isActive || $isCheckedIn)
                                <a href="{{ route('booking.ticket', $booking->id) }}"
                                    target="_blank"
                                    onclick="event.stopPropagation()"
                                    class="flex-1 py-2.5 bg-[#1B4965] text-white text-[10px] font-bold uppercase tracking-wider rounded-xl hover:bg-[#153a51] transition-colors text-center">
                                    Tampilkan QR Tiket
                                </a>
                            @elseif ($isCompleted)
                                <button onclick="event.stopPropagation();"
                                    class="flex-1 py-2.5 border border-neutral-200 text-neutral-400 text-[10px] font-bold uppercase tracking-wider rounded-xl cursor-default text-center">
                                    Pendakian Selesai
                                </button>
                            @endif

                            @if(!in_array($booking->status, ['pending', 'cancelled']))
                            <div class="relative group/wa inline-block" onclick="event.stopPropagation()">

                                <div class="w-32 absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover/wa:block px-3 py-2 bg-neutral-900 text-white text-xs text-center leading-relaxed rounded-md shadow-md z-10 transition-all">
                                    Bagikan kode pendakian anda.
                                    <div class="absolute top-full left-1/2 -translate-x-1/2 border-4 border-transparent border-t-neutral-900"></div>
                                </div>

                                <a href="https://wa.me/?text={{ $waMessage }}"
                                    target="_blank"
                                    class="inline-flex items-center justify-center p-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-full transition-colors">
                                    <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                    </svg>
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-20 text-center opacity-0 animate-enter" style="animation-delay: 0.2s">
                        <div class="w-16 h-16 bg-neutral-50 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-neutral-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.5"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-neutral-900 mb-1">Belum Ada Pesanan</h3>
                        <p class="text-sm text-neutral-500 mb-6">Mulai petualangan pertama Anda hari ini.</p>
                        <a href="/booking"
                            class="inline-block px-8 py-3 bg-[#1B4965] text-white text-xs font-bold uppercase tracking-wider rounded-full hover:bg-[#153a51] transition-colors">
                            Pesan Sekarang
                        </a>
                    </div>
                @endforelse
            </div>
        @endauth
    </div>

    <!-- Booking Detail Modal -->
    <div id="bookingDetailModal"
        class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[60] hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full max-h-[90vh] overflow-y-auto">
            <div class="relative bg-[#1B4965] p-8 pb-12 overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full blur-2xl -translate-y-1/2 translate-x-1/2">
                </div>

                <button onclick="closeBookingDetail()"
                    class="absolute right-4 top-4 w-8 h-8 flex items-center justify-center rounded-full bg-white/10 hover:bg-white/20 transition-all text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="text-center relative z-10">
                    <div class="w-16 h-16 bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.5" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                        </svg>
                    </div>
                    <h2 id="modalMountainName" class="text-2xl font-medium text-white mb-1"></h2>
                    <p id="modalDateRange" class="text-sm text-white/70 font-medium"></p>
                    <div id="modalStatusBadge"
                        class="mt-4 inline-block px-4 py-1.5 text-[10px] font-bold uppercase tracking-wider rounded-full">
                    </div>
                </div>
            </div>

            <div class="px-6 -mt-6 relative z-10 pb-8 space-y-6">
                <!-- Info Cards -->
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-neutral-50 p-3 rounded-xl">
                        <p class="text-[10px] text-neutral-400 uppercase tracking-widest font-bold mb-1">Check-in</p>
                        <p id="modalCheckIn" class="text-sm font-bold text-neutral-900">-</p>
                    </div>
                    <div class="bg-neutral-50 p-3 rounded-xl">
                        <p class="text-[10px] text-neutral-400 uppercase tracking-widest font-bold mb-1">Check-out</p>
                        <p id="modalCheckOut" class="text-sm font-bold text-neutral-900">-</p>
                    </div>
                    <div class="bg-neutral-50 p-3 rounded-xl">
                        <p class="text-[10px] text-neutral-400 uppercase tracking-widest font-bold mb-1">Durasi</p>
                        <p id="modalDuration" class="text-sm font-bold text-neutral-900">-</p>
                    </div>
                    <div class="bg-neutral-50 p-3 rounded-xl">
                        <p class="text-[10px] text-neutral-400 uppercase tracking-widest font-bold mb-1">Ukuran Tim</p>
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-[#1B4965]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.5"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <p id="modalTeamSize" class="text-sm font-bold text-neutral-900">-</p>
                        </div>
                    </div>
                </div>

                <div id="modalRatingSection" class="pt-6 border-t border-neutral-100">
                    <div class="flex items-center justify-between">
                        <p class="text-[10px] text-neutral-400 uppercase tracking-widest font-bold">Rating</p>
                        <div class="flex items-center gap-2">
                            <div id="modalStars" class="flex gap-0.5"></div>
                            <span id="modalRatingValue" class="text-sm font-bold text-neutral-900"></span>
                        </div>
                    </div>
                </div>

                <!-- QR Code -->
                <div class="text-center mb-6">
                    <p class="text-[10px] text-neutral-400 uppercase tracking-widest font-bold mb-3">Kode QR & Tracking</p>
                    <div class="bg-neutral-50 p-4 rounded-2xl inline-block border border-neutral-100">
                        <div class="w-52 h-52 bg-white rounded-xl flex items-center justify-center border border-neutral-100">
                            <img id="modalQrImage" src="" alt="QR Code" class="w-36 h-36 object-contain">
                        </div>
                        <p class="text-sm text-neutral-900 font-bold font-mono mt-3" id="modalBookingId"></p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex gap-3 pt-4">
                    <button id="downloadTicketBtn"
                        class="flex-1 py-3 bg-[#1B4965] text-white text-xs font-bold uppercase tracking-wider rounded-full hover:bg-[#153a51] transition-colors">
                        Unduh Tiket
                    </button>
                    <button onclick="closeBookingDetail()"
                        class="flex-1 py-3 bg-white border border-neutral-200 text-neutral-600 text-xs font-bold uppercase tracking-wider rounded-full hover:bg-neutral-50 transition-colors">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener("DOMContentLoaded", (event) => {
                gsap.to(".animate-enter", {
                    y: 0,
                    opacity: 1,
                    duration: 0.8,
                    stagger: 0.1,
                    ease: "power2.out"
                });
            });

            function openBookingDetail(id, name, start, end, status, durationText, rating, teamSize, qrCode) {
                const modal = document.getElementById('bookingDetailModal');
                document.getElementById('modalMountainName').textContent = name;
                document.getElementById('modalDateRange').textContent = `${start} — ${end}`;
                document.getElementById('modalCheckIn').textContent = start;
                document.getElementById('modalCheckOut').textContent = end;

                document.getElementById('modalBookingId').textContent = (qrCode && qrCode !== 'null') ? qrCode : `#BRO-2025-${String(id).padStart(3, '0')}`;

                document.getElementById('modalTeamSize').textContent = `${teamSize} Pendaki`;
                document.getElementById('modalDuration').textContent = durationText;
                document.getElementById('modalQrImage').src = `/booking/${id}/qr`;

                const downloadBtn = document.getElementById('downloadTicketBtn');
                downloadBtn.onclick = function() {
                    window.open(`/booking/${id}/ticket`, '_blank');
                };

                const badge = document.getElementById('modalStatusBadge');

                if (status === 'pending') {
                    badge.textContent = 'Menunggu Pembayaran';
                    badge.className = 'mt-4 inline-block px-4 py-1.5 text-[10px] font-bold uppercase tracking-wider rounded-full bg-blue-500/20 text-blue-200 border border-blue-500/30';
                    downloadBtn.style.display = 'none';
                } else if (status === 'active' || status === 'checked_in') {
                    badge.textContent = status === 'active' ? 'Active' : 'Checked In';
                    badge.className = 'mt-4 inline-block px-4 py-1.5 text-[10px] font-bold uppercase tracking-wider rounded-full bg-[#FFD166] text-[#1B4965]';
                    downloadBtn.style.display = 'block';
                } else if (status === 'completed') {
                    badge.textContent = 'Completed';
                    badge.className = 'mt-4 inline-block px-4 py-1.5 text-[10px] font-bold uppercase tracking-wider rounded-full bg-white text-[#1B4965]';
                    downloadBtn.style.display = 'block';
                } else {
                    badge.textContent = 'Cancelled';
                    badge.className = 'mt-4 inline-block px-4 py-1.5 text-[10px] font-bold uppercase tracking-wider rounded-full bg-white/20 text-white';
                    downloadBtn.style.display = 'none';
                }

                const ratingSection = document.getElementById('modalRatingSection');
                if (rating > 0) {
                    ratingSection.classList.remove('hidden');
                    const stars = document.getElementById('modalStars');
                    stars.innerHTML = '';
                    for (let i = 1; i <= 5; i++) {
                        stars.innerHTML +=
                            `<svg class="w-3 h-3 ${i <= rating ? 'text-[#FFD166]' : 'text-neutral-200'}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>`;
                    }
                    document.getElementById('modalRatingValue').textContent = rating.toFixed(1);
                } else {
                    ratingSection.classList.add('hidden');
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

            document.getElementById('bookingDetailModal').addEventListener('click', function(e) {
                if (e.target === this) closeBookingDetail();
            });
        </script>
        <style>
            .animate-enter {
                transform: translateY(20px);
            }
        </style>
    @endpush
@endsection
