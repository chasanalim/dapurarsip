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
                    <div class="card-body py-4">
                        <div class="row align-items-center">
                            <!-- Left Logo -->
                            <div class="col-3 col-md-3 d-none d-md-flex justify-content-center">
                                <img src="{{ asset('assets/images/logo-pemkot-mapan.png') }}" 
                                     alt="Logo Kota Kediri" 
                                     style="height: auto; width: 100%;">
                            </div>

                            <!-- Center Content -->
                            <div class="col-12 col-md-6 text-center">
                                @if ($location->locationLibrary && $location->locationLibrary->Name)
                                    <h4 class="mb-1 fw-bold">{{ $location->locationLibrary->Name }}</h4>
                                @endif
                                <h5 class="text-muted mb-3">{{ $location->Name }}</h5>
                                <div class="d-inline-block px-4 py-2 bg-primary bg-opacity-10 rounded-pill">
                                    <i class="ti ti-book me-1 text-primary"></i>
                                    <strong class="text-primary">Buku Tamu Pengunjung</strong>
                                </div>
                            </div>

                            <!-- Right Logo -->
                            <div class="col-3 col-md-3 d-none d-md-flex justify-content-center">
                                <img src="{{ asset('assets/images/logo-disarpus.png') }}" 
                                     alt="Logo Disarpus Kota Kediri" 
                                     style="height: auto; width: 80%;">
                            </div>
                        </div>

                        <!-- Mobile Logos Row -->
                        <div class="row d-md-none mt-3 pt-3 border-top">
                            <div class="col-6 text-center">
                                <img src="{{ asset('assets/images/logo-pemkot-mapan.png') }}" 
                                     alt="Logo Kota Kediri" 
                                     style="height: 60px; width: auto;">
                            </div>
                            <div class="col-6 text-center">
                                <img src="{{ asset('assets/images/logo-disarpus.png') }}" 
                                     alt="Logo Disarpus Kota Kediri" 
                                     style="height: 60px; width: auto;">
                            </div>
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
                                <button class="btn btn-info" 
                                    type="button" 
                                    @click="$refs.fileInput.click()"
                                    :disabled="loading || scannerActive"
                                    title="Upload kartu anggota">
                                    <i class="ti ti-photo-up"></i>
                                </button>
                            </div>
                            <input type="file" 
                                x-ref="fileInput" 
                                @change="uploadMemberCard($event)" 
                                accept="image/*,.pdf" 
                                class="d-none">
                            <small class="text-muted d-block mt-2">
                                <i class="ti ti-info-circle me-1"></i>
                                Tekan Enter, scan barcode dengan kamera, atau upload foto/PDF kartu anggota. Pastikan QR code terlihat jelas dan tidak terpotong.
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

                        {{-- <div class="text-center mt-3">
                            <small class="text-muted">
                                <i class="ti ti-help-circle me-1"></i>
                                Belum terdaftar sebagai anggota? 
                                <a href="#" class="text-primary fw-semibold" @click.prevent="selectVisitorType('register')">
                                    Daftar sekarang
                                </a>
                            </small>
                        </div> --}}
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
                <div class="card shadow-sm fade-in" x-show="step === 2 && visitorType === 'group'" x-data="{ 
                    totalPersonel: 0,
                    totalJob: 0,
                    totalEducation: 0,
                    init() {
                        // Auto-calculate on page load if there are old values
                        @if(old('count_laki') !== null || old('count_perempuan') !== null)
                            this.calculateTotal();
                        @endif
                    },
                    calculateTotal() {
                        // Total personel from gender only
                        const genderInputs = document.querySelectorAll('.gender-count');
                        let genderSum = 0;
                        genderInputs.forEach(input => {
                            const value = parseInt(input.value) || 0;
                            genderSum += value;
                        });
                        this.totalPersonel = genderSum;
                        document.getElementById('jumlah_personel').value = genderSum;
                        
                        // Calculate job total (supplementary)
                        const jobInputs = document.querySelectorAll('.job-count');
                        let jobSum = 0;
                        jobInputs.forEach(input => {
                            const value = parseInt(input.value) || 0;
                            jobSum += value;
                        });
                        this.totalJob = jobSum;
                        
                        // Calculate education total (supplementary)
                        const educationInputs = document.querySelectorAll('.education-count');
                        let eduSum = 0;
                        educationInputs.forEach(input => {
                            const value = parseInt(input.value) || 0;
                            eduSum += value;
                        });
                        this.totalEducation = eduSum;
                    }
                }">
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
                        <!-- Global Error Alert -->
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <div class="d-flex align-items-start">
                                    <i class="ti ti-alert-circle fs-4 me-2"></i>
                                    <div class="flex-grow-1">
                                        <h6 class="alert-heading mb-2">Terdapat kesalahan pada form!</h6>
                                        <ul class="mb-0 ps-3">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form action="{{ route('guestbook.store.group', [$location->ID, request()->route('token')]) }}"
                            method="POST" id="groupForm">
                            @csrf

                            <!-- Informasi Ketua Rombongan -->
                            <div class="mb-4">
                                <h6 class="fw-semibold text-primary mb-3">
                                    <i class="ti ti-user-star me-1"></i>
                                    Informasi Ketua Rombongan
                                </h6>
                                
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="nama_ketua" class="form-label">Nama Ketua Rombongan <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('nama_ketua') is-invalid @enderror"
                                            id="nama_ketua" name="nama_ketua" value="{{ old('nama_ketua') }}" 
                                            placeholder="Masukkan nama ketua rombongan" required>
                                        @error('nama_ketua')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label for="nomor_telepon_ketua" class="form-label">Nomor Telepon Ketua Rombongan <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('nomor_telepon_ketua') is-invalid @enderror"
                                            id="nomor_telepon_ketua" name="nomor_telepon_ketua" value="{{ old('nomor_telepon_ketua') }}" 
                                            placeholder="Contoh: 08123456789" required>
                                        @error('nomor_telepon_ketua')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Informasi Instansi/Lembaga -->
                            <div class="mb-4">
                                <h6 class="fw-semibold text-primary mb-3">
                                    <i class="ti ti-building me-1"></i>
                                    Informasi Instansi/Lembaga
                                </h6>
                                
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <label for="nama_instansi" class="form-label">Nama Instansi Lembaga <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('nama_instansi') is-invalid @enderror"
                                            id="nama_instansi" name="nama_instansi" value="{{ old('nama_instansi') }}" 
                                            placeholder="Masukkan nama instansi/lembaga" required>
                                        @error('nama_instansi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label for="alamat_instansi" class="form-label">Alamat Instansi Lembaga <span class="text-danger">*</span></label>
                                        <textarea class="form-control @error('alamat_instansi') is-invalid @enderror"
                                            id="alamat_instansi" name="alamat_instansi" rows="3" 
                                            placeholder="Masukkan alamat lengkap instansi/lembaga" required>{{ old('alamat_instansi') }}</textarea>
                                        @error('alamat_instansi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="telepon_instansi" class="form-label">Nomor Telepon Instansi Lembaga</label>
                                        <input type="text" class="form-control @error('telepon_instansi') is-invalid @enderror"
                                            id="telepon_instansi" name="telepon_instansi" value="{{ old('telepon_instansi') }}" 
                                            placeholder="Contoh: 08123456789">
                                        @error('telepon_instansi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="email_instansi" class="form-label">Alamat Email Instansi Lembaga</label>
                                        <input type="email" class="form-control @error('email_instansi') is-invalid @enderror"
                                            id="email_instansi" name="email_instansi" value="{{ old('email_instansi') }}" 
                                            placeholder="contoh@email.com">
                                        @error('email_instansi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Jumlah Personel -->
                            <div class="mb-4">
                                <div class="alert alert-primary d-flex align-items-center @error('jumlah_personel') border-danger @enderror">
                                    <i class="ti ti-users fs-4 me-2"></i>
                                    <div class="flex-grow-1">
                                        <strong class="d-block mb-1">Total Personel: <span x-text="totalPersonel" class="text-primary fs-5"></span> orang</strong>
                                        <p class="mb-0 small">Dihitung otomatis dari <strong>Jumlah Jenis Kelamin</strong> yang Anda masukkan</p>
                                    </div>
                                </div>
                                @error('jumlah_personel')
                                    <div class="text-danger small mt-1">
                                        <i class="ti ti-alert-circle me-1"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                                <input type="hidden" name="jumlah_personel" id="jumlah_personel" value="0" required>
                            </div>

                            <!-- Jenis Kelamin -->
                            <div class="mb-4">
                                <h6 class="fw-semibold text-primary mb-2">
                                    <i class="ti ti-gender-bigender me-1"></i>
                                    Jenis Kelamin <span class="text-danger">*</span>
                                </h6>
                                <p class="text-muted small mb-3">
                                    <i class="ti ti-info-circle me-1"></i>
                                    Masukkan jumlah total rombongan berdasarkan jenis kelamin
                                </p>
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="card border @error('count_laki') border-danger @enderror">
                                            <div class="card-body">
                                                <label for="count_laki" class="form-label mb-2">
                                                    <i class="ti ti-gender-male me-1 text-primary"></i>
                                                    Laki-Laki <span class="text-danger">*</span>
                                                </label>
                                                <input type="number" class="form-control gender-count @error('count_laki') is-invalid @enderror" 
                                                    id="count_laki" name="count_laki" value="{{ old('count_laki', 0) }}" 
                                                    min="0" placeholder="0" @input="calculateTotal()" required>
                                                @error('count_laki')
                                                    <div class="invalid-feedback d-block">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card border @error('count_perempuan') border-danger @enderror">
                                            <div class="card-body">
                                                <label for="count_perempuan" class="form-label mb-2">
                                                    <i class="ti ti-gender-female me-1 text-danger"></i>
                                                    Perempuan <span class="text-danger">*</span>
                                                </label>
                                                <input type="number" class="form-control gender-count @error('count_perempuan') is-invalid @enderror" 
                                                    id="count_perempuan" name="count_perempuan" value="{{ old('count_perempuan', 0) }}" 
                                                    min="0" placeholder="0" @input="calculateTotal()" required>
                                                @error('count_perempuan')
                                                    <div class="invalid-feedback d-block">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Pekerjaan -->
                            <div class="mb-4">
                                <h6 class="fw-semibold text-success mb-2">
                                    <i class="ti ti-briefcase me-1"></i>
                                    Data Pekerjaan (Pelengkap)
                                </h6>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <p class="text-muted small mb-0">
                                        <i class="ti ti-info-circle me-1"></i>
                                        Data tambahan tentang pekerjaan anggota rombongan
                                    </p>
                                    <small class="badge bg-success-subtle text-success" x-show="totalJob > 0">
                                        Total: <span x-text="totalJob"></span> orang
                                    </small>
                                </div>
                                
                                <div class="row g-2">
                                    <div class="col-md-3 col-6">
                                        <label for="count_pns" class="form-label small">PNS</label>
                                        <input type="number" class="form-control form-control-sm job-count" 
                                            id="count_pns" name="count_pns" value="{{ old('count_pns', 0) }}" 
                                            min="0" placeholder="0" @input="calculateTotal()">
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <label for="count_pegawai_swasta" class="form-label small">Pegawai Swasta</label>
                                        <input type="number" class="form-control form-control-sm job-count" 
                                            id="count_pegawai_swasta" name="count_pegawai_swasta" value="{{ old('count_pegawai_swasta', 0) }}" 
                                            min="0" placeholder="0" @input="calculateTotal()">
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <label for="count_peneliti" class="form-label small">Peneliti</label>
                                        <input type="number" class="form-control form-control-sm job-count" 
                                            id="count_peneliti" name="count_peneliti" value="{{ old('count_peneliti', 0) }}" 
                                            min="0" placeholder="0" @input="calculateTotal()">
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <label for="count_guru" class="form-label small">Guru</label>
                                        <input type="number" class="form-control form-control-sm job-count" 
                                            id="count_guru" name="count_guru" value="{{ old('count_guru', 0) }}" 
                                            min="0" placeholder="0" @input="calculateTotal()">
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <label for="count_dosen" class="form-label small">Dosen</label>
                                        <input type="number" class="form-control form-control-sm job-count" 
                                            id="count_dosen" name="count_dosen" value="{{ old('count_dosen', 0) }}" 
                                            min="0" placeholder="0" @input="calculateTotal()">
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <label for="count_pensiunan" class="form-label small">Pensiunan</label>
                                        <input type="number" class="form-control form-control-sm job-count" 
                                            id="count_pensiunan" name="count_pensiunan" value="{{ old('count_pensiunan', 0) }}" 
                                            min="0" placeholder="0" @input="calculateTotal()">
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <label for="count_tni" class="form-label small">TNI</label>
                                        <input type="number" class="form-control form-control-sm job-count" 
                                            id="count_tni" name="count_tni" value="{{ old('count_tni', 0) }}" 
                                            min="0" placeholder="0" @input="calculateTotal()">
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <label for="count_wiraswasta" class="form-label small">Wiraswasta</label>
                                        <input type="number" class="form-control form-control-sm job-count" 
                                            id="count_wiraswasta" name="count_wiraswasta" value="{{ old('count_wiraswasta', 0) }}" 
                                            min="0" placeholder="0" @input="calculateTotal()">
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <label for="count_pelajar" class="form-label small">Pelajar</label>
                                        <input type="number" class="form-control form-control-sm job-count" 
                                            id="count_pelajar" name="count_pelajar" value="{{ old('count_pelajar', 0) }}" 
                                            min="0" placeholder="0" @input="calculateTotal()">
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <label for="count_mahasiswa" class="form-label small">Mahasiswa</label>
                                        <input type="number" class="form-control form-control-sm job-count" 
                                            id="count_mahasiswa" name="count_mahasiswa" value="{{ old('count_mahasiswa', 0) }}" 
                                            min="0" placeholder="0" @input="calculateTotal()">
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <label for="count_lainnya" class="form-label small">Lainnya</label>
                                        <input type="number" class="form-control form-control-sm job-count" 
                                            id="count_lainnya" name="count_lainnya" value="{{ old('count_lainnya', 0) }}" 
                                            min="0" placeholder="0" @input="calculateTotal()">
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Pendidikan Terakhir -->
                            <div class="mb-4">
                                <h6 class="fw-semibold text-info mb-2">
                                    <i class="ti ti-school me-1"></i>
                                    Data Pendidikan Terakhir (Pelengkap)
                                </h6>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <p class="text-muted small mb-0">
                                        <i class="ti ti-info-circle me-1"></i>
                                        Data tambahan tentang pendidikan terakhir anggota rombongan
                                    </p>
                                    <small class="badge bg-info-subtle text-info" x-show="totalEducation > 0">
                                        Total: <span x-text="totalEducation"></span> orang
                                    </small>
                                </div>
                                
                                <div class="row g-2">
                                    <div class="col-md-3 col-6">
                                        <label for="count_sd" class="form-label small">SD</label>
                                        <input type="number" class="form-control form-control-sm education-count" 
                                            id="count_sd" name="count_sd" value="{{ old('count_sd', 0) }}" 
                                            min="0" placeholder="0" @input="calculateTotal()">
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <label for="count_smp" class="form-label small">SMP (sederajat)</label>
                                        <input type="number" class="form-control form-control-sm education-count" 
                                            id="count_smp" name="count_smp" value="{{ old('count_smp', 0) }}" 
                                            min="0" placeholder="0" @input="calculateTotal()">
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <label for="count_sma" class="form-label small">SMA (sederajat)</label>
                                        <input type="number" class="form-control form-control-sm education-count" 
                                            id="count_sma" name="count_sma" value="{{ old('count_sma', 0) }}" 
                                            min="0" placeholder="0" @input="calculateTotal()">
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <label for="count_d1" class="form-label small">Diploma (D1)</label>
                                        <input type="number" class="form-control form-control-sm education-count" 
                                            id="count_d1" name="count_d1" value="{{ old('count_d1', 0) }}" 
                                            min="0" placeholder="0" @input="calculateTotal()">
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <label for="count_d2" class="form-label small">Diploma (D2)</label>
                                        <input type="number" class="form-control form-control-sm education-count" 
                                            id="count_d2" name="count_d2" value="{{ old('count_d2', 0) }}" 
                                            min="0" placeholder="0" @input="calculateTotal()">
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <label for="count_d3" class="form-label small">Diploma (D3)</label>
                                        <input type="number" class="form-control form-control-sm education-count" 
                                            id="count_d3" name="count_d3" value="{{ old('count_d3', 0) }}" 
                                            min="0" placeholder="0" @input="calculateTotal()">
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <label for="count_s1" class="form-label small">Sarjana (S1)</label>
                                        <input type="number" class="form-control form-control-sm education-count" 
                                            id="count_s1" name="count_s1" value="{{ old('count_s1', 0) }}" 
                                            min="0" placeholder="0" @input="calculateTotal()">
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <label for="count_s2" class="form-label small">Magister (S2)</label>
                                        <input type="number" class="form-control form-control-sm education-count" 
                                            id="count_s2" name="count_s2" value="{{ old('count_s2', 0) }}" 
                                            min="0" placeholder="0" @input="calculateTotal()">
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <label for="count_s3" class="form-label small">Doktor (S3)</label>
                                        <input type="number" class="form-control form-control-sm education-count" 
                                            id="count_s3" name="count_s3" value="{{ old('count_s3', 0) }}" 
                                            min="0" placeholder="0" @input="calculateTotal()">
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid gap-2 mt-4">
                                <button type="button" class="btn btn-outline-secondary" @click="calculateTotal()">
                                    <i class="ti ti-calculator me-2"></i>
                                    Hitung Ulang Total
                                </button>
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="ti ti-device-floppy me-2"></i>
                                    Simpan Data Rombongan
                                </button>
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
<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
    // Configure PDF.js worker
    pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
</script>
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
            uploadedImageName: '',
            
            init() {
                // Check if there are validation errors for group form
                @if($errors->any() && (old('nama_ketua') || old('nama_instansi')))
                    this.step = 2;
                    this.visitorType = 'group';
                    
                    // Calculate total on page load
                    this.$nextTick(() => {
                        this.calculateTotal();
                        
                        // Scroll to error alert
                        const errorAlert = document.querySelector('.alert-danger');
                        if (errorAlert) {
                            errorAlert.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }
                    });
                @endif
            },
            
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
            
            async uploadMemberCard(event) {
                const file = event.target.files[0];
                if (!file) return;
                
                // Validate file type
                const isPDF = file.type === 'application/pdf';
                const isImage = file.type.startsWith('image/');
                
                if (!isImage && !isPDF) {
                    this.errorMessage = 'File harus berupa gambar atau PDF';
                    event.target.value = '';
                    return;
                }
                
                // Validate file size (max 10MB)
                if (file.size > 10 * 1024 * 1024) {
                    this.errorMessage = 'Ukuran file maksimal 10MB';
                    event.target.value = '';
                    return;
                }
                
                this.loading = true;
                this.errorMessage = '';
                this.uploadedImageName = file.name;
                
                // Show loading alert
                Swal.fire({
                    title: 'Memproses...',
                    text: 'Membaca QR Code/Barcode dari ' + (isPDF ? 'PDF' : 'gambar'),
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                try {
                    let decodedText;
                    
                    if (isPDF) {
                        // Handle PDF file
                        decodedText = await this.scanPDF(file);
                    } else {
                        // Handle image file with enhanced scanning
                        decodedText = await this.scanImageFile(file);
                    }
                    
                    // Close loading
                    Swal.close();
                    
                    if (decodedText) {
                        this.memberNumber = decodedText;
                        
                        // Show success message
                        await Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'QR Code/Barcode berhasil dibaca',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        
                        // Auto check member
                        await this.checkMember();
                    } else {
                        this.errorMessage = 'Tidak dapat membaca QR Code/Barcode dari file';
                    }
                } catch (error) {
                    Swal.close();
                    console.error('Error decoding file:', error);
                    
                    // Show user-friendly error message
                    let errorMsg = 'QR Code/Barcode tidak ditemukan pada file. Pastikan file jelas dan berisi QR Code/Barcode.';
                    
                    if (error.includes && error.includes('QR code parse error')) {
                        errorMsg = 'Format QR Code tidak valid. Gunakan kartu anggota resmi.';
                    } else if (error.includes && error.includes('NotFoundException')) {
                        errorMsg = 'QR Code/Barcode tidak ditemukan. Pastikan file kartu jelas.';
                    } else if (error.message) {
                        errorMsg = error.message;
                    }
                    
                    this.errorMessage = errorMsg;
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: errorMsg,
                        confirmButtonColor: '#dc3545'
                    });
                } finally {
                    this.loading = false;
                    // Reset file input
                    event.target.value = '';
                }
            },
            
            async scanImageFile(file) {
                console.log('Memulai scan gambar dengan multiple attempts...');
                
                // Try multiple scanning approaches
                const scanners = [
                    // Attempt 1: Standard scan with all formats
                    async () => {
                        console.log('Attempt 1: Standard scan');
                        const scanner = new Html5Qrcode('barcode-scanner');
                        return await scanner.scanFile(file, true);
                    },
                    // Attempt 2: Scan with image preprocessing
                    async () => {
                        console.log('Attempt 2: Scan with enhanced image');
                        const enhancedFile = await this.enhanceImage(file);
                        const scanner = new Html5Qrcode('barcode-scanner');
                        return await scanner.scanFile(enhancedFile, true);
                    },
                    // Attempt 3: Scan with different configuration
                    async () => {
                        console.log('Attempt 3: Scan with config');
                        const scanner = new Html5Qrcode('barcode-scanner');
                        // Try with explicit configuration
                        return await scanner.scanFile(file, {
                            fps: 10,
                            qrbox: { width: 250, height: 250 },
                            aspectRatio: 1.0
                        });
                    },
                    // Attempt 4: Use jsQR library as fallback
                    async () => {
                        console.log('Attempt 4: jsQR library fallback');
                        return await this.scanWithJsQR(file);
                    }
                ];
                
                // Try each scanner approach
                let lastError;
                for (let i = 0; i < scanners.length; i++) {
                    try {
                        const result = await scanners[i]();
                        if (result) {
                            console.log(`Scan berhasil pada attempt ${i + 1}:`, result);
                            return result;
                        }
                    } catch (error) {
                        console.warn(`Attempt ${i + 1} gagal:`, error.message || error);
                        lastError = error;
                    }
                }
                
                // If all attempts fail, throw the last error
                throw lastError || new Error('Tidak dapat membaca QR Code dari gambar');
            },
            
            async scanWithJsQR(file) {
                return new Promise((resolve, reject) => {
                    const reader = new FileReader();
                    
                    reader.onload = (e) => {
                        const img = new Image();
                        
                        img.onload = () => {
                            try {
                                const canvas = document.createElement('canvas');
                                const ctx = canvas.getContext('2d');
                                
                                // Use high resolution for better detection
                                const scale = 2.5;
                                canvas.width = img.width * scale;
                                canvas.height = img.height * scale;
                                
                                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                                
                                const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                                const code = jsQR(imageData.data, imageData.width, imageData.height, {
                                    inversionAttempts: "dontInvert",
                                });
                                
                                if (code && code.data) {
                                    console.log('jsQR berhasil membaca:', code.data);
                                    resolve(code.data);
                                } else {
                                    // Try with inversion
                                    const codeInverted = jsQR(imageData.data, imageData.width, imageData.height, {
                                        inversionAttempts: "attemptBoth",
                                    });
                                    
                                    if (codeInverted && codeInverted.data) {
                                        console.log('jsQR dengan inversion berhasil membaca:', codeInverted.data);
                                        resolve(codeInverted.data);
                                    } else {
                                        reject(new Error('jsQR tidak menemukan QR code'));
                                    }
                                }
                            } catch (error) {
                                reject(error);
                            }
                        };
                        
                        img.onerror = () => reject(new Error('Gagal memuat gambar'));
                        img.src = e.target.result;
                    };
                    
                    reader.onerror = () => reject(new Error('Gagal membaca file'));
                    reader.readAsDataURL(file);
                });
            },
            
            async enhanceImage(file) {
                return new Promise((resolve, reject) => {
                    const reader = new FileReader();
                    
                    reader.onload = (e) => {
                        const img = new Image();
                        
                        img.onload = () => {
                            try {
                                // Create canvas dengan ukuran lebih besar untuk kualitas lebih baik
                                const canvas = document.createElement('canvas');
                                const ctx = canvas.getContext('2d');
                                
                                // Set canvas size (increase resolution)
                                const scale = 2.0;
                                canvas.width = img.width * scale;
                                canvas.height = img.height * scale;
                                
                                // Enable image smoothing
                                ctx.imageSmoothingEnabled = true;
                                ctx.imageSmoothingQuality = 'high';
                                
                                // Draw image with scaling
                                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                                
                                // Apply image enhancement
                                const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                                const data = imageData.data;
                                
                                // Increase contrast and brightness
                                const factor = 1.2; // contrast
                                const brightness = 10; // brightness boost
                                
                                for (let i = 0; i < data.length; i += 4) {
                                    // Apply contrast and brightness
                                    data[i] = Math.min(255, Math.max(0, factor * (data[i] - 128) + 128 + brightness)); // R
                                    data[i + 1] = Math.min(255, Math.max(0, factor * (data[i + 1] - 128) + 128 + brightness)); // G
                                    data[i + 2] = Math.min(255, Math.max(0, factor * (data[i + 2] - 128) + 128 + brightness)); // B
                                }
                                
                                ctx.putImageData(imageData, 0, 0);
                                
                                // Convert canvas to blob
                                canvas.toBlob((blob) => {
                                    if (blob) {
                                        const enhancedFile = new File([blob], file.name, { type: file.type });
                                        console.log('Image enhanced successfully');
                                        resolve(enhancedFile);
                                    } else {
                                        reject(new Error('Failed to create enhanced image'));
                                    }
                                }, file.type, 0.95);
                                
                            } catch (error) {
                                console.error('Error enhancing image:', error);
                                resolve(file); // Return original file if enhancement fails
                            }
                        };
                        
                        img.onerror = () => {
                            console.error('Error loading image for enhancement');
                            resolve(file); // Return original file if loading fails
                        };
                        
                        img.src = e.target.result;
                    };
                    
                    reader.onerror = () => {
                        console.error('Error reading file for enhancement');
                        resolve(file); // Return original file if reading fails
                    };
                    
                    reader.readAsDataURL(file);
                });
            },
            
            async scanPDF(file) {
                return new Promise(async (resolve, reject) => {
                    try {
                        // Read file as ArrayBuffer
                        const arrayBuffer = await file.arrayBuffer();
                        
                        // Load PDF
                        const pdf = await pdfjsLib.getDocument({ data: arrayBuffer }).promise;
                        console.log(`PDF memiliki ${pdf.numPages} halaman, memproses halaman pertama...`);
                        
                        // Get first page only
                        const page = await pdf.getPage(1);
                        
                        // Try with multiple scales to improve detection
                        const scales = [3.0, 2.5, 4.0];
                        let lastError;
                        
                        for (const scale of scales) {
                            try {
                                console.log(`Mencoba scan dengan scale ${scale}...`);
                                const viewport = page.getViewport({ scale });
                                
                                console.log(`Rendering PDF dengan ukuran: ${viewport.width}x${viewport.height}`);
                                
                                const canvas = document.createElement('canvas');
                                const context = canvas.getContext('2d');
                                canvas.height = viewport.height;
                                canvas.width = viewport.width;
                                
                                // Render PDF page to canvas
                                await page.render({
                                    canvasContext: context,
                                    viewport: viewport
                                }).promise;
                                
                                console.log('PDF berhasil di-render, mencoba scan QR/Barcode...');
                                
                                // Convert canvas to blob
                                const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/png'));
                                const imageFile = new File([blob], 'pdf-page-1.png', { type: 'image/png' });
                                
                                // Try to scan the rendered image
                                const decodedText = await this.scanImageFile(imageFile);
                                
                                if (decodedText) {
                                    console.log(`QR/Barcode berhasil dibaca dengan scale ${scale}: ${decodedText}`);
                                    resolve(decodedText);
                                    return;
                                }
                            } catch (error) {
                                console.warn(`Scan dengan scale ${scale} gagal:`, error.message || error);
                                lastError = error;
                            }
                        }
                        
                        // If all scales fail
                        reject(lastError || new Error('Tidak ditemukan QR Code/Barcode di halaman pertama PDF.'));
                        
                    } catch (error) {
                        console.error('Error scanning PDF:', error);
                        
                        // Provide more detailed error message
                        if (error.message && error.message.includes('NotFoundException')) {
                            reject(new Error('QR Code/Barcode tidak ditemukan. Pastikan kartu anggota memiliki QR/Barcode yang jelas.'));
                        } else if (error.message && error.message.includes('QR code')) {
                            reject(new Error('Format QR Code tidak dapat dibaca. Gunakan kartu anggota resmi.'));
                        } else {
                            reject(new Error('Gagal membaca PDF. Pastikan file PDF valid dan berisi QR/Barcode yang jelas.'));
                        }
                    }
                });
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
