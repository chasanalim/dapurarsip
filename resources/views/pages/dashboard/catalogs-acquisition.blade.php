@extends('layouts.admin.index')
@section('title', 'Katalog Akuisisi')
@push('scripts')
    <script src="{{ asset('assets/js/plugins/apexcharts.min.js') }}"></script>
@endpush
@section('content')
    <!-- [ Main Content ] start -->
    <div class="row">
        <!-- [ sample-page ] start -->
        <div class="col-md-6 col-xl-3">
            <x-dashboard.card.summary title="Total Katalog Cetak" :total="number_format($summary->catalogs->total)" :increaseCount="number_format($summary->catalogs->increase_count)" :increasePercentage="$summary->catalogs->increase_percentage"
                color="success" :trend="$summary->catalogs->increase_percentage > 0 ? 'up' : 'down'" />
        </div>
        <div class="col-md-6 col-xl-3">
            <x-dashboard.card.summary title="Total Eksemplar Cetak" :total="number_format($summary->collections->total)" :increaseCount="number_format($summary->collections->increase_count)" :increasePercentage="$summary->collections->increase_percentage"
                color="warning" :trend="$summary->collections->increase_percentage > 0 ? 'up' : 'down'" />
        </div>
        <div class="col-md-6 col-xl-3">
            <x-dashboard.card.summary title="Total Katalog Digital" :total="number_format(14302)" :increaseCount="number_format(1250)" :increasePercentage="8.5"
                color="success" :trend="'up'" />
        </div>
        <div class="col-md-6 col-xl-3">
            <x-dashboard.card.summary title="Total Eksemplar Digital" :total="number_format(18233)" :increaseCount="number_format(4200)"
                :increasePercentage="13.5" color="warning" :trend="'up'" />
        </div>

        <div class="col-md-12 col-xl-6">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="mb-0">Populasi Katalog dan Eksemplar Cetak</h5>
                <div class="form-group mb-0">
                    <select class="form-control form-select form-select-sm" id="catcol-cetak-year-select">
                        @foreach (array_reverse($year_range) as $year)
                            <option value="{{ $year }}" {{ $year == date('Y') ? 'selected' : '' }}>
                                {{ $year }}</option>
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
                    // Declare chart variable globally in this scope
                    var catalogsCollectionsChart = new ApexCharts(document.querySelector("#catcol-cetak-chart"), {
                        chart: {
                            height: 450,
                            type: 'area',
                            toolbar: {
                                show: false
                            }
                        },
                        dataLabels: {
                            enabled: true
                        },
                        colors: [
                            window.COLORS.green,
                            window.COLORS.yellow,
                        ],
                        series: [{
                            name: 'Katalog Cetak',
                            data: []
                        }, {
                            name: 'Eksemplar Cetak',
                            data: []
                        }, ],
                        stroke: {
                            curve: 'smooth',
                            width: 2
                        },
                        xaxis: {
                            categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct',
                                'Nov', 'Dec'
                            ]
                        },
                    });

                    catalogsCollectionsChart.render();

                    // Load initial data
                    loadCatalogsCollectionsChart();

                    // Handle year change
                    $('#catcol-cetak-year-select').on('change', function() {
                        loadCatalogsCollectionsChart();
                    });

                    function loadCatalogsCollectionsChart() {
                        var year = $('#catcol-cetak-year-select').val();

                        getCatalogsCollectionsData(year, 'cetak').done(function(cetakResponse) {
                            var {
                                catalogCounts: cetakCatalogCounts,
                                collectionCounts: cetakCollectionCounts
                            } = cetakResponse;

                            var totalCatalogsCetak = cetakCatalogCounts.reduce((a, b) => a + b, 0);
                            var totalCollectionsCetak = cetakCollectionCounts.reduce((a, b) => a + b, 0);

                            catalogsCollectionsChart.updateSeries([{
                                    name: 'Katalog Cetak',
                                    data: cetakCatalogCounts
                                },
                                {
                                    name: 'Eksemplar Cetak',
                                    data: cetakCollectionCounts
                                }
                            ]);
                        });
                    }

                    function getCatalogsCollectionsData(year, type = 'cetak') {
                        return $.ajax({
                            url: '/api/v1/charts/catalogs-collections-growth-monthly',
                            method: 'GET',
                            data: {
                                year: year,
                                type: type,
                            },
                        });
                    }
                });
            </script>
        @endpush

        <div class="col-md-12 col-xl-6">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="mb-0">Sebaran Katalog dan Eksemplar Cetak</h5>
                <div class="form-group mb-0">
                    <select class="form-control form-select form-select-sm" id="catcolloc-cetak-month-select">
                        @foreach ($month_range as $key => $month)
                            <option value="{{ $key }}" {{ $key == date('m') ? 'selected' : '' }}>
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
                            window.COLORS.green,
                            window.COLORS.yellow,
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
                            url: '/api/v1/charts/catalog-collection-by-location',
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

        <div class="col-md-12 col-xl-6">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="mb-0">Sebaran Katalog dan Eksemplar Cetak</h5>
                <div class="form-group mb-0">
                    <select class="form-control form-select form-select-sm" id="catcolloc-cetak-month-select">
                        @foreach ($month_range as $key => $month)
                            <option value="{{ $key }}" {{ $key == date('m') ? 'selected' : '' }}>
                                {{ $month }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div id="catalogs-monthly-chart"></div>
                </div>
            </div>
        </div>

        @push('scripts')
            <script>
                $(document).ready(function() {

                    var catalogsMonthlyChart = new ApexCharts(
                        document.querySelector("#catalogs-monthly-chart"), {
                            chart: {
                                height: 450,
                                type: 'bar',
                                toolbar: {
                                    show: false
                                },
                                animations: {
                                    enabled: true,
                                    easing: 'easeinout',
                                    speed: 800
                                }
                            },

                            colors: [
                                window.COLORS.green, // Total
                                window.COLORS.yellow // Growth
                            ],

                            series: [{
                                    name: 'Total Katalog',
                                    type: 'area',
                                    data: []
                                },
                                {
                                    name: 'Growth (%)',
                                    type: 'line',
                                    data: []
                                }
                            ],

                            stroke: {
                                curve: 'smooth',
                                width: [3, 4]
                            },

                            fill: {
                                type: ['gradient', 'solid'],
                                gradient: {
                                    shadeIntensity: 0.4,
                                    opacityFrom: 0.45,
                                    opacityTo: 0.05,
                                    stops: [0, 90, 100]
                                }
                            },

                            markers: {
                                size: [0, 6],
                                strokeWidth: 3,
                                strokeOpacity: 1,
                                hover: {
                                    size: 8
                                }
                            },

                            dataLabels: {
                                enabled: true,
                                enabledOnSeries: [1], // 🔥 hanya growth
                                formatter: function(val) {
                                    return val + '%';
                                },
                                style: {
                                    fontSize: '11px',
                                    colors: ['#000']
                                },
                                background: {
                                    enabled: true,
                                    borderRadius: 4
                                }
                            },

                            xaxis: {
                                categories: [
                                    'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun',
                                    'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
                                ]
                            },

                            yaxis: [{
                                    title: {
                                        text: 'Total Katalog'
                                    },
                                    labels: {
                                        formatter: val => val.toLocaleString()
                                    }
                                },
                                {
                                    opposite: true,
                                    title: {
                                        text: 'Growth (%)'
                                    },
                                    labels: {
                                        formatter: val => `${val}%`
                                    }
                                }
                            ],

                            grid: {
                                borderColor: '#eee',
                                strokeDashArray: 3
                            },

                            tooltip: {
                                shared: true,
                                intersect: false,
                                y: {
                                    formatter: function(value, {
                                        seriesIndex
                                    }) {
                                        if (seriesIndex === 1) {
                                            return value + '%';
                                        }
                                        return value.toLocaleString();
                                    }
                                }
                            },

                            legend: {
                                position: 'bottom',
                                markers: {
                                    radius: 12
                                }
                            }
                        }
                    );

                    catalogsMonthlyChart.render();

                    loadCatalogsMonthlyChart();

                    $('#catcol-cetak-year-select').on('change', function() {
                        loadCatalogsMonthlyChart();
                    });

                    function loadCatalogsMonthlyChart() {
                        var year = $('#catcol-cetak-year-select').val();

                        getCatalogsMonthlyData(year).done(function(response) {
                            catalogsMonthlyChart.updateSeries([{
                                    name: 'Total Katalog',
                                    type: 'bar',
                                    data: response.totals
                                },
                                {
                                    name: 'Growth (%)',
                                    type: 'line',
                                    data: response.growth
                                }
                            ]);
                        });
                    }

                    function getCatalogsMonthlyData(year) {
                        return $.ajax({
                            url: '/api/v1/charts/catalog-growth-monthly',
                            method: 'GET',
                            data: {
                                year
                            }
                        });
                    }
                });
            </script>
        @endpush

        <div class="col-md-12 col-xl-6">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="mb-0">Populasi Katalog dan Eksemplar Digital</h5>
                <div class="form-group mb-0">
                    <select class="form-control form-select form-select-sm" id="catcol-digital-year-select">
                        @foreach (array_reverse($year_range) as $year)
                            <option value="{{ $year }}" {{ $year == date('Y') ? 'selected' : '' }}>
                                {{ $year }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div id="catcol-digital-chart"></div>
                </div>
            </div>
        </div>

        @push('scripts')
            <script>
                $(document).ready(function() {
                    // Declare chart variable globally in this scope
                    var catalogsCollectionsChart = new ApexCharts(document.querySelector("#catcol-digital-chart"), {
                        chart: {
                            height: 450,
                            type: 'area',
                            toolbar: {
                                show: false
                            }
                        },
                        dataLabels: {
                            enabled: true
                        },
                        colors: [
                            window.COLORS.green,
                            window.COLORS.yellow,
                        ],
                        series: [{
                                name: 'Katalog Digital',
                                data: []
                            },
                            {
                                name: 'Eksemplar Digital',
                                data: []
                            },
                        ],
                        stroke: {
                            curve: 'smooth',
                            width: 2
                        },
                        xaxis: {
                            categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct',
                                'Nov', 'Dec'
                            ]
                        },
                    });

                    catalogsCollectionsChart.render();

                    // Load initial data
                    loadCatalogsCollectionsChart();

                    // Handle year change
                    $('#catcol-digital-year-select').on('change', function() {
                        loadCatalogsCollectionsChart();
                    });

                    function loadCatalogsCollectionsChart() {
                        var year = $('#catcol-digital-year-select').val();

                        getCatalogsCollectionsData(year, 'digital').done(function(digitalResponse) {
                            var {
                                catalogCounts: digitalCatalogCounts,
                                collectionCounts: digitalCollectionCounts
                            } = digitalResponse;

                            var totalCatalogsDigital = digitalCatalogCounts.reduce((a, b) => a + b, 0);
                            var totalCollectionsDigital = digitalCollectionCounts.reduce((a, b) => a + b, 0);

                            catalogsCollectionsChart.updateSeries([{
                                    name: 'Katalog Digital',
                                    data: digitalCatalogCounts
                                },
                                {
                                    name: 'Eksemplar Digital',
                                    data: digitalCollectionCounts
                                }
                            ]);
                        });
                    }

                    function getCatalogsCollectionsData(year, type = 'cetak') {
                        return $.ajax({
                            url: '/api/v1/charts/catalogs-collections-growth-monthly',
                            method: 'GET',
                            data: {
                                year: year,
                                type: type,
                            },
                        });
                    }
                });
            </script>
        @endpush

        <div class="col-md-12 col-xl-6">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="mb-0">Sebaran Katalog dan Eksemplar Digital</h5>
                <div class="form-group mb-0">
                    <select class="form-control form-select form-select-sm" id="catcolloc-digital-month-select">
                        @foreach ($month_range as $key => $month)
                            <option value="{{ $key }}" {{ $key == date('m') ? 'selected' : '' }}>
                                {{ $month }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div id="catcolloc-digital-chart"></div>
                </div>
            </div>
        </div>

        @push('scripts')
            <script>
                $(document).ready(function() {
                    var catalogsCollectionsByLocChart = new ApexCharts(document.querySelector(
                        "#catcolloc-digital-chart"), {
                        colors: [
                            '#52c41a', // green
                            '#faad14' // yellow/gold
                        ],
                        series: [{
                            name: 'Katalog Cetak',
                            data: [30, 40, 25, 50, 49, 21, 70]
                        }, {
                            name: 'Eksemplar Cetak',
                            data: [20, 30, 15, 40, 39, 11, 60]
                        }, {
                            name: 'Katalog Digital',
                            data: [10, 20, 10, 30, 29, 5, 50]
                        }, {
                            name: 'Eksemplar Digital',
                            data: [5, 15, 8, 25, 19, 3, 40]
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
                            categories: [2008, 2009, 2010, 2011, 2012, 2013, 2014],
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
                    $('#catcolloc-digital-month-select').on('change', function() {
                        loadCatalogsCollectionsByLocChart();
                    });

                    function loadCatalogsCollectionsByLocChart() {
                        var month = $('#catcolloc-digital-month-select').val();

                        getCatalogsCollectionsByLocData(month, 'digital').done(function(digitalResponse) {
                            var digitalCategories = digitalResponse.map(item => item.Name);
                            var digitalCollectionCounts = digitalResponse.map(item => parseInt(item
                                .total_collections));
                            var digitalCatalogCounts = digitalResponse.map(item => parseInt(item.total_catalogs));

                            catalogsCollectionsByLocChart.updateOptions({
                                series: [{
                                    name: 'Katalog Digital',
                                    data: digitalCatalogCounts
                                }, {
                                    name: 'Eksemplar Digital',
                                    data: digitalCollectionCounts
                                }],
                                xaxis: {
                                    categories: digitalCategories
                                }
                            });
                        });
                    }

                    function getCatalogsCollectionsByLocData(month, type = 'cetak') {
                        return $.ajax({
                            url: '/api/v1/charts/catalog-collection-by-location',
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
