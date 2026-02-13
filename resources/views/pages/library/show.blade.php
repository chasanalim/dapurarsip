@extends('layouts.admin.index')
@section('title', 'Detail Perpustakaan')
@section('content')
    <div class="container-fluid py-4">
        <!-- Library Information -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Informasi Perpustakaan</h5>
                <a href="{{ route('library.index') }}" class="btn btn-sm btn-secondary">
                    <i class="ti ti-arrow-left"></i> Kembali
                </a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="30%">Kode</th>
                                <td>: <span class="badge bg-secondary">{{ $library->Code }}</span></td>
                            </tr>
                            <tr>
                                <th>Nama Perpustakaan</th>
                                <td>: <strong>{{ $library->Name }}</strong></td>
                            </tr>
                            <tr>
                                <th>Alamat</th>
                                <td>: {{ $library->Address ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <th width="30%">Dibuat Pada</th>
                                <td>: {{ $library->CreateDate ? \Carbon\Carbon::parse($library->CreateDate)->format('d M Y H:i') : '-' }}</td>
                            </tr>
                            <tr>
                                <th>Diperbarui Pada</th>
                                <td>: {{ $library->UpdateDate ? \Carbon\Carbon::parse($library->UpdateDate)->format('d M Y H:i') : '-' }}</td>
                            </tr>
                            <tr>
                                <th>Jumlah Lokasi</th>
                                <td>: <span class="badge bg-primary">{{ $library->locations->count() }}</span></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Locations List -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Daftar Lokasi</h5>
            </div>
            <div class="card-body">
                @if ($library->locations->isEmpty())
                    <div class="alert alert-info">
                        <i class="ti ti-info-circle me-2"></i>
                        Belum ada lokasi untuk perpustakaan ini.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover" id="locations-table">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="10%">Kode</th>
                                    <th width="20%">Nama Lokasi</th>
                                    <th width="25%">Deskripsi</th>
                                    <th width="8%" class="text-center">Pusteling</th>
                                    <th width="12%" class="text-center">Status</th>
                                    <th width="20%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($library->locations as $index => $location)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><span class="badge bg-secondary">{{ $location->Code }}</span></td>
                                        <td><strong>{{ $location->Name }}</strong></td>
                                        <td>{{ $location->Description ?? '-' }}</td>
                                        <td class="text-center">
                                            @if ($location->ISPUSTELING)
                                                <span class="badge bg-success">Ya</span>
                                            @else
                                                <span class="badge bg-light text-dark">Tidak</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex flex-column gap-1 align-items-center">
                                                @if ($location->IsPrintBarcode)
                                                    <span class="badge bg-info text-white" title="Print Barcode">
                                                        <i class="ti ti-barcode"></i> Barcode
                                                    </span>
                                                @endif
                                                @if ($location->IsGenerateVisitorNumber)
                                                    <span class="badge bg-warning" title="Generate Nomor Pengunjung">
                                                        <i class="ti ti-number"></i> No. Pengunjung
                                                    </span>
                                                @endif
                                                @if ($location->IsInformationSought)
                                                    <span class="badge bg-primary" title="Informasi Dicari">
                                                        <i class="ti ti-info-circle"></i> Info
                                                    </span>
                                                @endif
                                                @if ($location->IsVisitsDestination)
                                                    <span class="badge bg-success" title="Tujuan Kunjungan">
                                                        <i class="ti ti-map-pin"></i> Tujuan
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="d-flex gap-1 justify-content-center flex-wrap">
                                                <button type="button" class="btn btn-sm btn-info btn-view-form"
                                                    data-location-id="{{ $location->ID }}"
                                                    data-location-name="{{ $location->Name }}" title="Lihat Form Buku Tamu">
                                                    <i class="ti ti-eye"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-primary btn-generate-link"
                                                    data-location-id="{{ $location->ID }}"
                                                    data-location-name="{{ $location->Name }}"
                                                    title="Generate Link Buku Tamu">
                                                    <i class="ti ti-link"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal for Generate Link -->
    <div class="modal fade" id="linkModal" tabindex="-1" aria-labelledby="linkModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="linkModalLabel">Link Buku Tamu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3"><strong id="modal-location-name"></strong></p>
                    
                    <div class="row">
                        <!-- Link Section -->
                        <div class="col-md-7">
                            <label class="form-label fw-semibold">Link Buku Tamu:</label>
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" id="generated-link" readonly>
                                <button class="btn btn-primary" type="button" id="copy-link">
                                    <i class="ti ti-copy"></i> Salin
                                </button>
                            </div>
                            <small class="text-muted">Link ini dapat digunakan untuk mengisi buku tamu.</small>
                        </div>
                        
                        <!-- QR Code Section -->
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">QR Code:</label>
                            <div class="text-center">
                                <div id="qrcode" class="d-inline-block p-3 bg-white border rounded mb-2"></div>
                                <div>
                                    <button class="btn btn-success btn-sm" type="button" id="download-qr">
                                        <i class="ti ti-download"></i> Unduh QR Code
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- QR Code Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <script>
        let qrCodeInstance = null;
        let currentUrl = '';
        let currentLocationName = '';

        $(document).ready(function() {
            $('#locations-table').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
                },
                order: [
                    [2, 'asc']
                ],
                pageLength: 25
            });

            // View Form Button
            $('.btn-view-form').on('click', function() {
                const locationId = $(this).data('location-id');
                const locationName = $(this).data('location-name');

                $.ajax({
                    url: `/library/location/${locationId}/guestbook/generate-token`,
                    method: 'GET',
                    success: function(response) {
                        if (response.success) {
                            window.open(response.url, '_blank');
                        }
                    },
                    error: function(xhr) {
                        alert('Gagal membuat link: ' + (xhr.responseJSON?.message || 'Terjadi kesalahan'));
                    }
                });
            });

            // Generate Link Button
            $('.btn-generate-link').on('click', function() {
                const locationId = $(this).data('location-id');
                const locationName = $(this).data('location-name');

                $('#modal-location-name').text(locationName);
                currentLocationName = locationName;

                $.ajax({
                    url: `/library/location/${locationId}/guestbook/generate-token`,
                    method: 'GET',
                    success: function(response) {
                        if (response.success) {
                            currentUrl = response.url;
                            $('#generated-link').val(currentUrl);
                            
                            // Clear previous QR code
                            $('#qrcode').empty();
                            
                            // Check if QRCode library is loaded
                            if (typeof QRCode === 'undefined') {
                                console.error('QRCode library not loaded');
                                alert('Library QR Code tidak berhasil dimuat. Silakan refresh halaman.');
                                return;
                            }
                            
                            // Generate new QR code
                            try {
                                qrCodeInstance = new QRCode(document.getElementById('qrcode'), {
                                    text: currentUrl,
                                    width: 200,
                                    height: 200,
                                    colorDark: '#000000',
                                    colorLight: '#ffffff',
                                    correctLevel: QRCode.CorrectLevel.H
                                });
                                console.log('QR Code generated successfully');
                            } catch (error) {
                                console.error('Error generating QR code:', error);
                                $('#qrcode').html('<p class="text-danger">Gagal membuat QR Code</p>');
                            }
                            
                            $('#linkModal').modal('show');
                        }
                    },
                    error: function(xhr) {
                        alert('Gagal membuat link: ' + (xhr.responseJSON?.message || 'Terjadi kesalahan'));
                    }
                });
            });

            // Copy Link Button
            $('#copy-link').on('click', function() {
                const linkInput = document.getElementById('generated-link');
                linkInput.select();
                linkInput.setSelectionRange(0, 99999); // For mobile devices

                try {
                    document.execCommand('copy');
                    $(this).html('<i class="ti ti-check"></i> Tersalin!');
                    setTimeout(() => {
                        $(this).html('<i class="ti ti-copy"></i> Salin');
                    }, 2000);
                } catch (err) {
                    alert('Gagal menyalin link');
                }
            });

            // Download QR Code Button
            $('#download-qr').on('click', function() {
                if (!qrCodeInstance) {
                    alert('QR Code belum di-generate');
                    return;
                }

                try {
                    const canvas = document.querySelector('#qrcode canvas');
                    if (!canvas) {
                        alert('QR Code tidak ditemukan');
                        return;
                    }

                    // Create download link
                    const link = document.createElement('a');
                    const fileName = `QR-BukuTamu-${currentLocationName.replace(/[^a-z0-9]/gi, '-')}.png`;
                    
                    link.download = fileName;
                    link.href = canvas.toDataURL('image/png');
                    link.click();

                    // Show success feedback
                    $(this).html('<i class="ti ti-check"></i> Terunduh!');
                    setTimeout(() => {
                        $(this).html('<i class="ti ti-download"></i> Unduh QR Code');
                    }, 2000);
                } catch (err) {
                    console.error('Error downloading QR code:', err);
                    alert('Gagal mengunduh QR Code');
                }
            });
        });
    </script>
@endpush
