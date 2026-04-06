@extends('layouts.admin.index')
@section('title', 'Statistik Pengunjung')
@push('scripts')
    <script src="{{ asset('assets/js/plugins/apexcharts.min.js') }}"></script>
@endpush

@section('content')
<div class="row g-4 mb-4">
    <!-- ================= SUMMARY CARD ================= -->
    <div class="col-xl-12">
        <!-- ================= GLOBAL FILTER ================= -->
        <div class="col-12">
            <div class="card">
                <div class="card-body d-flex align-items-end flex-wrap">
                    <!-- FILTER LOKASI -->
                    <div class="d-flex flex-column" style="min-width:230px;">
                        <label for="global-location-filter" class="form-label mb-1">
                            Lokasi
                        </label>

                        <select id="global-location-filter" class="form-select form-select-sm">
                            <option value="">Semua Lokasi</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->ID }}">
                                    {{ $loc->Name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- FILTER TAHUN -->
                    <div class="d-flex flex-column" style="min-width:150px;">
                        <label for="global-year-filter" class="form-label mb-1">
                            Tahun
                        </label>

                        <select id="global-year-filter" class="form-select form-select-sm">
                            @foreach(array_reverse($year_range) as $year)
                                <option value="{{ $year }}" {{ $year == date('Y') ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        @push('scripts')
        <script>
            document.addEventListener("DOMContentLoaded", function(){

                // ===============================
                // INIT SELECT2 LOKASI
                // ===============================
                $('#global-location-filter').select2({
                    theme: 'bootstrap-5',
                    placeholder: "Pilih lokasi...",
                    allowClear: true,
                    width: '100%'
                });

                // ===============================
                // SET NILAI AWAL GLOBAL FILTER
                // ===============================
                window.global_year = $('#global-year-filter').val();
                window.global_location_id = $('#global-location-filter').val();

                console.log("INIT YEAR:", window.global_year);
                console.log("INIT LOCATION:", window.global_location_id);


                // ===============================
                // EVENT FILTER TAHUN
                // ===============================
                $('#global-year-filter').on('change', function(){

                    window.global_year = $(this).val();

                    console.log("CHANGE YEAR:", window.global_year);

                    reloadAllCharts();

                });


                // ===============================
                // EVENT FILTER LOKASI (SELECT2)
                // ===============================
                $('#global-location-filter').on('change', function(){

                    window.global_location_id = $(this).val();

                    console.log("CHANGE LOCATION:", window.global_location_id);

                    reloadAllCharts();

                });


                // ===============================
                // FUNCTION RELOAD SEMUA CHART
                // ===============================
                window.reloadAllCharts = function(){

                    console.log("RELOAD ALL CHARTS");

                    if(typeof loadVisitTrend === "function")
                        loadVisitTrend();

                    if(typeof loadVisitorDistribution === "function")
                        loadVisitorDistribution();

                    if(typeof loadHeatmap === "function")
                        loadHeatmap();

                    if(typeof loadAgeGenderDistribution === "function")
                        loadAgeGenderDistribution();

                    if(typeof loadGenderMembership === "function")
                        loadGenderMembership();

                    if(typeof loadJobCategory === "function")
                        loadJobCategory();

                };

            });
        </script>
        @endpush

        <div class="row g-3">
            <div class="col-3">
                <x-dashboard.card.summary
                    title="Total Kunjungan Hari Ini"
                    :total="number_format($dailyGuest->total ?? 0)"
                    :increaseCount="number_format($dailyGuest->increase_count ?? 0)"
                    :increasePercentage="$dailyGuest->increase_percentage ?? 0"
                    color="warning"
                    period="hari ini"
                    :trend="($dailyGuest->increase_percentage ?? 0) > 0 ? 'up' : 'down'"
                />
            </div>
            <div class="col-3">
                <x-dashboard.card.summary
                    title="Total Kunjungan Bulan Ini"
                    :total="number_format($monthlyGuest->total ?? 0)"
                    :increaseCount="number_format($monthlyGuest->increase_count ?? 0)"
                    :increasePercentage="$monthlyGuest->increase_percentage ?? 0"
                    color="info"
                    period="bulan ini"
                    :trend="($monthlyGuest->increase_percentage ?? 0) > 0 ? 'up' : 'down'"
                />
            </div>
            <div class="col-3">
                <x-dashboard.card.summary
                    title="Total Kunjungan Tahun Ini"
                    :total="number_format($yearlyGuest->total ?? 0)"
                    :increaseCount="number_format($yearlyGuest->increase_count ?? 0)"
                    :increasePercentage="$yearlyGuest->increase_percentage ?? 0"
                    color="success"
                    :trend="($yearlyGuest->increase_percentage ?? 0) > 0 ? 'up' : 'down'"
                />
            </div>
        </div>
    </div>

    <!-- ============================ Tren Kunjungan Per Bulan ===================================== -->
    <div class="col-md-12 col-xl-6">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="mb-0">Tren Kunjungan Perpustakaan</h5>
        </div>
        <div class="card">
            <div class="card-body">
                <div id="manual-return-legend" class="mb-2"></div>
                <div id="visit-trend-chart"></div>
            </div>
        </div>
    </div>


    @push('scripts')
    <!-- Script Tren Kunjungan Per Bulan -->
    <script>
        $(document).ready(function () {

            // === Warna chart ===
            const chartColors = {
                anggota: '#1976D2',   
                nonanggota: '#D81B60', 
                rombongan: '#43A047',  
                total: '#F57C00', 
            };

            // === INISIALISASI CHART ===
            var visitTrendChart = new ApexCharts(
                document.querySelector("#visit-trend-chart"), 
                {
                    chart: { height: 420, type: 'area', toolbar: { show: false } },
                    dataLabels: {
                        enabled: true,
                        formatter: function (value) {
                            return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                        }
                    },

                    tooltip: {
                        y: {
                            formatter: function (value) {
                                return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            }
                        }
                    },
                    colors: [
                        chartColors.anggota,
                        chartColors.nonanggota,
                        chartColors.rombongan,
                        chartColors.total

                    ],
                    series: [
                        { name: 'Anggota', data: [] },
                        { name: 'Non Anggota', data: [] },
                        { name: 'Rombongan', data: [] },
                        { name: 'Total', data: [] },

                    ],
                    stroke: { curve: 'smooth', width: 2 },
                    xaxis: { categories: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'] },
                }
            );

            visitTrendChart.render();

            // === FUNGSI LOAD DATA ===
            window.loadVisitTrend = function() {
                $.get("/api/v1/charts/visit-trend", { 
                    year: window.global_year,
                    location_id: window.global_location_id 
                }, function(res) {

                    console.log("RESPONSE:", res);

                    visitTrendChart.updateSeries([
                        { name: 'Anggota', data: res.anggota },
                        { name: 'Non-Anggota', data: res.nonanggota },
                        { name: 'Rombongan', data: res.rombongan },
                        { name: 'Total', data: res.total }
                    ]);

                });

            }

            // Load awal
            loadVisitTrend();

            // Reload saat ganti tahun
            $("#visit-trend-year-select").on("change", loadVisitTrend);

        });
    </script>
    @endpush

    <!-- ============================ Tren Kunjungan Per Bulan ===================================== -->
    <div class="col-md-12 col-xl-6">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="mb-0">Distribusi Pengunjung</h5>
        </div>

        <div class="card" style="height: 85%">
            <div class="card-body">
                <div id="visitor-distribution-chart"></div>
            </div>
        </div>
    </div>

    @push('scripts')
    <!-- Script Distribusi Pengunjung -->
    <script>
        $(document).ready(function () {

            function formatNumber(num) {
                return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }

            var visitorDistributionChart = new ApexCharts(
                document.querySelector("#visitor-distribution-chart"),
                {
                    chart: {
                        type: 'donut',
                        height: 320,
                        offsetX: -20,   // geser kiri
                        offsetY: 40,    // geser bawah sedikit
                        animations: {
                            enabled: true,
                            easing: 'easeout',
                            speed: 1200,
                            dynamicAnimation: {
                                enabled: true,
                                speed: 150
                            },
                        }
                    },
                    stroke: {
                        width: 2,
                        lineCap: 'round'
                    },
                    labels: ['Anggota', 'Non-Anggota', 'Rombongan'],
                    colors: [
                                '#1976D2',
                                '#D81B60',
                                '#43A047'
                            ],
                    legend: {
                        position: 'right',
                        horizontalAlign: 'left',
                        offsetX: 10,
                        markers: {
                            width: 12,
                            height: 12,
                            radius: 12
                        },
                        itemMargin: {
                            vertical: 6
                        },
                        formatter: function(label, opts) {
                            // Format angka di legend → Anggota: 12.345
                            const val = opts.w.globals.series[opts.seriesIndex];
                            return label + ": " + formatNumber(val);
                        }
                    },
                    dataLabels: {
                        enabled: true,
                        formatter: function (val) {
                            return val.toFixed(1) + "%";
                        },
                        dropShadow: {
                            enabled: false
                        },
                        style: {
                            fontSize: '14px'
                        }
                    },
                    tooltip: {
                        y: {
                            formatter: function(value) {
                                return formatNumber(value);
                            }
                        }
                    },
                    fill: {
                        type: 'gradient'
                    },
                    plotOptions: {
                        pie: {
                            expandOnClick: true,
                            donut: {
                                size: '55%',
                                labels: {
                                    show: true,
                                    total: {
                                        show: true,
                                        label: "Total Pengunjung",
                                        color: '#333',
                                        fontSize: "16px",
                                        formatter: function (w) {
                                            // total terbaru setelah klik slice
                                            let total = w.globals.seriesTotals.reduce((a, b) => a + b, 0);

                                            // gunakan fungsi formatNumber kamu
                                            return formatNumber(total);
                                        }
                                    }
                                }
                            }
                        }
                    },

                    series: [0, 0, 0] 
                }
            );

            visitorDistributionChart.render();

            window.loadVisitorDistribution = function() {
                $.get("/api/v1/charts/visitor-distribution", { 
                    year: window.global_year,
                    location_id: window.global_location_id 
                }, function(res) {
                    visitorDistributionChart.updateSeries([
                        res.anggota,
                        res.nonanggota,
                        res.rombongan
                    ]);

                });
            }

            // Load awal
            loadVisitorDistribution();

            // Reload saat ganti tahun
            $("#visit-trend-year-select").on("change", loadVisitorDistribution);

        });
    </script>
    @endpush

    <!-- ============================ Hari dan Jam Kunjungan Tersibuk ===================================== -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0">Heatmap Kunjungan Berdasarkan Hari dan Jam</h5>

            <div class="d-flex align-items-center gap-2">
                <!-- Bulan -->
                <select
                    class="form-select form-select-sm"
                    id="heatmap-visitors-month-select"
                    style="width: 130px;"
                >
                    @foreach ($month_range as $key => $month)
                        <option value="{{ $key }}" {{ $key == date('n') ? 'selected' : '' }}>
                            {{ $month }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="card-body">
            <div id="heatmap-kunjungan"></div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const monthSelect = document.getElementById('heatmap-visitors-month-select');
            const optionsHeatmap = {
                chart: {
                    type: 'heatmap',
                    height: 350,
                    toolbar: { show: false }
                },
                dataLabels: { enabled: false },
                plotOptions: {
                    heatmap: {
                        shadeIntensity: 0.9,
                        colorScale: {
                            ranges: [
                                { from: 0, to: 0, color: '#EEEEEE', name: '0' },
                                { from: 1, to: 10, color: '#BBDEFB', name: '1–10' },
                                { from: 11, to: 30, color: '#64B5F6', name: '11–30' },
                                { from: 31, to: 50, color: '#1E88E5', name: '31–50' },
                                { from: 51, to: 100, color: '#43A047', name: '51–100' },
                                { from: 101, to: 200, color: '#FB8C00', name: '101–200' },
                                { from: 201, to: 9999, color: '#E53935', name: '> 200' }
                            ]
                        }
                    }
                },
                series: [],
                xaxis: {
                    title: { text: 'Jam' }
                },
                yaxis: {
                    title: { text: 'Hari' }
                }
            };

            const chartKunjungan = new ApexCharts(
                document.querySelector("#heatmap-kunjungan"),
                optionsHeatmap
            );

            chartKunjungan.render();

            // GLOBAL FUNCTION (WAJIB supaya global filter bisa reload)
            window.loadHeatmap = function () {
                const year       = window.global_year;
                const locationId = window.global_location_id;
                const month      = monthSelect.value;

                console.log("HEATMAP PARAM:", {
                    year: year,
                    location_id: locationId,
                    month: month
                });

                fetch(`/api/v1/charts/visitors/heatmap?year=${year}&month=${month}&location_id=${locationId}`)
                    .then(res => res.json())
                    .then(series => {

                        chartKunjungan.updateSeries(series);

                    })
                    .catch(err => console.error(err));
            };

            loadHeatmap();

            monthSelect.addEventListener('change', loadHeatmap);
        });
    </script>
    @endpush

    <!-- ============================ Demografi Pengunjung(Anggota) Berdasarkan Usia ===================================== -->
    <div class="col-md-12 col-xl-6">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="mb-0">Distribusi Usia Pengunjung(Anggota) Perpustakaan</h5>
        </div>
        <div class="card">
            <div class="card-body">
                <div id="age-gender-distribution-chart"></div>
            </div>
        </div>
    </div>
    
    @push('scripts')
    <script>
        $(document).ready(function () {

            function formatNumber(num) {
                return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }

            var ageGenderChart = new ApexCharts(
                document.querySelector("#age-gender-distribution-chart"),
                {
                    chart: {
                        type: 'bar',
                        height: 350,
                        stacked: true,
                        toolbar: { show: false }
                    },
                    plotOptions: {
                        bar: {
                            horizontal: true,
                            borderRadius: 4,
                        }
                    },
                    dataLabels: {
                        enabled: true,
                        formatter: function(value) {
                            return formatNumber(value);
                        }
                    },
                    xaxis: {
                        categories: ['0-12', '13-17', '18-25', '26-40', '41-60', '60+']
                    },
                    series: [
                        { name: 'Laki-laki', data: [] },
                        { name: 'Perempuan', data: [] }
                    ],
                    // colors: ['#6A4C93', '#F67280']
                    colors: ['#1976D2', '#43A047']
                    // colors: ['#BBDEFB', '#F8BBD0']
                }
            );

            ageGenderChart.render();
            window.loadAgeGenderDistribution = function() {
                $.get("/api/v1/charts/age-gender-distribution", { 
                    year: window.global_year,
                    location_id: window.global_location_id 
                }, function(res) {

                    let ranges = res.ranges;

                    let males = [
                        ranges['0-12'].male,
                        ranges['13-17'].male,
                        ranges['18-25'].male,
                        ranges['26-40'].male,
                        ranges['41-60'].male,
                        ranges['60+'].male
                    ];

                    let females = [
                        ranges['0-12'].female,
                        ranges['13-17'].female,
                        ranges['18-25'].female,
                        ranges['26-40'].female,
                        ranges['41-60'].female,
                        ranges['60+'].female
                    ];

                    ageGenderChart.updateSeries([
                        { name: "Laki-laki", data: males },
                        { name: "Perempuan", data: females }
                    ]);
                });
            }

            loadAgeGenderDistribution();
            $("#visit-trend-year-select").on("change", loadAgeGenderDistribution);

        });
    </script>
    @endpush

    <!-- ============================ Jenis Kelamin Pengunjung ===================================== -->
    <div class="col-md-12 col-xl-6">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="mb-0">Distribusi Jenis Kelamin</h5>
        </div>

        <div class="card">
            <div class="card-body">
                <div id="gender-membership-chart"></div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        $(document).ready(function () {

            function formatNumber(num) {
                return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
            }

            var genderMembershipChart = new ApexCharts(
                document.querySelector("#gender-membership-chart"),
                {
                    chart: {
                        type: 'bar',
                        height: 340,
                        stacked: true,
                        toolbar: { show: false }
                    },
                    plotOptions: {
                        bar: {
                            horizontal: true,
                            borderRadius: 4,
                        }
                    },
                    dataLabels: {
                        enabled: true,
                        formatter: function (value) {
                            return formatNumber(value);
                        }
                    },
                    xaxis: {
                        categories: ["Laki-laki", "Perempuan"]
                    },
                    series: [
                        { name: "Anggota", data: [] },
                        { name: "Non Anggota", data: [] },
                        { name: "Rombongan", data: [] }
                    ],
                    colors: ['#1976D2', '#D81B60', '#43A047'], 
                    legend: {
                        position: 'top'
                    }
                }
            );

            genderMembershipChart.render();

            window.loadGenderMembership = function() {
                $.get("/api/v1/charts/gender-membership", { 
                    year: window.global_year,
                    location_id: window.global_location_id 
                }, function (res) {

                    const g = res.gender;

                    let memberData = [
                        g.male.member,
                        g.female.member
                    ];

                    let nonMemberData = [
                        g.male.non_member,
                        g.female.non_member
                    ];

                    let groupData = [
                        g.male.group,
                        g.female.group
                    ];

                    genderMembershipChart.updateSeries([
                        { name: "Anggota", data: memberData },
                        { name: "Non Anggota", data: nonMemberData },
                        { name: "Rombongan", data: groupData }
                    ]);
                });
            }

            loadGenderMembership();

            $("#visit-trend-year-select").on("change", loadGenderMembership);

        });
    </script>
    @endpush

    <!-- ============================ Kategori Pekerjaan Pengunjung ===================================== -->
    <div class="col-md-12 col-xl-6">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="mb-0">Kategori Pekerjaan Pengunjung Perpustakaan</h5>
        </div>

        <div class="card">
            <div class="card-body">
                <div id="job-category-chart"></div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        $(document).ready(function () {

            const chartColors = [
                '#303F9F', // Indigo 700
                '#1976D2', // Blue 700
                '#00796B', // Teal 700
                '#388E3C', // Green 700
                '#FBC02D', // Yellow 700
                '#F57C00', // Orange 700
                '#D32F2F', // Red 700
                '#C2185B', // Pink 700
                '#7B1FA2', // Purple 700
                '#512DA8', // Deep Purple 700
                '#455A64', // Blue Grey 700
                '#5D4037'  // Brown 700
            ];

            var jobChart = new ApexCharts(
                document.querySelector("#job-category-chart"),
                {
                    chart: {
                        type: 'donut',
                        height: 350,
                        // toolbar: { show: false }
                        offsetX: -20,   // geser kiri
                        animations: {
                            enabled: true,
                            easing: 'easeout',
                            speed: 1200,
                            dynamicAnimation: {
                                enabled: true,
                                speed: 150
                            },
                        }
                    },

                    noData: {
                        text: "Tidak ada data pengunjung",
                        align: 'center',
                        verticalAlign: 'middle',
                        style: {
                            color: '#6c757d',
                            fontSize: '16px'
                        }
                    },

                    stroke: {
                        width: 2,
                        lineCap: 'round'
                    },
                    colors: chartColors,
                    labels: [],
                    series: [],

                    plotOptions: {
                        pie: {
                            donut: {
                                size: '55%',
                                labels: {
                                    show: true,
                                    total: {
                                        show: true,
                                        label: 'Total',
                                        formatter: function (w) {
                                            return w.globals.seriesTotals
                                                .reduce((a, b) => a + b, 0)
                                                .toLocaleString('id-ID');
                                        }
                                    }
                                }
                            }
                        }
                    },

                    dataLabels: { enabled: false },

                    legend: {
                        position: 'right',
                        horizontalAlign: 'left',
                        markers: { radius: 12 },
                        itemMargin: { horizontal: 10, vertical: 4 }
                    },

                    tooltip: {
                        y: {
                            formatter: function (val) {
                                return val.toLocaleString('id-ID') + ' pengunjung';
                            }
                        }
                    }
                }
            );

            jobChart.render();

            window.loadJobCategory = function() {
                $.get("/api/v1/charts/job-category", { 
                    year: window.global_year,
                    location_id: window.global_location_id  
                }, function (res) {
                    let total = res.values.reduce((a,b)=>a+b,0);
                    if(total === 0){
                        jobChart.updateSeries([]);
                        jobChart.updateOptions({ labels: [] });
                    }else{
                        jobChart.updateOptions({ labels: res.categories });
                        jobChart.updateSeries(res.values);
                    }
                });
            }

            loadJobCategory();
            $("#job-category-year-select").on("change", loadJobCategory);

        });
    </script>
    @endpush

    @push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function(){

            // aktifkan select2 lokasi
            $('#global-location-filter').select2({
                placeholder: "Cari lokasi...",
                allowClear: true,
                width: '200px'
            });

        });
    </script>
    @endpush
@endsection