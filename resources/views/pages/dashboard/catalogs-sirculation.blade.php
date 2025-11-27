@extends('layouts.admin.index')
@section('title', 'Katalog Sirkulasi')
@push('scripts')
    <script src="{{ asset('assets/js/plugins/apexcharts.min.js') }}"></script>
@endpush

@section('content')

<div class="row g-4 mb-4">

    <!-- ================= CETAK DIPINJAM ================= -->
    <div class="col-xl-6">
        <!-- <h5 class="mb-3 text-danger">Koleksi Cetak Dipinjam</h5> -->

        <div class="row g-3">
            <div class="col-6">
                <x-dashboard.card.summary
                    title="Total Pemanfaatan Katalog Cetak"
                    :total="number_format($summaryLoan->total_judul ?? 0)"
                    :increaseCount="number_format($summaryLoan->increase_judul ?? 0)"
                    :increasePercentage="$summaryLoan->increase_judul_percentage ?? 0"
                    color="success"
                    :trend="($summaryLoan->increase_judul_percentage ?? 0) > 0 ? 'up' : 'down'"
                />
            </div>

            <div class="col-6">
                <x-dashboard.card.summary
                    title="Total Pemanfaatan Eksemplar Cetak"
                    :total="number_format($summaryLoan->total_eksemplar ?? 0)"
                    :increaseCount="number_format($summaryLoan->increase_eksemplar ?? 0)"
                    :increasePercentage="$summaryLoan->increase_eksemplar_percentage ?? 0"
                    color="warning"
                    :trend="($summaryLoan->increase_eksemplar_percentage ?? 0) > 0 ? 'up' : 'down'"
                />
            </div>
        </div>
    </div>

    <!-- ================= DIGITAL DIPINJAM ================= -->
    <div class="col-xl-6">
        <!-- <h5 class="mb-3 text-danger">Koleksi Digital Dipinjam</h5> -->

        <div class="row g-3">
            <div class="col-6">
                <x-dashboard.card.summary
                    title="Total Pemanfaatan Katalog Digital"
                    :total="number_format($summaryDataLoanDigital->total ?? 0)"
                    :increaseCount="number_format($summaryDataLoanDigital->increase_count ?? 0)"
                    :increasePercentage="$summaryDataLoanDigital->increase_percentage ?? 0"
                    color="success"
                    :trend="($summaryDataLoanDigital->increase_percentage ?? 0) > 0 ? 'up' : 'down'"
                />
            </div>

            <div class="col-6">
                <x-dashboard.card.summary
                    title="Total Pemanfaatan Eksemplar Digital"
                    :total="number_format($summaryDataLoanDigital->total ?? 0)"
                    :increaseCount="number_format($summaryDataLoanDigital->increase_count ?? 0)"
                    :increasePercentage="$summaryDataLoanDigital->increase_percentage ?? 0"
                    color="warning"
                    :trend="($summaryDataLoanDigital->increase_percentage ?? 0) > 0 ? 'up' : 'down'"
                />
            </div>
        </div>
    </div>

    <!-- ================= CETAK DIKEMBALIKAN ================= -->
    <!-- <div class="col-xl-6">
        <h5 class="mb-3 text-success">Koleksi Cetak Dikembalikan</h5>

        <div class="row g-3">
            <div class="col-6">
                <x-dashboard.card.summary
                    title="Judul"
                    :total="number_format($summaryReturn->total_judul ?? 0)"
                    :increaseCount="number_format($summaryReturn->increase_judul ?? 0)"
                    :increasePercentage="$summaryReturn->increase_judul_percentage ?? 0"
                    color="success"
                    :trend="($summaryReturn->increase_judul_percentage ?? 0) > 0 ? 'up' : 'down'"
                />
            </div>

            <div class="col-6">
                <x-dashboard.card.summary
                    title="Eksemplar"
                    :total="number_format($summaryReturn->total_eksemplar ?? 0)"
                    :increaseCount="number_format($summaryReturn->increase_eksemplar ?? 0)"
                    :increasePercentage="$summaryReturn->increase_eksemplar_percentage ?? 0"
                    color="info"
                    :trend="($summaryReturn->increase_eksemplar_percentage ?? 0) > 0 ? 'up' : 'down'"
                />
            </div>
        </div>
    </div> -->

    <!-- ================= DIGITAL DIKEMBALIKAN ================= -->
    <!-- <div class="col-xl-6">
        <h5 class="mb-3 text-success">Koleksi Digital Dikembalikan</h5>

        <div class="row g-3">
            <div class="col-6">
                <x-dashboard.card.summary
                    title="Judul"
                    :total="number_format($summaryDataReturnDigital->total ?? 0)"
                    :increaseCount="number_format($summaryDataReturnDigital->increase_count ?? 0)"
                    :increasePercentage="$summaryDataReturnDigital->increase_percentage ?? 0"
                    color="success"
                    :trend="($summaryDataReturnDigital->increase_percentage ?? 0) > 0 ? 'up' : 'down'"
                />
            </div>

            <div class="col-6">
                <x-dashboard.card.summary
                    title="Eksemplar"
                    :total="number_format($summaryDataReturnDigital->total ?? 0)"
                    :increaseCount="number_format($summaryDataReturnDigital->increase_count ?? 0)"
                    :increasePercentage="$summaryDataReturnDigital->increase_percentage ?? 0"
                    color="info"
                    :trend="($summaryDataReturnDigital->increase_percentage ?? 0) > 0 ? 'up' : 'down'"
                />
            </div>
        </div>
    </div> -->

    <!-- ================= Populasi Katalog dan Eksemplar Cetak Dipinjam dan Dikembalikan ================= -->
    <div class="col-md-12 col-xl-6">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="mb-0">Populasi Pemanfaatan Katalog dan Eksemplar Cetak</h5>
            <div class="form-group mb-0">
                <select class="form-control form-select form-select-sm" id="population-cetak-year-select">
                    @foreach (array_reverse($year_range) as $year)
                        <option value="{{ $year }}" {{ $year == date('Y') ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div id="manual-return-legend" class="mb-2"></div>
                <div id="population-catcol-cetak-chart"></div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        $(document).ready(function() {

            var catalogsCollectionsChart = new ApexCharts(document.querySelector("#population-catcol-cetak-chart"), {
                chart: { height: 450, type: 'area', toolbar: { show: false } },
                dataLabels: { enabled: true },
                colors: [
                    window.COLORS.green,
                    window.COLORS.yellow,
                ],
                series: [
                    { name: 'Katalog Cetak', data: [] },
                    { name: 'Eksemplar Cetak', data: [] },
                    // { name: 'Katalog Dikembalikan', data: [] },
                    // { name: 'Eksemplar Dikembalikan', data: [] },
                ],
                stroke: { curve: 'smooth', width: 2 },
                xaxis: { categories: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'] },
            });

            catalogsCollectionsChart.render();


            function loadCatalogsCollectionsChart() {
                var year = $('#population-cetak-year-select').val();

                $.get('/api/v1/charts/cetak-loan-growth-monthly', { year: year }, function(res) {
                    
                    let totalCatLoan      = res.catalogLoan.reduce((a,b)=>a+b,0);
                    let totalColLoan      = res.collectionLoan.reduce((a,b)=>a+b,0);

                    catalogsCollectionsChart.updateSeries([
                        { name: 'Katalog Cetak', data: res.catalogLoan },
                        { name: 'Eksemplar Cetak', data: res.collectionLoan },
                    ]);

                    // Legend manual total dipinjam
                    $("#manual-return-legend").html(`
                        <div class="legend-item">
                            <span class="legend-color" style="background:${window.COLORS.green}"></span>
                            <span><b>Katalog Cetak</b> (${totalCatLoan.toLocaleString()})</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-color" style="background:${window.COLORS.yellow}"></span>
                            <span><b>Eksemplar Cetak</b> (${totalColLoan.toLocaleString()})</span>
                        </div>
                    `);
                });
            }


            loadCatalogsCollectionsChart();

            $('#population-cetak-year-select').on('change', function () {
                loadCatalogsCollectionsChart();
            });

        });
    </script>
    @endpush

    <!-- ================= Sebaran Katalog dan Eksemplar Cetak Dipinjam dan Dikembalikan ================= -->
    <div class="col-md-12 col-xl-6">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="mb-0">Sebaran Pemanfaatan Katalog dan Eksemplar Cetak</h5>
            <div class="d-flex align-items-center gap-2">
                <select class="form-control form-select form-select-sm" id="distribution-cetak-year-select" style="width: 90px;">
                    @foreach (array_reverse($year_range) as $year)
                        <option value="{{ $year }}" {{ $year == date('Y') ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endforeach
                </select>

                <select class="form-control form-select form-select-sm" id="distribution-cetak-month-select">
                    @foreach ($month_range as $key => $month)
                        <option value="{{ $key }}" {{ $key == date('n') ? 'selected' : '' }}>
                            {{ $month }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div id="distribution-catcol-cetak-chart"></div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                var catalogsCollectionsByLocChart = new ApexCharts(document.querySelector(
                    "#distribution-catcol-cetak-chart"), {
                    colors: [
                        window.COLORS.green,
                        window.COLORS.yellow,
                    ],
                    series: [{
                        name: 'Katalog Cetak',
                        // data: [30, 40, 25, 50, 49, 21, 70]
                    }, {
                        name: 'Eksemplar Cetak',
                        // data: [20, 30, 15, 40, 39, 11, 60]
                    }],
                    chart: {
                        type: 'bar',
                        height: 450,
                        stacked: true,
                        toolbar: {
                            show: false
                        }
                    },
                    plotOptions: {
                        bar: {
                            horizontal: true,
                            barHeight: '50%',
                            dataLabels: {
                                position: 'bottom'
                            }
                        }
                    },
                    dataLabels: {
                        enabled: true,
                        textAnchor: 'start', // ✅ anchor teks di awal bar
                        offsetY: 0, // ✅ geser label naik agar di atas bar
                        offsetX: 0,
                        style: {
                            colors: ['#333'],
                            fontSize: '12px',
                            fontWeight: 600
                        },
                        formatter: function(val, opt) {
                            if (opt.seriesIndex === 0) {
                                const label = opt.w.globals.labels[opt.dataPointIndex];
                                const shortLabel = label.length > 50 ? label.substring(0, 50) + '…' : label;
                                return shortLabel;
                            }

                            return '';
                        }
                    },
                    xaxis: {
                        categories: [],
                    },
                    yaxis: {
                        labels: {
                            show: false
                        }
                    },
                    grid: {
                        borderColor: '#eee',
                        xaxis: {
                            lines: {
                                show: false
                            }
                        },
                        yaxis: {
                            lines: {
                                show: false
                            }
                        },
                        padding: {
                            left: 0,
                            right: 0
                        }
                    },
                    fill: {
                        type: 'solid',
                        opacity: 0.5
                    },
                });
                catalogsCollectionsByLocChart.render();

                // Fetch data dari Laravel API 
                loadCatalogsCollectionsByLocChart();
                $('#distribution-cetak-year-select, #distribution-cetak-month-select').on('change', function() {
                    loadCatalogsCollectionsByLocChart();
                });

                function loadCatalogsCollectionsByLocChart() {
                    var year = $('#distribution-cetak-year-select').val();
                    var month = $('#distribution-cetak-month-select').val();

                    getCatalogsCollectionsByLocData(year, month, 'cetak').done(function(cetakResponse) {
                        console.log(cetakResponse);
                        var cetakCategories = cetakResponse.map(item => item.Name);
                        var cetakCollectionCounts = cetakResponse.map(item => parseInt(item
                            .total_collections));
                        var cetakCatalogCounts = cetakResponse.map(item => parseInt(item.total_catalogs));

                        catalogsCollectionsByLocChart.updateOptions({
                            series: [{
                                name: 'Katalog Cetak',
                                data: cetakCatalogCounts
                            }, {
                                name: 'Eksemplar Cetak',
                                data: cetakCollectionCounts
                            }],
                            xaxis: {
                                categories: cetakCategories
                            }
                        });
                    });
                }

                function getCatalogsCollectionsByLocData(year, month, type = 'cetak') {
                    return $.ajax({
                        url: '/api/v1/charts/loan-catalog-collection-by-location',
                        method: 'GET',
                        data: {
                            year: year,
                            month: month,
                            type: type,
                        },
                    });
                }
            });
        </script>
    @endpush
</div>
@endsection
