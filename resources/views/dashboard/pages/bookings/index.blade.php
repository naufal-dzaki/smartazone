@extends('dashboard.layouts.app')
@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="row gy-6">
                <div class="card">
                    <div class="card-header d-flex flex-column flex-md-row justify-content-between align-items-center">
                        <h5 class="mb-2 mb-md-0">Bookings Management</h5>
                        <div class="card-header-elements d-flex gap-2">
                            <input type="text" id="searchInput" class="form-control" placeholder="Cari pendaki..." style="width: 200px;">
                            <button class="btn btn-success" onclick="openScanner('checkin')">
                                <i class="ri-login-box-line me-1"></i> Scan Check-in
                            </button>
                            <button class="btn btn-primary" onclick="openScanner('checkout')">
                                <i class="ri-logout-box-line me-1"></i> Scan Check-out
                            </button>
                        </div>
                    </div>
                    <div class="table-responsive text-nowrap">
                        <table class="table" id="bookingsTable">
                            <thead>
                                <tr>
                                    <th>Pendaki</th>
                                    <th>Email</th>
                                    <th>Tgl Naik</th>
                                    <th>Tgl Turun</th>
                                    <th>Team</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody class="table-border-bottom-0">
                            </tbody>
                        </table>
                    </div>

                    <div id="loadingSpinner" class="text-center p-4" style="display: none;">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>

                    <div id="noDataMessage" class="text-center p-4" style="display: none;">
                        <p class="text-muted">No bookings found.</p>
                    </div>

                    <div class="card-footer">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <span id="tableInfo" class="text-muted">Showing 0 to 0 of 0 entries</span>
                            </div>
                            <div class="col-md-6">
                                <nav aria-label="Table pagination">
                                    <ul class="pagination justify-content-end mb-0" id="pagination">
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer class="content-footer footer bg-footer-theme">
            <div class="container-xxl">
                <div class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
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

        <div class="modal fade" id="scannerModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="scannerTitle">Scan QR</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <div id="reader" width="100%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="checkinActionModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog modal-lg">
                <form id="formProcessCheckin" class="modal-content">
                    @csrf
                    <input type="hidden" id="checkinBookingId">
                    <div class="modal-header bg-success">
                        <h5 class="modal-title text-white">Konfirmasi Check-in & Sync Device</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <strong>Aturan:</strong> Minimal 1 orang dalam tim harus menggunakan Smartband (Device IoT).
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Nama Pendaki</th>
                                        <th>Pilih Device (Opsional)</th>
                                    </tr>
                                </thead>
                                <tbody id="checkinMembersTable">
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">Simpan & Check-in</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="modal fade" id="checkoutActionModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-primary">
                        <h5 class="modal-title text-white">Konfirmasi Check-out</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p><strong>Durasi Pendakian:</strong> <span id="coDuration"></span></p>
                        <hr>
                        <p class="mb-2 fw-bold text-danger">Pastikan Device Berikut Dikembalikan:</p>
                        <ul id="coDevicesList" class="list-group">
                        </ul>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-primary" id="btnConfirmCheckout">Selesai & Release Device</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    $(document).ready(function() {
        let currentPage = 1;
        let itemsPerPage = 10;
        let searchTerm = '';
        let totalRecords = 0;
        let searchTimeout;

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });

        loadBookings();

        $('#searchInput').on('keyup', function() {
            clearTimeout(searchTimeout);
            searchTerm = $(this).val();

            searchTimeout = setTimeout(function() {
                currentPage = 1;
                loadBookings();
            }, 500);
        });

        function loadBookings() {
            showLoading();

            $.ajax({
                url: '{{ route("bookings.getData") }}',
                type: 'GET',
                data: {
                    search: searchTerm,
                    start: (currentPage - 1) * itemsPerPage,
                    length: itemsPerPage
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
                        renderEmptyState();
                    }
                },
                error: function(xhr) {
                    hideLoading();
                    console.error(xhr.responseText);
                    Toast.fire({ icon: 'error', title: 'Gagal memuat data dari server.' });
                }
            });
        }

        function renderTable(data) {
            let html = '';

            data.forEach(function(row) {
                const statusBadge = getStatusBadge(row.status);
                const actionButtons = getActionButtons(row);

                html += `
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="ri-user-line text-info me-2"></i>
                                <span class="fw-bold">${row.user_name}</span>
                            </div>
                        </td>
                        <td>${row.email}</td>
                        <td>${row.hike_date}</td>
                        <td>${row.return_date}</td>
                        <td>${row.team_size || 0} Org</td>
                        <td>${statusBadge}</td>
                        <td>${actionButtons}</td>
                    </tr>`;
            });

            $('#bookingsTable tbody').html(html);
        }

        function getStatusBadge(status) {
            let badgeClass = '';
            let statusText = status.replace('_', ' ').toUpperCase();

            switch (status) {
                case 'pending':    badgeClass = 'bg-label-info'; break;
                case 'active':     badgeClass = 'bg-label-warning'; break;
                case 'checked_in': badgeClass = 'bg-label-success'; break;
                case 'completed':  badgeClass = 'bg-label-primary'; break;
                case 'cancelled':  badgeClass = 'bg-label-danger';  break;
                default:           badgeClass = 'bg-label-secondary';
            }
            return `<span class="badge rounded-pill ${badgeClass}">${statusText}</span>`;
        }

        function getActionButtons(row) {
            if (row.status === 'pending') {
                return `<button class="btn btn-sm btn-info" onclick="approveBooking(${row.id})">
                            <i class="ri-check-line me-1"></i> Approve
                        </button>`;
            }
            return `<span class="text-muted small">- Gunakan Scanner -</span>`;
        }

        window.approveBooking = function(id) {
            Swal.fire({
                title: 'Setujui Pemesanan?',
                text: "Pastikan pendaki sudah membayar tiket ini sebelum diapprove.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Approve!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post(`/dashboard/bookings/${id}/approve`, { _token: '{{ csrf_token() }}' })
                        .done(function(res) {
                            Toast.fire({ icon: 'success', title: res.message || 'Tiket berhasil diaktifkan' });
                            loadBookings();
                        })
                        .fail(function(xhr) {
                            Swal.fire('Gagal!', xhr.responseJSON?.message || 'Gagal menyetujui pemesanan.', 'error');
                        });
                }
            });
        };

        function renderPagination() {
            const totalPages = Math.ceil(totalRecords / itemsPerPage);
            let html = '';

            if (totalPages <= 1) {
                $('#pagination').empty();
                return;
            }

            html += `
                <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                    <a class="page-link" href="javascript:void(0);" onclick="changePage(${currentPage - 1})">
                        <i class="ri-arrow-left-s-line"></i>
                    </a>
                </li>`;

            for (let i = 1; i <= totalPages; i++) {
                html += `
                    <li class="page-item ${i === currentPage ? 'active' : ''}">
                        <a class="page-link" href="javascript:void(0);" onclick="changePage(${i})">${i}</a>
                    </li>`;
            }

            html += `
                <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                    <a class="page-link" href="javascript:void(0);" onclick="changePage(${currentPage + 1})">
                        <i class="ri-arrow-right-s-line"></i>
                    </a>
                </li>`;

            $('#pagination').html(html);
        }

        window.changePage = function(page) {
            const totalPages = Math.ceil(totalRecords / itemsPerPage);
            if (page < 1 || page > totalPages) return;

            currentPage = page;
            loadBookings();
        };

        function updateTableInfo() {
            const start = (currentPage - 1) * itemsPerPage + 1;
            const end = Math.min(currentPage * itemsPerPage, totalRecords);
            $('#tableInfo').text(`Showing ${start} to ${end} of ${totalRecords} entries`);
        }

        function renderEmptyState() {
            $('#bookingsTable tbody').empty();
            $('#pagination').empty();
            $('#tableInfo').text('Showing 0 to 0 of 0 entries');
            $('#noDataMessage').show();
        }

        function showLoading() {
            $('#loadingSpinner').show();
            $('#bookingsTable tbody').css('opacity', '0.5');
            $('#noDataMessage').hide();
        }

        function hideLoading() {
            $('#loadingSpinner').hide();
            $('#bookingsTable tbody').css('opacity', '1');
        }

        let html5QrcodeScanner;
        let currentScanMode = '';
        let checkoutBookingId = null;

        window.openScanner = function(mode) {
            currentScanMode = mode;
            $('#scannerTitle').text(mode === 'checkin' ? 'Scan QR (Mode Check-in)' : 'Scan QR (Mode Check-out)');
            $('#scannerModal').modal('show');
        }

        $('#scannerModal').on('shown.bs.modal', function () {
            html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: {width: 250, height: 250} }, false);
            html5QrcodeScanner.render(onScanSuccess, onScanFailure);
        });

        $('#scannerModal').on('hidden.bs.modal', function () {
            if (html5QrcodeScanner) {
                html5QrcodeScanner.clear().catch(error => {
                    console.error("Failed to clear scanner.", error);
                });
            }
        });

        function onScanSuccess(decodedText) {
            if (html5QrcodeScanner) {
                html5QrcodeScanner.clear();
            }

            $.get(`/dashboard/bookings/${decodedText}/scan-data`)
            .done(function(res) {
                $('#scannerModal').modal('hide');

                if(!res.success) {
                    return Swal.fire('Ditolak!', res.message, 'error');
                }

                if(res.mode !== currentScanMode) {
                    return Swal.fire('Salah Mode!', `Tiket ini berstatus ${res.booking.status}, seharusnya di-${res.mode}, bukan ${currentScanMode}.`, 'warning');
                }

                if(res.mode === 'checkin') {
                    openCheckinModal(res.booking.id, res.members, res.devices); 
                } else if(res.mode === 'checkout') {
                    openCheckoutModal(res.booking.id, res.duration_minutes, res.linked_devices);
                }
            })
            .fail(function() {
                $('#scannerModal').modal('hide');
                Swal.fire('Error!', 'Gagal memproses QR Code. Pastikan format valid.', 'error');
            });
        }

        function onScanFailure(error) {
            // Abaikan error saat kamera mencoba membaca pola QR
        }

        function openCheckinModal(bookingId, members, devices) {
            $('#checkinBookingId').val(bookingId);

            let deviceOptions = '';
            devices.forEach(d => {
                deviceOptions += `<option value="${d.id}">Device #${d.id} (Battery: ${d.battery_level}%)</option>`;
            });

            let html = '';
            members.forEach((m, i) => {
                html += `<tr>
                    <td>
                        <strong>${m.name}</strong> ${m.is_leader ? '<span class="badge bg-primary text-white ms-1">Ketua</span>' : ''}<br>
                        <small class="text-muted">${m.nik || '-'} / ${m.phone || '-'}</small>
                    </td>
                    <td>
                        <input type="hidden" name="members_data[${i}][name]" value="${m.name}">
                        <input type="hidden" name="members_data[${i}][nik]" value="${m.nik || ''}">
                        <input type="hidden" name="members_data[${i}][phone]" value="${m.phone || ''}">
                        <select name="devices[${i}]" class="form-select device-select">
                            <option value="">-- Tidak Pakai Device --</option>
                            ${deviceOptions}
                        </select>
                    </td>
                </tr>`;
            });

            $('#checkinMembersTable').html(html);
            $('#checkinActionModal').modal('show');
        }

        $('#formProcessCheckin').on('submit', function(e) {
            e.preventDefault();

            let hasDevice = false;
            $('.device-select').each(function() {
                if($(this).val() !== "") hasDevice = true;
            });

            if(!hasDevice) {
                return Swal.fire('Peringatan!', 'Minimal 1 orang dalam rombongan harus membawa/ditautkan dengan device IoT!', 'warning');
            }

            let bId = $('#checkinBookingId').val();

            $.post(`/dashboard/bookings/${bId}/process-checkin`, $(this).serialize())
            .done(function(res) {
                $('#checkinActionModal').modal('hide');
                Swal.fire('Check-in Berhasil!', res.message, 'success');
                loadBookings();
            }).fail(function() {
                Swal.fire('Error!', 'Gagal menyimpan data check-in.', 'error');
            });
        });

        function openCheckoutModal(bookingId, duration, devices) {
            checkoutBookingId = bookingId;

            const days = Math.floor(duration / (24 * 60));
            const hours = Math.floor((duration % (24 * 60)) / 60);
            $('#coDuration').text(`${days} Hari, ${hours} Jam`);

            let html = '';
            if(devices.length === 0) {
                html = '<li class="list-group-item">Tidak ada device yang dipinjam pada tiket ini.</li>';
            } else {
                devices.forEach(d => {
                    html += `<li class="list-group-item d-flex justify-content-between align-items-center">Device #${d.device_id} <span class="badge bg-danger rounded-pill">Dipakai oleh ${d.hiker_name}</span></li>`;
                });
            }

            $('#coDevicesList').html(html);
            $('#checkoutActionModal').modal('show');
        }

        $('#btnConfirmCheckout').click(function() {
            $.post(`/dashboard/bookings/${checkoutBookingId}/process-checkout`, { _token: '{{ csrf_token() }}' })
            .done(function(res) {
                $('#checkoutActionModal').modal('hide');
                Swal.fire('Selesai!', res.message, 'success');
                loadBookings();
            }).fail(function() {
                Swal.fire('Error!', 'Gagal memproses Checkout.', 'error');
            });
        });
    });
</script>
@endpush
