@extends('layouts.admin.index')
@section('title', 'Katalog Sirkulasi')
@push('scripts')
    <script src="{{ asset('assets/js/plugins/apexcharts.min.js') }}"></script>
@endpush

@section('content')

<div class="row g-4 mb-4">

    <!-- ================= CETAK DIPINJAM ================= -->
    <div class="col-xl-6">
        <h5 class="mb-3 text-danger">Koleksi Cetak Dipinjam</h5>

        <div class="row g-3">
            <div class="col-6">
                <x-dashboard.card.summary
                    title="Judul"
                    :total="number_format($summaryLoan->total_judul ?? 0)"
                    :increaseCount="number_format($summaryLoan->increase_judul ?? 0)"
                    :increasePercentage="$summaryLoan->increase_judul_percentage ?? 0"
                    color="danger"
                    :trend="($summaryLoan->increase_judul_percentage ?? 0) > 0 ? 'up' : 'down'"
                />
            </div>

            <div class="col-6">
                <x-dashboard.card.summary
                    title="Eksemplar"
                    :total="number_format($summaryLoan->total_eksemplar ?? 0)"
                    :increaseCount="number_format($summaryLoan->increase_eksemplar ?? 0)"
                    :increasePercentage="$summaryLoan->increase_eksemplar_percentage ?? 0"
                    color="warning"
                    :trend="($summaryLoan->increase_eksemplar_percentage ?? 0) > 0 ? 'up' : 'down'"
                />
            </div>
        </div>
    </div>

    <!-- ================= CETAK DIKEMBALIKAN ================= -->
    <div class="col-xl-6">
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
    </div>

    <!-- ================= DIGITAL DIPINJAM ================= -->
    <div class="col-xl-6">
        <h5 class="mb-3 text-danger">Koleksi Digital Dipinjam</h5>

        <div class="row g-3">
            <div class="col-6">
                <x-dashboard.card.summary
                    title="Judul"
                    :total="number_format($summaryDataLoanDigital->total ?? 0)"
                    :increaseCount="number_format($summaryDataLoanDigital->increase_count ?? 0)"
                    :increasePercentage="$summaryDataLoanDigital->increase_percentage ?? 0"
                    color="danger"
                    :trend="($summaryDataLoanDigital->increase_percentage ?? 0) > 0 ? 'up' : 'down'"
                />
            </div>

            <div class="col-6">
                <x-dashboard.card.summary
                    title="Eksemplar"
                    :total="number_format($summaryDataLoanDigital->total ?? 0)"
                    :increaseCount="number_format($summaryDataLoanDigital->increase_count ?? 0)"
                    :increasePercentage="$summaryDataLoanDigital->increase_percentage ?? 0"
                    color="warning"
                    :trend="($summaryDataLoanDigital->increase_percentage ?? 0) > 0 ? 'up' : 'down'"
                />
            </div>
        </div>
    </div>

    <!-- ================= DIGITAL DIKEMBALIKAN ================= -->
    <div class="col-xl-6">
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
    </div>

    <div class="col-md-12 col-xl-6">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="mb-0">Populasi Katalog dan Eksemplar Cetak Dipinjam</h5>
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
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        var catalogsCollectionsChart = new ApexCharts(document.querySelector("#catcol-cetak-chart"), {
            chart: { height: 450, type: 'area', toolbar: { show: false } },
            dataLabels: { enabled: true },
            colors: ['#1890ff', '#13c2c2'],
            series: [{ name: 'Katalog Cetak', data: [] }, { name: 'Eksemplar Cetak', data: [] }],
            stroke: { curve: 'smooth', width: 2 },
            xaxis: { categories: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'] },
        });

        catalogsCollectionsChart.render();

        function loadCatalogsCollectionsChart() {
            var year = $('#catcol-cetak-year-select').val();

            $.get('/api/v1/charts/cetak-loan-growth-monthly', { year: year }, function(res) {
                var totalCatalogs = res.catalogCounts.reduce((a,b) => a+b, 0);
                var totalCollections = res.collectionCounts.reduce((a,b) => a+b, 0);

                catalogsCollectionsChart.updateSeries([
                    { name: 'Katalog Cetak (' + totalCatalogs.toLocaleString() + ')', data: res.catalogCounts },
                    { name: 'Eksemplar Cetak (' + totalCollections.toLocaleString() + ')', data: res.collectionCounts }
                ]);
            });
        }

        // Load initial chart
        loadCatalogsCollectionsChart();

        // Handle year change
        $('#catcol-cetak-year-select').on('change', function() {
            loadCatalogsCollectionsChart();
        });
    });
</script>
@endpush
@endsection
