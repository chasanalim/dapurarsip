@extends('layouts.admin.index')
@section('title', 'Form Berkala')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#location_library').select2({
                theme: 'bootstrap-5',
                placeholder: "-- Pilih Instansi --",
                allowClear: true,
                width: '100%',
                responsive: true,
                ajax: {
                    url: "{{ url('api/v1/data/surveys-location-libraries-avail') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            keyword: params.term,
                            survey_id: '{{ $survey->id ?? 0 }}',
                        };
                    },
                    processResults: function(data) {

                        return {
                            results: data.map(function(item) {
                                return {
                                    id: item.ID,
                                    text: item.Name,
                                    code: item.Code,
                                    name: item.Name
                                };
                            }),
                            pagination: {
                                more: false
                            }
                        };
                    },
                    cache: true
                },
                templateResult: function(data) {
                    if (data.loading) {
                        return data.text;
                    }

                    return $('<div class="row">' +
                        '<div class="col-3 text-truncate"><small class="text-muted">' + (data
                            .code || '') + '</small></div>' +
                        '<div class="col-9">' + data.name + '</div>' +
                        '</div>'
                    );
                },
                templateSelection: function(data) {
                    return data.name || data.text;
                },
                minimumInputLength: 1
            });

            // Update code/NPP when library selected
            $('#location_library').on('select2:select', function(e) {
                const data = e.params.data;
                $('#code_npp').text(data.code || '-');
            });

            // Clear code/NPP when selection cleared
            $('#location_library').on('select2:clear', function() {
                $('#code_npp').text('-');
            });

            // Handle form submission with AJAX
            $('#surveyForm').on('submit', function(e) {
                e.preventDefault();

                const form = $(this);
                const submitButton = form.find('button[type="submit"]');
                const originalButtonText = submitButton.html();

                // Validate location_library
                if (!$('#location_library').val()) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Perhatian!',
                        text: 'Silakan pilih instansi terlebih dahulu',
                        confirmButtonColor: '#3085d6',
                    });
                    return;
                }

                // Disable button and show loading state
                submitButton.prop('disabled', true)
                    .html('<i class="ti ti-loader-2 ti-spin me-1"></i>Mengirim...');

                // Get form data
                const formData = new FormData(this);

                // Send AJAX request
                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                confirmButtonColor: '#3085d6',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href =
                                        '{{ route('survey.responses.index') }}';
                                }
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: response.message ||
                                    'Terjadi kesalahan saat mengirim survei',
                                confirmButtonColor: '#d33',
                            });
                            submitButton.prop('disabled', false).html(originalButtonText);
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Terjadi kesalahan saat mengirim survei';

                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.status === 422) {
                            // Validation errors
                            const errors = xhr.responseJSON.errors;
                            if (errors) {
                                errorMessage = Object.values(errors).flat().join('\n');
                            }
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: errorMessage,
                            confirmButtonColor: '#d33',
                        });

                        submitButton.prop('disabled', false).html(originalButtonText);
                    }
                });
            });
        });
    </script>
@endpush

@section('content')
    @php
        $response = $response ?? null;
        $is_view_only = $is_view_only ?? false;
        $location_library = $location_library ?? null;
    @endphp

    <form action="{{ route('survey.responses.store') }}" method="POST" id="surveyForm">
        @csrf
        <input type="hidden" name="survey_id" value="{{ $survey->id ?? ($form->id ?? 0) }}">

        <div class="card">
            <div class="card-header bg-white py-3">
                @php
                    $title = $form->name ?? ($survey->name ?? '-');
                    $subtitle = $form->description ?? ($survey->description ?? null);
                    $frequency = $form->frequency_code ?? ($survey->frequency?->Name ?? '-');
                    $periode = $form->periode ?? ($survey->periode ?? '-');
                    $openDate = $form->open_date ?? ($survey->open_date ?? null);
                    $closeDate = $form->close_date ?? ($survey->close_date ?? null);
                @endphp

                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h3 class="mb-0">{{ $title }}</h3>
                        @if ($subtitle)
                            <h5 class="text-muted">{{ $subtitle }}</h5>
                        @endif
                    </div>

                    <div class="col-md-6 text-md-end mt-3 mt-md-0">
                        <div class="d-inline-flex align-items-center gap-3 flex-wrap justify-content-md-end">
                            <div class="text-start text-md-end">
                                <small class="text-muted d-block">Frekuensi</small>
                                <div class="fw-bold">{{ $frequency }}</div>
                            </div>

                            <div class="text-start text-md-end">
                                <small class="text-muted d-block">Periode</small>
                                <div class="fw-bold">{{ $periode }}</div>
                            </div>

                            <div class="text-start text-md-end">
                                <small class="text-muted d-block">Open</small>
                                <div class="fw-bold">
                                    {{ $openDate ? \Carbon\Carbon::parse($openDate)->locale('id')->translatedFormat('d F Y') : '-' }}
                                </div>
                            </div>

                            <div class="text-start text-md-end">
                                <small class="text-muted d-block">Close</small>
                                <div class="fw-bold">
                                    {{ $closeDate ? \Carbon\Carbon::parse($closeDate)->locale('id')->translatedFormat('d F Y') : '-' }}
                                </div>
                            </div>

                            @if ($response?->is_submitted)
                                <div class="text-start text-md-end">
                                    <small class="text-muted d-block">Submit</small>
                                    <div class="fw-bold">
                                        {{ $response?->submitted_at ? \Carbon\Carbon::parse($response->submitted_at)->locale('id')->translatedFormat('d F Y H:i') : '-' }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            {{-- Section Biodata Instansi --}}
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header section-header">
                        <div class="section-number">1</div>
                        <div class="section-content">
                            <h5 class="section-title">Biodata Instansi</h5>
                            <p class="section-subtitle">Biodata Instansi & Responden</p>
                        </div>
                        <div class="ms-auto text-end">
                            <h5>{{ auth()->user()->Fullname ?? auth()->user()->name ?? '-' }}</h5>
                            <p class="text-muted">{{ auth()->user()->role?->Name ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="card-body row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Nama Instansi</label>
                                @if ($is_view_only)
                                    <p>{{ $location_library?->Name ?? '-' }}</p>
                                @else
                                    <select name="location_library_id" id="location_library"
                                        class="form-select form-select-sm">
                                        <option value="" selected disabled>-- Pilih Instansi --</option>
                                    </select>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Code / NPP</label>
                                <p class="form-control-plaintext form-control-sm fw-bold" id="code_npp">
                                    {{ $location_library?->Code ?? '-' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- End Section Biodata Instansi --}}

            {{-- Section Pemustaka Katalog Koleksi --}}
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header section-header">
                        <div class="section-number">2</div>
                        <div class="section-content">
                            <h5 class="section-title">Pemustaka Katalog Koleksi</h5>
                            <p class="section-subtitle">Total Pemustaka Katalog & Koleksi</p>
                        </div>
                    </div>

                    @php
                        $activity = $response?->activity()?->first();
                    @endphp

                    <div class="card-body row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Peserta Kegiatan</label>
                                @if ($is_view_only)
                                    <p>{{ $activity?->jumlah_peserta_kegiatan ?? '-' }}</p>
                                @else
                                    <input type="number" name="jumlah_peserta_kegiatan"
                                        class="form-control form-control-sm" min="0">
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Pemustaka Luring/Daring</label>
                                @if ($is_view_only)
                                    <p>{{ $activity?->jumlah_pemustaka_luring_daring ?? '-' }}</p>
                                @else
                                    <input type="number" name="jumlah_pemustaka_luring_daring"
                                        class="form-control form-control-sm" min="0">
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Pemustaka Fasilitas TIK</label>
                                @if ($is_view_only)
                                    <p>{{ $activity?->jumlah_pemustaka_fasilitas_tik ?? '-' }}</p>
                                @else
                                    <input type="number" name="jumlah_pemustaka_fasilitas_tik"
                                        class="form-control form-control-sm" min="0">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- End Section Pemustaka Katalog Koleksi --}}

            {{-- Section Penambahan Katalog Koleksi --}}
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header section-header">
                        <div class="section-number">3</div>
                        <div class="section-content">
                            <h5 class="section-title">Penambahan Katalog Koleksi</h5>
                            <p class="section-subtitle">Total Penambahan Katalog & Koleksi</p>
                        </div>
                    </div>

                    @php
                        $incremental = $response?->incremental()?->first();
                    @endphp

                    <div class="card-body row">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Katalog Cetak</label>
                                @if ($is_view_only)
                                    <p>{{ $incremental?->penambahan_judul_tercetak ?? '-' }}</p>
                                @else
                                    <input type="number" name="penambahan_judul_tercetak"
                                        class="form-control form-control-sm" min="0">
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Eksemplar Cetak</label>
                                @if ($is_view_only)
                                    <p>{{ $incremental?->penambahan_eksemplar_tercetak ?? '-' }}</p>
                                @else
                                    <input type="number" name="penambahan_eksemplar_tercetak"
                                        class="form-control form-control-sm" min="0">
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Katalog Digital</label>
                                @if ($is_view_only)
                                    <p>{{ $incremental?->penambahan_judul_digital ?? '-' }}</p>
                                @else
                                    <input type="number" name="penambahan_judul_digital"
                                        class="form-control form-control-sm" min="0">
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Eksemplar Digital</label>
                                @if ($is_view_only)
                                    <p>{{ $incremental?->penambahan_eksemplar_digital ?? '-' }}</p>
                                @else
                                    <input type="number" name="penambahan_eksemplar_digital"
                                        class="form-control form-control-sm" min="0">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- End Section Penambahan Katalog Koleksi --}}

            {{-- Section Pemanfaatan Katalog Koleksi --}}
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header section-header">
                        <div class="section-number">4</div>
                        <div class="section-content">
                            <h5 class="section-title">Pemanfaatan Katalog Koleksi</h5>
                            <p class="section-subtitle">Total Pemanfaatan Katalog & Koleksi</p>
                        </div>
                    </div>

                    @php
                        $usage = $response?->usage()?->first();
                    @endphp

                    <div class="card-body row">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Katalog Cetak</label>
                                @if ($is_view_only)
                                    <p>{{ $usage?->judul_tercetak_dimanfaatkan ?? '-' }}</p>
                                @else
                                    <input type="number" name="judul_tercetak_dimanfaatkan"
                                        class="form-control form-control-sm" min="0">
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Eksemplar Cetak</label>
                                @if ($is_view_only)
                                    <p>{{ $usage?->eksemplar_tercetak_dimanfaatkan ?? '-' }}</p>
                                @else
                                    <input type="number" name="eksemplar_tercetak_dimanfaatkan"
                                        class="form-control form-control-sm" min="0">
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Katalog Digital</label>
                                @if ($is_view_only)
                                    <p>{{ $usage?->judul_digital_dimanfaatkan ?? '-' }}</p>
                                @else
                                    <input type="number" name="judul_digital_dimanfaatkan"
                                        class="form-control form-control-sm" min="0">
                                @endif
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Eksemplar Digital</label>
                                @if ($is_view_only)
                                    <p>{{ $usage?->eksemplar_digital_dimanfaatkan ?? '-' }}</p>
                                @else
                                    <input type="number" name="eksemplar_digital_dimanfaatkan"
                                        class="form-control form-control-sm" min="0">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- End Section Pemanfaatan Katalog Koleksi --}}
        </div>

        {{-- Action Buttons --}}
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">
                        <i class="ti ti-arrow-left me-1"></i>Kembali
                    </a>
                        @if (! $is_view_only)
                        <div class="d-flex gap-2">
                            <button type="submit" name="is_submitted" value="1" class="btn btn-primary">
                                <i class="ti ti-send me-1"></i>Kirim Survei
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
@endpush
