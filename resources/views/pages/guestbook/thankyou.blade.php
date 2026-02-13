@extends('layouts.guestbook')
@section('title', 'Terima Kasih - ' . $location->Name)

@push('styles')
<style>
    .success-animation {
        animation: scaleIn 0.5s ease-out;
    }
    
    @keyframes scaleIn {
        from {
            opacity: 0;
            transform: scale(0.5);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    
    .checkmark-circle {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--bs-success), #0d9488);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
        box-shadow: 0 10px 40px rgba(34, 197, 94, 0.3);
    }
    
    .checkmark-icon {
        font-size: 4rem;
        color: white;
    }
    
    .fade-in-up {
        animation: fadeInUp 0.6s ease-out 0.3s backwards;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .info-card {
        background: linear-gradient(135deg, rgba(var(--bs-primary-rgb), 0.05) 0%, rgba(var(--bs-primary-rgb), 0.02) 100%);
        border: 1px solid rgba(var(--bs-primary-rgb), 0.1);
    }
</style>
@endpush

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <!-- Success Card -->
                <div class="card shadow-lg border-0 success-animation">
                    <div class="card-body text-center p-5">
                        <!-- Checkmark Animation -->
                        <div class="checkmark-circle">
                            <i class="ti ti-check checkmark-icon"></i>
                        </div>
                        
                        <!-- Success Message -->
                        <div class="fade-in-up">
                            <h2 class="fw-bold mb-3">Terima Kasih!</h2>
                            <p class="text-muted lead mb-4">
                                Data kunjungan Anda telah berhasil disimpan
                            </p>
                            
                            <!-- Location Info -->
                            <div class="info-card rounded-3 p-3 mb-4">
                                @if ($location->locationLibrary && $location->locationLibrary->Name)
                                    <div class="mb-2">
                                        <i class="ti ti-building me-2 text-primary"></i>
                                        <strong>{{ $location->locationLibrary->Name }}</strong>
                                    </div>
                                @endif
                                <div>
                                    <i class="ti ti-map-pin me-2 text-primary"></i>
                                    <span>{{ $location->Name }}</span>
                                </div>
                            </div>
                            
                            <!-- Visit Info -->
                            <div class="text-muted mb-4">
                                <small>
                                    <i class="ti ti-calendar me-1"></i>
                                    {{ now()->translatedFormat('l, d F Y') }}
                                    <span class="mx-2">•</span>
                                    <i class="ti ti-clock me-1"></i>
                                    {{ now()->format('H:i') }} WIB
                                </small>
                            </div>
                            
                            <!-- Divider -->
                            <hr class="my-4">
                            
                            <!-- Additional Messages -->
                            <div class="alert alert-info mb-4" role="alert">
                                <i class="ti ti-info-circle me-2"></i>
                                <strong>Selamat berkunjung!</strong> Nikmati fasilitas perpustakaan kami.
                            </div>
                            
                            <!-- Action Button -->
                            <a href="{{ route('guestbook.show', [$location->ID, request()->route('token')]) }}" 
                               class="btn btn-primary btn-lg px-5">
                                <i class="ti ti-home me-2"></i>
                                Kembali ke Form
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="text-center mt-4 text-muted">
                    <small>© {{ date('Y') }} {{ config('app.name') }}</small>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Auto-reload after 10 seconds
    setTimeout(function() {
        window.location.href = "{{ route('guestbook.show', [$location->ID, request()->route('token')]) }}";
    }, 10000);
</script>
@endpush
