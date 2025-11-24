@extends('layouts.admin.index')
@section('title', 'Katalog Sirkulasi')
@push('scripts')
    <script src="{{ asset('assets/js/plugins/apexcharts.min.js') }}"></script>
@endpush
@section('content')
<div class="row align-items-stretch">
    <div class="d-flex gap-2 mb-3">
        <select class="form-control form-select form-select-sm w-auto filter-trigger"
                id="catcol-month-select">
            <option value="">Semua Bulan</option>
            @foreach (range(1, 12) as $m)
                <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                    {{ date('F', mktime(0,0,0,$m,1)) }}
                </option>
            @endforeach
        </select>

        <select class="form-control form-select form-select-sm w-auto filter-trigger"
                id="catcol-year-select">
            @foreach (array_reverse($year_range) as $y)
                <option value="{{ $y }}" {{ request('year', date('Y')) == $y ? 'selected' : '' }}>
                    {{ $y }}
                </option>
            @endforeach
        </select>
    </div>

  <!-- ===================== KOLEKSI DIPINJAM ===================== -->
  <div class="col-xl-3">
    <h5 class="mb-3 text-danger">Koleksi yang Dipinjam</h5>
    <div class="d-flex flex-column gap-3">
      
        <x-dashboard.card.simple-summary
            title="Judul"
            :value="$summaryDataLoan['total_judul'] ?? 0"
            icon="fa-solid fa-book"
            color="danger"
        />

        <x-dashboard.card.simple-summary
            title="Eksemplar"
            :value="$summaryDataLoan['total_eksemplar'] ?? 0"
            icon="fa-solid fa-layer-group"
            color="warning"
        />

        <x-dashboard.card.simple-summary
            title="Anggota"
            :value="$summaryDataLoan['total_anggota'] ?? 0"
            icon="fa-solid fa-users"
            color="primary"
        />

    </div>
  </div>

  <!-- ===================== CHART TENGAH ===================== -->
  <div class="col-xl-6 d-flex flex-column justify-content-center">
    <div class="card h-100">
      <div class="card-body">
        <h6 class="mb-3 f-w-400 text-muted text-center">
          Perbandingan Koleksi Dipinjam & Dikembalikan
        </h6>
        <div id="loan-return-combined-chart" style="height: 320px;"></div>
      </div>
    </div>
  </div>

  <!-- ===================== KOLEKSI DIKEMBALIKAN ===================== -->
  <div class="col-xl-3">
    <h5 class="mb-3 text-success">Koleksi yang Dikembalikan</h5>
    <div class="d-flex flex-column gap-3">
        <x-dashboard.card.simple-summary
            title="Judul"
            :value="$summaryDataReturn['total_judul'] ?? 0"
            icon="fa-solid fa-book"
            color="success"
        />

        <x-dashboard.card.simple-summary
            title="Eksemplar"
            :value="$summaryDataReturn['total_eksemplar'] ?? 0"
            icon="fa-solid fa-layer-group"
            color="info"
        />

        <x-dashboard.card.simple-summary
            title="Anggota"
            :value="$summaryDataReturn['total_anggota'] ?? 0"
            icon="fa-solid fa-users"
            color="secondary"
        />

    </div>
  </div>

</div>

<div class="row align-items-stretch">
    <!-- ===================== KOLEKSI DIBACA DI TEMPAT ===================== -->
    <div class="col-xl-12">
        <div class="card shadow-sm border-0">
        <div class="card-body">
            <h5 class="mb-4 text-primary">
            <i class="fa-solid fa-book-reader me-2"></i>
            Koleksi yang Dibaca di Tempat
            </h5>
        </div>
    </div>
</div>

@endsection


@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {

        const chartEl = document.querySelector("#loan-return-combined-chart");
        if (!chartEl) return;

        const options = {
            chart: {
                height: 360,
                type: 'line',
                toolbar: { show: false },
            },

            series: [
                {
                    name: "Dipinjam",
                    type: "column",
                    data: [
                        {{ $summaryDataLoan['total_judul'] ?? 0 }},
                        {{ $summaryDataLoan['total_eksemplar'] ?? 0 }},
                        {{ $summaryDataLoan['total_anggota'] ?? 0 }}
                    ]
                },
                {
                    name: "Dikembalikan",
                    type: "line",
                    data: [
                        {{ $summaryDataReturn['total_judul'] ?? 0 }},
                        {{ $summaryDataReturn['total_eksemplar'] ?? 0 }},
                        {{ $summaryDataReturn['total_anggota'] ?? 0 }}
                    ]
                }
            ],

            yaxis: {
                min: 0,
                max: Math.max(
                    {{ $summaryDataLoan['total_judul'] ?? 0 }},
                    {{ $summaryDataLoan['total_eksemplar'] ?? 0 }},
                    {{ $summaryDataLoan['total_anggota'] ?? 0 }},
                    {{ $summaryDataReturn['total_judul'] ?? 0 }},
                    {{ $summaryDataReturn['total_eksemplar'] ?? 0 }},
                    {{ $summaryDataReturn['total_anggota'] ?? 0 }},
                ) + 5,
                tickAmount: 5,
            },

            stroke: {
                width: [0,4],
                curve: 'smooth'
            },

            plotOptions: {
                bar: {
                    borderRadius: 8,
                    columnWidth: "45%"
                }
            },

            dataLabels: {
                enabled: true,
                formatter: val => val,
                style: {
                    fontWeight: 600,
                    fontSize: "13px",
                    colors: ['#111']
                },
                offsetY: -8
            },

            markers: {
                size: 6,
                strokeWidth: 3,
                hover: { size: 8 }
            },

            xaxis: {
                categories: ["Judul", "Eksemplar", "Anggota"],
            },

            colors: ['#dc3545', '#198754'],

            legend: {
                position: "top",
                horizontalAlign: "center"
            },

            grid: {
                borderColor: "#e9e9e9"
            },
        };

        new ApexCharts(chartEl, options).render();

    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        function applyFilter(){
            let month = document.getElementById('catcol-month-select').value;
            let year = document.getElementById('catcol-year-select').value;

            const url = new URL(window.location.href);

            // bulan
            if(month){
                url.searchParams.set('month', month);
            }else{
                url.searchParams.delete('month');
            }

            // tahun selalu wajib
            url.searchParams.set('year', year);

            window.location.href = url.toString();
        }

        document.querySelectorAll('.filter-trigger').forEach(el => {
            el.addEventListener('change', applyFilter);
        });

    });
</script>
@endpush

