@extends('layouts.admin.index')
@section('title', 'Isi Survei')
@section('content')
    <div class="container-fluid py-4">
        <div class="card">
            <!-- Header -->
            <div class="card-header">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <h5 class="mb-0">Daftar Isi Survei</h5>
                        <small class="text-muted">Lihat dan isi survei yang tersedia</small>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="card-body border-bottom pb-0">
                <ul class="nav nav-tabs" id="surveyTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="open-tab" data-bs-toggle="tab" data-bs-target="#open" 
                            type="button" role="tab" aria-controls="open" aria-selected="true">
                            <i class="ti ti-door-enter me-1"></i>
                            Open
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="closed-tab" data-bs-toggle="tab" data-bs-target="#closed" 
                            type="button" role="tab" aria-controls="closed" aria-selected="false">
                            <i class="ti ti-door-exit me-1"></i>
                            Closed
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="filled-tab" data-bs-toggle="tab" data-bs-target="#filled" 
                            type="button" role="tab" aria-controls="filled" aria-selected="false">
                            <i class="ti ti-circle-check me-1"></i>
                            Filled
                        </button>
                    </li>
                </ul>
            </div>

            <!-- Tab Content -->
            <div class="card-body">
                <div class="tab-content" id="surveyTabsContent">
                    <!-- Open Tab -->
                    <div class="tab-pane fade show active" id="open" role="tabpanel" aria-labelledby="open-tab">
                        <div class="table-responsive">
                            <table id="open-table" class="table table-hover table-striped w-100">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Survei</th>
                                        <th>Periode</th>
                                        <th>Tanggal Buka</th>
                                        <th>Tanggal Tutup</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Closed Tab -->
                    <div class="tab-pane fade" id="closed" role="tabpanel" aria-labelledby="closed-tab">
                        <div class="table-responsive">
                            <table id="closed-table" class="table table-hover table-striped w-100">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Survei</th>
                                        <th>Periode</th>
                                        <th>Tanggal Buka</th>
                                        <th>Tanggal Tutup</th>
                                        <th>Status Isian</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Filled Tab -->
                    <div class="tab-pane fade" id="filled" role="tabpanel" aria-labelledby="filled-tab">
                        <div class="table-responsive">
                            <table id="filled-table" class="table table-hover table-striped w-100">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Survei</th>
                                        <th>Periode</th>
                                        <th>Tanggal Isi</th>
                                        <th>Status Survei</th>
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
        </div>
    </div>

    @push('scripts')
        <script>
            const periodeBadge = {
                MONTHLY: (data) => {
                    const [year, monthNum] = data.split('-');
                    const monthNames = [
                        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                    ];
                    const monthName = monthNames[parseInt(monthNum) - 1];
                    return `<span class="badge bg-info">${monthName} ${year}</span>`;
                },
                QUARTERLY: (data) => {
                    const [year, quarter] = data.split('-Q');
                    return `<span class="badge bg-warning">Triwulan ${quarter} ${year}</span>`;
                },
                SEMESTER: (data) => {
                    const [year, semester] = data.split('-S');
                    return `<span class="badge bg-success">Semester ${semester} ${year}</span>`;
                },
                YEARLY: (year) => {
                    return `<span class="badge bg-primary">${year}</span>`;
                }
            };

            $(document).ready(function() {
                let openTable, closedTable, filledTable;

                // Initialize Open Table
                openTable = $('#open-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ route('survey.responses.index') }}",
                        data: function(d) {
                            d.status = 'open';
                        }
                    },
                    columns: [
                        {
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
                            data: 'periode',
                            name: 's.periode',
                            width: '15%',
                            render: function(data, type, row) {
                                if (row.frequency_code && periodeBadge[row.frequency_code]) {
                                    return periodeBadge[row.frequency_code](data);
                                }
                                return data || '-';
                            }
                        },
                        {
                            data: 'open_date',
                            name: 's.open_date',
                            width: '15%'
                        },
                        {
                            data: 'close_date',
                            name: 's.close_date',
                            width: '15%'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            width: '15%'
                        }
                    ],
                    order: [[1, 'asc']],
                    language: {
                        processing: "Memuat data...",
                        lengthMenu: "Tampilkan _MENU_ data per halaman",
                        zeroRecords: "Data tidak ditemukan",
                        info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                        infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                        infoFiltered: "(difilter dari _MAX_ total data)",
                        search: "Cari nama survei:",
                        paginate: {
                            first: "Pertama",
                            last: "Terakhir",
                            next: "Selanjutnya",
                            previous: "Sebelumnya"
                        }
                    },
                    dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip'
                });

                // Initialize Closed Table
                closedTable = $('#closed-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ route('survey.responses.index') }}",
                        data: function(d) {
                            d.status = 'closed';
                        }
                    },
                    columns: [
                        {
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
                            data: 'periode',
                            name: 's.periode',
                            width: '15%',
                            render: function(data, type, row) {
                                if (row.frequency_code && periodeBadge[row.frequency_code]) {
                                    return periodeBadge[row.frequency_code](data);
                                }
                                return data || '-';
                            }
                        },
                        {
                            data: 'open_date',
                            name: 's.open_date',
                            width: '15%'
                        },
                        {
                            data: 'close_date',
                            name: 's.close_date',
                            width: '15%'
                        },
                        {
                            data: 'fill_status',
                            name: 'fill_status',
                            orderable: false,
                            width: '15%'
                        }
                    ],
                    order: [[1, 'asc']],
                    language: {
                        processing: "Memuat data...",
                        lengthMenu: "Tampilkan _MENU_ data per halaman",
                        zeroRecords: "Data tidak ditemukan",
                        info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                        infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                        infoFiltered: "(difilter dari _MAX_ total data)",
                        search: "Cari nama survei:",
                        paginate: {
                            first: "Pertama",
                            last: "Terakhir",
                            next: "Selanjutnya",
                            previous: "Sebelumnya"
                        }
                    },
                    dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip'
                });

                // Initialize Filled Table
                filledTable = $('#filled-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: {
                        url: "{{ route('survey.responses.index') }}",
                        data: function(d) {
                            d.status = 'filled';
                        }
                    },
                    columns: [
                        {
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
                            data: 'periode',
                            name: 's.periode',
                            width: '15%',
                            render: function(data, type, row) {
                                if (row.frequency_code && periodeBadge[row.frequency_code]) {
                                    return periodeBadge[row.frequency_code](data);
                                }
                                return data || '-';
                            }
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
                            width: '15%'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            width: '15%'
                        }
                    ],
                    order: [[3, 'desc']],
                    language: {
                        processing: "Memuat data...",
                        lengthMenu: "Tampilkan _MENU_ data per halaman",
                        zeroRecords: "Data tidak ditemukan",
                        info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                        infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
                        infoFiltered: "(difilter dari _MAX_ total data)",
                        search: "Cari nama survei:",
                        paginate: {
                            first: "Pertama",
                            last: "Terakhir",
                            next: "Selanjutnya",
                            previous: "Sebelumnya"
                        }
                    },
                    dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip'
                });

                // Tab change event - reload table when tab is shown
                $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                    const target = $(e.target).data('bs-target');
                    
                    if (target === '#open') {
                        openTable.columns.adjust().draw();
                    } else if (target === '#closed') {
                        closedTable.columns.adjust().draw();
                    } else if (target === '#filled') {
                        filledTable.columns.adjust().draw();
                    }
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
                                    filledTable.ajax.reload();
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
