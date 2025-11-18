@extends('layouts.admin.index')
@section('title', 'Forms')
@section('content')
    <div class="container-fluid py-4">
        <div class="card">
            <!-- Header -->
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Daftar Form</h5>
                <a href="{{ route('survey.forms.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus me-2"></i>
                    Tambah Form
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
                                <th>Deskripsi</th>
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
            $(document).ready(function() {
                $('#forms-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: '{{ route('survey.forms.index') }}',
                    columns: [{
                            data: 'id',
                            name: 'id'
                        },
                        {
                            data: 'name',
                            name: 'name'
                        },
                        {
                            data: 'description',
                            name: 'description'
                        },
                        {
                            data: 'is_active',
                            name: 'is_active',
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
