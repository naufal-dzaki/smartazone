@extends('main-layout')

@section('content')
    <div class="bg-gray-50 min-h-screen font-sans text-gray-900 pb-32" data-mountain-id="1" id="bookingPageRoot">

        <!-- HEADER SECTION -->
        <section class="bg-[#1B4965] px-5 pb-14 pt-24 text-white sm:px-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>
            <div class="mx-auto max-w-6xl relative z-10 animate-enter">
                <button onclick="window.history.back()" class="mb-6 inline-flex items-center justify-center w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 transition-all border border-white/20 backdrop-blur-md text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.5" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>
                <p class="mb-3 text-sm font-bold uppercase tracking-[.2em] text-white/60">Pemesanan Pendakian</p>
                <h1 class="font-serif text-4xl font-bold sm:text-5xl">Booking Pendakian</h1>
            </div>
        </section>

        <!-- MAIN FORM CONTENT -->
        <div class="mx-auto max-w-6xl px-5 py-10 sm:px-8">
            
            @if ($errors->any())
                <div class="mb-8 bg-red-50 border border-red-200 text-red-600 px-6 py-4 rounded-2xl shadow-sm flex items-start gap-3 animate-enter">
                    <svg class="w-6 h-6 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <h3 class="font-bold">Mohon periksa kembali isian Anda:</h3>
                        <ul class="mt-2 list-disc list-inside text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div class="grid gap-6 lg:grid-cols-[1.25fr_.75fr] items-start">
                
                <!-- LEFT COLUMN: Forms -->
                <div class="flex flex-col gap-6 opacity-0 animate-enter" style="animation-delay: 0.1s">
                    
                    <!-- 1. Jadwal & Pendaki -->
                    <section class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100 sm:p-8">
                        <div class="mb-7 flex items-center gap-3">
                            <div class="w-12 h-12 rounded-full bg-[#1B4965]/10 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-[#1B4965]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-900">Tanggal & Jumlah Pendaki</h2>
                                <p class="text-sm text-gray-500">Pilih rencana perjalananmu.</p>
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <label class="flex flex-col gap-2 text-sm font-semibold text-gray-700 sm:col-span-2">
                                Tujuan
                                <select disabled class="rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 font-normal text-gray-500 outline-none appearance-none cursor-not-allowed">
                                    <option>Gunung Arjuno Welirang (3.339 MDPL)</option>
                                </select>
                            </label>
                            <label class="flex flex-col gap-2 text-sm font-semibold text-gray-700">
                                Tanggal keberangkatan
                                <input type="date" id="departureDate" required class="rounded-xl border border-gray-200 bg-white px-4 py-3 font-normal outline-none transition focus:border-[#1B4965] focus:ring-2 focus:ring-[#1B4965]/20" />
                            </label>
                            <label class="flex flex-col gap-2 text-sm font-semibold text-gray-700">
                                Tanggal kepulangan
                                <input type="date" id="returnDate" required class="rounded-xl border border-gray-200 bg-white px-4 py-3 font-normal outline-none transition focus:border-[#1B4965] focus:ring-2 focus:ring-[#1B4965]/20" />
                            </label>
                            <label class="flex flex-col gap-2 text-sm font-semibold text-gray-700 sm:col-span-2 relative">
                                Jumlah pendaki
                                <div class="relative">
                                    <input type="number" id="climberCount" min="1" max="15" value="1" class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 font-bold text-lg outline-none transition focus:border-[#1B4965] focus:ring-2 focus:ring-[#1B4965]/20" />
                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm font-medium text-gray-400">Orang</span>
                                </div>
                            </label>
                        </div>
                    </section>

                    <!-- Hidden Wrapper that shows after Date is selected -->
                    <div id="formContainer" class="hidden flex-col gap-6">
                        
                        <div>
                            <button id="memberDataBtn" type="button" onclick="openMemberModal()" class="hidden w-full group rounded-2xl bg-white border border-gray-200 p-5 flex items-center justify-between hover:border-[#1B4965] transition-all shadow-sm">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 group-hover:bg-blue-600 group-hover:text-white transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                    </div>
                                    <div class="text-left">
                                        <p id="memberBtnText" class="font-bold text-gray-900 text-sm">Data Anggota</p>
                                        <p class="text-xs text-gray-500 mt-0.5">Wajib dilengkapi</p>
                                    </div>
                                </div>
                            </button>
                        </div>

                        <section class="rounded-2xl bg-white p-6 shadow-sm border border-gray-100 sm:p-8">
                            <div class="mb-7 flex items-center gap-3">
                                <div class="w-12 h-12 rounded-full bg-[#1B4965]/10 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-[#1B4965]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                                <div>
                                    <h2 class="text-xl font-bold text-gray-900">Ketua Rombongan</h2>
                                    <p class="text-sm text-gray-500">Data utama untuk verifikasi booking.</p>
                                </div>
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2">
                                <label class="flex flex-col gap-2 text-sm font-semibold text-gray-700">
                                    Nama lengkap
                                    <input type="text" id="leaderName" value="{{ auth()->user()->name ?? '' }}" placeholder="Sesuai KTP" class="rounded-xl border border-gray-200 bg-white px-4 py-3 font-normal outline-none transition focus:border-[#1B4965] focus:ring-2 focus:ring-[#1B4965]/20" />
                                </label>
                                <label class="flex flex-col gap-2 text-sm font-semibold text-gray-700">
                                    NIK (Sesuai KTP)
                                    <input type="number" id="leaderNik" value="{{ auth()->user()->nik ?? '' }}" placeholder="16 digit NIK" class="rounded-xl border border-gray-200 bg-white px-4 py-3 font-normal outline-none transition focus:border-[#1B4965] focus:ring-2 focus:ring-[#1B4965]/20" />
                                </label>
                                <label class="flex flex-col gap-2 text-sm font-semibold text-gray-700">
                                    Email
                                    <input type="email" id="leaderEmail" value="{{ auth()->user()->email ?? '' }}" placeholder="nama@email.com" class="rounded-xl border border-gray-200 bg-white px-4 py-3 font-normal outline-none transition focus:border-[#1B4965] focus:ring-2 focus:ring-[#1B4965]/20" />
                                </label>
                                <label class="flex flex-col gap-2 text-sm font-semibold text-gray-700">
                                    Nomor telepon
                                    <input type="tel" id="leaderPhone" value="{{ auth()->user()->phone ?? '' }}" placeholder="08xxxxxxxxxx" class="rounded-xl border border-gray-200 bg-white px-4 py-3 font-normal outline-none transition focus:border-[#1B4965] focus:ring-2 focus:ring-[#1B4965]/20" />
                                </label>
                                <label class="flex flex-col gap-2 text-sm font-semibold text-gray-700 sm:col-span-2">
                                    Kontak darurat
                                    <input type="tel" id="leaderEmergency" value="{{ auth()->user()->emergency_contact ?? '' }}" placeholder="Nama dan nomor kontak darurat" class="rounded-xl border border-gray-200 bg-white px-4 py-3 font-normal outline-none transition focus:border-[#1B4965] focus:ring-2 focus:ring-[#1B4965]/20" />
                                </label>
                            </div>
                            
                            <div class="mt-6 flex items-start gap-3 rounded-xl bg-blue-50/50 p-4 text-sm text-gray-600 border border-blue-100">
                                <input id="terms" type="checkbox" required class="mt-1 size-4 rounded text-[#1B4965] focus:ring-[#1B4965]" />
                                <label for="terms" class="cursor-pointer">Saya memahami dan menyetujui SOP pendakian yang berlaku serta memastikan data yang diisi benar.</label>
                            </div>
                        </section>
                    </div>

                </div>

                <!-- RIGHT COLUMN: Sticky Summary -->
                <aside class="h-fit lg:sticky lg:top-28 opacity-0 animate-enter" style="animation-delay: 0.2s">
                    <section class="rounded-2xl bg-white p-6 shadow-lg border-t-4 border-[#1B4965] sm:p-8">
                        <h2 class="text-xl font-bold text-gray-900">Ringkasan biaya</h2>
                        
                        <div class="mt-6 flex flex-col gap-4 text-sm">
                            <div class="flex justify-between items-center pb-4 border-b border-dashed border-gray-200">
                                <span class="text-gray-500" id="ticketDetailDisplay">Tiket 1 Org × 1 Hari</span>
                                <span class="font-semibold text-gray-900" id="ticketFeeDisplay">Rp 0</span>
                            </div>
                            <div class="pt-2">
                                <div class="flex justify-between items-center text-lg font-bold">
                                    <span class="text-gray-900">Total Biaya</span>
                                    <span class="text-[#1B4965] text-2xl" id="totalPrice">Rp 0</span>
                                </div>
                            </div>
                        </div>
                        
                        <button id="submitBtn" disabled type="button" class="w-full mt-8 flex items-center justify-center gap-2 rounded-xl bg-[#1B4965] px-5 py-4 text-sm font-bold text-white shadow-lg shadow-[#1B4965]/20 hover:-translate-y-0.5 hover:bg-[#153a51] transition-all disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0 disabled:shadow-none">
                            Lanjutkan Pemesanan <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                        <p class="mt-4 text-center text-xs text-gray-400">Pastikan seluruh data dan jadwal telah benar.</p>
                    </section>
                </aside>

            </div>
        </div>

        <!-- HIDDEN FORM FOR SUBMISSION -->
        <form id="bookingForm" method="POST" action="{{ route('booking.store') }}" class="hidden">
            @csrf
            <input type="hidden" name="hike_date" id="formHikeDate">
            <input type="hidden" name="return_date" id="formReturnDate">
            <input type="hidden" name="team_size" id="formTeamSize">
            <input type="hidden" name="members" id="formMembers">
            <input type="hidden" name="mountain_id" id="formMountainId" value="1">
            <input type="hidden" name="leader_name" id="formLeaderName">
            <input type="hidden" name="leader_phone" id="formLeaderPhone">
            <input type="hidden" name="leader_nik" id="formLeaderNik">
            <input type="hidden" name="leader_emergency" id="formLeaderEmergency">
        </form>
    </div>

    <!-- Member Modal -->
    <div id="memberModal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[60] hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full max-h-[90vh] overflow-hidden flex flex-col">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wide">Data Anggota</h2>
                    <p class="text-[10px] text-gray-500 mt-1">Lengkapi semua detail pendaki</p>
                </div>
                <button id="closeMemberModal" class="p-2 hover:bg-gray-100 rounded-full transition-colors text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.5" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            <div class="p-6 overflow-y-auto flex-1 bg-gray-50">
                <div id="memberList" class="space-y-4"></div>
            </div>
            <div class="border-t border-gray-100 p-6 bg-white">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-xs font-bold uppercase tracking-widest text-gray-500">
                        Terisi: <span id="completedMembers" class="text-[#1B4965]">0</span>/<span id="totalMembers">0</span>
                    </span>
                </div>
                <button id="confirmMembers" class="w-full bg-[#1B4965] text-white font-bold py-3.5 rounded-xl transition-all hover:bg-[#153a51] text-sm">Simpan Data</button>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // GSAP Animations
            if(typeof gsap !== 'undefined') {
                gsap.to(".animate-enter", { y: 0, opacity: 1, duration: 0.8, stagger: 0.1, ease: "power2.out" });
            }

            const departureDate = document.getElementById('departureDate');
            const returnDate = document.getElementById('returnDate');
            const climberCount = document.getElementById('climberCount');
            const formContainer = document.getElementById('formContainer');
            const memberDataBtn = document.getElementById('memberDataBtn');
            const memberModal = document.getElementById('memberModal');
            const closeMemberModal = document.getElementById('closeMemberModal');
            const confirmMembers = document.getElementById('confirmMembers');
            const submitBtn = document.getElementById('submitBtn');
            const termsCheckbox = document.getElementById('terms');

            // Hidden form elements
            const bookingForm = document.getElementById('bookingForm');
            const formHikeDate = document.getElementById('formHikeDate');
            const formReturnDate = document.getElementById('formReturnDate');
            const formTeamSize = document.getElementById('formTeamSize');
            const formMembers = document.getElementById('formMembers');
            
            // Leader Hidden Inputs
            const formLeaderName = document.getElementById('formLeaderName');
            const formLeaderPhone = document.getElementById('formLeaderPhone');
            const formLeaderNik = document.getElementById('formLeaderNik');
            const formLeaderEmergency = document.getElementById('formLeaderEmergency');

            // Price elements
            const ticketDetailDisplay = document.getElementById('ticketDetailDisplay');
            const ticketFeeDisplay = document.getElementById('ticketFeeDisplay');
            const totalPrice = document.getElementById('totalPrice');

            const baseTicketPrice = {{ $pricing['ticket_price'] ?? 25000 }};
            let memberData = [];
            let currentPrices = { tickets: 0 };

            function getDays() {
                if (!departureDate.value || !returnDate.value) return 1;
                const departure = new Date(departureDate.value);
                const returnD = new Date(returnDate.value);
                let days = Math.ceil((returnD - departure) / (1000 * 60 * 60 * 24));
                return days > 0 ? days : 1;
            }

            function checkDatesAndShowForm() {
                if (departureDate.value && returnDate.value) {
                    const departure = new Date(departureDate.value);
                    const returnD = new Date(returnDate.value);

                    if (returnD <= departure) {
                        alert('Tanggal kembali harus setelah tanggal keberangkatan');
                        returnDate.value = '';
                        return;
                    }
                    formContainer.classList.remove('hidden');
                    formContainer.classList.add('flex');
                    updateSubmitBtnState();
                    updatePricing();
                } else {
                    formContainer.classList.add('hidden');
                    formContainer.classList.remove('flex');
                    submitBtn.disabled = true;
                    currentPrices.tickets = 0;
                    updatePricing();
                }
            }

            departureDate.addEventListener('change', checkDatesAndShowForm);
            returnDate.addEventListener('change', checkDatesAndShowForm);
            termsCheckbox.addEventListener('change', updateSubmitBtnState);

            function updateSubmitBtnState() {
                if(departureDate.value && returnDate.value && termsCheckbox.checked) {
                    submitBtn.disabled = false;
                } else {
                    submitBtn.disabled = true;
                }
            }

            climberCount.addEventListener('change', function() {
                let count = parseInt(this.value) || 1;
                if(count > 15) { count = 15; this.value = 15; }
                if(count < 1) { count = 1; this.value = 1; }
                
                updateMemberDataButton(count);
                initializeMemberData(count);
                updatePricing();
            });

            function updateMemberDataButton(count) {
                const memberBtnText = document.getElementById('memberBtnText');
                if (count > 1) {
                    memberDataBtn.classList.remove('hidden');
                    const remainingMembers = count - 1;
                    memberBtnText.textContent = `Data Anggota (${remainingMembers} orang)`;
                } else {
                    memberDataBtn.classList.add('hidden');
                }
            }

            function initializeMemberData(count) {
                memberData = [];
                for (let i = 1; i < count; i++) {
                    memberData.push({ name: '', email: '', phone: '', nik: '' });
                }
            }

            // MODAL LOGIC
            function openMemberModal() {
                populateMemberList();
                memberModal.classList.remove('hidden');
                memberModal.classList.add('flex');
            }

            function closeMemberModalFunc() {
                memberModal.classList.add('hidden');
                memberModal.classList.remove('flex');
                updateMemberProgress();
            }

            function populateMemberList() {
                const memberList = document.getElementById('memberList');
                document.getElementById('totalMembers').textContent = memberData.length;
                memberList.innerHTML = '';
                memberData.forEach((member, index) => {
                    const div = document.createElement('div');
                    div.className = 'p-5 rounded-2xl border border-gray-200 bg-white shadow-sm';
                    div.innerHTML = `
                        <h4 class="font-bold mb-4 text-xs uppercase tracking-widest text-[#1B4965]">Anggota ${index + 1}</h4>
                        <div class="space-y-3">
                            <input type="text" placeholder="Nama Lengkap" value="${member.name}" onchange="updateMemberData(${index}, 'name', this.value)" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:border-[#1B4965] outline-none">
                            <input type="number" placeholder="NIK (KTP)" value="${member.nik || ''}" onchange="updateMemberData(${index}, 'nik', this.value)" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:border-[#1B4965] outline-none">
                            <input type="email" placeholder="Email" value="${member.email}" onchange="updateMemberData(${index}, 'email', this.value)" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:border-[#1B4965] outline-none">
                            <input type="tel" placeholder="Telepon" value="${member.phone}" onchange="updateMemberData(${index}, 'phone', this.value)" class="w-full px-4 py-3 border border-gray-200 rounded-xl text-sm focus:border-[#1B4965] outline-none">
                        </div>`;
                    memberList.appendChild(div);
                });
                updateMemberProgress();
            }

            window.updateMemberData = function(index, field, value) {
                memberData[index][field] = value;
                updateMemberProgress();
            }

            function updateMemberProgress() {
                const completedMembers = memberData.filter(m => m.name.trim() !== '' && m.email.trim() !== '' && m.phone.trim() !== '' && m.nik.trim() !== '').length;
                document.getElementById('completedMembers').textContent = completedMembers;
                const memberBtnText = document.getElementById('memberBtnText');
                
                if (completedMembers === memberData.length && memberData.length > 0) {
                    memberBtnText.textContent = `Data Anggota Lengkap ✓`;
                    memberDataBtn.classList.replace('border-gray-200', 'border-green-500');
                } else {
                    memberBtnText.textContent = `Data Anggota (${memberData.length} orang)`;
                    memberDataBtn.classList.replace('border-green-500', 'border-gray-200');
                }
            }

            closeMemberModal.addEventListener('click', closeMemberModalFunc);
            confirmMembers.addEventListener('click', closeMemberModalFunc);
            window.openMemberModal = openMemberModal;

            function updatePricing() {
                const climbers = parseInt(climberCount.value) || 1;
                const days = getDays();

                currentPrices.tickets = baseTicketPrice * climbers * days;
                if(ticketDetailDisplay) ticketDetailDisplay.textContent = `Tiket ${climbers} Org × ${days} Hari`;
                if(ticketFeeDisplay) ticketFeeDisplay.textContent = `Rp ${currentPrices.tickets.toLocaleString('id-ID')}`;

                if(totalPrice) totalPrice.textContent = `Rp ${currentPrices.tickets.toLocaleString('id-ID')}`;
            }
            updatePricing();

            submitBtn.addEventListener('click', function() {
                if (!submitBtn.disabled) {
                    const leaderName = document.getElementById('leaderName').value.trim();
                    const leaderEmail = document.getElementById('leaderEmail').value.trim();
                    const leaderPhone = document.getElementById('leaderPhone').value.trim();
                    const leaderNik = document.getElementById('leaderNik').value.trim();
                    const leaderEmergency = document.getElementById('leaderEmergency').value.trim();

                    if (!leaderName || !leaderEmail || !leaderPhone || !leaderNik || !leaderEmergency) {
                        alert('Mohon lengkapi semua detail ketua rombongan (Termasuk NIK dan Kontak Darurat)');
                        return;
                    }

                    if (memberData.length > 0) {
                        const incompletemembers = memberData.filter(m => !m.name.trim() || !m.email.trim() || !m.phone.trim() || !m.nik.trim());
                        if (incompletemembers.length > 0) {
                            alert('Mohon lengkapi semua detail anggota');
                            return;
                        }
                    }

                    formHikeDate.value = departureDate.value;
                    formReturnDate.value = returnDate.value;
                    formTeamSize.value = parseInt(climberCount.value) || 1;
                    formMembers.value = JSON.stringify(memberData);
                    
                    formLeaderName.value = leaderName;
                    formLeaderPhone.value = leaderPhone;
                    formLeaderNik.value = leaderNik;
                    formLeaderEmergency.value = leaderEmergency;

                    bookingForm.submit();
                }
            });
        });
    </script>
    <style> .animate-enter { transform: translateY(20px); } </style>
    @endpush
@endsection