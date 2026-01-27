@extends('layouts.admin.index')
@section('title', 'Survey')
@section('content')
    <div class="container-fluid py-4">
        <div class="card">
            <!-- Header -->
            <form action="{{ route('survey.store') }}" method="POST" id="form-survey">
                @csrf
                <input type="hidden" id="survey_id" name="survey_id" value="">
                <input type="hidden" id="form_method" name="_method" value="POST">
                <div class="card-header row">
                    <div class="col-md-4">
                        <div class="form-floating form-floating-sm mb-3">
                            <input type="text" class="form-control form-floating-sm" name="name" id="survey_name"
                                placeholder="Survei Perpustakaan Berkala" required>
                            <label for="survey_name">Nama Survei <span class="text-danger">*</span></label>
                        </div>
                        <div class="form-floating form-floating-sm">
                            <input type="text" class="form-control form-floating-sm" name="description"
                                id="survey_description" placeholder="Deskripsi singkat tentang survei">
                            <label for="survey_description">Deskripsi</label>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="d-flex gap-2 align-items-center mb-3">
                            <div class="form-floating form-floating-sm flex-grow-1">
                                <select name="form_id" id="form_id" class="form-select form-floating-sm" required>
                                    <option value="" selected>Pilih Form</option>
                                    @foreach ($forms as $form)
                                        <option value="{{ $form->id }}" data-path="{{ $form->path }}">
                                            {{ $form->name }}</option>
                                    @endforeach
                                </select>
                                <label for="form_id">Form <span class="text-danger">*</span></label>
                            </div>
                            <a href="javascript:void(0);" target="_blank" id="btn-preview"
                                class="btn btn-sm btn-primary disabled" title="Preview Form">
                                <i class="ti ti-eye"></i>
                            </a>
                        </div>
                        <div class="form-floating form-floating-sm">
                            <select name="frequency_code" id="frequency_code" class="form-select form-floating-sm" required>
                                <option value="" selected>Pilih Frekuensi</option>
                                @foreach ($frequencies as $code => $name)
                                    <option value="{{ $code }}">{{ $name }}</option>
                                @endforeach
                            </select>
                            <label for="frequency_code">Frekuensi <span class="text-danger">*</span></label>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-floating form-floating-sm mb-3" style="display: none;" id="period_monthly_wrapper">
                            @php
                                $months = [
                                    'Januari',
                                    'Februari',
                                    'Maret',
                                    'April',
                                    'Mei',
                                    'Juni',
                                    'Juli',
                                    'Agustus',
                                    'September',
                                    'Oktober',
                                    'November',
                                    'Desember',
                                ];
                                $currentYear = date('Y') + 1;
                                $years = [];
                                for ($y = $currentYear; $y >= $currentYear - 4; $y--) {
                                    $years[] = $y;
                                }
                            @endphp

                            <select name="period_month" id="period_monthly" class="form-select form-floating-sm">
                                <option value="" selected>Pilih Bulan</option>
                                @foreach ($months as $index => $label)
                                    <option value="{{ $index + 1 }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            <label for="period_monthly">Periode (Bulan) <span class="text-danger">*</span></label>
                        </div>

                        <div class="form-floating form-floating-sm mb-3" style="display: none;"
                            id="period_semester_wrapper">
                            <select name="period_semester" id="period_semester" class="form-select form-floating-sm">
                                <option value="" selected>Pilih Semester</option>
                                <option value="1">Semester 1</option>
                                <option value="2">Semester 2</option>
                            </select>
                            <label for="period_semester">Periode (Semester) <span class="text-danger">*</span></label>
                        </div>

                        <div class="form-floating form-floating-sm mb-3" style="display: none;"
                            id="period_quarterly_wrapper">
                            <select name="period_quarter" id="period_quarterly" class="form-select form-floating-sm">
                                <option value="" selected>Pilih Triwulan</option>
                                @for ($i = 0; $i < 4; $i++)
                                    <option value="{{ date('Y') }}-Q{{ $i + 1 }}">Triwulan {{ $i + 1 }}
                                    </option>
                                @endfor
                            </select>
                            <label for="period_quarterly">Periode (Triwulan) <span class="text-danger">*</span></label>
                        </div>

                        <div class="form-floating form-floating-sm" style="display: none;" id="period_year_wrapper">
                            <select name="period_year" id="period_year" class="form-select form-floating-sm">
                                <option value="" selected>Pilih Tahun</option>
                                @foreach ($years as $y)
                                    <option value="{{ $y }}">{{ $y }}</option>
                                @endforeach
                            </select>
                            <label for="period_year">Tahun <span class="text-danger">*</span></label>
                        </div>

                    </div>

                    <div class="col-md-2">
                        <div class="form-floating form-floating-sm mb-3">
                            <input type="text" class="form-control form-floating-sm" name="date_range" id="date_range"
                                placeholder="Pilih rentang tanggal" required>
                            <label for="date_range">Tanggal Survei <span class="text-danger">*</span></label>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-sm flex-grow-1" id="btn-submit">
                                <i class="ti ti-plus me-2"></i>
                                <span id="btn-text">Tambah</span>
                            </button>
                            <button type="button" class="btn btn-secondary btn-sm" id="btn-cancel"
                                style="display: none;">
                                <i class="ti ti-x"></i>
                            </button>
                        </div>
                    </div>

                </div>
            </form>
            <!-- DataTable -->
            <div class="card-body">
                <div class="table-responsive">
                    <table id="forms-table" class="table table-hover table-striped w-100 nowrap">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Tanggal</th>
                                <th>Frekuensi</th>
                                <th>Periode</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    @endpush

    @push('scripts')
        <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/moment@2.30.1/locale/id.js"></script>
        <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

        <script>
            const frequencyBadge = {
                MONTHLY: (data) => {
                    const [year, monthNum] = data.split('-');
                    const monthNames = [
                        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                    ];
                    const monthName = monthNames[parseInt(monthNum) - 1];
                    return `<span class="badge bg-info">${monthName} ${year}</span>`;
                },
                QUARTERLY: (data) => {
                    const [year, quarter] = data.split('-Q');
                    return `<span class="badge bg-warning">Triwulan ${quarter} ${year} </span>`;
                },
                SEMESTER: (data) => {
                    const [year, semester] = data.split('-S');
                    return `<span class="badge bg-success">Semester ${semester} ${year} </span>`;
                },
                YEARLY: (year) => {
                    return `<span class="badge bg-info">${year}</span>`;
                }
            };

            $(document).ready(function() {
                $('#date_range').daterangepicker({
                    autoUpdateInput: false,
                    locale: {
                        cancelLabel: 'Clear'
                    }
                });

                $('#date_range').on('apply.daterangepicker', function(ev, picker) {
                    $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format(
                        'MM/DD/YYYY'));
                });

                $('#form_id').on('change', function() {
                    const route = '{{ route('survey.forms.index') }}';

                    // Update the href of the view button
                    $('.btn-primary').attr('href', route + '/' + $(this).val()).removeClass('disabled');
                });

                $('#frequency_code').on('change', function() {
                    const frequency = $(this).val();

                    // Hide all period selects and remove required
                    $('#period_monthly_wrapper, #period_semester_wrapper, #period_year_wrapper, #period_quarterly_wrapper')
                        .hide();
                    $('#period_monthly, #period_semester, #period_year, #period_quarterly').removeAttr(
                        'required');

                    // Reset values
                    $('#period_monthly, #period_semester, #period_year, #period_quarterly').val('');

                    // Show relevant period select based on frequency and add required
                    if (frequency === 'MONTHLY') {
                        $('#period_monthly_wrapper, #period_year_wrapper').show();
                        $('#period_monthly, #period_year').attr('required', 'required');
                    } else if (frequency === 'QUARTERLY') {
                        $('#period_quarterly_wrapper, #period_year_wrapper').show();
                        $('#period_quarterly, #period_year').attr('required', 'required');
                    } else if (frequency === 'SEMESTER') {
                        $('#period_semester_wrapper, #period_year_wrapper').show();
                        $('#period_semester, #period_year').attr('required', 'required');
                    } else if (frequency === 'YEARLY') {
                        $('#period_year_wrapper').show();
                        $('#period_year').attr('required', 'required');
                    }
                });

                // Handle Edit Survey Button Click
                $(document).on('click', '.btn-edit-survey', function() {
                    const surveyId = $(this).data('id');

                    // Show loading in button
                    $('#btn-submit').prop('disabled', true).html(
                        '<span class="spinner-border spinner-border-sm me-2"></span>Memuat...');

                    $.ajax({
                        url: '{{ route('survey.index') }}/' + surveyId + '/edit',
                        type: 'GET',
                        success: function(response) {
                            if (response.success) {
                                const survey = response.data.survey;
                                const period = response.data.period;

                                // Set form to edit mode
                                $('#survey_id').val(survey.id);
                                $('#form_method').val('PUT');
                                $('#form-survey').attr('action', '{{ route('survey.index') }}/' +
                                    survey.id);

                                // Fill form fields
                                $('#survey_name').val(survey.name);
                                $('#survey_description').val(survey.description);
                                $('#form_id').val(survey.form_id);
                                $('#frequency_code').val(survey.frequency_code);

                                // Set date range
                                const openDate = moment(survey.open_date);
                                const closeDate = moment(survey.close_date);
                                $('#date_range').val(openDate.format('MM/DD/YYYY') + ' - ' +
                                    closeDate.format('MM/DD/YYYY'));

                                // Update daterangepicker
                                $('#date_range').data('daterangepicker').setStartDate(openDate);
                                $('#date_range').data('daterangepicker').setEndDate(closeDate);

                                // Handle frequency-based period fields
                                handleFrequencyChange(survey.frequency_code, period);

                                // Update button text
                                $('#btn-text').text('Update');
                                $('#btn-submit').find('i').removeClass('ti-plus').addClass(
                                    'ti-device-floppy');
                                $('#btn-submit').removeClass('btn-primary').addClass('btn-success');
                                $('#btn-cancel').show();

                                // Re-enable button
                                $('#btn-submit').prop('disabled', false).html(
                                    '<i class=\"ti ti-device-floppy me-2\"></i><span id=\"btn-text\">Update</span>'
                                    );

                                // Scroll to form
                                $('html, body').animate({
                                    scrollTop: $('#form-survey').offset().top - 100
                                }, 500);
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: xhr.responseJSON?.message ||
                                    'Gagal mengambil data survei',
                                confirmButtonText: 'OK'
                            });

                            // Reset button
                            $('#btn-submit').prop('disabled', false).html(
                                '<i class=\"ti ti-plus me-2\"></i><span id=\"btn-text\">Tambah</span>'
                                );
                        }
                    });
                });

                // Function to handle frequency change and set period fields
                function handleFrequencyChange(frequency, period) {
                    // Hide all and remove required
                    $('#period_monthly_wrapper, #period_semester_wrapper, #period_year_wrapper, #period_quarterly_wrapper')
                        .hide();
                    $('#period_monthly, #period_semester, #period_year, #period_quarterly').removeAttr('required').val(
                        '');

                    // Show relevant fields and set values
                    if (frequency === 'MONTHLY') {
                        $('#period_monthly_wrapper, #period_year_wrapper').show();
                        $('#period_monthly, #period_year').attr('required', 'required');
                        if (period.month) $('#period_monthly').val(period.month);
                        if (period.year) $('#period_year').val(period.year);
                    } else if (frequency === 'QUARTERLY') {
                        $('#period_quarterly_wrapper, #period_year_wrapper').show();
                        $('#period_quarterly, #period_year').attr('required', 'required');
                        if (period.quarter) $('#period_quarterly').val(period.quarter);
                        if (period.year) $('#period_year').val(period.year);
                    } else if (frequency === 'SEMESTER') {
                        $('#period_semester_wrapper, #period_year_wrapper').show();
                        $('#period_semester, #period_year').attr('required', 'required');
                        if (period.semester) $('#period_semester').val(period.semester);
                        if (period.year) $('#period_year').val(period.year);
                    } else if (frequency === 'YEARLY') {
                        $('#period_year_wrapper').show();
                        $('#period_year').attr('required', 'required');
                        if (period.year) $('#period_year').val(period.year);
                    }
                }

                // Handle Cancel Button
                $('#btn-cancel').on('click', function() {
                    resetForm();
                });

                // Function to reset form to create mode
                function resetForm() {
                    // Reset form
                    $('#form-survey')[0].reset();
                    $('#survey_id').val('');
                    $('#form_method').val('POST');
                    $('#form-survey').attr('action', '{{ route('survey.store') }}');

                    // Hide period fields
                    $('#period_monthly_wrapper, #period_semester_wrapper, #period_year_wrapper, #period_quarterly_wrapper')
                        .hide();
                    $('#period_monthly, #period_semester, #period_year, #period_quarterly').removeAttr('required');

                    // Reset button
                    $('#btn-text').text('Tambah');
                    $('#btn-submit').find('i').removeClass('ti-device-floppy').addClass('ti-plus');
                    $('#btn-submit').removeClass('btn-success').addClass('btn-primary');
                    $('#btn-cancel').hide();
                    $('#btn-preview').addClass('disabled');
                }

                // Handle Delete Survey Button Click
                $(document).on('click', '.btn-delete-survey', function() {
                    const surveyId = $(this).data('id');

                    Swal.fire({
                        title: 'Konfirmasi Hapus',
                        text: 'Apakah Anda yakin ingin menghapus survei ini?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Show loading
                            Swal.fire({
                                title: 'Menghapus...',
                                allowOutsideClick: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });

                            $.ajax({
                                url: '{{ route('survey.index') }}/' + surveyId,
                                type: 'DELETE',
                                data: {
                                    _token: '{{ csrf_token() }}'
                                },
                                success: function(response) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Terhapus!',
                                        text: response.message ||
                                            'Survei berhasil dihapus',
                                        showConfirmButton: false,
                                        timer: 1500
                                    }).then(() => {
                                        $('#forms-table').DataTable().ajax.reload();
                                    });
                                },
                                error: function(xhr) {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Gagal!',
                                        text: xhr.responseJSON?.message ||
                                            'Gagal menghapus survei',
                                        confirmButtonText: 'OK'
                                    });
                                }
                            });
                        }
                    });
                });

                // Handle form submission with SweetAlert2
                $('#form-survey').on('submit', function(e) {
                    e.preventDefault();

                    const form = $(this);
                    const submitBtn = $('#btn-submit');
                    const formData = new FormData(this);
                    const isEdit = $('#survey_id').val() !== '';
                    const actionText = isEdit ? 'memperbarui' : 'menambahkan';
                    const successText = isEdit ? 'diperbarui' : 'ditambahkan';

                    // Disable submit button
                    submitBtn.prop('disabled', true).html(
                        '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...');

                    $.ajax({
                        url: form.attr('action'),
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message || `Survei berhasil ${successText}`,
                                showConfirmButton: false,
                                timer: 1500
                            }).then(() => {
                                // Reset form
                                resetForm();

                                // Reload DataTable
                                $('#forms-table').DataTable().ajax.reload();
                            });
                        },
                        error: function(xhr) {
                            let errorMessage = `Terjadi kesalahan saat ${actionText} survei`;

                            if (xhr.status === 422) {
                                // Validation errors
                                const errors = xhr.responseJSON.errors;
                                errorMessage = '<ul class="text-start mb-0">';
                                $.each(errors, function(key, value) {
                                    errorMessage += '<li>' + value[0] + '</li>';
                                });
                                errorMessage += '</ul>';
                            } else if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMessage = xhr.responseJSON.message;
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                html: errorMessage,
                                confirmButtonText: 'OK'
                            });
                        },
                        complete: function() {
                            // Re-enable submit button
                            const isEditMode = $('#survey_id').val() !== '';
                            const btnIcon = isEditMode ? 'ti-device-floppy' : 'ti-plus';
                            const btnText = isEditMode ? 'Update' : 'Tambah';
                            submitBtn.prop('disabled', false).html(
                                `<i class="ti ${btnIcon} me-2"></i><span id="btn-text">${btnText}</span>`
                                );
                        }
                    });
                });

                $('#forms-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: '{{ route('survey.index') }}',
                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false,
                            width: '5%',
                            responsivePriority: 1
                        },
                        {
                            data: 'name',
                            name: 'name',
                            width: '30%',
                            responsivePriority: 2
                        },
                        {
                            data: 'open_date',
                            name: 'open_date',
                            responsivePriority: 4,
                            render: function(data, type, row) {
                                const open = row.open_date ? moment(row.open_date).locale('id').format(
                                    'LL') : '-';
                                const close = row.close_date ? moment(row.close_date).locale('id')
                                    .format('LL') : '-';

                                return `
                                    <div class="d-flex flex-column gap-2">
                                        <div class="text-start">
                                            <small class="text-muted d-block">Open</small>
                                            <div class="fw-bold">${open}</div>
                                        </div>
                                        <div class="text-start">
                                            <small class="text-muted d-block">Close</small>
                                            <div class="fw-bold">${close}</div>
                                        </div>
                                    </div>
                                `;
                            }
                        },
                        {
                            data: 'frequency',
                            name: 'frequency',
                            className: 'text-center',
                            responsivePriority: 6,
                            render: function(data, type, row) {
                                return `<span class="badge bg-primary">${data}</span>`;
                            }
                        },
                        {
                            data: 'period',
                            name: 'period',
                            className: 'text-center',
                            responsivePriority: 5,
                            render: function(data, type, row) {
                                return frequencyBadge[row.frequency_code](data);
                            }
                        },
                        {
                            data: 'is_active',
                            name: 'is_active',
                            className: 'text-center',
                            responsivePriority: 7,
                            render: function(data) {
                                if (data) {
                                    return '<span class="badge bg-success">Aktif</span>';
                                }
                                return '<span class="badge bg-secondary">Tidak Aktif</span>';
                            }
                        },
                        {
                            data: 'action',
                            name: 'action',
                            className: 'text-center',
                            orderable: false,
                            searchable: false,
                            responsivePriority: 3
                        }
                    ],
                    language: {
                        url: '{{ asset('assets/json/i18n/id.json') }}'
                    },
                    pageLength: 10,
                    responsive: {
                        details: {
                            type: 'column',
                            target: 'tr'
                        }
                    },
                    autoWidth: false,
                    order: [
                        [0, 'desc']
                    ],
                    columnDefs: [{
                        targets: [0, 3, 4, 5, 6],
                        className: 'all'
                    }]
                });
            });
        </script>
    @endpush
@endsection
