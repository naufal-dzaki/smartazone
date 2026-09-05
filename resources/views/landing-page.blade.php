@extends('main-layout')

@section('content')
    <main class="min-h-screen overflow-hidden bg-gray-50 text-gray-900">
        <section class="relative min-h-[680px] bg-cover bg-center pt-28"
            style="background-image: linear-gradient(110deg, rgba(27, 73, 101, 0.85), rgba(21, 58, 81, 0.5)), url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80')">
            <div class="mx-auto max-w-7xl px-5 sm:px-8 relative z-10">

                <div id="top" class="flex min-h-[500px] max-w-2xl flex-col justify-center pb-20 text-white animate-enter">
                    <p class="mb-5 text-sm font-bold uppercase tracking-[.24em] text-white/80">Taman Hutan Raya Raden Soerjo</p>
                    <h1 class="max-w-xl text-balance font-serif text-5xl font-bold leading-[.98] tracking-tight sm:text-7xl drop-shadow-lg">
                        Gunung Arjuno<br />Welirang
                    </h1>
                    <p class="mt-7 max-w-lg text-lg leading-8 text-white/90 sm:text-xl font-light">
                        Puncak Arjuno dikenal dengan nama puncak Ogal Agil yang berada di ketinggian 3.339 mdpl.
                    </p>
                    <div class="mt-9 flex flex-wrap gap-4">
                        <a href="/booking" class="inline-flex items-center justify-center rounded-full bg-[#FFD166] px-8 py-4 text-sm font-bold text-[#1B4965] shadow-lg shadow-[#FFD166]/20 transition hover:-translate-y-0.5 hover:bg-[#F4C453]">
                            MULAI BOOKING
                            <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        <a href="/booking-history" class="inline-flex items-center justify-center rounded-full bg-white/20 backdrop-blur-sm border border-white/30 px-8 py-4 text-sm font-bold text-white shadow-md transition hover:-translate-y-0.5 hover:bg-white/30">
                            RIWAYAT PESANAN
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <div class="relative z-10 mx-auto -mt-20 max-w-7xl px-5 pb-24 sm:px-8">
            <section class="rounded-[2rem] bg-white px-6 py-12 shadow-2xl shadow-gray-900/5 sm:px-12">
                
                <div class="grid divide-y border-b border-gray-100 md:grid-cols-2 md:divide-x md:divide-y-0">
                    <div class="flex flex-col items-center px-5 pb-8 text-center md:pb-10">
                        <strong class="font-serif text-5xl font-bold text-[#1B4965] sm:text-6xl">25,533</strong>
                        <h2 class="mt-4 text-xl font-bold text-gray-700">Gunung Arjuno Welirang</h2>
                        <p class="mt-2 text-sm text-gray-400">Total pendaki tahun 2026</p>
                    </div>
                    <div class="flex flex-col items-center px-5 pt-8 text-center md:pt-0 md:pb-10">
                        <strong class="font-serif text-5xl font-bold text-[#1B4965] sm:text-6xl">4,547</strong>
                        <h2 class="mt-4 text-xl font-bold text-gray-700">Gunung Pundak</h2>
                        <p class="mt-2 text-sm text-gray-400">Total pendaki tahun 2026</p>
                    </div>
                </div>

                <div class="mt-10 rounded-3xl bg-gray-50 border border-gray-100 p-8 shadow-sm">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-0.5 bg-[#1B4965]"></div>
                        <h2 class="text-sm font-bold text-[#1B4965] tracking-wider uppercase">Live Tracking Keluarga</h2>
                    </div>
                    
                    <div class="flex flex-col md:flex-row gap-8 items-center">
                        <div class="flex-1 space-y-3 text-center md:text-left">
                            <h3 class="text-2xl font-bold text-gray-900">Pantau Perjalanan Pendaki</h3>
                            <p class="text-gray-600 leading-relaxed text-sm">
                                Masukkan <strong class="text-gray-900">Kode Tracking</strong> yang dibagikan oleh pendaki untuk melihat lokasi GPS dan kondisi kesehatan mereka secara langsung (Real-time).
                            </p>
                            @if(session('error'))
                                <p class="text-red-500 text-xs font-bold mt-2 flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    {{ session('error') }}
                                </p>
                            @endif
                        </div>
                        
                        <form action="/track" method="GET" class="w-full md:max-w-md flex flex-col gap-3">
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <input type="text" name="code" required placeholder="Contoh: ARJ-260826-X7A9" 
                                    class="w-full pl-12 pr-4 py-4 bg-white border border-gray-200 rounded-xl text-gray-900 font-bold tracking-wide focus:ring-2 focus:ring-[#1B4965]/20 focus:border-[#1B4965] transition-all uppercase shadow-sm">
                            </div>
                            <button type="submit" class="w-full py-4 bg-[#1B4965] hover:bg-[#153a51] text-white font-bold text-xs uppercase tracking-widest rounded-xl transition-all shadow-lg flex items-center justify-center gap-2">
                                <span>Lacak Sekarang</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- BANNERS -->
                <div class="mt-10 grid gap-4 rounded-2xl bg-cover bg-center p-7 text-white sm:grid-cols-[1fr_auto] sm:items-center shadow-lg" 
                     style="background-image: linear-gradient(90deg, rgba(27,73,101,.95), rgba(27,73,101,.75)), url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80')">
                    <p class="max-w-lg text-lg font-bold leading-7">Untuk meningkatkan pelayanan kami, silahkan mengisi survey berikut</p>
                    <div class="flex flex-wrap gap-3">
                        <a href="#kontak" class="rounded-xl bg-[#FFD166] px-5 py-3 text-center text-xs font-bold text-[#1B4965] hover:bg-[#F4C453] transition-colors">SURVEY KEPUASAN<br />MASYARAKAT</a>
                        <a href="#kontak" class="rounded-xl bg-white/20 backdrop-blur-sm px-5 py-3 text-center text-xs font-bold text-white hover:bg-white/30 border border-white/20 transition-colors">SURVEY PERSEPSI<br />ANTI KORUPSI</a>
                    </div>
                </div>

                <div class="mt-6 grid gap-6 rounded-2xl bg-cover bg-center p-7 text-white sm:grid-cols-[1fr_auto] sm:items-center shadow-lg" 
                     style="background-image: linear-gradient(90deg, rgba(16,36,51,.95), rgba(16,36,51,.85)), url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80')">
                    <div class="max-w-xl">
                        <h2 class="text-xl font-bold text-[#FFD166]">ONE HIKER ONE TREE (ONHOT)</h2>
                        <p class="mt-2 leading-7 text-white/85 text-sm">Adalah program pemulihan ekosistem kawasan Tahura Raden Soerjo dengan menggalang partisipasi masyarakat untuk berkontribusi dalam kegiatan penanaman melalui donasi yang disalurkan kepada TRC Relawan Tahura.</p>
                    </div>
                    <a href="#kontak" class="rounded-xl bg-white px-8 py-4 text-center text-sm font-bold text-[#1B4965] hover:bg-gray-50 transition-colors shadow-lg">DONASI SEKARANG</a>
                </div>

                <!-- ALUR BOOKING & TARIF -->
                <section id="booking" class="pt-28">
                    <div class="mx-auto max-w-2xl text-center">
                        <h2 class="font-serif text-4xl font-bold text-[#1B4965]">Persiapan & Alur Booking</h2>
                        <p class="mt-3 leading-7 text-gray-500">Booking dapat dilakukan 24/7. Harga tiket resmi berlaku untuk semua jalur pendakian.</p>
                        
                        <!-- Dynamic Pricing Info -->
                        <div class="mt-6 inline-block bg-blue-50 border border-blue-100 rounded-full px-6 py-2 shadow-sm">
                            <span class="text-sm font-bold text-blue-800">Tarif Pendakian: Rp {{ number_format($pricing['ticket_price'] ?? 25000, 0, ',', '.') }} / orang / hari</span>
                        </div>
                    </div>
                    
                    <div id="sop" class="mt-14 grid gap-x-16 gap-y-10 md:grid-cols-2">
                        @php
                            $steps = [
                                ['Portal Booking Pendakian Arjuno-Welirang', 'Klik tombol BOOKING. Disarankan menggunakan browser Google Chrome untuk melakukan Booking.'],
                                ['SOP Pendakian', 'Pahami dan taati SOP dan peraturan pendakian yang berlaku di kawasan Tahura.'],
                                ['Pilih Tujuan dan Jadwal', 'Pilih tujuan Gunung Arjuno-Welirang atau Gunung Pundak serta tentukan tanggal keberangkatan dan turun.'],
                                ['Mengisi Form & Tracking', 'Lengkapi kolom data ketua dan anggota. Sistem akan membuatkan Kode Tracking otomatis untuk keluarga Anda.'],
                                ['Pembayaran (QRIS)', 'Tagihan total akan dihitung sesuai hari dan jumlah pendaki. Lakukan pembayaran via QRIS dan konfirmasi via WA.'],
                                ['Validasi Pembayaran', 'Admin akan memverifikasi. Setelah disetujui, e-Tiket beserta Kode QR akan terbit di menu Pesanan Saya.'],
                                ['Check-In di Pos (Wearable IoT)', 'Tunjukkan e-Tiket ke petugas. Petugas akan meminjamkan alat pelacak (IoT) SmartAzone untuk rombongan.'],
                                ['Check-Out', 'Setelah turun, scan tiket kembali untuk Check-Out dan kembalikan alat IoT.'],
                            ];
                        @endphp
                        
                        @foreach ($steps as $index => $step)
                            <article class="flex gap-4">
                                <div class="w-8 h-8 rounded-full bg-[#1B4965]/10 text-[#1B4965] font-bold flex items-center justify-center flex-shrink-0 text-sm">
                                    {{ $index + 1 }}
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-800">{{ $step[0] }}</h3>
                                    <p class="mt-2 text-sm leading-relaxed text-gray-500">{{ $step[1] }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>

                <!-- FAQ NATIVE HTML5 DETAILS -->
                <section class="mx-auto mt-28 max-w-4xl rounded-3xl border border-gray-100 bg-white shadow-xl overflow-hidden">
                    <div class="bg-[#1B4965] px-8 py-8 text-white">
                        <h2 class="text-2xl font-bold">Frequently Asked Questions</h2>
                        <p class="mt-1 text-sm text-white/80">Jawaban atas pertanyaan yang sering diajukan.</p>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @php
                            $faqs = ['Tarif & Ketentuan', 'Jumlah rombongan', 'Durasi Pendakian', 'Jam Pelayanan Administrasi', 'Batas Waktu Trekking', 'Pembayaran On The Spot?', 'Batas waktu pembayaran?', 'Masa berlaku surat keterangan sehat?'];
                        @endphp
                        @foreach ($faqs as $faq)
                            <details class="group">
                                <summary class="flex w-full items-center justify-between px-8 py-6 text-left font-bold text-gray-700 cursor-pointer hover:bg-gray-50 transition-colors list-none [&::-webkit-details-marker]:hidden">
                                    {{ $faq }}
                                    <svg class="w-5 h-5 text-gray-400 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </summary>
                                <div class="px-8 pb-6 text-gray-500 text-sm leading-relaxed">
                                    Informasi selengkapnya mengenai {{ strtolower($faq) }} dapat ditanyakan langsung ke Call Center Tahura Raden Soerjo atau melihat pada rincian saat proses booking.
                                </div>
                            </details>
                        @endforeach
                    </div>
                </section>
            </section>
        </div>

        <!-- TRAIL MAPS -->
        <section class="mx-auto max-w-7xl px-5 pb-28 sm:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="font-serif text-4xl font-bold text-[#1B4965]">Peta Jalur Pendakian</h2>
                <p class="mt-3 leading-7 text-gray-500">Informasi basecamp dan jalur pendakian Gunung Arjuno Welirang.</p>
            </div>
            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @php
                    $trails = [
                        ['Pos Sumber Brantas', 'Jl. Raya Sumber Brantas No.246, Kota Batu, Jawa Timur'],
                        ['Pos Tretes', 'Jl. Wilis 523 Tretes, Prigen, Kab. Pasuruan, Jawa Timur'],
                        ['Pos Tambaksari', 'Tambakwatu, Tambak Sari, Purwodadi, Kab. Pasuruan'],
                        ['Pos Lawang', 'Wonorejo, Kec. Lawang, Kabupaten Malang, Jawa Timur'],
                    ];
                @endphp
                @foreach ($trails as $trail)
                    <article class="overflow-hidden rounded-3xl bg-white shadow-lg border border-gray-100 hover:-translate-y-1 transition-transform">
                        <div class="h-40 bg-cover bg-center" style="background-image: linear-gradient(rgba(27,73,101,0.2), rgba(27,73,101,0.2)), url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&w=600&q=80')"></div>
                        <div class="p-6">
                            <h3 class="text-lg font-bold text-gray-800">{{ $trail[0] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-gray-500 min-h-[3rem]">{{ $trail[1] }}</p>
                            <a href="#peta" class="mt-5 inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-gray-50 px-4 py-2.5 text-xs font-bold text-gray-700 hover:bg-gray-100 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                DOWNLOAD PETA
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <!-- CONTACT SECTION -->
        <section id="kontak" class="bg-[#1B4965]/5 px-5 py-24 sm:px-8 border-t border-[#1B4965]/10">
            <div class="mx-auto max-w-5xl">
                <div class="mx-auto max-w-xl text-center">
                    <h2 class="font-serif text-4xl font-bold text-[#1B4965]">Kontak Kami</h2>
                    <p class="mt-3 text-gray-600">Pusat bantuan dan informasi administrasi pendakian.</p>
                </div>
                <div class="mt-12 grid overflow-hidden rounded-3xl bg-white shadow-2xl md:grid-cols-[.8fr_1.2fr]">
                    <div class="bg-[#1B4965] p-10 text-white relative overflow-hidden">
                        <!-- BG Decoration -->
                        <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-2xl pointer-events-none"></div>
                        
                        <h3 class="font-serif text-3xl font-bold relative z-10">Kantor Utama</h3>
                        <div class="mt-8 flex flex-col gap-6 text-sm text-white/90 relative z-10">
                            <span class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center flex-shrink-0"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg></div>
                                (0341) 483254
                            </span>
                            <span class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center flex-shrink-0"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg></div>
                                info@tahuraradensoerjo.id
                            </span>
                            <span class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center flex-shrink-0"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg></div>
                                Jl. Simpang Panji Suroso Kav. 144, Malang
                            </span>
                        </div>
                    </div>
                    <div id="status" class="grid gap-8 p-10 sm:grid-cols-2">
                        <div>
                            <h3 class="font-bold text-[#1B4965] text-lg">Admin Pusat</h3>
                            <p class="mt-2 text-sm leading-relaxed text-gray-500">Booking & Perubahan<br /><a href="#" class="font-bold text-gray-800 hover:text-[#1B4965]">0851-5657-9564</a></p>
                        </div>
                        <div>
                            <h3 class="font-bold text-[#1B4965] text-lg">Pos Tretes</h3>
                            <p class="mt-2 text-sm leading-relaxed text-gray-500">Bpk. Mujianto<br /><a href="#" class="font-bold text-gray-800 hover:text-[#1B4965]">0896-6141-3345</a></p>
                        </div>
                        <div>
                            <h3 class="font-bold text-[#1B4965] text-lg">Pos Tambaksari</h3>
                            <p class="mt-2 text-sm leading-relaxed text-gray-500">Bpk. Emir Hasan<br /><a href="#" class="font-bold text-gray-800 hover:text-[#1B4965]">0821-3382-0436</a></p>
                        </div>
                        <div>
                            <h3 class="font-bold text-[#1B4965] text-lg">Gunung Pundak</h3>
                            <p class="mt-2 text-sm leading-relaxed text-gray-500">Bpk. Wahyu<br /><a href="#" class="font-bold text-gray-800 hover:text-[#1B4965]">0858-5573-1963</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <footer class="bg-[#0f2939] px-5 py-8 text-center text-sm text-white/60">
            SmartAzone IoT Integrated System &copy; {{ date('Y') }} UPT Tahura Raden Soerjo. All rights reserved.
        </footer>
    </main>

    @push('scripts')
    <script>
        // Animasi Hero Text
        document.addEventListener("DOMContentLoaded", () => {
            if(typeof gsap !== 'undefined') {
                gsap.to(".animate-enter", { y: 0, opacity: 1, duration: 1, ease: "power3.out" });
            }
            
            // Toggle Mobile Menu
            const btn = document.getElementById('mobileMenuBtn');
            const menu = document.getElementById('mobileMenu');
            
            btn.addEventListener('click', () => {
                if(menu.classList.contains('opacity-0')) {
                    menu.classList.remove('opacity-0', 'invisible', 'scale-95');
                    menu.classList.add('opacity-100', 'visible', 'scale-100');
                } else {
                    menu.classList.add('opacity-0', 'invisible', 'scale-95');
                    menu.classList.remove('opacity-100', 'visible', 'scale-100');
                }
            });

            // Smooth Scroll untuk Anchor Links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    menu.classList.add('opacity-0', 'invisible', 'scale-95'); // tutup menu jika di klik
                    const target = document.querySelector(this.getAttribute('href'));
                    if(target) {
                        window.scrollTo({
                            top: target.offsetTop - 100, // offset untuk sticky navbar
                            behavior: 'smooth'
                        });
                    }
                });
            });
        });
    </script>
    <style>
        .animate-enter { transform: translateY(30px); opacity: 0; }
        html { scroll-behavior: smooth; }
    </style>
    @endpush
@endsection