@extends('layouts.admin.index')
@section('title', 'Katalog Sirkulasi')
@push('scripts')
    <script src="{{ asset('assets/js/plugins/apexcharts.min.js') }}"></script>
@endpush
@section('content')
<div class="row align-items-stretch">

  <!-- ===================== KOLEKSI DIPINJAM ===================== -->
  <div class="col-xl-3">
    <h5 class="mb-3 text-danger">Koleksi yang Dipinjam</h5>
    <div class="d-flex flex-column gap-3">
      
      <x-dashboard.card.summary
        title="Judul"
        :total="$summaryDataLoan['total_judul'] ?? 0"
        :increaseCount="$summaryDataLoan['increase_judul'] ?? 0"
        :increasePercentage="$summaryDataLoan['increase_judul_percentage'] ?? 0"
        color="danger"
      />

      <x-dashboard.card.summary
        title="Eksemplar"
        :total="$summaryDataLoan['total_eksemplar'] ?? 0"
        :increaseCount="$summaryDataLoan['increase_eksemplar'] ?? 0"
        :increasePercentage="$summaryDataLoan['increase_eksemplar_percentage'] ?? 0"
        color="warning"
      />       

      <x-dashboard.card.summary
        title="Anggota"
        :total="$summaryDataLoan['total_anggota'] ?? 0"
        :increaseCount="$summaryDataLoan['increase_anggota'] ?? 0"
        :increasePercentage="$summaryDataLoan['increase_anggota_percentage'] ?? 0"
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

      <x-dashboard.card.summary
        title="Judul"
        :total="$summaryDataReturn['total_judul'] ?? 0"
        :increaseCount="$summaryDataReturn['increase_judul'] ?? 0"
        :increasePercentage="$summaryDataReturn['increase_judul_percentage'] ?? 0"
        color="success"
      />

      <x-dashboard.card.summary
        title="Eksemplar"
        :total="$summaryDataReturn['total_eksemplar'] ?? 0"
        :increaseCount="$summaryDataReturn['increase_eksemplar'] ?? 0"
        :increasePercentage="$summaryDataReturn['increase_eksemplar_percentage'] ?? 0"
        color="info"
      />

      <x-dashboard.card.summary
        title="Anggota"
        :total="$summaryDataReturn['total_anggota'] ?? 0"
        :increaseCount="$summaryDataReturn['increase_anggota'] ?? 0"
        :increasePercentage="$summaryDataReturn['increase_anggota_percentage'] ?? 0"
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

        <div class="row align-items-center">
          <!-- Gunakan komponen stat-card -->
          <div class="col-md-6 col-lg-4">
            <div class="row g-3">
              <div class="col-6">
                <x-dashboard.card.stat-card 
                  title="Judul" 
                  :value="$summaryDataRead['total_judul'] ?? 0" 
                  icon="fa-book"
                  gradient="linear-gradient(135deg, #4facfe, #00f2fe)" />
              </div>
              <div class="col-6">
                <x-dashboard.card.stat-card 
                  title="Eksemplar" 
                  :value="$summaryDataRead['total_eksemplar'] ?? 0"
                  icon="fa-layer-group"
                  gradient="linear-gradient(135deg, #43e97b, #38f9d7)" />
              </div>
            </div>
        </div>
    </div>


@endsection

@push('scripts')
    <script>
        // CHART FOR LOAN & RETURN
        document.addEventListener("DOMContentLoaded", function() {
            const chartEl = document.querySelector("#loan-return-combined-chart");
            if (!chartEl) return;

            const options = {
                chart: {
                    type: 'bar',
                    height: 320,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        borderRadius: 6,
                        columnWidth: '40%',
                        dataLabels: {
                            position: 'top'
                        }
                    }
                },
                dataLabels: {
                    enabled: true,
                    style: {
                        fontSize: '12px',
                        colors: ['#333']
                    }
                },
                series: [{
                        name: 'Dipinjam',
                        data: [
                            {{ $summaryDataLoan['total_judul'] ?? 0 }},
                            {{ $summaryDataLoan['total_eksemplar'] ?? 0 }},
                            {{ $summaryDataLoan['total_anggota'] ?? 0 }}
                        ]
                    },
                    {
                        name: 'Dikembalikan',
                        data: [
                            {{ $summaryDataReturn['total_judul'] ?? 0 }},
                            {{ $summaryDataReturn['total_eksemplar'] ?? 0 }},
                            {{ $summaryDataReturn['total_anggota'] ?? 0 }}
                        ]
                    }
                ],
                xaxis: {
                    categories: ['Judul', 'Eksemplar', 'Anggota'],
                    labels: {
                        style: {
                            fontSize: '13px'
                        }
                    }
                },
                yaxis: {
                    title: {
                        text: 'Jumlah'
                    },
                    labels: {
                        style: {
                            fontSize: '12px'
                        }
                    },
                    min: 0
                },
                grid: {
                    borderColor: '#f1f1f1'
                },
                colors: ['#dc3545', '#198754'], // Merah & hijau
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'light',
                        type: 'vertical',
                        gradientToColors: ['#ff6f6f', '#34d399'],
                        stops: [0, 100]
                    }
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'center',
                    markers: {
                        width: 12,
                        height: 12,
                        radius: 4
                    }
                },
                tooltip: {
                    theme: 'light'
                }
            };

            new ApexCharts(chartEl, options).render();
        });


        // DONUT CHART COLLECTION READ
        const donutEl = document.querySelector("#reader-donut-chart");
        if (donutEl) {
            const donutOptions = {
                chart: {
                    type: 'donut',
                    height: 280
                },
                series: [
                    {{ $summaryDataRead['anggota'] ?? 0 }},
                    {{ $summaryDataRead['non_anggota'] ?? 0 }}
                ],
                labels: ['Anggota', 'Non Anggota'],
                colors: ['#0d6efd', '#6c757d'],
                dataLabels: {
                    enabled: true,
                    style: {
                        fontSize: '13px'
                    }
                },
                legend: {
                    position: 'bottom',
                    horizontalAlign: 'center',
                    labels: {
                        colors: '#333'
                    }
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '65%',
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    label: 'Total',
                                    fontSize: '15px',
                                    color: '#333',
                                    formatter: function(w) {
                                        return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                    }
                                }
                            }
                        }
                    }
                }
            };
            new ApexCharts(donutEl, donutOptions).render();
        }
    </script>
@endpush
