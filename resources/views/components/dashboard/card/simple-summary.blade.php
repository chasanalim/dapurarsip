@props([
    'title',
    'value',
    'icon' => 'ti ti-database',
    'color' => 'primary'
])

<div class="card shadow-sm border-0">
    <div class="card-body d-flex gap-3 align-items-center">

        {{-- ICON --}}
        <div class="p-3 rounded-circle bg-light d-flex align-items-center justify-content-center"
             style="width:54px;height:54px;">
            <i class="{{ $icon }} fs-3 text-{{ $color }}"></i>
        </div>

        {{-- TEXT --}}
        <div>
            <h6 class="text-muted mb-1">{{ $title }}</h6>
            <h4 class="mb-0 fw-bold">{{ $value }}</h4>
        </div>

    </div>
</div>
