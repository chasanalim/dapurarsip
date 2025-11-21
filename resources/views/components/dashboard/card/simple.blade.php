@props(['title', 'total', 'color', 'icon'])

@php
    $gradients = [
        'danger' => 'linear-gradient(135deg, #ff4d4d 0%, #ff6b6b 60%, #ffffff 160%)',
        'warning' => 'linear-gradient(135deg, #ffb347 0%, #ffcc33 60%, #ffffff 160%)',
        'primary' => 'linear-gradient(135deg, #42a5f5 0%, #478ed1 60%, #ffffff 160%)',
        'success' => 'linear-gradient(135deg, #43a047 0%, #66bb6a 60%, #ffffff 160%)',
        'info' => 'linear-gradient(135deg, #00acc1 0%, #26c6da 60%, #ffffff 160%)',
    ];

    $gradient = $gradients[$color] ?? $gradients['primary'];
@endphp

<div class="card text-white border-0 shadow-sm" 
     style="background: {{ $gradient }}; border-radius: 16px; transition: transform 0.3s, box-shadow 0.3s;">
    <div class="card-body d-flex align-items-center">
        <div class="me-4">
            <i class="fa-solid {{ $icon }} fa-2x"></i>
        </div>
        <div>
            <h6 class="mb-1 text-white">{{ $title }}</h6>
            <h3 class="mb-0 text-white fw-bold">{{ number_format($total) }}</h3>
        </div>
    </div>
</div>

<style>
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
}
</style>
