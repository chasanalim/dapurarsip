@extends('layouts.admin.index')
@section('title', 'Forms')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bs-stepper/dist/css/bs-stepper.min.css" />
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bs-stepper/dist/js/bs-stepper.min.js"></script>
@endpush

@section('content')
    <div>
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h3 class="mb-0">{{ $form->name }}</h3>
            </div>
        </div>

        @foreach ($sections as $sectionIndex => $fields)
            @php
                $title = $fields->firstWhere('type', 'section-title')->label ?? "Section $sectionIndex";
                $subtitle = $fields->firstWhere('type', 'section-subtitle')->label ?? null;

                // Input fields only
                $inputs = $fields->filter(fn($f) => !in_array($f->type, ['section-title', 'section-subtitle']));
            @endphp
            <div class="card">
                <div class="card-header section-header">
                    <div class="section-number">{{ $sectionIndex }}</div>
                    <div class="section-content">
                        <h5 class="section-title">{{ $title }}</h5>
                        @if ($subtitle)
                            <p class="section-subtitle">{{ $subtitle }}</p>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">

                        @foreach ($inputs as $field)
                            <div class="col-md-{{ $field->column_span }}">

                                @switch($field->type)
                                    @case('text')
                                    @case('number')
                                        <div class="mb-3">
                                            <label class="form-label">{{ $field->label }}</label>
                                            <input type="{{ $field->type }}" name="{{ $field->field_key }}" class="form-control">
                                        </div>
                                    @break

                                    @case('textarea')
                                        <div class="mb-3">
                                            <label class="form-label">{{ $field->label }}</label>
                                            <textarea name="{{ $field->field_key }}" class="form-control"></textarea>
                                        </div>
                                    @break

                                    {{-- Add more field types... --}}
                                @endswitch

                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
