@extends('layouts.guestbook')
@section('title', 'Terima Kasih - ' . $location->Name)

@push('styles')
    <style>
        .fade-in {
            animation: fadeInUp 0.5s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success-animation {
            animation: scaleIn 0.5s ease-out;
        }

        @keyframes scaleIn {
            from {
                opacity: 0;
                transform: scale(0.9);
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
            background: var(--bs-success);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 10px 40px rgba(var(--bs-success-rgb), 0.3);
            animation: checkPulse 2s ease-in-out infinite;
        }

        @keyframes checkPulse {

            0%,
            100% {
                box-shadow: 0 10px 40px rgba(var(--bs-success-rgb), 0.3);
            }

            50% {
                box-shadow: 0 10px 50px rgba(var(--bs-success-rgb), 0.5);
            }
        }

        .checkmark-icon {
            font-size: 4rem;
            color: white;
            animation: checkDraw 0.5s ease-out 0.2s backwards;
        }

        @keyframes checkDraw {
            from {
                transform: scale(0);
            }

            to {
                transform: scale(1);
            }
        }

        .info-card {
            background: linear-gradient(135deg, rgba(var(--bs-primary-rgb), 0.05) 0%, rgba(var(--bs-primary-rgb), 0.02) 100%);
            border: 2px solid rgba(var(--bs-primary-rgb), 0.15);
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            border-color: rgba(var(--bs-primary-rgb), 0.3);
        }

        .info-item {
            animation: slideInLeft 0.5s ease-out backwards;
        }

        .info-item:nth-child(1) {
            animation-delay: 0.3s;
        }

        .info-item:nth-child(2) {
            animation-delay: 0.4s;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .icon-box {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .alert-welcome {
            animation: fadeIn 0.6s ease-out 0.5s backwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .btn-primary-custom {
            transition: all 0.3s ease;
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(var(--bs-primary-rgb), 0.4);
        }

        .countdown-badge {
            animation: fadeIn 0.6s ease-out 0.7s backwards;
        }
    </style>
@endpush

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Success Card -->
                <div class="card shadow-sm border-0 success-animation">
                    <div class="card-body text-center p-5">
                        <!-- Checkmark Animation -->
                        <div class="checkmark-circle">
                            <i class="ti ti-check checkmark-icon"></i>
                        </div>

                        <!-- Success Message -->
                        <div class="fade-in">
                            <h2 class="fw-bold mb-3 text-success">
                                <i class="ti ti-circle-check me-2"></i>Terima Kasih!
                            </h2>
                            <p class="text-muted lead mb-4">
                                Data kunjungan Anda telah berhasil tercatat dalam sistem
                            </p>

                            <!-- Location Info -->
                            <div class="info-card rounded-3 p-4 mb-4">
                                @if ($location->locationLibrary && $location->locationLibrary->Name)
                                    <div class="info-item mb-3">
                                        <div class="d-flex align-items-center justify-content-center">
                                            <div class="icon-box bg-primary bg-opacity-10 me-3">
                                                <i class="ti ti-building text-primary" style="font-size: 1.3rem;"></i>
                                            </div>
                                            <div class="text-start">
                                                <small class="text-muted d-block"
                                                    style="font-size: 0.8rem;">Perpustakaan</small>
                                                <strong class="text-dark">{{ $location->locationLibrary->Name }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <div class="info-item">
                                    <div class="d-flex align-items-center justify-content-center">
                                        <div class="icon-box bg-success bg-opacity-10 me-3">
                                            <i class="ti ti-map-pin text-success" style="font-size: 1.3rem;"></i>
                                        </div>
                                        <div class="text-start">
                                            <small class="text-muted d-block" style="font-size: 0.8rem;">Lokasi</small>
                                            <strong class="text-dark">{{ $location->Name }}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Visit Info -->
                            <div class="bg-light rounded-3 p-3 mb-4">
                                <div class="d-flex justify-content-center align-items-center flex-wrap gap-3">
                                    <div class="d-flex align-items-center">
                                        <i class="ti ti-calendar me-2 text-primary"></i>
                                        <span class="text-dark fw-medium">{{ now()->translatedFormat('l, d F Y') }}</span>
                                    </div>
                                    <div
                                        style="width: 4px; height: 4px; background: var(--bs-primary); border-radius: 50%;">
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="ti ti-clock me-2 text-primary"></i>
                                        <span class="text-dark fw-medium">{{ now()->format('H:i') }} WIB</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Divider -->
                            <hr class="my-4">

                            <!-- Additional Messages -->
                            <div class="alert alert-success alert-welcome border-0 mb-4" role="alert">
                                <div class="d-flex align-items-center justify-content-center">
                                    <i class="ti ti-book me-2" style="font-size: 1.5rem;"></i>
                                    <div class="text-start">
                                        <strong class="d-block">Selamat Berkunjung!</strong>
                                        <small>Nikmati fasilitas perpustakaan kami dengan nyaman</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Button -->
                            <a href="{{ route('guestbook.show', [$location->ID, request()->route('token')]) }}"
                                class="btn btn-primary btn-primary-custom btn-lg px-5">
                                <i class="ti ti-home me-2"></i>
                                Kembali ke Form
                            </a>

                            <!-- Reading Platform Links -->
                            <div class="mt-4 pt-3 border-top">
                                <p class="text-muted fw-medium mb-3">
                                    <i class="ti ti-book-2 me-2"></i>Platform Baca Digital
                                </p>
                                <div class="d-flex flex-column gap-2">
                                    <a href="https://ipusnas2.perpusnas.go.id/login" target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn btn-outline-primary btn-sm d-flex align-items-center justify-content-center">
                                        <i class="ti ti-world me-2"></i>
                                        Baca Ipusnas (Via Website)
                                        <i class="ti ti-external-link ms-2"></i>
                                    </a>
                                    <a href="https://play.google.com/store/apps/details?id=mam.reader.ipusnas&hl=id&pli=1"
                                        target="_blank" rel="noopener noreferrer"
                                        class="btn btn-outline-primary btn-sm d-flex align-items-center justify-content-center">
                                        <i class="ti ti-device-mobile me-2"></i>
                                        Baca Ipusnas (Via Mobile/Playstore)
                                        <i class="ti ti-external-link ms-2"></i>
                                    </a>
                                    <a href="https://play.google.com/store/apps/details?id=id.kubuku.ppdkediri&hl=id"
                                        target="_blank" rel="noopener noreferrer"
                                        class="btn btn-outline-primary btn-sm d-flex align-items-center justify-content-center">
                                        <i class="ti ti-device-mobile me-2"></i>
                                        Baca E-pusda Kota Kediri (Via Mobile/Playstore)
                                        <i class="ti ti-external-link ms-2"></i>
                                    </a>
                                </div>
                            </div>

                            <!-- Countdown Badge -->
                            <div class="countdown-badge mt-4">
                                <small class="text-muted">
                                    <i class="ti ti-refresh me-1"></i>
                                    Otomatis kembali dalam <strong class="text-primary"><span id="countdown">10</span>
                                        detik</strong>
                                </small>
                            </div>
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
        // Countdown timer
        let countdown = 10;
        const countdownElement = document.getElementById('countdown');

        const timer = setInterval(function() {
            countdown--;
            if (countdownElement) {
                countdownElement.textContent = countdown;

                // Add subtle scale animation on update
                countdownElement.style.transition = 'transform 0.2s ease';
                countdownElement.style.transform = 'scale(1.15)';
                setTimeout(() => {
                    countdownElement.style.transform = 'scale(1)';
                }, 200);
            }

            if (countdown <= 0) {
                clearInterval(timer);
                window.location.href = "{{ route('guestbook.show', [$location->ID, request()->route('token')]) }}";
            }
        }, 1000);
    </script>
@endpush
