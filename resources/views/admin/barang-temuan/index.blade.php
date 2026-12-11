
@extends('layouts.admin')

@section('content')

<div class="card overflow-hidden">

    {{-- Header --}}
    <div class="card-header bg-white p-4">
        <div>
            <h5 class="fw-bold mb-1" style="color: #37517e;">
                Data Barang Temuan
            </h5>
            <p class="text-muted mb-0">
                Daftar laporan barang temuan dari pengguna
            </p>
        </div>
    </div>

    <div class="card-body p-0">

        {{-- Search --}}
        <div class="p-4 pb-3">
            <form action="{{ route('admin.barang-temuan.index') }}" method="GET">
                <div class="row">
                    <div class="col-md-6">
                        <div class="input-group">
                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Cari nama barang, kategori, lokasi, status, atau pelapor..."
                                value="{{ $search }}"
                            >

                            <button type="submit" class="btn text-white"
                                style="background: #37517e;">
                                <i class="bi bi-search"></i> Cari
                            </button>

                            <a href="{{ route('admin.barang-temuan.index') }}"
                                class="btn btn-secondary">
                                Reset
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- Tabel --}}
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th>Lokasi</th>
                        <th>Tanggal Temuan</th>
                        <th>Pelapor</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($barangTemuan as $index => $barang)
                        <tr>
                            <td>{{ $barangTemuan->firstItem() + $index }}</td>

                            {{-- Foto --}}
                            <td>
                                @if ($barang->foto)
                                    <img
                                        src="{{ asset('storage/' . $barang->foto) }}"
                                        alt="Foto {{ $barang->nama_barang }}"
                                        style="width: 65px; height: 65px; object-fit: cover; border-radius: 8px;"
                                    >
                                @else
                                    <div
                                        style="width: 65px; height: 65px; background: #f1f1f1; border-radius: 8px;"
                                        class="d-flex align-items-center justify-content-center">
                                        <i class="bi bi-image text-secondary fs-4"></i>
                                    </div>
                                @endif
                            </td>

                            <td>{{ $barang->nama_barang }}</td>

                            <td>{{ $barang->kategori }}</td>

                            <td style="min-width: 200px;">
                                {{ $barang->deskripsi }}
                            </td>

                            <td>{{ $barang->lokasi_temuan }}</td>

                            <td>{{ $barang->tanggal_temuan }}</td>

                            <td>{{ $barang->nama_pelapor }}</td>

                            {{-- Status --}}
                            <td>
                                @if ($barang->status == 'belum_diambil')
                                    <span class="badge rounded-pill px-3 py-2"
                                        style="background: #fff0f0; color: #dc5555;">
                                        Belum Diambil
                                    </span>

                                @elseif ($barang->status == 'sudah_diambil')
                                    <span class="badge rounded-pill px-3 py-2"
                                        style="background: #e8f8f1; color: #18a879;">
                                        Sudah Diambil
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
                            <td colspan="9" class="text-center py-5">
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

        {{-- Pagination --}}
        <div class="p-3">
            {{ $barangTemuan->links('pagination::bootstrap-5') }}
        </div>

    </div>
</div>

@endsection
