@extends('layouts.admin.index')
@section('title', 'Isi Survei')
@section('content')
    <div class="container-fluid py-4">
        <div class="card">
            <!-- Header -->
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-0">Daftar Isi Survei</h5>
                        <small class="text-muted">Lihat dan kelola jawaban survei yang telah diisi</small>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="{{ route('survey.responses.create') }}" class="btn btn-primary btn-sm">
                            <i class="ti ti-plus me-2"></i>
                            Isi Survei Baru
                        </a>
                    </div>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="card-body border-bottom">
                <div class="row g-3 align-items-center">
                    <div class="col-md-3">
                        <div class="form-floating form-floating-sm">
                            <select class="form-select form-floating-sm" id="filter_show_all">
                                <option value="false">Hanya Survei Terbuka</option>
                                <option value="true">Semua Survei</option>
                            </select>
                            <label for="filter_show_all">Tampilkan</label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-floating form-floating-sm">
                            <select class="form-select form-floating-sm" id="filter_type">
                                <option value="">Semua Status</option>
                                <option value="filled">Sudah Terisi</option>
                                <option value="unfilled">Belum Terisi</option>
                                <option value="usage">Pemanfaatan</option>
                                <option value="activity">Kegiatan</option>
                            </select>
                            <label for="filter_type">Status Isian</label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-floating form-floating-sm">
                            <input type="text" class="form-control form-floating-sm" id="filter_date" 
                                placeholder="Pilih tanggal">
                            <label for="filter_date">Tanggal Isi</label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button type="button" class="btn btn-secondary btn-sm w-100" id="btn-reset-filter">
                            <i class="ti ti-refresh me-1"></i>
                            Reset Filter
                        </button>
                    </div>
                </div>
            </div>

            <!-- DataTable -->
            <div class="card-body">
                <div class="table-responsive">
                    <table id="responses-table" class="table table-hover table-striped w-100">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Survei</th>
                                <th>Tipe</th>
                                <th>Tanggal Isi</th>
                                <th>Status Survei</th>
                                <th>Status Isian</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    @endpush

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
        <script>
            $(document).ready(function() {
                // Initialize Flatpickr for date filter
                flatpickr("#filter_date", {
                    dateFormat: "Y-m-d",
                    allowInput: true
                });

                // Initialize DataTable
                const table = $('#responses-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ route('survey.responses.index') }}",
                        data: function(d) {
                            d.show_all = $('#filter_show_all').val();
                            d.type = $('#filter_type').val();
                            d.date = $('#filter_date').val();
                        }
                    },
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false,
                            width: '5%'
                        },
                        {
                            data: 'survey_name',
                            name: 's.name',
                            width: '35%'
                        },
                        {
                            data: 'response_type',
                            name: 'response_type',
                            width: '10%'
                        },
                        {
                            data: 'response_date',
                            name: 'response_date',
                            width: '15%'
                        },
                        {
                            data: 'survey_status',
                            name: 'survey_status',
                            orderable: false,
                            width: '10%'
                        },
                        {
                            data: 'fill_status',
                            name: 'fill_status',
                            orderable: false,
                            width: '10%'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            width: '10%'
                        }
                    ],
                    order: [
                        [3, 'desc']
                    ],
                    language: {
                        processing: "Memuat data...",
                        lengthMenu: "Tampilkan _MENU_ data per halaman",
                        zeroRecords: "Data tidak ditemukan",
                        info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                        infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                        infoFiltered: "(difilter dari _MAX_ total data)",
                        search: "Cari:",
                        paginate: {
                            first: "Pertama",
                            last: "Terakhir",
                            next: "Selanjutnya",
                            previous: "Sebelumnya"
                        }
                    },
                    dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip'
                });

                // Filter change events
                $('#filter_show_all, #filter_type, #filter_date').on('change', function() {
                    table.ajax.reload();
                });

                // Reset filter
                $('#btn-reset-filter').on('click', function() {
                    $('#filter_show_all').val('false');
                    $('#filter_type').val('');
                    $('#filter_date').val('');
                    flatpickr("#filter_date").clear();
                    table.ajax.reload();
                });

                // Delete response
                $(document).on('click', '.btn-delete', function() {
                    const responseId = $(this).data('id');

                    Swal.fire({
                        title: 'Hapus Draft?',
                        text: "Draft yang dihapus tidak dapat dikembalikan!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajax({
                                url: "{{ route('survey.responses.index') }}/" + responseId,
                                type: 'DELETE',
                                data: {
                                    _token: "{{ csrf_token() }}"
                                },
                                success: function(response) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil!',
                                        text: response.message,
                                        timer: 2000,
                                        showConfirmButton: false
                                    });
                                    table.ajax.reload();
                                },
                                error: function(xhr) {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Gagal!',
                                        text: xhr.responseJSON?.message || 'Terjadi kesalahan',
                                    });
                                }
                            });
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
