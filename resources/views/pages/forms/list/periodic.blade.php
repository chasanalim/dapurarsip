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
                    url: "{{ url('api/v1/data/location-libraries') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            keyword: params.term,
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
                        '<div class="col-3 text-truncate"><small class="text-muted">' + (data.code || '') + '</small></div>' +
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
                console.log(e);
                const data = e.params.data;
                $('#code_npp').text(data.code || '-');
            });

            // Clear code/NPP when selection cleared
            $('#location_library').on('select2:clear', function() {
                $('#code_npp').text('-');
            });
        });
    </script>
@endpush

@section('content')
    <div>
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h3 class="mb-0">{{ $form->name }}</h3>
            </div>
        </div>

        <div class="row">
            {{-- Section Biodata Instansi --}}
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header section-header">
                        <div class="section-number">1</div>
                        <div class="section-content">
                            <h5 class="section-title">Biodata Instansi</h5>
                            <p class="section-subtitle">Biodata Instansi & Responden</p>
                        </div>
                    </div>

                    <div class="card-body row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Nama Instansi</label>
                                <select name="location_library" id="location_library" class="form-select form-select-sm">
                                    <option value="" selected disabled>-- Pilih Instansi --</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Code / NPP</label>
                                <p class="form-control-plaintext form-control-sm fw-bold" id="code_npp">-</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Nama Responden</label>
                                <p class="form-control-plaintext form-control-sm fw-bold">{{ auth()->user()->Fullname }}</p>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label class="form-label">Role Responden</label>
                                <p class="form-control-plaintext form-control-sm fw-bold">{{ auth()->user()->role->Name }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- End Section Biodata Instansi --}}

            {{-- Section Penambahan Katalog Koleksi --}}
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header section-header">
                        <div class="section-number">2</div>
                        <div class="section-content">
                            <h5 class="section-title">Penambahan Katalog Koleksi</h5>
                            <p class="section-subtitle">Total Penambahan Katalog & Koleksi</p>
                        </div>
                    </div>

                    <div class="card-body row">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Katalog Cetak</label>
                                <input type="number" name="addition_catalog_print" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Eksemplar Cetak</label>
                                <input type="number" name="addition_exemplar_print" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Katalog Digital</label>
                                <input type="number" name="addition_catalog_digital" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Eksemplar Digital</label>
                                <input type="number" name="addition_exemplar_digital" class="form-control form-control-sm">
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
                        <div class="section-number">3</div>
                        <div class="section-content">
                            <h5 class="section-title">Pemanfaatan Katalog Koleksi</h5>
                            <p class="section-subtitle">Total Pemanfaatan Katalog & Koleksi</p>
                        </div>
                    </div>

                    <div class="card-body row">
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Katalog Cetak</label>
                                <input type="number" name="utilization_catalog_print" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Eksemplar Cetak</label>
                                <input type="number" name="utilization_exemplar_print"
                                    class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Katalog Digital</label>
                                <input type="number" name="utilization_catalog_digital"
                                    class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Eksemplar Digital</label>
                                <input type="number" name="utilization_exemplar_digital"
                                    class="form-control form-control-sm">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- End Section Pemanfaatan Katalog Koleksi --}}
        </div>
    </div>
@endsection

@push('scripts')
@endpush
