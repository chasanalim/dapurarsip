@props([
    'title' => 'Judul',
    'value' => 0,
    'icon' => 'fa-book',
    'gradient' => 'linear-gradient(135deg, #4facfe, #00f2fe)',
])

<div class="position-relative p-3 rounded-3 text-center text-white h-100 shadow-sm"
     style="background: {{ $gradient }}; overflow: hidden;">
  <i class="fa-solid {{ $icon }} position-absolute opacity-25"
     style="bottom: -5px; right: 10px; font-size: 3rem;"></i>
  <h6 class="mb-1">{{ $title }}</h6>
  <h2 class="fw-bold mb-0">{{ $value }}</h2>
</div>
