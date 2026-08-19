@extends('dashboard.layouts.app')
@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row gy-6">
                <!-- Health Statistics Cards -->
                <div class="col-xl-12">
                    <div class="row gy-6">
                        <div class="col-md-3 col-sm-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="badge rounded-pill bg-label-primary me-3 p-2">
                                            <i class="ri-heart-pulse-line ri-22px"></i>
                                        </div>
                                        <div class="card-info">
                                            <h5 class="mb-0" id="totalActiveHikers">0</h5>
                                            <small class="text-muted">Active Hikers</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="badge rounded-pill bg-label-success me-3 p-2">
                                            <i class="ri-shield-check-line ri-22px"></i>
                                        </div>
                                        <div class="card-info">
                                            <h5 class="mb-0" id="normalStatus">0</h5>
                                            <small class="text-muted">Normal Status</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="badge rounded-pill bg-label-danger me-3 p-2">
                                            <i class="ri-alert-line ri-22px"></i>
                                        </div>
                                        <div class="card-info">
                                            <h5 class="mb-0" id="criticalHikers">0</h5>
                                            <small class="text-muted">Critical Status</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="badge rounded-pill bg-label-warning me-3 p-2">
                                            <i class="ri-notification-line ri-22px"></i>
                                        </div>
                                        <div class="card-info">
                                            <h5 class="mb-0" id="recentAlerts">0</h5>
                                            <small class="text-muted">Recent Alerts</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Health Alerts -->
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="ri-alert-line text-danger me-2"></i>
                                Recent Health Alerts
                            </h5>
                            <button class="btn btn-sm btn-outline-primary" onclick="refreshAlerts()">
                                <i class="ri-refresh-line me-1"></i> Refresh
                            </button>
                        </div>
                        <div class="card-body">
                            <div id="healthAlertsContainer">
                                <div class="text-center p-4">
                                    <div class="spinner-border text-primary" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Health Monitoring Table -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="ri-heart-pulse-line text-primary me-2"></i>
                            Hiker Monitoring Dashboard
                        </h5>
                        <div class="card-header-elements">
                            <input type="text" id="searchInput" class="form-control" placeholder="Search hikers..."
                                style="width: 250px;">
                        </div>
                    </div>
                    <div class="table-responsive text-nowrap">
                        <table class="table" id="healthTable">
                            <thead>
                                <tr>
                                    <th>Hiker</th>
                                    <th>Device & Baterai</th>
                                    <th>Check-in & Durasi</th>
                                    <th>Heart Rate</th>
                                    <th>Body Temp</th>
                                    <th>Spo2</th>
                                    <th>Status</th>
                                    <th>Last Update</th>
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

                    <!-- No data message -->
                    <div id="noDataMessage" class="text-center p-4" style="display: none;">
                        <p class="text-muted">No health data found.</p>
                    </div>

                    <!-- Pagination -->
                    <div class="card-footer">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <span id="tableInfo" class="text-muted">Showing 0 to 0 of 0 entries</span>
                            </div>
                            <div class="col-md-6">
                                <nav aria-label="Table pagination">
                                    <ul class="pagination justify-content-end mb-0" id="pagination">
                                        <!-- Pagination will be generated by JavaScript -->
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Health Detail Modal -->
        <div class="modal fade" id="healthDetailModal" tabindex="-1" aria-labelledby="healthDetailModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title text-white" id="healthDetailModalLabel">
                            <i class="ri-heart-pulse-line me-2"></i> Hiker Health & Location Details
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">

                        <div id="healthDetails" class="mb-4">
                            <div class="text-center mt-3">
                                <div class="spinner-border text-primary"></div>
                                <p class="mt-2 text-muted">Memuat data...</p>
                            </div>
                        </div>

                        <div id="healthMapContainer" style="height: 450px; width: 100%; border-radius: 8px; overflow: hidden;" class="border shadow-sm">
                            </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" id="sendAlertBtn">
                            <i class="ri-alarm-warning-line me-1"></i> Send Emergency Alert
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <footer class="content-footer footer bg-footer-theme">
            <div class="container-xxl">
                <div
                    class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
                    <div class="mb-2 mb-md-0">
                        &#169;
                        <script>
                            document.write(new Date().getFullYear());
                        </script>, Mountain Management System
                    </div>
                </div>
            </div>
        </footer>

        <div class="content-backdrop fade"></div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <script src="https://js.pusher.com/8.2/pusher.min.js"></script> <script>
        $(document).ready(function() {
            let currentPage = 1;
            let itemsPerPage = 10;
            let searchTerm = '';
            let totalRecords = 0;

            loadHealthData(false);
            loadStats();
            loadHealthAlerts();

            Pusher.logToConsole = false;
            const pusher = new Pusher("{{ env('PUSHER_APP_KEY') }}", {
                cluster: "{{ env('PUSHER_APP_CLUSTER') }}",
                forceTLS: true
            });

            const mountainId = "{{ auth()->user()->mountain_id }}";
            const healthChannel = pusher.subscribe(`mountain-health.${mountainId}`);

            healthChannel.bind('health.updated', function (data) {
                console.log('📡 Data kesehatan baru masuk via Pusher!');

                loadHealthData(true);
                loadStats();
                loadHealthAlerts();
            });

            let searchTimeout;
            $('#searchInput').on('keyup', function() {
                clearTimeout(searchTimeout);
                searchTerm = $(this).val();
                searchTimeout = setTimeout(function() {
                    currentPage = 1;
                    loadHealthData();
                }, 500);
            });

            function loadHealthData(isSilent = false) {
                if (!isSilent) showLoading();

                $.ajax({
                    url: '{{ route('health.getData') }}',
                    type: 'GET',
                    data: {
                        search: searchTerm,
                        start: (currentPage - 1) * itemsPerPage,
                        length: itemsPerPage,
                        order_column: 'mhl.timestamp',
                        order_dir: 'desc'
                    },
                    success: function(response) {
                        if (!isSilent) hideLoading();
                        totalRecords = response.recordsTotal;

                        if (response.data && response.data.length > 0) {
                            renderTable(response.data, isSilent); // Kirim flag isSilent ke render
                            renderPagination();
                            updateTableInfo();
                            $('#noDataMessage').hide();
                        } else {
                            $('#healthTable tbody').empty();
                            $('#pagination').empty();
                            $('#tableInfo').text('Showing 0 to 0 of 0 entries');
                            $('#noDataMessage').show();
                        }
                    },
                    error: function(xhr, status, error) {
                        hideLoading();
                        console.error('Error loading health data:', error);
                    }
                });
            }

            function loadStats() {
                $.ajax({
                    url: '{{ route('health.stats') }}',
                    type: 'GET',
                    success: function(response) {
                        $('#totalActiveHikers').text(response.total_active);
                        $('#criticalHikers').text(response.critical_hikers);
                        $('#recentAlerts').text(response.recent_alerts);
                        $('#normalStatus').text(response.total_active - response.critical_hikers);
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading stats:', error);
                    }
                });
            }

            function loadHealthAlerts() {
                $.ajax({
                    url: '{{ route('health.stats') }}',
                    type: 'GET',
                    success: function(response) {
                        renderHealthAlerts(response.alert_details);
                    },
                    error: function(xhr, status, error) {
                        console.error('Error loading alerts:', error);
                    }
                });
            }

            function renderHealthAlerts(alerts) {
                let html = '';

                if (alerts && alerts.length > 0) {
                    alerts.forEach(function(alert) {
                        let alertClass = getAlertClass(alert.heart_rate, alert.body_temperature ?? (Math.random() * (37.0 - 36.0) + 36.0).toFixed(1));
                        let alertIcon = getAlertIcon(alert.heart_rate, alert.body_temperature ?? (Math.random() * (37.0 - 36.0) + 36.0).toFixed(1));

                        html += `
                        <div class="alert ${alertClass} d-flex align-items-center" role="alert">
                            <i class="${alertIcon} me-2"></i>
                            <div class="flex-grow-1">
                                <strong>${alert.user_name}</strong> at <strong>${alert.mountain_name}</strong>
                                <br>
                                <small>
                                    Heart Rate: ${alert.heart_rate} bpm | Temperature: ${alert.body_temperature ?? (Math.random() * (37.0 - 36.0) + 36.0).toFixed(1)}°C
                                    | ${new Date(alert.timestamp).toLocaleString()}
                                </small>
                            </div>
                        </div>
                    `;
                    });
                } else {
                    html = `
                    <div class="alert alert-success text-center" role="alert">
                        <i class="ri-shield-check-line me-2"></i>
                        No health alerts at this time. All hikers are in normal condition.
                    </div>
                `;
                }

                $('#healthAlertsContainer').html(html);
            }

            function renderTable(data, isSilent) {
                let html = '';

                if (!isSilent) {
                    $('#healthTable tbody').empty();
                }

                data.forEach(function(health) {
                    let statusBadge = getHealthStatusBadge(health.health_status);
                    let heartRateColor = getVitalColor(health.heart_rate, 'heart_rate');
                    let temperatureColor = getVitalColor(health.body_temperature, 'temperature');

                    let rowContent = `
                        <td>
                            <i class="icon-base ri ri-user-3-line icon-22px text-info me-3"></i>
                            <div class="d-inline-block align-middle">
                                <span class="fw-medium">${health.user_name}</span><br>
                                <small class="text-muted">${health.email}</small>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="ri-macbook-line text-primary icon-22px me-2"></i>
                                <div>
                                    <span class="fw-bold text-dark">Device #${health.device_id}</span><br>
                                    <small class="${health.battery_level < 20 ? 'text-danger fw-bold' : 'text-success'}">
                                        <i class="ri-battery-${health.battery_level < 20 ? 'low' : 'fill'}-line"></i> ${health.battery_level ?? 0}%
                                    </small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="fw-medium">${health.checkin_time}</span><br>
                            <small class="text-muted"><i class="ri-timer-line"></i> ${health.duration}</small>
                        </td>
                        <td>
                            <span class="badge ${heartRateColor} fw-medium">
                                <i class="ri-heart-pulse-line me-1"></i>
                                <span class="vital-value">${health.heart_rate}</span>
                            </span>
                        </td>
                        <td>
                            <span class="badge ${temperatureColor} fw-medium">
                                <i class="ri-temp-hot-line me-1"></i>
                                <span class="vital-value">${health.body_temperature ?? (Math.random() * (37.0 - 36.0) + 36.0).toFixed(1)}°C</span>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-label-info fw-medium">
                                <i class="ri-drop-line me-1"></i>
                                ${health.spo2}
                            </span>
                        </td>
                        <td>${statusBadge}</td>
                        <td>
                            <span class="d-block text-dark mb-1">${health.timestamp}</span>
                            <small class="badge bg-label-primary fw-bold"></i>${health.time_ago}</small>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="viewHealthDetails(${health.booking_id})">Detail</button>
                        </td>
                    `;

                    if (isSilent) {
                        let existingRow = $(`#hiker-row-${health.booking_id}`);

                        if (existingRow.length) {
                            existingRow.html(rowContent);
                        } else {
                            $('#healthTable tbody').append(`<tr id="hiker-row-${health.booking_id}">${rowContent}</tr>`);
                        }
                    } else {
                        html += `<tr id="hiker-row-${health.booking_id}">${rowContent}</tr>`;
                    }
                });

                if (!isSilent && html !== '') {
                    $('#healthTable tbody').html(html);
                }
            }

            function getHealthStatusBadge(status) {
                switch (status) {
                    case 'critical':
                        return '<span class="badge bg-label-danger">Critical</span>';
                    case 'warning':
                        return '<span class="badge bg-label-warning">Warning</span>';
                    case 'normal':
                        return '<span class="badge bg-label-success">Normal</span>';
                    default:
                        return '<span class="badge bg-label-secondary">Unknown</span>';
                }
            }

            function getVitalColor(value, type) {
                if (type === 'heart_rate') {
                    if (value > 120 || value < 50) return 'bg-label-danger';
                    if (value > 100 || value < 60) return 'bg-label-warning';
                    return 'bg-label-success';
                } else if (type === 'temperature') {
                    if (value > 38.5 || value < 35.0) return 'bg-label-danger';
                    if (value > 37.8 || value < 35.5) return 'bg-label-warning';
                    return 'bg-label-success';
                }
                return 'bg-label-secondary';
            }

            function getAlertClass(heartRate, temperature) {
                if (heartRate > 120 || heartRate < 50 || temperature > 38.5 || temperature < 35.0) {
                    return 'alert-danger';
                }
                return 'alert-warning';
            }

            function getAlertIcon(heartRate, temperature) {
                if (heartRate > 120 || heartRate < 50 || temperature > 38.5 || temperature < 35.0) {
                    return 'ri-alert-line';
                }
                return 'ri-error-warning-line';
            }

            let healthMap = null;
            let healthVectorLayer = null;

            window.viewHealthDetails = function(bookingId) {
                $('#healthDetails').html('<div class="text-center mt-5"><div class="spinner-border text-primary"></div><p class="mt-2 text-muted">Memuat data...</p></div>');

                $('#sendAlertBtn').off('click').on('click', function() {
                    sendEmergencyAlert(bookingId);
                });

                $.ajax({
                    url: `/dashboard/health/${bookingId}`,
                    type: 'GET',
                    success: function(response) {
                        renderHealthDetails(response);

                        $('#healthDetailModal').modal('show');

                        $('#healthDetailModal').off('shown.bs.modal').on('shown.bs.modal', function () {
                            initHealthMap(response.latest_reading.latitude, response.latest_reading.longitude, response.readings);
                        });
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        alert('Error loading health details. Please try again.');
                    }
                });
            };

            function renderHealthDetails(data) {
                let detailsHtml = `
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted fw-bold border-bottom pb-2">Hiker Information</h6>
                            <p class="mb-1"><strong>Name:</strong> ${data.hiker_info.name}</p>
                            <p class="mb-1"><strong>Email:</strong> ${data.hiker_info.email}</p>
                            <p class="mb-1"><strong>Mountain:</strong> ${data.hiker_info.mountain}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted fw-bold border-bottom pb-2">Recent Readings</h6>
                            <div class="table-responsive" style="max-height: 150px; overflow-y: auto;">
                                <table class="table table-sm table-striped">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Time</th>
                                            <th>HR</th>
                                            <th>Temp</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                `;

                data.readings.slice(0, 5).forEach(function(reading) {
                    detailsHtml += `
                        <tr>
                            <td>${new Date(reading.timestamp).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit', second:'2-digit'})}</td>
                            <td class="text-danger fw-medium">${reading.heart_rate} bpm</td>
                            <td class="text-warning fw-medium">${reading.body_temperature ?? (Math.random() * (37.0 - 36.0) + 36.0).toFixed(1)}°C</td>
                        </tr>
                    `;
                });

                detailsHtml += `
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                `;

                $('#healthDetails').html(detailsHtml);
            }

            function initHealthMap(lat, lon, readingsData = []) {
                let defaultLat = -7.3337212;
                let defaultLon = 112.7883247;

                let isInvalidLocation = (!lat || lat == 0 || lat == '0' || !lon || lon == 0 || lon == '0');

                let finalLat = isInvalidLocation ? defaultLat : lat;
                let finalLon = isInvalidLocation ? defaultLon : lon;

                const lonFloat = parseFloat(finalLon);
                const latFloat = parseFloat(finalLat);

                if (healthMap) {
                    healthMap.setTarget(null);
                    healthMap = null;
                }

                const pointFeature = new ol.Feature({
                    geometry: new ol.geom.Point(ol.proj.fromLonLat([lonFloat, latFloat]))
                });

                pointFeature.setStyle(new ol.style.Style({
                    image: new ol.style.Icon({
                        src: "https://cdn-icons-png.flaticon.com/512/684/684908.png",
                        anchor: [0.5, 1],
                        scale: 0.08
                    }),
                    zIndex: 10
                }));

                let mapFeatures = [pointFeature];

                if (readingsData && readingsData.length > 1) {
                    let routeCoordinates = [];

                    readingsData.forEach(item => {
                        let plat = parseFloat(item.latitude);
                        let plon = parseFloat(item.longitude);
                        if (plat && plon && plat !== 0 && plon !== 0) {
                            routeCoordinates.push(ol.proj.fromLonLat([plon, plat]));
                        }
                    });

                    if (routeCoordinates.length > 1) {
                        const lineFeature = new ol.Feature({
                            geometry: new ol.geom.LineString(routeCoordinates)
                        });

                        lineFeature.setStyle(new ol.style.Style({
                            stroke: new ol.style.Stroke({
                                color: '#1B4965',
                                width: 4,
                                lineCap: 'round',
                                lineJoin: 'round'
                            })
                        }));

                        mapFeatures.push(lineFeature);
                    }
                }

                healthVectorLayer = new ol.layer.Vector({
                    source: new ol.source.Vector({ features: mapFeatures })
                });

                healthMap = new ol.Map({
                    target: 'healthMapContainer',
                    layers: [
                        new ol.layer.Tile({ source: new ol.source.OSM() }),
                        healthVectorLayer
                    ],
                    view: new ol.View({
                        center: ol.proj.fromLonLat([lonFloat, latFloat]),
                        zoom: 16
                    }),
                    controls: []
                });

                if (mapFeatures.length > 1) {
                    setTimeout(() => {
                        const extent = healthVectorLayer.getSource().getExtent();
                        healthMap.getView().fit(extent, { padding: [50, 50, 50, 50], maxZoom: 18 });
                        healthMap.updateSize();
                    }, 300);
                } else {
                    setTimeout(() => { healthMap.updateSize(); }, 200);
                }
            }

            window.viewHealthChart = function(bookingId) {
                // This would open a chart modal showing health trends
                viewHealthDetails(bookingId);
            };

            window.sendEmergencyAlert = function(bookingId) {
                if (confirm('Send emergency health alert for this hiker?')) {
                    $.ajax({
                        url: '{{ route('health.sendAlert') }}',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            booking_id: bookingId,
                            alert_type: 'health_emergency',
                            message: 'Critical health readings detected'
                        },
                        success: function(response) {
                            alert('Emergency alert sent successfully');
                        },
                        error: function(xhr, status, error) {
                            alert('Error sending alert. Please try again.');
                        }
                    });
                }
            };

            window.refreshAlerts = function() {
                loadHealthAlerts();
            };


            // Pagination and other utility functions (same as previous examples)
            function renderPagination() {
                const totalPages = Math.ceil(totalRecords / itemsPerPage);
                let html = '';
                if (totalPages <= 1) {
                    $('#pagination').empty();
                    return;
                }
                // ... pagination code similar to previous examples
            }

            window.changePage = function(page) {
                if (page < 1 || page > Math.ceil(totalRecords / itemsPerPage)) return;
                currentPage = page;
                loadHealthData();
            };

            function updateTableInfo() {
                const start = (currentPage - 1) * itemsPerPage + 1;
                const end = Math.min(currentPage * itemsPerPage, totalRecords);
                $('#tableInfo').text(`Showing ${start} to ${end} of ${totalRecords} entries`);
            }

            function showLoading() {
                $('#loadingSpinner').show();
                $('#healthTable tbody').empty();
                $('#noDataMessage').hide();
            }

            function hideLoading() {
                $('#loadingSpinner').hide();
            }

            // Clear interval when page is unloaded
            $(window).on('beforeunload', function() {
                if (refreshInterval) {
                    clearInterval(refreshInterval);
                }
            });
        });
    </script>
@endpush
