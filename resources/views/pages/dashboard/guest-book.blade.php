@extends('layouts.admin.index')
@section('title', 'Katalog Sirkulasi')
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
            <h5 class="mb-0">Populasi Pemanfaatan Katalog dan Eksemplar Cetak</h5>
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
    <script>
        $(document).ready(function () {

            // === Warna chart ===
            const chartColors = {
                anggota: '#1890ff',   // biru
                nonanggota: '#52c41a', // hijau
                rombongan: '#fa8c16'  // oranye
            };

            // === INISIALISASI CHART ===
            var visitTrendChart = new ApexCharts(
                document.querySelector("#visit-trend-chart"), 
                {
                    chart: { height: 450, type: 'area', toolbar: { show: false } },
                dataLabels: { enabled: true },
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

    
    <!-- ============================ Distribusi Pengunjung Berdasarkan Keanggotaan ===================================== -->
    <!-- ============================ Top 10 Pengunjung ===================================== -->
    <!-- ============================ Demografi Pengunjung (Usia / Pekerjaan / Jenis Kelamin) ===================================== -->
    <!-- ============================ Hari / Jam Kunjungan Tersibuk ===================================== -->
    <!-- ============================ Unit Layanan yang Paling Dikunjungi ===================================== -->
</div>
@endsection