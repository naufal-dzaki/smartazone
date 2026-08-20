@extends('main-layout')

@section('content')
    <div class="bg-white min-h-screen font-sans text-neutral-900 pb-32">
        <!-- Header Section -->
        <div class="bg-[#1B4965] px-6 pt-12 pb-16 rounded-b-[3rem] shadow-2xl relative overflow-hidden">
            <div class="absolute top-0 right-0 w-80 h-80 bg-white/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>

            <div class="relative z-10 flex justify-between items-center mb-8 opacity-0 animate-enter">
                <a href="/" class="w-10 h-10 rounded-full bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-white hover:bg-white/20 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.5" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
                <span class="px-4 py-1.5 bg-white/10 rounded-full text-[10px] font-bold text-white uppercase tracking-widest border border-white/20 backdrop-blur-sm flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full {{ in_array($booking->status, ['checked_in']) ? 'bg-emerald-400 animate-pulse' : 'bg-neutral-400' }}"></div>
                    {{ strtoupper($booking->status === 'checked_in' ? 'Sedang Mendaki' : ($booking->status === 'completed' ? 'Selesai' : 'Belum Mendaki')) }}
                </span>
            </div>

            <div class="relative z-10 text-center opacity-0 animate-enter" style="animation-delay: 0.1s">
                <p class="text-white/70 text-xs font-bold uppercase tracking-widest mb-2">Kode Lacak: {{ $code }}</p>
                <h1 class="text-3xl font-bold text-white tracking-tight leading-tight">{{ $booking->mountain_name }}</h1>
                <p class="text-white/80 text-sm mt-2 font-light">Pendakian Tgl {{ \Carbon\Carbon::parse($booking->hike_date)->format('d M Y') }}</p>
            </div>
        </div>

        <div class="px-6 -mt-8 relative z-20 space-y-6 max-w-4xl mx-auto opacity-0 animate-enter" style="animation-delay: 0.2s">

            @if(in_array($booking->status, ['pending', 'active']))
                <div class="bg-white rounded-3xl border border-neutral-200 p-12 text-center shadow-lg">
                    <div class="w-20 h-20 bg-neutral-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="square" stroke-linejoin="miter" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-neutral-900 mb-2">Belum Memulai Pendakian</h3>
                    <p class="text-neutral-500 text-sm max-w-sm mx-auto">Rombongan saat ini belum melakukan Check-in di Basecamp. Peta pelacakan akan otomatis muncul ketika mereka mulai mendaki.</p>
                </div>
            @else
                <!-- MAP CONTAINER -->
                <div class="bg-white rounded-3xl border border-neutral-200 p-2 shadow-lg overflow-hidden">
                    <div id="trackingMap" class="w-full h-[400px] bg-neutral-100 rounded-2xl relative">
                        <div id="mapLoader" class="absolute inset-0 bg-white/80 backdrop-blur-sm z-10 flex items-center justify-center">
                            <div class="animate-spin rounded-full h-10 w-10 border-4 border-[#1B4965] border-t-transparent"></div>
                        </div>
                    </div>
                </div>

                <!-- HEALTH VITALS SECTION -->
                <div class="flex items-center gap-3 pt-4">
                    <div class="w-8 h-0.5 bg-gray-900"></div>
                    <h2 class="text-sm font-bold text-gray-900 tracking-wider uppercase">Kondisi Pendaki</h2>
                    <div class="ml-auto text-[10px] text-neutral-400 uppercase tracking-widest flex items-center gap-1">
                        <svg class="w-3 h-3 animate-spin text-[#1B4965]" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        Live Update
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4" id="hikersContainer">
                    @foreach($members as $index => $member)
                        <div class="bg-neutral-50 border border-neutral-200 rounded-2xl p-5" data-hiker="{{ $member['name'] }}">
                            <div class="flex items-center justify-between mb-4 border-b border-neutral-200 pb-3">
                                <div>
                                    <h4 class="font-bold text-sm text-neutral-900">{{ $member['name'] }}</h4>
                                    <span class="text-[10px] uppercase tracking-widest text-neutral-500">{{ $member['role'] ?? 'Anggota' }}</span>
                                </div>
                                <span class="hiker-time text-[10px] font-bold text-[#1B4965] bg-[#1B4965]/10 px-2 py-1 rounded-md">Menunggu Data...</span>
                            </div>

                            <div class="grid grid-cols-3 gap-2">
                                <div class="text-center p-2 rounded-xl bg-white border border-neutral-100">
                                    <div class="text-[10px] text-neutral-400 uppercase tracking-widest mb-1">Detak Jtg</div>
                                    <div class="font-bold text-neutral-900 flex items-center justify-center gap-1">
                                        <svg class="w-3 h-3 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                                        <span class="hiker-hr text-sm">-</span>
                                    </div>
                                </div>
                                <div class="text-center p-2 rounded-xl bg-white border border-neutral-100">
                                    <div class="text-[10px] text-neutral-400 uppercase tracking-widest mb-1">Oksigen</div>
                                    <div class="font-bold text-neutral-900 flex items-center justify-center gap-1">
                                        <svg class="w-3 h-3 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                                        <span class="hiker-spo2 text-sm">-</span>
                                    </div>
                                </div>
                                <div class="text-center p-2 rounded-xl bg-white border border-neutral-100">
                                    <div class="text-[10px] text-neutral-400 uppercase tracking-widest mb-1">Suhu</div>
                                    <div class="font-bold text-neutral-900 flex items-center justify-center gap-1">
                                        <svg class="w-3 h-3 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="square" stroke-linejoin="miter" stroke-width="2" d="M9 19A5.996 5.996 0 0015 21M15 21a6 6 0 00-6-10V5a3 3 0 016 0v6a6 6 0 000 10zM12 12V8m0 4a2 2 0 100 4 2 2 0 000-4z"/></svg>
                                        <span class="hiker-temp text-sm">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

@push('scripts')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/ol@v8.2.0/ol.css" type="text/css">
    <script src="https://cdn.jsdelivr.net/npm/ol@v8.2.0/dist/ol.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            gsap.to(".animate-enter", { y: 0, opacity: 1, duration: 0.8, stagger: 0.1, ease: "power2.out" });

            @if(in_array($booking->status, ['checked_in', 'completed']))

            let map = null;
            let vectorSource = new ol.source.Vector();
            const trackCode = '{{ $code }}';

            function initMap() {
                map = new ol.Map({
                    target: 'trackingMap',
                    layers: [
                        new ol.layer.Tile({ source: new ol.source.OSM() }),
                        new ol.layer.Vector({
                            source: vectorSource,
                            style: new ol.style.Style({
                                stroke: new ol.style.Stroke({ color: '#1B4965', width: 4 })
                            })
                        })
                    ],
                    view: new ol.View({ center: ol.proj.fromLonLat([112.0, -7.0]), zoom: 6 })
                });
                fetchTrackingData();
            }

            function fetchTrackingData() {
                fetch(`/api/track/${trackCode}`)
                    .then(res => res.json())
                    .then(data => {
                        document.getElementById('mapLoader').style.display = 'none';

                        if(data.route && data.route.length > 0) {
                            vectorSource.clear();
                            const coords = data.route.map(pt => ol.proj.fromLonLat([pt.lng, pt.lat]));

                            const lineFeature = new ol.Feature({ geometry: new ol.geom.LineString(coords) });

                            const endMarker = new ol.Feature({ geometry: new ol.geom.Point(coords[coords.length - 1]) });
                            endMarker.setStyle(new ol.style.Style({
                                image: new ol.style.Circle({ radius: 8, fill: new ol.style.Fill({color: '#10b981'}), stroke: new ol.style.Stroke({color: '#fff', width: 2}) })
                            }));

                            vectorSource.addFeatures([lineFeature, endMarker]);
                            map.getView().fit(vectorSource.getExtent(), { padding: [40, 40, 40, 40], maxZoom: 16 });
                        }

                        if(data.health) {
                            Object.keys(data.health).forEach(hikerName => {
                                const card = document.querySelector(`.bg-neutral-50[data-hiker="${hikerName}"]`);
                                if(card) {
                                    card.querySelector('.hiker-hr').textContent = data.health[hikerName].heart_rate;
                                    card.querySelector('.hiker-spo2').textContent = data.health[hikerName].spo2 + '%';
                                    card.querySelector('.hiker-temp').textContent = data.health[hikerName].temperature + '°';
                                    card.querySelector('.hiker-time').textContent = "Update: " + data.health[hikerName].time;
                                }
                            });
                        }
                    })
                    .catch(err => console.error(err));
            }

            initMap();
            setInterval(fetchTrackingData, 15000);

            @endif
        });
    </script>
    @endpush
@endsection
