@extends('layouts.admin.index')
@section('title', 'Daftar Perpustakaan')
@section('content')
    <div class="container-fluid py-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Daftar Perpustakaan</h5>
            </div>
            <div class="card-body">
                @if ($libraries->isEmpty())
                    <div class="alert alert-info">
                        <i class="ti ti-info-circle me-2"></i>
                        Belum ada data perpustakaan.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover" id="library-table">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="15%">Kode</th>
                                    <th width="30%">Nama Perpustakaan</th>
                                    <th width="30%">Alamat</th>
                                    <th width="10%" class="text-center">Jumlah Lokasi</th>
                                    <th width="10%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($libraries as $index => $library)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><span class="badge bg-secondary">{{ $library->Code }}</span></td>
                                        <td><strong>{{ $library->Name }}</strong></td>
                                        <td>{{ $library->Address ?? '-' }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-primary">{{ $library->locations_count }}</span>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('library.show', $library->ID) }}"
                                                class="btn btn-sm btn-info" title="Lihat Detail">
                                                <i class="ti ti-eye"></i> Detail
                                            </a>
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
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#library-table').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
                },
                order: [
                    [2, 'asc']
                ],
                pageLength: 25
            });
        });
    </script>
@endpush
