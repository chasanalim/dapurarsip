@props(['title', 'total', 'increaseCount' => null, 'increasePercentage' => null, 'color' => 'primary', 'trend' => 'up', 'period' => 'tahun ini'])

<div class="card">
    <div class="card-body">
        <h6 class="mb-2 f-w-400 text-muted">{{ $title }}</h6>
        <h4 class="mb-3">
            {{ $total }}
            <span class="badge bg-light-{{ $color }} border border-{{ $color }}"><i class="ti ti-trending-up"></i>
                {{ $increasePercentage }}%
            </span>
        </h4>
        <p class="mb-0 text-muted text-sm">
            Terdapat peningkatan
            <span class="text-{{ $color }}">{{ $increaseCount }}</span>
            {{ $period }}
        </p>
    </div>
</div>