@extends('layouts.admin.index')
@section('title', 'Statistik Pengunjung')
@push('scripts')
    <script src="{{ asset('assets/js/plugins/apexcharts.min.js') }}"></script>
@endpush

@section('content')
<div class="row g-4 mb-4">
    <!-- ================= SUMMARY CARD ================= -->
    <div class="col-xl-12">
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
            <div class="form-group mb-0">
                <select class="form-control form-select form-select-sm" id="visit-trend-year-select">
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
                anggota: '#1976D2',   // biru
                nonanggota: '#D81B60', // hijau
                rombongan: '#43A047'  // oranye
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

                    ],
                    series: [
                        { name: 'Anggota', data: [] },
                        { name: 'Non Anggota', data: [] },
                        { name: 'Rombongan', data: [] },
                    ],
                    stroke: { curve: 'smooth', width: 2 },
                    xaxis: { categories: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'] },
                }
            );

            visitTrendChart.render();

            // === FUNGSI LOAD DATA ===
            function loadVisitTrend() {
                let year = $("#visit-trend-year-select").val();

                $.get("/api/v1/charts/visit-trend", { year: year }, function(res) {
                    console.log(res);
                    visitTrendChart.updateSeries([
                        { name: 'Anggota',      data: res.anggota },
                        { name: 'Non-Anggota',  data: res.nonanggota },
                        { name: 'Rombongan',    data: res.rombongan },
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
            <select class="form-control form-select form-select-sm w-auto" id="visitor-distribution-year">
                @foreach (array_reverse($year_range) as $year)
                    <option value="{{ $year }}" {{ $year == date('Y') ? 'selected' : '' }}>{{ $year }}</option>
                @endforeach
            </select>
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

            function loadVisitorDistribution() {
                let year = $("#visitor-distribution-year").val();

                $.get("/api/v1/charts/visitor-distribution", { year: year }, function(res) {
                    console.log(res);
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
            $("#visitor-distribution-year").on("change", loadVisitorDistribution);

        });
    </script>
    @endpush
    
    <!-- ============================ Top 10 Pengunjung ===================================== -->

    <!-- ============================ Demografi Pengunjung (Usia / Pekerjaan / Jenis Kelamin) ===================================== -->
    <!-- ============================ Hari / Jam Kunjungan Tersibuk ===================================== -->
    <!-- ============================ Unit Layanan yang Paling Dikunjungi ===================================== -->
</div>
@endsection