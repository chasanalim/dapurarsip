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
                    color="danger"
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
                    title="Total Katalog Digital Dipinjam"
                    :total="number_format($summaryDataLoanDigital->total ?? 0)"
                    :increaseCount="number_format($summaryDataLoanDigital->increase_count ?? 0)"
                    :increasePercentage="$summaryDataLoanDigital->increase_percentage ?? 0"
                    color="danger"
                    :trend="($summaryDataLoanDigital->increase_percentage ?? 0) > 0 ? 'up' : 'down'"
                />
            </div>

            <div class="col-6">
                <x-dashboard.card.summary
                    title="Total Eksemplar Digital Dipinjam"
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
                <select class="form-control form-select form-select-sm" id="catcol-cetak-year-select">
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
                <div id="catcol-cetak-chart"></div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        $(document).ready(function() {

            var catalogsCollectionsChart = new ApexCharts(document.querySelector("#catcol-cetak-chart"), {
                chart: { height: 450, type: 'area', toolbar: { show: false } },
                dataLabels: { enabled: true },
                colors: [
                    '#FF4D4F',
                    '#FF8C00',
                    '#1890ff', // katalog loan
                    '#13c2c2', // eksemplar loan
                    '#52c41a', // katalog return
                    '#fa8c16', // eksemplar return
                ],
                series: [
                    { name: 'Katalog Dipinjam', data: [] },
                    { name: 'Eksemplar Dipinjam', data: [] },
                    // { name: 'Katalog Dikembalikan', data: [] },
                    // { name: 'Eksemplar Dikembalikan', data: [] },
                ],
                stroke: { curve: 'smooth', width: 2 },
                xaxis: { categories: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'] },
            });

            catalogsCollectionsChart.render();


            function loadCatalogsCollectionsChart() {
                var year = $('#catcol-cetak-year-select').val();

                $.get('/api/v1/charts/cetak-loan-growth-monthly', { year: year }, function(res) {
                    
                    let totalCatLoan      = res.catalogLoan.reduce((a,b)=>a+b,0);
                    let totalColLoan      = res.collectionLoan.reduce((a,b)=>a+b,0);
                    // let totalCatReturn    = res.catalogReturn.reduce((a,b)=>a+b,0);
                    // let totalColReturn    = res.collectionReturn.reduce((a,b)=>a+b,0);

                    catalogsCollectionsChart.updateSeries([
                        { name: 'Katalog Cetak (' + totalCatLoan.toLocaleString() + ')', data: res.catalogLoan },
                        { name: 'Eksemplar Cetak (' + totalColLoan.toLocaleString() + ')', data: res.collectionLoan },
                        // { name: 'Katalog Dikembalikan (' + totalCatReturn.toLocaleString() + ')', data: res.catalogReturn },
                        // { name: 'Eksemplar Dikembalikan (' + totalColReturn.toLocaleString() + ')', data: res.collectionReturn }
                    ]);
                });
            }


            loadCatalogsCollectionsChart();

            $('#catcol-cetak-year-select').on('change', function () {
                loadCatalogsCollectionsChart();
            });

        });
    </script>
    @endpush

    <!-- ================= Sebaran Katalog dan Eksemplar Cetak Dipinjam dan Dikembalikan ================= -->
    <div class="col-md-12 col-xl-6">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="mb-0">Sebaran Pemanfaatan Katalog dan Eksemplar Cetak</h5>
            <div class="form-group mb-0">
                <select class="form-control form-select form-select-sm" id="catcolloc-cetak-month-select">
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
                <div id="catcolloc-cetak-chart"></div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function() {
                var catalogsCollectionsByLocChart = new ApexCharts(document.querySelector(
                    "#catcolloc-cetak-chart"), {
                    colors: [
                        // '#1890ff', // blue
                        // '#13c2c2', // cyan
                        '#FF4D4F',
                        '#FF8C00',
                    ],
                    series: [{
                        name: 'Katalog Cetak',
                        data: [30, 40, 25, 50, 49, 21, 70]
                    }, {
                        name: 'Eksemplar Cetak',
                        data: [20, 30, 15, 40, 39, 11, 60]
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
                $('#catcolloc-cetak-month-select').on('change', function() {
                    loadCatalogsCollectionsByLocChart();
                });

                function loadCatalogsCollectionsByLocChart() {
                    var month = $('#catcolloc-cetak-month-select').val();

                    getCatalogsCollectionsByLocData(month, 'cetak').done(function(cetakResponse) {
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

                function getCatalogsCollectionsByLocData(month, type = 'cetak') {
                    return $.ajax({
                        url: '/api/v1/charts/loan-catalog-collection-by-location',
                        method: 'GET',
                        data: {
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
