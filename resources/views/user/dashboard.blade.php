
@extends('layouts.user')

@section('title', 'Dashboard User - LostnFound')
@section('page-title', 'Dashboard')

@section('content')

    <!-- WELCOME -->
    <div class="mb-4">
        <h3 class="fw-bold mb-2">
            Halo, {{ session('nama', 'User') }} 👋
        </h3>
        <p class="mb-0">
            Selamat datang kembali! Berikut ringkasan laporan barang kamu.
        </p>
    </div>

    <!-- STATISTIK -->
    <div class="row g-4 mb-4">

        <div class="col-md-6">
            <div class="card p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2 small fw-semibold">
                            TOTAL BARANG HILANG
                        </p>
                        <h2 class="fw-bold mb-0" style="color: #37517e;">
                            {{ $totalHilang }}
                        </h2>
                        <small class="text-muted">Laporan yang kamu buat</small>
                    </div>

                    <a href="{{ route('user.barang-hilang.create') }}"
                    class="rounded-3 d-flex align-items-center justify-content-center text-decoration-none"
                    style="background: #37517e; width: 80px; height: 80px; color: white;">
                        <i class="bi bi-plus-lg fs-2"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-2 small fw-semibold">
                            TOTAL BARANG TEMUAN
                        </p>
                        <h2 class="fw-bold mb-0" style="color: #37517e;">
                            {{ $totalTemuan }}
                        </h2>
                        <small class="text-muted">Laporan yang kamu buat</small>
                    </div>

                   <a href="{{ route('user.barang-temuan.create') }}"
                    class="rounded-3 d-flex align-items-center justify-content-center text-decoration-none"
                    style="background: #37517e; width: 80px; height: 80px; color: white;">
                        <i class="bi bi-plus-lg fs-2"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>

    <!-- TABEL BARANG HILANG -->
    <div class="card mb-4 overflow-hidden">

        <div class="card-header bg-white p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #37517e;">
                        Barang Hilang Saya
                    </h5>
                    <small class="text-muted">
                        Riwayat laporan barang hilang kamu
                    </small>
                </div>

           <a href="{{ route('user.barang-hilang.index') }}"
            class="btn btn-sm rounded-pill px-3 py-2 text-decoration-none dashboard-detail-btn"
            style="background: #37517e; color: white;">
                <i class="bi bi-eye me-1"></i>
                <span class="detail-text">Lihat Detail</span>
            </a>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <colgroup>
                        <col style="width: 8%;">
                        <col style="width: 22%;">
                        <col style="width: 16%;">
                        <col style="width: 14%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                    </colgroup>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Tanggal Hilang</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($barangHilang as $index => $barang)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $barang->nama_barang }}</td>
                                <td>{{ $barang->kategori }}</td>
                                <td>{{ $barang->lokasi_hilang }}</td>
                                <td>{{ $barang->tanggal_hilang }}</td>
                                <td>
                                    @if ($barang->status == 'hilang')
                                        <span class="badge rounded-pill px-3 py-2"
                                            style="background: #fff0f0; color: #dc5555;">
                                            Hilang
                                        </span>
                                    @elseif ($barang->status == 'ditemukan')
                                        <span class="badge rounded-pill px-3 py-2"
                                            style="background: #e8f4ff; color: #3585c5;">
                                            Ditemukan
                                        </span>
                                    @elseif ($barang->status == 'selesai')
                                        <span class="badge rounded-pill px-3 py-2"
                                            style="background: #e8f8f1; color: #18a879;">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($barang->status) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-inbox fs-1 text-secondary"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        Belum ada laporan barang hilang.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- TABEL BARANG TEMUAN -->
    <div class="card mb-4 overflow-hidden">

        <div class="card-header bg-white p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="fw-bold mb-1" style="color: #37517e;">
                        Barang Temuan Saya
                    </h5>
                    <small class="text-muted">
                        Riwayat laporan barang temuan kamu
                    </small>
                </div>

                <a href="{{ route('user.barang-temuan.index') }}"
                class="btn btn-sm rounded-pill px-3 py-2 text-decoration-none dashboard-detail-btn"
                style="background: #37517e; color: white;">
                    <i class="bi bi-eye me-1"></i>
                    <span class="detail-text">Lihat Detail</span>
                </a>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <colgroup>
                        <col style="width: 8%;">
                        <col style="width: 22%;">
                        <col style="width: 16%;">
                        <col style="width: 14%;">
                        <col style="width: 20%;">
                        <col style="width: 20%;">
                    </colgroup>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Tanggal Temuan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse ($barangTemuan as $index => $barang)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $barang->nama_barang }}</td>
                            <td>{{ $barang->kategori }}</td>
                            <td>{{ $barang->lokasi_temuan }}</td>
                            <td>{{ $barang->tanggal_temuan }}</td>
                            <td>
                                @if ($barang->status == 'belum_diambil')
                                    <span class="badge rounded-pill px-3 py-2"
                                        style="background: #fff4df; color: #d99a24;">
                                        Belum Diambil
                                    </span>
                                @elseif ($barang->status == 'sudah_diambil')
                                    <span class="badge rounded-pill px-3 py-2"
                                        style="background: #e8f8f1; color: #18a879;">
                                        Sudah Diambil
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Belum Diketahui
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-secondary"></i>
                                <p class="text-muted mt-2 mb-0">
                                    Belum ada laporan barang temuan.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                </table>
            </div>
        </div>

    </div>
    

@endsection

