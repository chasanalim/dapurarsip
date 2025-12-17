@extends('layouts.admin.index')
@section('title', 'Survey')
@section('content')
    <div class="container-fluid py-4">
        <div class="card">
            <!-- Header -->
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="d-flex flex-column flex-md-row gap-3 align-items-start">
                    <div class="form-floating form-floating-sm">
                        <input type="text" class="form-control form-floating-sm" id="name"
                            placeholder="Survei Perpustakaan Berkala">
                        <label for="name">Nama</label>
                    </div>
                    <div class="form-floating form-floating-sm">
                        <input type="text" class="form-control form-floating-sm" id="description"
                            placeholder="Deskripsi singkat tentang survei">
                        <label for="description">Deskripsi</label>
                    </div>
                    <div class="form-floating form-floating-sm">
                        <select name="form_id" id="form_id" class="form-select form-floating-sm">
                            <option value="" selected>Pilih Form</option>
                            @foreach ($forms as $form)
                                <option value="{{ $form->id }}" data-path="{{ $form->path }}">{{ $form->name }}</option>
                            @endforeach
                        </select>
                        <label for="form_id">Form</label>
                    </div>
                    <a href="" id="btn-preview" class="btn btn-sm btn-primary disabled" title="Preview Form">
                        <i class="ti ti-eye"></i>
                    </a>
                    <div class="form-floating form-floating-sm">
                        <select name="frequency_code" id="frequency_code" class="form-select form-floating-sm">
                            <option value="" selected>Pilih Frekuensi</option>
                            @foreach ($frequencies as $code => $name)
                                <option value="{{ $code }}">{{ $name }}</option>
                            @endforeach
                        </select>
                        <label for="frequency_code">Frekuensi</label>
                    </div>
                    <div class="form-floating form-floating-sm" style="display: none;">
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
                            $currentYear = date('Y');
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
                        <label for="period_monthly">Periode (Bulan)</label>
                    </div>

                    <div class="form-floating form-floating-sm" style="display: none;">
                        <select name="period_semester" id="period_semester" class="form-select form-floating-sm">
                            <option value="" selected>Pilih Semester</option>
                            <option value="1">Semester 1</option>
                            <option value="2">Semester 2</option>
                        </select>
                        <label for="period_semester">Periode (Semester)</label>
                    </div>

                    <div class="form-floating form-floating-sm" style="display: none;">
                        <select name="period_year" id="period_year" class="form-select form-floating-sm">
                            <option value="" selected>Pilih Tahun</option>
                            @foreach ($years as $y)
                                <option value="{{ $y }}">{{ $y }}</option>
                            @endforeach
                        </select>
                        <label for="period_year">Tahun</label>
                    </div>

                    <div class="form-floating form-floating-sm" style="display: none;">
                        <select name="period_quarter" id="period_quarterly" class="form-select form-floating-sm">
                            <option value="" selected>Pilih Triwulan</option>
                            @for ($i = 0; $i < 4; $i++)
                                <option value="{{ date('Y') }}-Q{{ $i + 1 }}">Triwulan {{ $i + 1 }}
                                </option>
                            @endfor
                        </select>
                        <label for="period_quarterly">Periode (Triwulan)</label>
                    </div>

                    <div class="form-floating form-floating-sm">
                        <input type="text" class="form-control form-floating-sm" name="date_range" id="date_range"
                            placeholder="Pilih rentang tanggal">
                        <label for="date_range">Tanggal</label>
                    </div>
                </div>
                <a href="{{ route('survey.index') }}" class="btn btn-primary">
                    <i class="ti ti-plus me-2"></i>
                    Tambah
                </a>
            </div>

            <!-- DataTable -->
            <div class="card-body">
                <div class="table-responsive">
                    <table id="forms-table" class="table table-hover table-striped w-100">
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
        <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

        <script src="https://cdn.jsdelivr.net/npm/moment@2.30.1/locale/id.js"></script>

        <script>
            const frequencyBadge = {
                MONTHLY: (year, month) => {
                    return `<span class="badge bg-info">${year} Bulanan</span>`;
                },
                QUARTERLY: (year, quarter) => {
                    return `<span class="badge bg-warning">${year} Triwulan ${quarter}</span>`;
                },
                SEMESTER: (year, semester) => {
                    return `<span class="badge bg-success">${year} Semester ${semester}</span>`;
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
                    const selectedOption = $(this).find('option:selected');
                    const formPath = selectedOption.data('path') || '#';

                    // Update the href of the view button
                    $('.btn-primary').attr('href', formPath).removeClass('disabled');
                });

                $('#frequency_code').on('change', function() {
                    const frequency = $(this).val();

                    // Hide all period selects
                    $('#period_monthly').parent().hide();
                    $('#period_semester').parent().hide();
                    $('#period_year').parent().hide();
                    $('#period_quarterly').parent().hide();

                    // Show relevant period select based on frequency
                    if (frequency === 'MONTHLY') {
                        $('#period_monthly').parent().show();
                        $('#period_year').parent().show();
                    } else if (frequency === 'QUARTERLY') {
                        $('#period_quarterly').parent().show();
                        $('#period_year').parent().show();
                    } else if (frequency === 'SEMESTER') {
                        $('#period_semester').parent().show();
                        $('#period_year').parent().show();
                    } else if (frequency === 'YEARLY') {
                        $('#period_year').parent().show();
                    }
                });

                $('#forms-table').DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: '{{ route('survey.index') }}',
                    columns: [{
                            data: 'id',
                            name: 'id'
                        },
                        {
                            data: 'name',
                            name: 'name'
                        },
                        {
                            data: 'open_date',
                            name: 'open_date',
                            render: function(data, type, row) {
                                const open = row.open_date ? moment(row.open_date).locale('id').format(
                                    'LL') : '-';
                                const close = row.close_date ? moment(row.close_date).locale('id')
                                    .format('LL') : '-';

                                return `
                                    <div class="d-flex flex-column flex-md-row gap-3 align-items-start">
                                        <div class="text-start">
                                            <small class="text-muted d-block">Open</small>
                                            <div class="fw-bold">${open}</div>
                                        </div>
                                        <div class="text-start text-md-end">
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
                            render: function(data, type, row) {
                                return `<span class="badge bg-primary">${data}</span>`;
                            }
                        },
                        {
                            data: 'period',
                            name: 'period',
                            className: 'text-center',
                            render: function(data, type, row) {
                                return frequencyBadge[row.frequency_code](data);
                            }
                        },
                        {
                            data: 'is_active',
                            name: 'is_active',
                            className: 'text-center',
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
                            searchable: false
                        }
                    ],
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json'
                    },
                    pageLength: 10,
                    responsive: true,
                    order: [
                        [0, 'desc']
                    ]
                });
            });
        </script>
    @endpush
@endsection
