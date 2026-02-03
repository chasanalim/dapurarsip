@extends('layouts.admin.index')
@section('title', 'Pengaturan Akun')
@section('content')
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Pengaturan Akun</h5>
                    </div>
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="ti ti-check me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- User Info -->
                        <div class="mb-4">
                            <h6 class="text-muted mb-3">Informasi Akun</h6>
                            <div class="row mb-2">
                                <div class="col-4 text-muted">Nama</div>
                                <div class="col-8"><strong>{{ Auth::user()->Fullname }}</strong></div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-4 text-muted">Username</div>
                                <div class="col-8"><strong>{{ Auth::user()->username }}</strong></div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-4 text-muted">Email</div>
                                <div class="col-8"><strong>{{ Auth::user()->email ?? '-' }}</strong></div>
                            </div>
                            <div class="row">
                                <div class="col-4 text-muted">Role</div>
                                <div class="col-8">
                                    <span class="badge bg-{{ Auth::user()->is_admin ? 'primary' : 'info' }}">
                                        {{ Auth::user()->role->Name }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <!-- Change Password Form -->
                        <div class="mt-4">
                            <h6 class="text-muted mb-3">Ubah Password</h6>
                            <form action="{{ route('profile.password.update') }}" method="POST" id="change-password-form">
                                @csrf
                                @method('PUT')

                                <!-- Current Password -->
                                <div class="mb-3">
                                    <label for="current_password" class="form-label">
                                        Password Saat Ini <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="password" 
                                            class="form-control @error('current_password') is-invalid @enderror" 
                                            id="current_password" 
                                            name="current_password" 
                                            placeholder="Masukkan password saat ini"
                                            required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('current_password')">
                                            <i class="ti ti-eye" id="current_password-icon"></i>
                                        </button>
                                        @error('current_password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- New Password -->
                                <div class="mb-3">
                                    <label for="password" class="form-label">
                                        Password Baru <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="password" 
                                            class="form-control @error('password') is-invalid @enderror" 
                                            id="password" 
                                            name="password" 
                                            placeholder="Masukkan password baru"
                                            required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password')">
                                            <i class="ti ti-eye" id="password-icon"></i>
                                        </button>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <small class="text-muted">Password minimal 8 karakter</small>
                                </div>

                                <!-- Confirm Password -->
                                <div class="mb-4">
                                    <label for="password_confirmation" class="form-label">
                                        Konfirmasi Password Baru <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="password" 
                                            class="form-control" 
                                            id="password_confirmation" 
                                            name="password_confirmation" 
                                            placeholder="Konfirmasi password baru"
                                            required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password_confirmation')">
                                            <i class="ti ti-eye" id="password_confirmation-icon"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ Auth::user()->is_admin ? route('dashboard.index') : route('survey.responses.index') }}" 
                                        class="btn btn-secondary">
                                        <i class="ti ti-arrow-left me-2"></i>Kembali
                                    </a>
                                    <button type="submit" class="btn btn-primary" id="submit-btn">
                                        <i class="ti ti-device-floppy me-2"></i>Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function togglePassword(inputId) {
                const input = document.getElementById(inputId);
                const icon = document.getElementById(inputId + '-icon');
                
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('ti-eye');
                    icon.classList.add('ti-eye-off');
                } else {
                    input.type = 'password';
                    icon.classList.remove('ti-eye-off');
                    icon.classList.add('ti-eye');
                }
            }

            $(document).ready(function() {
                $('#change-password-form').on('submit', function(e) {
                    const submitBtn = $('#submit-btn');
                    submitBtn.prop('disabled', true).html(
                        '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...'
                    );
                });
            });
        </script>
    @endpush
@endsection
