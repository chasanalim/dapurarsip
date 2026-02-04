@extends('layouts.admin.index')
@section('title', 'Katalog Akuisisi')
@push('scripts')
    <script src="{{ asset('assets/js/plugins/apexcharts.min.js') }}"></script>
@endpush
@section('content')
    <!-- [ Main Content ] start -->
    <div class="row">
        <!-- [ sample-page ] start -->
        <div class="col-md-12 col-xl-6">
            <x-dashboard.card.summary title="Total Katalog Cetak" :total="number_format($summary->catalogs->total)" :increaseCount="number_format($summary->catalogs->increase_count)" :increasePercentage="$summary->catalogs->increase_percentage"
                color="success" :trend="$summary->catalogs->increase_percentage > 0 ? 'up' : 'down'" />
        </div>
        <div class="col-md-12 col-xl-6">
            <x-dashboard.card.summary title="Total Eksemplar Cetak" :total="number_format($summary->collections->total)" :increaseCount="number_format($summary->collections->increase_count)" :increasePercentage="$summary->collections->increase_percentage"
                color="warning" :trend="$summary->collections->increase_percentage > 0 ? 'up' : 'down'" />
        </div>
        {{-- <div class="col-md-6 col-xl-3">
            <x-dashboard.card.summary title="Total Katalog Digital" :total="number_format(14302)" :increaseCount="number_format(1250)" :increasePercentage="8.5"
                color="success" :trend="'up'" />
        </div>
        <div class="col-md-6 col-xl-3">
            <x-dashboard.card.summary title="Total Eksemplar Digital" :total="number_format(18233)" :increaseCount="number_format(4200)"
                :increasePercentage="13.5" color="warning" :trend="'up'" />
        </div> --}}


        @push('scripts')
            <script>
                const chartGrowthOptions = (options = {}) => {
                    return {
                        chart: {
                            height: 450,
                            type: 'area',
                            toolbar: {
                                show: false
                            },
                            animations: {
                                easing: 'easeinout',
                                speed: 800
                            }
                        },

                        stroke: {
                            curve: 'smooth',
                            width: [3, 4]
                        },

                        fill: {
                            type: ['gradient', 'solid'],
                            gradient: {
                                shadeIntensity: 0.35,
                                opacityFrom: 0.45,
                                opacityTo: 0.1,
                                stops: [0, 90, 100]
                            }
                        },

                        markers: {
                            size: [0, 6],
                            strokeWidth: 3,
                            hover: {
                                size: 8
                            }
                        },

                        dataLabels: {
                            enabled: true,
                            enabledOnSeries: [1], // ✅ hanya growth
                            formatter: val => `${val}`,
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

                        grid: {
                            strokeDashArray: 4
                        },

                        tooltip: {
                            shared: true,
                            intersect: false,
                            y: {
                                formatter: (value, {
                                        seriesIndex
                                    }) =>
                                    seriesIndex === 1 ?
                                    `${value}` : value.toLocaleString()
                            }
                        },

                        legend: {
                            position: 'bottom'
                        },

                        ...options,
                    }
                }

                const chartLocationOptions = (options = {}) => {
                    return {
                        colors: [
                            window.COLORS.green,
                            window.COLORS.yellow,
                        ],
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
                        ...options,
                    }
                }
            </script>
        @endpush

        <div class="col-md-12 col-xl-6">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="mb-0">Populasi Katalog Cetak</h5>
                <div class="form-group mb-0">
                    <select class="form-control form-select form-select-sm" id="type-chart-select">
                        <option value="0" selected>Katalog</option>
                        <option value="1">Eksemplar</option>
                    </select>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div id="monthly-growth-cetak-legend" class="chart-legend mb-2"></div>
                    <div id="monthly-growth-cetak-chart"></div>
                </div>
            </div>
        </div>

        @push('scripts')
            <script>
                $(document).ready(function() {
                    let monthlyGrowthCetakChart = new ApexCharts(
                        document.querySelector("#monthly-growth-cetak-chart"), chartGrowthOptions({
                            colors: [
                                window.COLORS.green,
                                window.COLORS.yellow,
                            ],
                            series: [{
                                    name: 'Total Katalog',
                                    type: 'area',
                                    data: []
                                },
                                {
                                    name: 'Growth Katalog',
                                    type: 'line',
                                    data: []
                                },
                            ],
                            yaxis: [{
                                    title: {
                                        text: 'Total Katalog'
                                    },
                                    labels: {
                                        formatter: v => v.toLocaleString()
                                    },
                                    min: 0,
                                    max: 1000,
                                    tickAmount: 5,
                                },
                                {
                                    opposite: true,
                                    title: {
                                        text: 'Growth'
                                    },
                                    labels: {
                                        formatter: v => `${v}`
                                    },
                                    min: 0,
                                    max: 100,
                                    tickAmount: 5,
                                }
                            ]
                        })
                    );

                    monthlyGrowthCetakChart.render();

                    const typeText = ['Katalog', 'Eksemplar'];
                    const typeUrl = ['catalog-growth-monthly', 'collection-growth-monthly'];


                    loadMonthlyGrowthCetakChart();
                    $('#type-chart-select').on('change', loadMonthlyGrowthCetakChart);

                    function loadMonthlyGrowthCetakChart() {
                        const type = $('#type-chart-select').val();

                        $.ajax({
                            url: `/api/v1/charts/${typeUrl[type]}`,
                            method: 'GET',
                        }).done(function(response) {
                            const totals = response.totals;
                            const growth = response.growth;
                            const allTotal = response.allTotal;

                            // ✅ update series
                            monthlyGrowthCetakChart.updateSeries([{
                                    name: `Total ${typeText[type]}`,
                                    type: 'area',
                                    data: totals
                                },
                                {
                                    name: `Growth ${typeText[type]}`,
                                    type: 'line',
                                    data: growth
                                },
                            ]);

                            let maxGrowth = Math.max(...growth);
                            let yMaxGrowth = Math.ceil(maxGrowth * 1.5);

                            let minTotal = Math.floor(Math.min(...totals) / 100) * 95;
                            let maxTotal = Math.ceil(Math.max(...totals) / 100) * 100;
                            // ✅ update normalization axis
                            monthlyGrowthCetakChart.updateOptions({
                                yaxis: [{
                                        title: {
                                            text: `Total ${typeText[type]}`
                                        },
                                        labels: {
                                            formatter: v => v.toLocaleString()
                                        },
                                        min: minTotal,
                                        max: maxTotal,
                                        tickAmount: 5,
                                    },
                                    {
                                        opposite: true,
                                        title: {
                                            text: 'Growth'
                                        },
                                        labels: {
                                            formatter: v => `${v}`
                                        },
                                        min: 0,
                                        max: yMaxGrowth,
                                        tickAmount: 5,
                                    }
                                ]
                            });

                            $("#monthly-growth-cetak-legend").html(`
                                <div class="legend-item">
                                    <span class="legend-color" style="background:${window.COLORS.green}"></span>
                                    <span><b>${typeText[type]} Cetak</b> (${allTotal.toLocaleString()})</span>
                                </div>`);
                        });
                    }
                });
            </script>
        @endpush

        <div class="col-md-12 col-xl-6">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="mb-0">Sebaran Katalog dan Eksemplar Cetak</h5>
                <div class="form-group mb-0">
                    <select class="form-control form-select form-select-sm" id="location-cetak-month-select">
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
                    <div id="location-cetak-chart"></div>
                </div>
            </div>
        </div>

        @push('scripts')
            <script>
                $(document).ready(function() {

                    var locationCetakChart = new ApexCharts(document.querySelector(
                        "#location-cetak-chart"), chartLocationOptions({
                        series: [{
                            name: 'Katalog Cetak',
                            data: []
                        }, {
                            name: 'Eksemplar Cetak',
                            data: []
                        }],
                    }));
                    locationCetakChart.render();
                    loadLocationCetakChart();
                    $('#location-cetak-month-select').on('change', loadLocationCetakChart)

                    function loadLocationCetakChart() {
                        var month = $('#location-cetak-month-select').val();

                        getCatalogsCollectionsByLocData(month, 'cetak').done(function(cetakResponse) {
                            var cetakCategories = cetakResponse.map(item => item.Name);
                            var cetakCollectionCounts = cetakResponse.map(item => parseInt(item
                                .total_collections));
                            var cetakCatalogCounts = cetakResponse.map(item => parseInt(item.total_catalogs));

                            locationCetakChart.updateOptions({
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

        {{-- <div class="col-md-12 col-xl-6">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="mb-0">Populasi Katalog Digital</h5>
                <div class="form-group mb-0">
                    <select class="form-control form-select form-select-sm" id="type-digital-chart-select">
                        <option value="0" selected>Katalog</option>
                        <option value="1">Eksemplar</option>
                    </select>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div id="monthly-growth-digital-legend" class="chart-legend mb-2"></div>
                    <div id="monthly-growth-digital-chart"></div>
                </div>
            </div>
        </div>

        @push('scripts')
            <script>
                $(document).ready(function() {
                    let monthlyGrowthDigitalChart = new ApexCharts(
                        document.querySelector("#monthly-growth-digital-chart"), chartGrowthOptions({
                            colors: [
                                window.COLORS.green,
                                window.COLORS.yellow,
                            ],
                            series: [{
                                    name: 'Total Katalog',
                                    type: 'area',
                                    data: []
                                },
                                {
                                    name: 'Growth Katalog',
                                    type: 'line',
                                    data: []
                                },
                            ],
                            yaxis: [{
                                    title: {
                                        text: 'Total Katalog'
                                    },
                                    labels: {
                                        formatter: v => v.toLocaleString()
                                    },
                                    min: 0,
                                    max: 1000,
                                    tickAmount: 5,
                                },
                                {
                                    opposite: true,
                                    title: {
                                        text: 'Growth'
                                    },
                                    labels: {
                                        formatter: v => `${v}`
                                    },
                                    min: 0,
                                    max: 100,
                                    tickAmount: 5,
                                }
                            ]
                        })
                    );

                    monthlyGrowthDigitalChart.render();

                    const typeText = ['Katalog', 'Eksemplar'];
                    const typeUrl = ['catalog-growth-monthly', 'collection-growth-monthly'];


                    loadMonthlyGrowthDigitalChart();
                    $('#type-digital-chart-select').on('change', loadMonthlyGrowthDigitalChart);

                    function loadMonthlyGrowthDigitalChart() {
                        const type = $('#type-digital-chart-select').val();

                        $.ajax({
                            url: `/api/v1/charts/${typeUrl[type]}`,
                            data: {
                                type: 'digital'
                            },
                            method: 'GET',
                        }).done(function(response) {
                            const totals = response.totals;
                            const growth = response.growth;
                            const allTotal = response.allTotal;

                            // ✅ update series
                            monthlyGrowthDigitalChart.updateSeries([{
                                    name: `Total ${typeText[type]}`,
                                    type: 'area',
                                    data: totals
                                },
                                {
                                    name: `Growth ${typeText[type]}`,
                                    type: 'line',
                                    data: growth
                                },
                            ]);

                            let maxGrowth = Math.max(...growth);
                            let yMaxGrowth = Math.ceil(maxGrowth * 1.5);

                            let minTotal = Math.floor(Math.min(...totals) / 100) * 70;
                            let maxTotal = Math.ceil(Math.max(...totals) / 100) * 100;

                            let minGrowth = Math.floor(Math.min(...growth) / 100) * 80;

                            // ✅ update normalization axis
                            monthlyGrowthDigitalChart.updateOptions({
                                yaxis: [{
                                        title: {
                                            text: `Total ${typeText[type]}`
                                        },
                                        labels: {
                                            formatter: v => v.toLocaleString()
                                        },
                                        min: minTotal,
                                        max: maxTotal,
                                        tickAmount: 5,
                                    },
                                    {
                                        opposite: true,
                                        title: {
                                            text: 'Growth'
                                        },
                                        labels: {
                                            formatter: v => `${v}`
                                        },
                                        min: minGrowth,
                                        max: yMaxGrowth,
                                        tickAmount: 5,
                                    }
                                ]
                            });

                            $("#monthly-growth-digital-legend").html(`
                                <div class="legend-item">
                                    <span class="legend-color" style="background:${window.COLORS.green}"></span>
                                    <span><b>${typeText[type]} Digital</b> (${allTotal.toLocaleString()})</span>
                                </div>`);
                        });
                    }
                });
            </script>
        @endpush

        <div class="col-md-12 col-xl-6">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="mb-0">Sebaran Katalog dan Eksemplar Digital</h5>
                <div class="form-group mb-0">
                    <select class="form-control form-select form-select-sm" id="location-digital-month-select">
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
                    <div id="location-digital-chart"></div>
                </div>
            </div>
        </div>

        @push('scripts')
            <script>
                $(document).ready(function() {
                    var locationDigitalChart = new ApexCharts(document.querySelector(
                        "#location-digital-chart"), chartLocationOptions({
                        series: [{
                            name: 'Katalog Digital',
                            data: []
                        }, {
                            name: 'Eksemplar Digital',
                            data: []
                        }],
                    }));
                    locationDigitalChart.render();

                    loadCatalogsCollectionsByLocChart();
                    $('#location-digital-month-select').on('change', loadCatalogsCollectionsByLocChart);

                    function loadCatalogsCollectionsByLocChart() {
                        var month = $('#location-digital-month-select').val();

                        getCatalogsCollectionsByLocData(month, 'digital').done(function(digitalResponse) {
                            var digitalCategories = digitalResponse.map(item => item.Name);
                            var digitalCollectionCounts = digitalResponse.map(item => parseInt(item
                                .total_collections));
                            var digitalCatalogCounts = digitalResponse.map(item => parseInt(item.total_catalogs));

                            locationDigitalChart.updateOptions({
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
        @endpush --}}
    </div>
@endsection
