@extends('layouts.admin.index')
@section('title', 'Response Survei - ' . $survey->name)
@section('content')
    <div class="container-fluid py-4">
        <div class="card">
            <!-- Header -->
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-0">Response Survei: {{ $survey->name }}</h5>
                    <p class="text-muted mb-0">
                        <small>{{ $survey->description }}</small>
                    </p>
                    <p class="text-muted mb-0">
                        <small>
                            Periode: <strong>{{ $survey->periode }}</strong> | 
                            {{ \Carbon\Carbon::parse($survey->open_date)->format('d/m/Y') }} - 
                            {{ \Carbon\Carbon::parse($survey->close_date)->format('d/m/Y') }}
                        </small>
                    </p>
                </div>
                <a href="{{ route('survey.index') }}" class="btn btn-secondary">
                    <i class="ti ti-arrow-left me-2"></i>Kembali
                </a>
            </div>

            <!-- DataTable -->
            <div class="card-body">
                <div class="table-responsive">
                    <table id="responses-table" class="table table-hover table-striped w-100 nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Perpustakaan</th>
                                <th>Status</th>
                                <th>Tanggal Submit</th>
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
                $('#responses-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: '{{ route('survey.responses', $survey->id) }}',
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false,
                            width: '5%',
                            className: 'text-center'
                        },
                        {
                            data: 'Code',
                            name: 'll.Code',
                            width: '15%'
                        },
                        {
                            data: 'Name',
                            name: 'll.Name',
                            width: '40%'
                        },
                        {
                            data: 'is_submitted',
                            name: 'is_submitted',
                            className: 'text-center',
                            width: '15%'
                        },
                        {
                            data: 'submitted_at',
                            name: 'submitted_at',
                            className: 'text-center',
                            width: '20%'
                        },
                        {
                            data: 'action',
                            name: 'action',
                            orderable: false,
                            searchable: false,
                            className: 'text-center',
                            width: '10%'
                        }
                    ],
                    language: {
                        url: '{{ asset('assets/json/i18n/id.json') }}'
                    },
                    pageLength: 25,
                    responsive: true,
                    autoWidth: false,
                    order: [
                        [2, 'asc']
                    ],
                    dom: 'Bfrtip',
                    buttons: [{
                            extend: 'excel',
                            text: '<i class="ti ti-file-spreadsheet me-2"></i>Export Excel',
                            className: 'btn btn-success btn-sm',
                            exportOptions: {
                                columns: [1, 2, 3, 4, 5]
                            }
                        },
                        {
                            extend: 'pdf',
                            text: '<i class="ti ti-file-pdf me-2"></i>Export PDF',
                            className: 'btn btn-danger btn-sm',
                            exportOptions: {
                                columns: [1, 2, 3, 4, 5]
                            }
                        }
                    ]
                });
            });
        </script>
    @endpush
@endsection
