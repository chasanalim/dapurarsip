<div class="btn-group" role="group">
    <a href="{{ route('survey.show', $survey->id) }}" class="btn btn-sm btn-info" title="Lihat">
        <i class="ti ti-eye"></i>
    </a>
    <a href="{{ route('survey.responses', $survey->id) }}" class="btn btn-sm btn-primary" title="Lihat Response">
        <i class="ti ti-list-check"></i>
    </a>
    <button type="button" class="btn btn-sm btn-warning btn-edit-survey" data-id="{{ $survey->id }}" title="Edit">
        <i class="ti ti-pencil"></i>
    </button>
    <button type="button" class="btn btn-sm btn-danger btn-delete-survey" data-id="{{ $survey->id }}" title="Hapus">
        <i class="ti ti-trash"></i>
    </button>
</div>
