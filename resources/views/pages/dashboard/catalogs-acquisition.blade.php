@extends('layouts.admin.index')
@section('title', 'Catalogs Acquisition')
@section('content')
    <!-- [ Main Content ] start -->
    <div class="row">
        <!-- [ sample-page ] start -->
        <div class="col-md-6 col-xl-3">
            <x-dashboard.card.summary title="Total Katalog Cetak" :total="number_format($summary->catalogs->total)" :increaseCount="number_format($summary->catalogs->increase_count)" :increasePercentage="$summary->catalogs->increase_percentage"
                color="primary" :trend="$summary->catalogs->increase_percentage > 0 ? 'up' : 'down'" />
        </div>
        <div class="col-md-6 col-xl-3">
            <x-dashboard.card.summary title="Total Eksemplar Cetak" :total="number_format($summary->collections->total)" :increaseCount="number_format($summary->collections->increase_count)" :increasePercentage="$summary->collections->increase_percentage"
                color="success" :trend="$summary->collections->increase_percentage > 0 ? 'up' : 'down'" />
        </div>
        <div class="col-md-6 col-xl-3">
            <x-dashboard.card.summary title="Total Katalog Digital" :total="number_format(14302)" :increaseCount="number_format(1250)" :increasePercentage="8.5"
                color="primary" :trend="'up'" />
        </div>
        <div class="col-md-6 col-xl-3">
            <x-dashboard.card.summary title="Total Eksemplar Digital" :total="number_format(18233)" :increaseCount="number_format(4200)"
                :increasePercentage="13.5" color="success" :trend="'up'" />
        </div>

        <div class="col-md-12 col-xl-6">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="mb-0">Populasi Katalog dan Eksemplar</h5>
                <div class="form-group mb-0">
                    <select class="form-control form-select form-select-sm" id="pop-cat-col-year-select">
                        @foreach (array_reverse($year_range) as $year)
                            <option value="{{ $year }}" {{ $year == date('Y') ? 'selected' : '' }}>
                                {{ $year }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div id="catalogs-collections-chart"></div>
                </div>
            </div>
        </div>

        @push('scripts')
            <script>
                $(document).ready(function() {
                    // Declare chart variable globally in this scope
                    var catalogsCollectionsChart = new ApexCharts(document.querySelector("#catalogs-collections-chart"), {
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
                            '#1890ff', // blue
                            '#13c2c2', // cyan
                            '#52c41a', // green
                            '#faad14' // yellow/gold
                        ],
                        series: [{
                                name: 'Katalog Cetak',
                                data: []
                            }, {
                                name: 'Eksemplar Cetak',
                                data: []
                            }, {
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
                    $('#pop-cat-col-year-select').on('change', function() {
                        loadCatalogsCollectionsChart();
                    });

                    function loadCatalogsCollectionsChart() {
                        var year = $('#pop-cat-col-year-select').val();

                        $.when(getCatalogsCollectionsData(year, 'cetak'), getCatalogsCollectionsData(year, 'digital')).done(
                            function(cetakResponse, digitalResponse) {
                                var {
                                    catalogCounts: cetakCatalogCounts,
                                    collectionCounts: cetakCollectionCounts
                                } = cetakResponse[0];
                                var {
                                    catalogCounts: digitalCatalogCounts,
                                    collectionCounts: digitalCollectionCounts
                                } = digitalResponse[0];

                                var totalCatalogsCetak = cetakCatalogCounts.reduce((a, b) => a + b, 0);
                                var totalCollectionsCetak = cetakCollectionCounts.reduce((a, b) => a + b, 0);
                                var totalCatalogsDigital = digitalCatalogCounts.reduce((a, b) => a + b, 0);
                                var totalCollectionsDigital = digitalCollectionCounts.reduce((a, b) => a + b, 0);

                                catalogsCollectionsChart.updateSeries([{
                                        name: 'Katalog Cetak (' + totalCatalogsCetak.toLocaleString() + ')',
                                        data: cetakCatalogCounts
                                    },
                                    {
                                        name: 'Eksemplar Cetak (' + totalCollectionsCetak.toLocaleString() +
                                            ')',
                                        data: cetakCollectionCounts
                                    },
                                    {
                                        name: 'Katalog Digital (' + totalCatalogsDigital.toLocaleString() + ')',
                                        data: digitalCatalogCounts
                                    },
                                    {
                                        name: 'Eksemplar Digital (' + totalCollectionsDigital.toLocaleString() +
                                            ')',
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
                <h5 class="mb-0">Sebaran Katalog dan Eksemplar</h5>
                <div class="form-group mb-0">
                    <select class="form-control form-select form-select-sm" id="cat-col-loc-month-select">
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
                    <div id="catalogs-collections-by-loc-chart"></div>
                </div>
            </div>
        </div>

        @push('scripts')
            <script>
                $(document).ready(function() {
                    var catalogsCollectionsByLocChart = new ApexCharts(document.querySelector(
                        "#catalogs-collections-by-loc-chart"), {
                        colors: [
                            '#1890ff', // blue
                            '#13c2c2', // cyan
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
                    $('#cat-col-loc-month-select').on('change', function() {
                        loadCatalogsCollectionsByLocChart();
                    });

                    function loadCatalogsCollectionsByLocChart() {
                        var month = $('#cat-col-loc-month-select').val();

                        $.when(getCatalogsCollectionsByLocData(month, 'cetak'), getCatalogsCollectionsByLocData(month, 'digital')).done(function(cetakResponse, digitalResponse) {
                            var cetakCategories = cetakResponse[0].map(item => item.Name);
                            var cetakCollectionCounts = cetakResponse[0].map(item => parseInt(item.total_collections));
                            var cetakCatalogCounts = cetakResponse[0].map(item => parseInt(item.total_catalogs));

                            var digitalCategories = digitalResponse[0].map(item => item.Name);
                            var digitalCollectionCounts = digitalResponse[0].map(item => parseInt(item.total_collections));
                            var digitalCatalogCounts = digitalResponse[0].map(item => parseInt(item.total_catalogs));

                            // Gabungkan kategori unik dari kedua tipe
                            var allCategories = Array.from(new Set([...cetakCategories, ...digitalCategories]));
                            console.log(allCategories);

                            // Fungsi untuk mendapatkan data sesuai urutan kategori
                            function getDataByCategories(categories, dataCategories, dataCounts) {
                                return categories.map(cat => {
                                    var index = dataCategories.indexOf(cat);
                                    return index !== -1 ? dataCounts[index] : 0;
                                });
                            }

                            catalogsCollectionsByLocChart.updateOptions({
                                series: [{
                                    name: 'Katalog Cetak',
                                    data: getDataByCategories(allCategories, cetakCategories, cetakCatalogCounts)
                                }, {
                                    name: 'Eksemplar Cetak',
                                    data: getDataByCategories(allCategories, cetakCategories, cetakCollectionCounts)
                                }, {
                                    name: 'Katalog Digital',
                                    data: getDataByCategories(allCategories, digitalCategories, digitalCatalogCounts)
                                }, {
                                    name: 'Eksemplar Digital',
                                    data: getDataByCategories(allCategories, digitalCategories, digitalCollectionCounts)
                                }],
                                xaxis: {
                                    categories: allCategories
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

        <div class="col-md-12 col-xl-8">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="mb-0">Unique Visitor</h5>
                <ul class="nav nav-pills justify-content-end mb-0" id="chart-tab-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="chart-tab-home-tab" data-bs-toggle="pill"
                            data-bs-target="#chart-tab-home" type="button" role="tab" aria-controls="chart-tab-home"
                            aria-selected="true">Month</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="chart-tab-profile-tab" data-bs-toggle="pill"
                            data-bs-target="#chart-tab-profile" type="button" role="tab"
                            aria-controls="chart-tab-profile" aria-selected="false">Week</button>
                    </li>
                </ul>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="tab-content" id="chart-tab-tabContent">
                        <div class="tab-pane" id="chart-tab-home" role="tabpanel" aria-labelledby="chart-tab-home-tab"
                            tabindex="0">
                            <div id="visitor-chart-1"></div>
                        </div>
                        <div class="tab-pane show active" id="chart-tab-profile" role="tabpanel"
                            aria-labelledby="chart-tab-profile-tab" tabindex="0">
                            <div id="visitor-chart"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12 col-xl-4">
            <h5 class="mb-3">Income Overview</h5>
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-2 f-w-400 text-muted">This Week Statistics</h6>
                    <h3 class="mb-3">$7,650</h3>
                    <div id="income-overview-chart"></div>
                </div>
            </div>
        </div>

        <div class="col-md-12 col-xl-8">
            <h5 class="mb-3">Recent Orders</h5>
            <div class="card tbl-card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-borderless mb-0">
                            <thead>
                                <tr>
                                    <th>TRACKING NO.</th>
                                    <th>PRODUCT NAME</th>
                                    <th>TOTAL ORDER</th>
                                    <th>STATUS</th>
                                    <th class="text-end">TOTAL AMOUNT</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><a href="#" class="text-muted">84564564</a></td>
                                    <td>Camera Lens</td>
                                    <td>40</td>
                                    <td><span class="d-flex align-items-center gap-2"><i
                                                class="fas fa-circle text-danger f-10 m-r-5"></i>Rejected</span>
                                    </td>
                                    <td class="text-end">$40,570</td>
                                </tr>
                                <tr>
                                    <td><a href="#" class="text-muted">84564564</a></td>
                                    <td>Laptop</td>
                                    <td>300</td>
                                    <td><span class="d-flex align-items-center gap-2"><i
                                                class="fas fa-circle text-warning f-10 m-r-5"></i>Pending</span>
                                    </td>
                                    <td class="text-end">$180,139</td>
                                </tr>
                                <tr>
                                    <td><a href="#" class="text-muted">84564564</a></td>
                                    <td>Mobile</td>
                                    <td>355</td>
                                    <td><span class="d-flex align-items-center gap-2"><i
                                                class="fas fa-circle text-success f-10 m-r-5"></i>Approved</span>
                                    </td>
                                    <td class="text-end">$180,139</td>
                                </tr>
                                <tr>
                                    <td><a href="#" class="text-muted">84564564</a></td>
                                    <td>Camera Lens</td>
                                    <td>40</td>
                                    <td><span class="d-flex align-items-center gap-2"><i
                                                class="fas fa-circle text-danger f-10 m-r-5"></i>Rejected</span>
                                    </td>
                                    <td class="text-end">$40,570</td>
                                </tr>
                                <tr>
                                    <td><a href="#" class="text-muted">84564564</a></td>
                                    <td>Laptop</td>
                                    <td>300</td>
                                    <td><span class="d-flex align-items-center gap-2"><i
                                                class="fas fa-circle text-warning f-10 m-r-5"></i>Pending</span>
                                    </td>
                                    <td class="text-end">$180,139</td>
                                </tr>
                                <tr>
                                    <td><a href="#" class="text-muted">84564564</a></td>
                                    <td>Mobile</td>
                                    <td>355</td>
                                    <td><span class="d-flex align-items-center gap-2"><i
                                                class="fas fa-circle text-success f-10 m-r-5"></i>Approved</span>
                                    </td>
                                    <td class="text-end">$180,139</td>
                                </tr>
                                <tr>
                                    <td><a href="#" class="text-muted">84564564</a></td>
                                    <td>Camera Lens</td>
                                    <td>40</td>
                                    <td><span class="d-flex align-items-center gap-2"><i
                                                class="fas fa-circle text-danger f-10 m-r-5"></i>Rejected</span>
                                    </td>
                                    <td class="text-end">$40,570</td>
                                </tr>
                                <tr>
                                    <td><a href="#" class="text-muted">84564564</a></td>
                                    <td>Laptop</td>
                                    <td>300</td>
                                    <td><span class="d-flex align-items-center gap-2"><i
                                                class="fas fa-circle text-warning f-10 m-r-5"></i>Pending</span>
                                    </td>
                                    <td class="text-end">$180,139</td>
                                </tr>
                                <tr>
                                    <td><a href="#" class="text-muted">84564564</a></td>
                                    <td>Mobile</td>
                                    <td>355</td>
                                    <td><span class="d-flex align-items-center gap-2"><i
                                                class="fas fa-circle text-success f-10 m-r-5"></i>Approved</span>
                                    </td>
                                    <td class="text-end">$180,139</td>
                                </tr>
                                <tr>
                                    <td><a href="#" class="text-muted">84564564</a></td>
                                    <td>Mobile</td>
                                    <td>355</td>
                                    <td><span class="d-flex align-items-center gap-2"><i
                                                class="fas fa-circle text-success f-10 m-r-5"></i>Approved</span>
                                    </td>
                                    <td class="text-end">$180,139</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12 col-xl-4">
            <h5 class="mb-3">Analytics Report</h5>
            <div class="card">
                <div class="list-group list-group-flush">
                    <a href="#"
                        class="list-group-item list-group-item-action d-flex align-items-center justify-content-between">Company
                        Finance Growth<span class="h5 mb-0">+45.14%</span></a>
                    <a href="#"
                        class="list-group-item list-group-item-action d-flex align-items-center justify-content-between">Company
                        Expenses Ratio<span class="h5 mb-0">0.58%</span></a>
                    <a href="#"
                        class="list-group-item list-group-item-action d-flex align-items-center justify-content-between">Business
                        Risk Cases<span class="h5 mb-0">Low</span></a>
                </div>
                <div class="card-body px-2">
                    <div id="analytics-report-chart"></div>
                </div>
            </div>
        </div>

        <div class="col-md-12 col-xl-8">
            <h5 class="mb-3">Sales Report</h5>
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-2 f-w-400 text-muted">This Week Statistics</h6>
                    <h3 class="mb-0">$7,650</h3>
                    <div id="sales-report-chart"></div>
                </div>
            </div>
        </div>
        <div class="col-md-12 col-xl-4">
            <h5 class="mb-3">Transaction History</h5>
            <div class="card">
                <div class="list-group list-group-flush">
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="avtar avtar-s rounded-circle text-success bg-light-success">
                                    <i class="ti ti-gift f-18"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">Order #002434</h6>
                                <p class="mb-0 text-muted">Today, 2:00 AM</P>
                            </div>
                            <div class="flex-shrink-0 text-end">
                                <h6 class="mb-1">+ $1,430</h6>
                                <p class="mb-0 text-muted">78%</P>
                            </div>
                        </div>
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="avtar avtar-s rounded-circle text-primary bg-light-primary">
                                    <i class="ti ti-message-circle f-18"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">Order #984947</h6>
                                <p class="mb-0 text-muted">5 August, 1:45 PM</P>
                            </div>
                            <div class="flex-shrink-0 text-end">
                                <h6 class="mb-1">- $302</h6>
                                <p class="mb-0 text-muted">8%</P>
                            </div>
                        </div>
                    </a>
                    <a href="#" class="list-group-item list-group-item-action">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="avtar avtar-s rounded-circle text-danger bg-light-danger">
                                    <i class="ti ti-settings f-18"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-1">Order #988784</h6>
                                <p class="mb-0 text-muted">7 hours ago</P>
                            </div>
                            <div class="flex-shrink-0 text-end">
                                <h6 class="mb-1">- $682</h6>
                                <p class="mb-0 text-muted">16%</P>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
