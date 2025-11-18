<div class="btn-group" role="group">
    <a href="{{ route('survey.forms.show', $form->id) }}" class="btn btn-sm btn-info" title="Lihat">
        <i class="ti ti-eye"></i>
    </a>
    <a href="{{ route('survey.forms.edit', $form->id) }}" class="btn btn-sm btn-warning" title="Edit">
        <i class="ti ti-pencil"></i>
    </a>
    <form action="{{ route('survey.forms.destroy', $form->id) }}" method="POST" class="d-inline"
        onsubmit="return confirm('Apakah Anda yakin ingin menghapus form ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
            <i class="ti ti-trash"></i>
        </button>
    </form>
</div>
