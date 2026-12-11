
@extends('layouts.admin')

@section('title', 'Dashboard Admin - LostnFound')
@section('page-title', 'Dashboard Admin')

@section('content')


    <!-- KARTU STATISTIK -->
    <div class="row g-4">

        <!-- TOTAL PENGGUNA -->
        <div class="col-md-6 col-xl-3">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2 small fw-semibold">
                            TOTAL PENGGUNA
                        </p>

                        <h2 class="fw-bold mb-1" style="color: #37517e;">
                            {{ $totalUser }}
                        </h2>

                        <small class="text-muted">
                            Pengguna terdaftar
                        </small>
                    </div>

                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="background: #eaf6fc; width: 65px; height: 65px; color: #37517e;">
                        <i class="bi bi-people fs-2"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- BARANG HILANG -->
        <div class="col-md-6 col-xl-3">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2 small fw-semibold">
                            BARANG HILANG
                        </p>

                        <h2 class="fw-bold mb-1" style="color: #37517e;">
                            {{ $totalHilang }}
                        </h2>

                        <small class="text-muted">
                            Total laporan kehilangan
                        </small>
                    </div>

                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="background: #fff0f0; width: 65px; height: 65px; color: #dc5555;">
                        <i class="bi bi-search fs-2"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- BARANG TEMUAN -->
        <div class="col-md-6 col-xl-3">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2 small fw-semibold">
                            BARANG TEMUAN
                        </p>

                        <h2 class="fw-bold mb-1" style="color: #37517e;">
                            {{ $totalTemuan }}
                        </h2>

                        <small class="text-muted">
                            Total laporan temuan
                        </small>
                    </div>

                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="background: #e8f8f1; width: 65px; height: 65px; color: #18a879;">
                        <i class="bi bi-box-seam fs-2"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- TOTAL LAPORAN -->
        <div class="col-md-6 col-xl-3">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2 small fw-semibold">
                            TOTAL LAPORAN
                        </p>

                        <h2 class="fw-bold mb-1" style="color: #37517e;">
                            {{ $totalLaporan }}
                        </h2>

                        <small class="text-muted">
                            Seluruh laporan barang
                        </small>
                    </div>

                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="background: #e8f4ff; width: 65px; height: 65px; color: #3585c5;">
                        <i class="bi bi-clipboard-data fs-2"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

 
    <!-- GRAFIK DASHBOARD ADMIN -->
    <div class="row g-4 mt-2">

        <!-- GRAFIK BATANG -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4 h-100">
                <div class="mb-4">
                    <h5 class="fw-bold mb-1" style="color: #37517e;">
                        Barang Paling Sering Dilaporkan
                    </h5>
                    <p class="text-muted small mb-0">
                        5 barang dengan laporan terbanyak.
                    </p>
                </div>

                <div style="height: 350px;">
                    <canvas id="barangPopulerChart"></canvas>
                </div>
            </div>
        </div>

        <!-- PIE CHART GABUNGAN -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-4 h-100">
                <div class="mb-4">
                    <h5 class="fw-bold mb-1" style="color: #37517e;">
                        Statistik Status Laporan
                    </h5>
                    <p class="text-muted small mb-0">
                        Gabungan status barang hilang dan temuan.
                    </p>
                </div>

                <div style="height: 350px;">
                    <canvas id="statusGabunganChart"></canvas>
                </div>
            </div>
        </div>

    </div>

    <!-- CHART JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // GRAFIK BATANG
        new Chart(document.getElementById('barangPopulerChart'), {
            type: 'bar',
            data: {
                labels: @json($barangPopuler->pluck('nama_barang')),
                datasets: [{
                    label: 'Jumlah Laporan',
                    data: @json($barangPopuler->pluck('total')),
                    backgroundColor: '#47b2e4',
                    borderRadius: 6,
                    barThickness: 25
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });

        // PIE CHART GABUNGAN STATUS
        new Chart(document.getElementById('statusGabunganChart'), {
            type: 'pie',
            data: {
                labels: [
                    'Hilang',
                    'Ditemukan',
                    'Selesai',
                    'Belum Diambil',
                    'Sudah Diambil'
                ],
                datasets: [{
                    data: [
                        {{ $barangMasihHilang }},
                        {{ $barangDitemukan }},
                        {{ $barangSelesai }},
                        {{ $temuanBelumDiambil }},
                        {{ $temuanSudahDiambil }}
                    ],
                    backgroundColor: [
                        '#e76f51',
                        '#47b2e4',
                        '#18a879',
                        '#f6c85f',
                        '#37517e'
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>

@endsection

