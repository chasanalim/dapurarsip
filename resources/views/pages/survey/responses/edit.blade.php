@extends('layouts.admin.index')

@section('title', 'Edit Survei')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="card-title mb-0">Edit Survei: {{ $response->survey->name }}</h4>
                            <small class="text-muted">Periode: {{ $response->survey->periode }}</small>
                        </div>
                        <a href="{{ route('survey.responses.index') }}" class="btn btn-secondary btn-sm">
                            <i class="ti ti-arrow-left me-1"></i>
                            Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if($response->survey->description)
                    <div class="alert alert-info">
                        <i class="ti ti-info-circle me-2"></i>
                        {{ $response->survey->description }}
                    </div>
                    @endif

                    <form action="{{ route('survey.responses.update', $response->id) }}" method="POST" id="surveyForm">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="is_submitted" id="is_submitted" value="0">

                        {{-- Section: Penambahan Koleksi --}}
                        <div class="card mb-3">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="ti ti-plus me-2"></i>Penambahan Koleksi</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Penambahan Judul Tercetak</label>
                                        <input type="number" class="form-control @error('penambahan_judul_tercetak') is-invalid @enderror" 
                                               name="penambahan_judul_tercetak" 
                                               value="{{ old('penambahan_judul_tercetak', $response->increment->penambahan_judul_tercetak) }}" 
                                               min="0">
                                        @error('penambahan_judul_tercetak')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Penambahan Eksemplar Tercetak</label>
                                        <input type="number" class="form-control @error('penambahan_eksemplar_tercetak') is-invalid @enderror" 
                                               name="penambahan_eksemplar_tercetak" 
                                               value="{{ old('penambahan_eksemplar_tercetak', $response->increment->penambahan_eksemplar_tercetak) }}" 
                                               min="0">
                                        @error('penambahan_eksemplar_tercetak')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Penambahan Judul Digital</label>
                                        <input type="number" class="form-control @error('penambahan_judul_digital') is-invalid @enderror" 
                                               name="penambahan_judul_digital" 
                                               value="{{ old('penambahan_judul_digital', $response->increment->penambahan_judul_digital) }}" 
                                               min="0">
                                        @error('penambahan_judul_digital')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Penambahan Eksemplar Digital</label>
                                        <input type="number" class="form-control @error('penambahan_eksemplar_digital') is-invalid @enderror" 
                                               name="penambahan_eksemplar_digital" 
                                               value="{{ old('penambahan_eksemplar_digital', $response->increment->penambahan_eksemplar_digital) }}" 
                                               min="0">
                                        @error('penambahan_eksemplar_digital')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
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
                                        <label class="form-label">Judul Tercetak Dimanfaatkan</label>
                                        <input type="number" class="form-control @error('judul_tercetak_dimanfaatkan') is-invalid @enderror" 
                                               name="judul_tercetak_dimanfaatkan" 
                                               value="{{ old('judul_tercetak_dimanfaatkan', $response->usage->judul_tercetak_dimanfaatkan) }}" 
                                               min="0">
                                        @error('judul_tercetak_dimanfaatkan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Eksemplar Tercetak Dimanfaatkan</label>
                                        <input type="number" class="form-control @error('eksemplar_tercetak_dimanfaatkan') is-invalid @enderror" 
                                               name="eksemplar_tercetak_dimanfaatkan" 
                                               value="{{ old('eksemplar_tercetak_dimanfaatkan', $response->usage->eksemplar_tercetak_dimanfaatkan) }}" 
                                               min="0">
                                        @error('eksemplar_tercetak_dimanfaatkan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Judul Digital Dimanfaatkan</label>
                                        <input type="number" class="form-control @error('judul_digital_dimanfaatkan') is-invalid @enderror" 
                                               name="judul_digital_dimanfaatkan" 
                                               value="{{ old('judul_digital_dimanfaatkan', $response->usage->judul_digital_dimanfaatkan) }}" 
                                               min="0">
                                        @error('judul_digital_dimanfaatkan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Eksemplar Digital Dimanfaatkan</label>
                                        <input type="number" class="form-control @error('eksemplar_digital_dimanfaatkan') is-invalid @enderror" 
                                               name="eksemplar_digital_dimanfaatkan" 
                                               value="{{ old('eksemplar_digital_dimanfaatkan', $response->usage->eksemplar_digital_dimanfaatkan) }}" 
                                               min="0">
                                        @error('eksemplar_digital_dimanfaatkan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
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
                                        <label class="form-label">Jumlah Peserta Kegiatan</label>
                                        <input type="number" class="form-control @error('jumlah_peserta_kegiatan') is-invalid @enderror" 
                                               name="jumlah_peserta_kegiatan" 
                                               value="{{ old('jumlah_peserta_kegiatan', $response->activity->jumlah_peserta_kegiatan) }}" 
                                               min="0">
                                        @error('jumlah_peserta_kegiatan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Jumlah Pemustaka Luring/Daring</label>
                                        <input type="number" class="form-control @error('jumlah_pemustaka_luring_daring') is-invalid @enderror" 
                                               name="jumlah_pemustaka_luring_daring" 
                                               value="{{ old('jumlah_pemustaka_luring_daring', $response->activity->jumlah_pemustaka_luring_daring) }}" 
                                               min="0">
                                        @error('jumlah_pemustaka_luring_daring')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Jumlah Pemustaka Fasilitas TIK</label>
                                        <input type="number" class="form-control @error('jumlah_pemustaka_fasilitas_tik') is-invalid @enderror" 
                                               name="jumlah_pemustaka_fasilitas_tik" 
                                               value="{{ old('jumlah_pemustaka_fasilitas_tik', $response->activity->jumlah_pemustaka_fasilitas_tik) }}" 
                                               min="0">
                                        @error('jumlah_pemustaka_fasilitas_tik')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('survey.responses.index') }}" class="btn btn-secondary">
                                <i class="ti ti-x me-1"></i>
                                Batal
                            </a>
                            <button type="button" class="btn btn-info" onclick="saveDraft()">
                                <i class="ti ti-device-floppy me-1"></i>
                                Simpan Draft
                            </button>
                            <button type="button" class="btn btn-primary" onclick="submitSurvey()">
                                <i class="ti ti-send me-1"></i>
                                Kirim Survei
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function saveDraft() {
    document.getElementById('is_submitted').value = '0';
    document.getElementById('surveyForm').submit();
}

function submitSurvey() {
    if (confirm('Apakah Anda yakin ingin mengirim survei ini? Setelah dikirim, Anda tidak dapat mengedit lagi.')) {
        document.getElementById('is_submitted').value = '1';
        document.getElementById('surveyForm').submit();
    }
}
</script>
@endpush
@endsection
