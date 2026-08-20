@extends('dashboard.layouts.app')
@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row gy-6">
                <div class="card">
                    <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                        <h5 class="mb-0">Riwayat Pendakian</h5>
                        <div class="d-flex gap-2">
                            <select id="statusFilter" class="form-select" style="width: 150px;">
                                <option value="">Semua Status</option>
                                <option value="active">Active (Menunggu Check-in)</option>
                                <option value="checked_in">Checked-in (Mendaki)</option>
                                <option value="completed">Completed (Selesai)</option>
                                <option value="cancelled">Cancelled (Batal)</option>
                            </select>
                            <input type="text" id="searchInput" class="form-control" placeholder="Cari pendaki/email..." style="width: 250px;">
                        </div>
                    </div>
                    <div class="table-responsive text-nowrap">
                        <table class="table" id="hikerHistoryTable">
                            <thead>
                                <tr>
                                    <th>Ketua Rombongan</th>
                                    <th>Jadwal Pendakian</th>
                                    <th>Tim</th>
                                    <th>Durasi Real</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                                <!-- Data will be loaded via AJAX -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Loading spinner -->
                    <div id="loadingSpinner" class="text-center p-4" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>

                    <div id="noDataMessage" class="text-center p-4" style="display: none;">
                        <p class="text-muted">Tidak ada riwayat pendakian ditemukan.</p>
                    </div>

                    <!-- Pagination -->
                    <div class="card-footer">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <span id="tableInfo" class="text-muted">Menampilkan 0 sampai 0 dari 0 entri</span>
                            </div>
                            <div class="col-md-6">
                                <nav aria-label="Table pagination">
                                    <ul class="pagination justify-content-end mb-0" id="pagination">
                                        <!-- Pagination -->
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title text-white">Detail Riwayat Pendakian</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div id="detailContent">
                            <!-- Detail content -->
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="trackingModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title text-white"><i class="ri-map-pin-line me-2"></i> Rute Tracking Pendakian</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <div id="mapContainer" style="height: 550px; width: 100%;">
                            <!-- Peta Muncul di Sini -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let currentPage = 1;
            let itemsPerPage = 10;
            let searchTerm = '';
            let statusFilter = '';
            let totalRecords = 0;
            let trackingMap = null;

            loadHikerHistory();

            let searchTimeout;
            $('#searchInput').on('keyup', function() {
                clearTimeout(searchTimeout);
                searchTerm = $(this).val();
                searchTimeout = setTimeout(function() {
                    currentPage = 1;
                    loadHikerHistory();
                }, 500);
            });

            $('#statusFilter').on('change', function() {
                statusFilter = $(this).val();
                currentPage = 1;
                loadHikerHistory();
            });

            function loadHikerHistory() {
                showLoading();
                $.ajax({
                    url: '{{ route('hiker-history.data') }}',
                    type: 'GET',
                    data: {
                        search: searchTerm,
                        status: statusFilter,
                        start: (currentPage - 1) * itemsPerPage,
                        length: itemsPerPage,
                        order_column: 'mb.hike_date',
                        order_dir: 'desc'
                    },
                    success: function(response) {
                        hideLoading();
                        totalRecords = response.recordsTotal;
                        if (response.data && response.data.length > 0) {
                            renderTable(response.data);
                            renderPagination();
                            updateTableInfo();
                            $('#noDataMessage').hide();
                        } else {
                            $('#hikerHistoryTable tbody').empty();
                            $('#pagination').empty();
                            $('#tableInfo').text('Menampilkan 0 sampai 0 dari 0 entri');
                            $('#noDataMessage').show();
                        }
                    },
                    error: function(xhr) {
                        hideLoading();
                        alert('Error loading data. Silakan coba lagi.');
                    }
                });
            }

            function renderTable(data) {
                let html = '';

                data.forEach(history => {
                    const statusBadge = getStatusBadge(history.status);

                    const showTrackingButton = (history.status.toLowerCase() === 'checked_in' || history.status.toLowerCase() === 'completed');

                    html += `
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="icon-base ri ri-user-star-line icon-22px text-primary me-3"></i>
                                <div>
                                    <span class="fw-bold">${history.user_name}</span><br>
                                    <small class="text-muted"><i class="ri-phone-line"></i> ${history.phone || '-'}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div>
                                <span class="fw-medium">${history.start_time}</span>
                                ${history.end_time !== '-' ? `<br><small class="text-muted">s/d ${history.end_time}</small>` : ''}
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-label-info"><i class="ri-group-line me-1"></i> ${history.team_size} Orang</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="icon-base ri ri-timer-flash-line icon-18px text-warning me-2"></i>
                                <span class="fw-medium">${history.total_duration}</span>
                            </div>
                        </td>
                        <td>${statusBadge}</td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow shadow-none" data-bs-toggle="dropdown">
                                    <i class="icon-base ri ri-more-2-line icon-18px"></i>
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="javascript:void(0);" onclick="viewDetail(${history.booking_id})">
                                        <i class="icon-base ri ri-eye-line icon-18px me-2"></i> Lihat Detail
                                    </a>

                                    ${showTrackingButton ? `
                                    <a class="dropdown-item" href="javascript:void(0);" onclick="viewTracking(${history.booking_id})">
                                        <i class="icon-base ri ri-map-pin-line icon-18px me-2 text-success"></i> Lihat Rute Peta
                                    </a>
                                    ` : ''}

                                </div>
                            </div>
                        </td>
                    </tr>
                    `;
                });

                $('#hikerHistoryTable tbody').html(html);
            }

            function getStatusBadge(status) {
                let badgeClass = '';
                let statusText = status;
                switch (status.toLowerCase()) {
                    case 'active':
                        badgeClass = 'bg-label-info';
                        statusText = 'Menunggu Check-in';
                        break;
                    case 'checked_in':
                        badgeClass = 'bg-label-warning';
                        statusText = 'Sedang Mendaki';
                        break;
                    case 'completed':
                        badgeClass = 'bg-label-success';
                        statusText = 'Selesai / Turun';
                        break;
                    case 'cancelled':
                        badgeClass = 'bg-label-danger';
                        statusText = 'Dibatalkan';
                        break;
                    default:
                        badgeClass = 'bg-label-secondary';
                }
                return `<span class="badge rounded-pill ${badgeClass}">${statusText}</span>`;
            }

            function renderPagination() {
                const totalPages = Math.ceil(totalRecords / itemsPerPage);
                let html = '';
                if (totalPages <= 1) { $('#pagination').empty(); return; }

                html += `<li class="page-item ${currentPage === 1 ? 'disabled' : ''}"><a class="page-link" href="javascript:void(0);" onclick="changePage(${currentPage - 1})"><i class="ri-arrow-left-s-line"></i></a></li>`;
                for (let i = 1; i <= totalPages; i++) {
                    html += `<li class="page-item ${i === currentPage ? 'active' : ''}"><a class="page-link" href="javascript:void(0);" onclick="changePage(${i})">${i}</a></li>`;
                }
                html += `<li class="page-item ${currentPage === totalPages ? 'disabled' : ''}"><a class="page-link" href="javascript:void(0);" onclick="changePage(${currentPage + 1})"><i class="ri-arrow-right-s-line"></i></a></li>`;

                $('#pagination').html(html);
            }

            window.changePage = function(page) {
                if (page < 1 || page > Math.ceil(totalRecords / itemsPerPage)) return;
                currentPage = page;
                loadHikerHistory();
            };

            function updateTableInfo() {
                const start = (currentPage - 1) * itemsPerPage + 1;
                const end = Math.min(currentPage * itemsPerPage, totalRecords);
                $('#tableInfo').text(`Menampilkan ${start} sampai ${end} dari ${totalRecords} entri`);
            }

            function showLoading() {
                $('#loadingSpinner').show();
                $('#hikerHistoryTable tbody').empty();
                $('#noDataMessage').hide();
            }

            function hideLoading() {
                $('#loadingSpinner').hide();
            }

            window.viewDetail = function(bookingId) {
                $.ajax({
                    url: `/dashboard/hiker-history/${bookingId}/detail`,
                    type: 'GET',
                    success: function(response) {
                        renderDetailModal(response);
                        $('#detailModal').modal('show');
                    }
                });
            };

            function renderDetailModal(data) {
                let membersHtml = '';
                if (data.team_members && data.team_members.length > 0) {
                    data.team_members.forEach(function(m, idx) {
                        let roleBadge = m.role === 'Ketua' ? '<span class="badge bg-primary">Ketua</span>' : '<span class="badge bg-secondary">Anggota</span>';
                        membersHtml += `
                            <tr>
                                <td>${idx + 1}</td>
                                <td><strong>${m.name}</strong> ${roleBadge}</td>
                                <td>${m.nik}</td>
                                <td>${m.phone}</td>
                                <td>${m.emergency_contact}</td>
                            </tr>
                        `;
                    });
                }

                const detailHtml = `
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <div class="card bg-label-success text-center">
                                <div class="card-body py-3">
                                    <h6 class="mb-1"><i class="ri-login-circle-line"></i> Check-in</h6>
                                    <small class="fw-bold">${data.history.checkin_time || 'Belum'}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-label-primary text-center">
                                <div class="card-body py-3">
                                    <h6 class="mb-1"><i class="ri-logout-circle-line"></i> Check-out</h6>
                                    <small class="fw-bold">${data.history.checkout_time || 'Belum'}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-label-warning text-center">
                                <div class="card-body py-3">
                                    <h6 class="mb-1"><i class="ri-calendar-line"></i> Tgl Pendakian</h6>
                                    <small class="fw-bold">${data.history.hike_date}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-label-danger text-center">
                                <div class="card-body py-3">
                                    <h6 class="mb-1"><i class="ri-map-pin-line"></i> Tracking</h6>
                                    <small class="fw-bold">${data.has_tracking ? 'Terekam' : 'Tidak Ada'}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h6 class="fw-bold border-bottom pb-2 mt-4"><i class="ri-team-line me-2"></i> Daftar Anggota Rombongan</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th><th>Nama Pendaki</th><th>NIK</th><th>No. WhatsApp</th><th>Kontak Darurat</th>
                                </tr>
                            </thead>
                            <tbody>${membersHtml}</tbody>
                        </table>
                    </div>
                `;

                $('#detailContent').html(detailHtml);
            }

            window.viewTracking = function(bookingId) {
                $.ajax({
                    url: `/dashboard/hiker-history/${bookingId}/tracking-route`,
                    type: 'GET',
                    success: function(response) {
                        if (response.route && response.route.length > 1) {
                            $('#trackingModal').modal('show');
                            setTimeout(() => {
                                initTrackingMap(response.route);
                            }, 300);
                        } else {
                            alert('Tidak ada riwayat rute yang terekam untuk pendakian ini.');
                        }
                    }
                });
            };

            function initTrackingMap(routeData) {
                if (trackingMap) {
                    trackingMap.setTarget(null);
                    trackingMap = null;
                }

                let routeCoordinates = [];
                routeData.forEach(log => {
                    let plat = parseFloat(log.lat);
                    let plon = parseFloat(log.lng);
                    if (plat && plon) {
                        routeCoordinates.push(ol.proj.fromLonLat([plon, plat]));
                    }
                });

                const lineFeature = new ol.Feature({
                    geometry: new ol.geom.LineString(routeCoordinates)
                });
                lineFeature.setStyle(new ol.style.Style({
                    stroke: new ol.style.Stroke({ color: '#0d6efd', width: 4 })
                }));

                const startPoint = new ol.Feature({ geometry: new ol.geom.Point(routeCoordinates[0]) });
                startPoint.setStyle(new ol.style.Style({
                    image: new ol.style.Circle({ radius: 7, fill: new ol.style.Fill({ color: '#198754' }), stroke: new ol.style.Stroke({ color: '#fff', width: 2 }) })
                }));

                const endPoint = new ol.Feature({ geometry: new ol.geom.Point(routeCoordinates[routeCoordinates.length - 1]) });
                endPoint.setStyle(new ol.style.Style({
                    image: new ol.style.Icon({ src: "https://cdn-icons-png.flaticon.com/512/684/684908.png", anchor: [0.5, 1], scale: 0.08 })
                }));

                const vectorSource = new ol.source.Vector({
                    features: [lineFeature, startPoint, endPoint]
                });

                trackingMap = new ol.Map({
                    target: 'mapContainer',
                    layers: [
                        new ol.layer.Tile({ source: new ol.source.OSM() }),
                        new ol.layer.Vector({ source: vectorSource })
                    ],
                    view: new ol.View({
                        center: routeCoordinates[0],
                        zoom: 14
                    }),
                    controls: []
                });

                setTimeout(() => {
                    trackingMap.getView().fit(vectorSource.getExtent(), { padding: [50, 50, 50, 50], maxZoom: 18 });
                    trackingMap.updateSize();
                }, 200);
            }
        });
    </script>
@endpush
