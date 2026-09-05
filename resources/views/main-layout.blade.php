<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartAzone</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/rellax@1.12.1/rellax.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <style>
        html { scroll-behavior: smooth; }
        body { font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif; }
    </style>
</head>

<body class="min-h-screen relative overflow-x-hidden bg-gray-50 text-gray-900 antialiased pb-20 md:pb-0">

    <div class="fixed top-4 left-0 right-0 z-50 px-5 sm:px-8 max-w-7xl mx-auto">
        <nav class="flex items-center justify-between rounded-2xl border border-white/40 bg-white/80 px-6 py-4 shadow-lg shadow-black/5 backdrop-blur-md">
            <a href="/" class="font-bold tracking-tight text-[#1B4965] text-lg">SmartAzone</a>
            
            <div class="hidden items-center gap-8 text-sm font-bold text-gray-700 md:flex">
                @guest
                    <a href="/#sop" class="hover:text-[#1B4965] transition-colors">Syarat & Ketentuan</a>
                    <a href="{{ route('auth') }}" class="hover:text-[#1B4965] transition-colors">Buat Pesanan</a>
                    <a href="{{ route('auth') }}" class="bg-[#1B4965] text-white px-5 py-2 rounded-full hover:bg-[#153a51] transition-colors">Masuk</a>
                @endguest

                @auth
                    <a href="/booking" class="hover:text-[#1B4965] transition-colors {{ request()->is('booking*') && !request()->is('booking-history*') ? 'text-[#1B4965]' : '' }}">Pesan Tiket</a>
                    <a href="/booking-history" class="hover:text-[#1B4965] transition-colors {{ request()->is('booking-history*') ? 'text-[#1B4965]' : '' }}">Riwayat Pesanan</a>
                    <a href="/profile" class="hover:text-[#1B4965] transition-colors {{ request()->is('profile*') ? 'text-[#1B4965]' : '' }}">Profil Saya</a>
                @endauth
            </div>
            
            <button id="mobileMenuBtn" aria-label="Buka menu" class="text-[#1B4965] md:hidden focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>

            <div id="mobileMenu" class="absolute left-4 right-4 top-[calc(100%+8px)] flex flex-col gap-4 rounded-xl bg-white p-5 text-sm shadow-xl md:hidden opacity-0 invisible transition-all duration-300 origin-top transform scale-95 border border-gray-100">
                @guest
                    <a href="/#sop" class="font-bold text-gray-700 mobile-link">Syarat & Ketentuan</a>
                    <a href="{{ route('auth') }}" class="font-bold text-gray-700 mobile-link">Buat Pesanan</a>
                    <hr class="border-gray-100">
                    <a href="{{ route('auth') }}" class="font-bold text-[#1B4965] mobile-link">Masuk / Daftar</a>
                @endguest

                @auth
                    <a href="/booking" class="font-bold {{ request()->is('booking*') && !request()->is('booking-history*') ? 'text-[#1B4965]' : 'text-gray-700' }} mobile-link">Pesan Tiket</a>
                    <a href="/booking-history" class="font-bold {{ request()->is('booking-history*') ? 'text-[#1B4965]' : 'text-gray-700' }} mobile-link">Riwayat Pesanan</a>
                    <a href="/profile" class="font-bold {{ request()->is('profile*') ? 'text-[#1B4965]' : 'text-gray-700' }} mobile-link">Profil Saya</a>
                    <hr class="border-gray-100">
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="font-bold text-red-500 w-full text-left">Keluar Akun</button>
                    </form>
                @endauth
            </div>
        </nav>
    </div>

    <div class="relative z-10 min-h-screen {{ !request()->is('/') ? 'pt-28' : '' }}">
        @yield('content')
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const btn = document.getElementById('mobileMenuBtn');
            const menu = document.getElementById('mobileMenu');
            const mobileLinks = document.querySelectorAll('.mobile-link');
            
            btn.addEventListener('click', () => {
                if(menu.classList.contains('opacity-0')) {
                    menu.classList.remove('opacity-0', 'invisible', 'scale-95');
                    menu.classList.add('opacity-100', 'visible', 'scale-100');
                } else {
                    menu.classList.add('opacity-0', 'invisible', 'scale-95');
                    menu.classList.remove('opacity-100', 'visible', 'scale-100');
                }
            });

            mobileLinks.forEach(link => {
                link.addEventListener('click', () => {
                    menu.classList.add('opacity-0', 'invisible', 'scale-95');
                    menu.classList.remove('opacity-100', 'visible', 'scale-100');
                });
            });
        });
    </script>
    
    @stack('scripts')
</body>

</html>