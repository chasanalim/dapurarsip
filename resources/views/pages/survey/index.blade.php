@extends('layouts.admin.index')
@section('title', 'Survey')
@section('content')
    <div class="container-fluid py-4">
        <div class="card">
            <!-- Header -->
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Daftar Survey</h5>
                <a href="{{ route('survey.index') }}" class="btn btn-primary">
                    <i class="ti ti-plus me-2"></i>
                    Tambah Survey
                </a>
            </div>

            <!-- DataTable -->
            <div class="card-body">
                <div class="table-responsive">
                    <table id="forms-table" class="table table-hover table-striped w-100">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Frekuensi</th>
                                <th>Periode</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            const frequencyBadge = {
                MONTHLY: (year, month) => {
                    return `<span class="badge bg-info">${year} Bulanan</span>`;
                },
                QUARTERLY: (year, quarter) => {
                    return `<span class="badge bg-warning">${year} Triwulan ${quarter}</span>`;
                },
                SEMESTER: (year, semester) => {
                    return `<span class="badge bg-success">${year} Semester ${semester}</span>`;
                },
                YEARLY: (year) => {
                    return `<span class="badge bg-info">${year}</span>`;
                }
            };

            $(document).ready(function() {
                $('#forms-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: '{{ route('survey.index') }}',
                    columns: [{
                            data: 'id',
                            name: 'id'
                        },
                        {
                            data: 'name',
                            name: 'name'
                        },
                        {
                            data: 'frequency',
                            name: 'frequency'
                        },
                        {
                            data: 'period',
                            name: 'period',
                            className: 'text-center',
                            render: function(data, type, row) {
                                console.log(row);
                                console.log(data);
                                console.log(type);
                                return frequencyBadge[row.frequency_code](data);
                            }
                        },
                        {
                            data: 'is_active',
                            name: 'is_active',
                            className: 'text-center',
                            render: function(data) {
                                if (data) {
                                    return '<span class="badge bg-success">Aktif</span>';
                                }
                                return '<span class="badge bg-secondary">Tidak Aktif</span>';
                            }
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false
                        }
                    ],
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
                    },
                    pageLength: 10,
                    responsive: true,
                    order: [
                        [0, 'desc']
                    ]
                });
            });
        </script>
    @endpush
@endsection
