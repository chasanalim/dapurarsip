@extends('layouts.guestbook')
@section('title', 'Form Buku Tamu - ' . $location->Name)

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
    .visitor-type-card {
        transition: all 0.3s ease;
        cursor: pointer;
        border: 2px solid transparent;
    }
    .visitor-type-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        border-color: var(--bs-primary);
    }
    .visitor-type-card.active {
        border-color: var(--bs-primary);
        background: linear-gradient(135deg, rgba(var(--bs-primary-rgb), 0.1) 0%, rgba(var(--bs-primary-rgb), 0.05) 100%);
    }
    .btn-back {
        transition: all 0.3s ease;
    }
    .btn-back:hover {
        transform: translateX(-5px);
    }
    #barcode-scanner {
        width: 100%;
        max-width: 500px;
        margin: 0 auto;
    }
    #barcode-scanner video {
        width: 100%;
        border-radius: 8px;
    }
    .member-info-card {
        background: linear-gradient(135deg, rgba(var(--bs-success-rgb), 0.1) 0%, rgba(var(--bs-success-rgb), 0.05) 100%);
        border: 2px solid var(--bs-success);
    }
    
    /* SweetAlert2 Custom Styles */
    .swal2-member-popup {
        border-radius: 16px !important;
    }
    
    .swal2-member-popup .swal2-title {
        font-size: 1.5rem !important;
        font-weight: 600 !important;
        color: #1e293b !important;
    }
    
    .swal2-member-popup .swal2-html-container {
        margin: 1rem 0 !important;
    }
</style>
@endpush

@section('content')
    <div class="container py-5" x-data="guestbookForm()">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Header -->
                <div class="card mb-4 shadow-sm">
                    <div class="card-body text-center py-4">
                        @if ($location->locationLibrary && $location->locationLibrary->Name)
                            <h4 class="mb-1 fw-bold">{{ $location->locationLibrary->Name }}</h4>
                        @endif
                        <h5 class="text-muted mb-3">{{ $location->Name }}</h5>
                        <div class="d-inline-block px-4 py-2 bg-primary bg-opacity-10 rounded-pill">
                            <i class="ti ti-book me-1 text-primary"></i>
                            <strong class="text-primary">Buku Tamu Pengunjung</strong>
                        </div>
                    </div>
                </div>

                <!-- Success Message -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="ti ti-check me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Step 1: Visitor Type Selection -->
                <div class="card shadow-sm mb-4 fade-in" x-show="step === 1">
                    <div class="card-body p-4">
                        <h5 class="card-title text-center mb-4">Selamat Datang!</h5>
                        <p class="text-center text-muted mb-4">Pilih jenis kunjungan Anda</p>

                        <!-- Member Input -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold mb-2">
                                <i class="ti ti-id-badge me-1"></i>
                                Anggota Perpustakaan
                            </label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-primary text-white">
                                    <i class="ti ti-hash"></i>
                                </span>
                                <input type="text" 
                                    class="form-control form-control-lg" 
                                    x-model="memberNumber"
                                    @keyup.enter="checkMember()"
                                    placeholder="Masukkan nomor anggota Anda"
                                    autocomplete="off"
                                    :disabled="loading || scannerActive">
                                <button class="btn btn-primary" 
                                    type="button" 
                                    @click="checkMember()"
                                    :disabled="!memberNumber || loading">
                                    <span x-show="!loading"><i class="ti ti-arrow-right"></i></span>
                                    <span x-show="loading" class="spinner-border spinner-border-sm"></span>
                                </button>
                                <button class="btn btn-success" 
                                    type="button" 
                                    @click="toggleScanner()"
                                    :disabled="loading">
                                    <i :class="scannerActive ? 'ti ti-camera-off' : 'ti ti-scan'"></i>
                                </button>
                            </div>
                            <small class="text-muted d-block mt-2">
                                <i class="ti ti-info-circle me-1"></i>
                                Tekan Enter, klik panah untuk melanjutkan, atau gunakan scanner barcode
                            </small>
                            
                            <!-- Error message -->
                            <div x-show="errorMessage" class="alert alert-danger mt-2" x-text="errorMessage"></div>
                            
                            <!-- Barcode Scanner -->
                            <div x-show="scannerActive" class="mt-3">
                                <div id="barcode-scanner"></div>
                                <p class="text-center text-muted mt-2">
                                    <i class="ti ti-camera me-1"></i>
                                    Arahkan kamera ke barcode kartu anggota
                                </p>
                            </div>
                        </div>

                        <div class="position-relative my-4">
                            <hr class="my-0">
                            <span class="position-absolute top-50 start-50 translate-middle bg-white px-3 text-muted">
                                atau
                            </span>
                        </div>

                        <!-- Non-Member Options -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <div class="visitor-type-card card h-100 text-center p-3" 
                                    @click="selectVisitorType('non-member')">
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <i class="ti ti-user-plus" style="font-size: 3rem; color: var(--bs-info);"></i>
                                        </div>
                                        <h6 class="fw-semibold mb-2">Bukan Anggota</h6>
                                        <p class="text-muted small mb-0">Isi form pengunjung umum</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="visitor-type-card card h-100 text-center p-3" 
                                    @click="selectVisitorType('group')">
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <i class="ti ti-users-group" style="font-size: 3rem; color: var(--bs-success);"></i>
                                        </div>
                                        <h6 class="fw-semibold mb-2">Kunjungan Rombongan</h6>
                                        <p class="text-muted small mb-0">Untuk grup/rombongan</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <i class="ti ti-help-circle me-1"></i>
                                Belum terdaftar sebagai anggota? 
                                <a href="#" class="text-primary fw-semibold" @click.prevent="selectVisitorType('register')">
                                    Daftar sekarang
                                </a>
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Registration Form (for new members) -->
                <div class="card shadow-sm fade-in" x-show="step === 2 && visitorType === 'register'">
                    <div class="card-header bg-primary text-white">
                        <button type="button" class="btn btn-link text-white btn-back" @click="step = 1">
                            <i class="ti ti-arrow-left me-1"></i> Kembali
                        </button>
                        <h5 class="mb-0 text-center">Pendaftaran Anggota Baru</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="alert alert-info">
                            <i class="ti ti-info-circle me-2"></i>
                            Hubungi petugas perpustakaan untuk mendaftar sebagai anggota.
                        </div>
                        <div class="text-center">
                            <button type="button" class="btn btn-primary" @click="selectVisitorType('non-member')">
                                <i class="ti ti-user me-2"></i>
                                Lanjutkan sebagai Pengunjung Umum
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Individual Form (member/non-member) -->
                <div class="card shadow-sm fade-in" x-show="step === 2 && (visitorType === 'member' || visitorType === 'non-member')">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex align-items-center">
                            <button type="button" class="btn btn-link text-primary btn-back p-0 me-3" @click="resetForm()">
                                <i class="ti ti-arrow-left fs-4"></i>
                            </button>
                            <div>
                                <h5 class="mb-0">Form Pengunjung</h5>
                                <small class="text-muted" x-text="visitorType === 'member' ? 'Anggota No: ' + memberNumber : 'Pengunjung Umum'"></small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('guestbook.store', [$location->ID, request()->route('token')]) }}"
                            method="POST">
                            @csrf

                            <input type="hidden" name="no_anggota" x-model="memberNumber">

                            <div class="row">
                                <!-- Nama -->
                                <div class="col-md-12 mb-3">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                            id="nama" name="nama" :value="memberData?.nama || '{{ old('nama') }}'" placeholder="Nama Lengkap"
                                            :readonly="memberData !== null" required>
                                        <label for="nama">Nama Lengkap <span class="text-danger">*</span></label>
                                        @error('nama')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Jenis Kelamin -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <select class="form-select @error('jenis_kelamin_id') is-invalid @enderror"
                                            id="jenis_kelamin_id" name="jenis_kelamin_id" 
                                            :disabled="memberData !== null" required>
                                            <option value="">Pilih Jenis Kelamin</option>
                                            @foreach ($genders as $gender)
                                                <option value="{{ $gender->ID }}"
                                                    :selected="memberData?.jenis_kelamin_id == {{ $gender->ID }} || {{ old('jenis_kelamin_id') == $gender->ID ? 'true' : 'false' }}">
                                                    {{ $gender->Name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="jenis_kelamin_id">Jenis Kelamin <span
                                                class="text-danger">*</span></label>
                                        @error('jenis_kelamin_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Pendidikan -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <select class="form-select @error('pendidikan_id') is-invalid @enderror"
                                            id="pendidikan_id" name="pendidikan_id" required>
                                            <option value="">Pilih Pendidikan Terakhir</option>
                                            @foreach ($educations as $education)
                                                <option value="{{ $education->id }}"
                                                    {{ old('pendidikan_id') == $education->id ? 'selected' : '' }}>
                                                    {{ $education->nama }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="pendidikan_id">Pendidikan Terakhir <span
                                                class="text-danger">*</span></label>
                                        @error('pendidikan_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Pekerjaan -->
                                <div class="col-md-12 mb-3">
                                    <div class="form-floating">
                                        <select class="form-select @error('profesi_id') is-invalid @enderror"
                                            id="profesi_id" name="profesi_id" required>
                                            <option value="">Pilih Pekerjaan</option>
                                            @foreach ($professions as $profession)
                                                <option value="{{ $profession->id }}"
                                                    {{ old('profesi_id') == $profession->id ? 'selected' : '' }}>
                                                    {{ $profession->Pekerjaan }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <label for="profesi_id">Pekerjaan <span class="text-danger">*</span></label>
                                        @error('profesi_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Alamat (only for non-members) -->
                                <div class="col-md-12 mb-3" x-show="visitorType === 'non-member'">
                                    <div class="form-floating">
                                        <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                            id="alamat" name="alamat"
                                            placeholder="Alamat Lengkap" 
                                            style="height: 100px"
                                            :required="visitorType === 'non-member'">{{ old('alamat') }}</textarea>
                                        <label for="alamat">Alamat <span class="text-danger" x-show="visitorType === 'non-member'">*</span></label>
                                        @error('alamat')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="ti ti-device-floppy me-2"></i>
                                        Simpan Data Pengunjung
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Step 2: Group Form -->
                <div class="card shadow-sm fade-in" x-show="step === 2 && visitorType === 'group'">
                    <div class="card-header bg-white border-bottom">
                        <div class="d-flex align-items-center">
                            <button type="button" class="btn btn-link text-primary btn-back p-0 me-3" @click="resetForm()">
                                <i class="ti ti-arrow-left fs-4"></i>
                            </button>
                            <div>
                                <h5 class="mb-0">Form Kunjungan Rombongan</h5>
                                <small class="text-muted">Untuk kunjungan grup atau rombongan</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('guestbook.store', [$location->ID, request()->route('token')]) }}"
                            method="POST">
                            @csrf

                            <input type="hidden" name="is_group" value="1">

                            <div class="row">
                                <!-- Nama Rombongan/Instansi -->
                                <div class="col-md-12 mb-3">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                            id="group_nama" name="nama" value="{{ old('nama') }}" 
                                            placeholder="Nama Rombongan/Instansi" required>
                                        <label for="group_nama">Nama Rombongan/Instansi <span class="text-danger">*</span></label>
                                        @error('nama')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Nama Penanggung Jawab -->
                                <div class="col-md-12 mb-3">
                                    <div class="form-floating">
                                        <input type="text" class="form-control"
                                            id="group_pic" name="penanggung_jawab" value="{{ old('penanggung_jawab') }}" 
                                            placeholder="Nama Penanggung Jawab" required>
                                        <label for="group_pic">Nama Penanggung Jawab <span class="text-danger">*</span></label>
                                    </div>
                                </div>

                                <!-- Jumlah Anggota -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input type="number" class="form-control"
                                            id="group_count" name="jumlah_anggota" value="{{ old('jumlah_anggota') }}" 
                                            placeholder="Jumlah Peserta" min="2" required>
                                        <label for="group_count">Jumlah Peserta <span class="text-danger">*</span></label>
                                    </div>
                                </div>

                                <!-- Email/Kontak -->
                                <div class="col-md-6 mb-3">
                                    <div class="form-floating">
                                        <input type="text" class="form-control"
                                            id="group_contact" name="kontak" value="{{ old('kontak') }}" 
                                            placeholder="Email/No. Telepon">
                                        <label for="group_contact">Email/No. Telepon (Opsional)</label>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-success btn-lg w-100">
                                        <i class="ti ti-device-floppy me-2"></i>
                                        Simpan Data Rombongan
                                    </button>
                                </div>
                            </div>
                        </form>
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
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
    function guestbookForm() {
        return {
            step: 1,
            memberNumber: '',
            visitorType: null,
            memberData: null,
            loading: false,
            errorMessage: '',
            scannerActive: false,
            html5QrCode: null,
            
            async checkMember() {
                if (!this.memberNumber.trim()) return;
                
                this.loading = true;
                this.errorMessage = '';
                
                try {
                    const response = await fetch(`/api/v1/member-info?member_number=${encodeURIComponent(this.memberNumber)}`);
                    const data = await response.json();
                    
                    if (data.success) {
                        this.memberData = data.data;
                        this.visitorType = 'member';
                        // Show SweetAlert2 with member info
                        this.showMemberInfo();
                    } else {
                        this.errorMessage = data.message || 'Anggota tidak ditemukan';
                        this.memberData = null;
                    }
                } catch (error) {
                    this.errorMessage = 'Terjadi kesalahan saat mengambil data anggota';
                    this.memberData = null;
                } finally {
                    this.loading = false;
                }
            },
            
            showMemberInfo() {
                const member = this.memberData;
                const photoUrl = member.photo_url || '{{ asset('assets/images/user/avatar-1.jpg') }}';
                const isMale = member.jenis_kelamin_id == 1; // Assuming 1 is male
                const genderIcon = isMale ? 'ti-gender-male' : 'ti-gender-female';
                const genderColor = isMale ? '#3b82f6' : '#ec4899'; // blue for male, pink for female
                const placeholderImage = member.placeholder_image;
                
                Swal.fire({
                    title: 'Data Anggota Ditemukan',
                    html: `
                        <div style="text-align: center;">
                            <div style="position: relative; display: inline-block; margin-bottom: 20px;">
                                <div style="width: 120px; height: 120px; border-radius: 50%; overflow: hidden; margin: 0 auto; border: 4px solid ${genderColor}; position: relative;">
                                    <img src="${photoUrl}" 
                                         style="width: 100%; height: 100%; object-fit: cover;"
                                         onerror="this.src='${placeholderImage}'">
                                </div>
                                <div style="position: absolute; bottom: -5px; right: -5px; width: 40px; height: 40px; background: ${genderColor}; border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.15);">
                                    <i class="ti ${genderIcon}" style="color: white; font-size: 20px;"></i>
                                </div>
                            </div>
                            <h4 style="margin: 15px 0 5px 0; font-weight: 600; color: #1e293b;">${member.nama}</h4>
                            <p style="margin: 0; color: #64748b; font-size: 14px;">No. Anggota: <strong>${member.no_anggota}</strong></p>
                            <p style="margin: 5px 0 0 0; color: #64748b; font-size: 14px;">Jenis Kelamin: <strong>${member.jenis_kelamin}</strong></p>
                        </div>
                    `,
                    icon: 'success',
                    iconColor: genderColor,
                    showCancelButton: true,
                    confirmButtonText: '<i class="ti ti-device-floppy me-2"></i>Simpan ke Buku Tamu',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#22c55e',
                    cancelButtonColor: '#6c757d',
                    customClass: {
                        popup: 'swal2-member-popup',
                        confirmButton: 'btn btn-success btn-lg',
                        cancelButton: 'btn btn-secondary btn-lg'
                    },
                    width: '500px',
                    padding: '2rem'
                }).then((result) => {
                    if (result.isConfirmed) {
                        this.saveMemberVisit();
                    } else {
                        this.resetForm();
                    }
                });
            },
            
            async toggleScanner() {
                if (this.scannerActive) {
                    await this.stopScanner();
                } else {
                    await this.startScanner();
                }
            },
            
            async startScanner() {
                this.scannerActive = true;
                this.errorMessage = '';
                
                try {
                    this.html5QrCode = new Html5Qrcode("barcode-scanner");
                    
                    await this.html5QrCode.start(
                        { facingMode: "environment" },
                        {
                            fps: 10,
                            qrbox: { width: 250, height: 250 }
                        },
                        (decodedText) => {
                            this.memberNumber = decodedText;
                            this.stopScanner();
                            this.checkMember();
                        },
                        (errorMessage) => {
                            // Ignore scan errors
                        }
                    );
                } catch (error) {
                    this.errorMessage = 'Tidak dapat mengakses kamera. Pastikan izin kamera telah diberikan.';
                    this.scannerActive = false;
                }
            },
            
            async stopScanner() {
                if (this.html5QrCode) {
                    try {
                        await this.html5QrCode.stop();
                        this.html5QrCode.clear();
                        this.html5QrCode = null;
                    } catch (error) {
                        console.error('Error stopping scanner:', error);
                    }
                }
                this.scannerActive = false;
            },
            
            async saveMemberVisit() {
                if (!this.memberData) {
                    this.errorMessage = 'Data anggota tidak ditemukan';
                    return;
                }
                
                // Show loading
                Swal.fire({
                    title: 'Menyimpan...',
                    text: 'Mohon tunggu sebentar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                try {
                    const formData = new FormData();
                    formData.append('no_anggota', this.memberData.no_anggota);
                    formData.append('nama', this.memberData.nama);
                    formData.append('jenis_kelamin_id', this.memberData.jenis_kelamin_id);
                    
                    const response = await fetch('{{ route('guestbook.store.member', [$location->ID, request()->route('token')]) }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: formData
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        // Close loading and redirect
                        Swal.close();
                        window.location.href = data.redirect_url;
                    } else if (data.already_visited) {
                        // Member has already visited today
                        Swal.fire({
                            icon: 'info',
                            title: 'Informasi',
                            html: `
                                <div style="text-align: center;">
                                    <p style="font-size: 16px; margin-bottom: 10px;"><strong>${data.message}</strong></p>
                                    <p style="color: #64748b; font-size: 14px;">Waktu kunjungan: <strong>${data.visit_time || '-'}</strong></p>
                                    <p style="color: #64748b; font-size: 14px; margin-top: 10px;">Terima kasih atas kunjungan Anda!</p>
                                </div>
                            `,
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#3b82f6',
                            customClass: {
                                popup: 'swal2-member-popup'
                            }
                        }).then(() => {
                            this.resetForm();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: data.message || 'Terjadi kesalahan saat menyimpan data',
                            confirmButtonColor: '#dc3545'
                        });
                    }
                } catch (error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan saat menyimpan data kunjungan',
                        confirmButtonColor: '#dc3545'
                    });
                    console.error('Error:', error);
                }
            },
            
            selectVisitorType(type) {
                this.visitorType = type;
                this.step = 2;
                if (type === 'non-member' || type === 'group') {
                    this.memberNumber = '';
                    this.memberData = null;
                }
            },
            
            resetForm() {
                this.step = 1;
                this.memberNumber = '';
                this.visitorType = null;
                this.memberData = null;
                this.errorMessage = '';
                this.stopScanner();
            }
        }
    }
</script>
@endpush
