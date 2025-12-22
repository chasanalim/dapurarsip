@extends('layouts.admin.index')

@section('title', 'Detail Survei')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="card-title mb-0">Detail Survei: {{ $response->survey->name }}</h4>
                            <small class="text-muted">Periode: {{ $response->survey->periode }}</small>
                        </div>
                        <div>
                            @if(!$response->is_submitted)
                            <a href="{{ route('survey.responses.edit', $response->id) }}" class="btn btn-warning btn-sm me-2">
                                <i class="ti ti-edit me-1"></i>
                                Edit
                            </a>
                            @endif
                            <a href="{{ route('survey.responses.index') }}" class="btn btn-secondary btn-sm">
                                <i class="ti ti-arrow-left me-1"></i>
                                Kembali
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    {{-- Status Badge --}}
                    <div class="mb-4">
                        @if($response->is_submitted)
                        <span class="badge bg-success fs-6">
                            <i class="ti ti-check me-1"></i>
                            Terkirim pada {{ $response->submitted_at->format('d M Y H:i') }}
                        </span>
                        @else
                        <span class="badge bg-info fs-6">
                            <i class="ti ti-clock me-1"></i>
                            Draft
                        </span>
                        @endif
                    </div>

                    {{-- Survey Info --}}
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="200">Perpustakaan:</th>
                                    <td>{{ $response->locationLibrary->location_library_name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Form:</th>
                                    <td>{{ $response->survey->form->name ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="200">Dibuat:</th>
                                    <td>{{ $response->created_at->format('d M Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Terakhir diubah:</th>
                                    <td>{{ $response->updated_at->format('d M Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    {{-- Section: Penambahan Koleksi --}}
                    <div class="card mb-3">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="ti ti-plus me-2"></i>Penambahan Koleksi</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>Penambahan Judul Tercetak:</strong>
                                    <p class="mb-0">{{ $response->increment->penambahan_judul_tercetak ?? '-' }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Penambahan Eksemplar Tercetak:</strong>
                                    <p class="mb-0">{{ $response->increment->penambahan_eksemplar_tercetak ?? '-' }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Penambahan Judul Digital:</strong>
                                    <p class="mb-0">{{ $response->increment->penambahan_judul_digital ?? '-' }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Penambahan Eksemplar Digital:</strong>
                                    <p class="mb-0">{{ $response->increment->penambahan_eksemplar_digital ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Section: Pemanfaatan Koleksi --}}
                    <div class="card mb-3">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="ti ti-book me-2"></i>Pemanfaatan Koleksi</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <strong>Judul Tercetak Dimanfaatkan:</strong>
                                    <p class="mb-0">{{ $response->usage->judul_tercetak_dimanfaatkan ?? '-' }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Eksemplar Tercetak Dimanfaatkan:</strong>
                                    <p class="mb-0">{{ $response->usage->eksemplar_tercetak_dimanfaatkan ?? '-' }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Judul Digital Dimanfaatkan:</strong>
                                    <p class="mb-0">{{ $response->usage->judul_digital_dimanfaatkan ?? '-' }}</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <strong>Eksemplar Digital Dimanfaatkan:</strong>
                                    <p class="mb-0">{{ $response->usage->eksemplar_digital_dimanfaatkan ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Section: Kegiatan Perpustakaan --}}
                    <div class="card mb-3">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0"><i class="ti ti-activity me-2"></i>Kegiatan Perpustakaan</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <strong>Jumlah Peserta Kegiatan:</strong>
                                    <p class="mb-0">{{ $response->activity->jumlah_peserta_kegiatan ?? '-' }}</p>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <strong>Jumlah Pemustaka Luring/Daring:</strong>
                                    <p class="mb-0">{{ $response->activity->jumlah_pemustaka_luring_daring ?? '-' }}</p>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <strong>Jumlah Pemustaka Fasilitas TIK:</strong>
                                    <p class="mb-0">{{ $response->activity->jumlah_pemustaka_fasilitas_tik ?? '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('survey.responses.index') }}" class="btn btn-secondary">
                            <i class="ti ti-arrow-left me-1"></i>
                            Kembali
                        </a>
                        @if(!$response->is_submitted)
                        <a href="{{ route('survey.responses.edit', $response->id) }}" class="btn btn-warning">
                            <i class="ti ti-edit me-1"></i>
                            Edit
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
