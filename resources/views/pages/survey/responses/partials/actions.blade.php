@if($response->response_id)
    {{-- Jika sudah terisi --}}
    <div class="btn-group btn-group-sm" role="group">
        <a href="{{ route('survey.responses.show', $response->response_id) }}" 
           class="btn btn-info btn-sm" title="Lihat Detail">
            <i class="ti ti-eye"></i>
        </a>
        @if(!$response->is_submitted)
        <a href="{{ route('survey.responses.edit', $response->response_id) }}" 
           class="btn btn-warning btn-sm" title="Edit">
            <i class="ti ti-edit"></i>
        </a>
        <button type="button" 
                class="btn btn-danger btn-sm btn-delete" 
                data-id="{{ $response->response_id }}"
                title="Hapus">
            <i class="ti ti-trash"></i>
        </button>
        @endif
    </div>
@else
    {{-- Jika belum terisi --}}
    <a href="{{ route('survey.responses.create', ['survey_id' => $response->survey_id]) }}" 
       class="btn btn-primary btn-sm" 
       title="Isi Survei">
        <i class="ti ti-pencil me-1"></i>
        Isi Survei
    </a>
@endif
