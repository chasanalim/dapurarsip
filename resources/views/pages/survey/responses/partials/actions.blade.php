@if($response->response_id)
    {{-- Jika sudah terisi, hanya bisa lihat --}}
    <a href="{{ route('survey.responses.show', $response->response_id) }}" 
       class="btn btn-info btn-sm" title="Lihat Detail">
        <i class="ti ti-eye me-1"></i>
        Lihat
    </a>
@else
    {{-- Jika belum terisi --}}
    <a href="{{ route('survey.responses.create', ['survey_id' => $response->survey_id]) }}" 
       class="btn btn-primary btn-sm" 
       title="Isi Survei">
        <i class="ti ti-pencil me-1"></i>
        Isi Survei
    </a>
@endif
