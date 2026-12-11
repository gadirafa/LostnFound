
@extends('layouts.user')

@section('title', 'Barang Temuan Saya - LostnFound')
@section('page-title', 'Barang Temuan')

@section('content')

<div class="card overflow-hidden">

    <div class="card-header bg-white p-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-1" style="color: #37517e;">
                    Barang Temuan Saya
                </h5>
            </div>

            <a href="{{ route('user.barang-temuan.create') }}"
               class="btn text-white"
               style="background: #37517e;">
                <i class="bi bi-plus-lg"></i>
            </a>
        </div>
    </div>

    <div class="card-body p-0">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show m-3 mb-0" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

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
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($barangTemuan as $index => $barang)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                @if ($barang->foto)
                                    <img src="{{ asset('storage/' . $barang->foto) }}"
                                         alt="Foto {{ $barang->nama_barang }}"
                                         style="width: 65px; height: 65px; object-fit: cover; border-radius: 8px;">
                                @else
                                    <div style="width: 65px; height: 65px; background: #f1f1f1; border-radius: 8px;"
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

                            <td>
                                @if ($barang->status == 'belum_diambil')
                                    <span class="badge rounded-pill px-3 py-2"
                                          style="background: #fff5df; color: #d69b27;">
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

                            
                            <td>
                                <div class="d-flex gap-2">

                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('user.barang-temuan.edit', $barang->id_temuan) }}"
                                    class="btn btn-sm btn-warning"
                                    title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    {{-- Tombol Ubah Status --}}
                                    <button type="button"
                                            class="btn btn-sm btn-success"
                                            data-bs-toggle="modal"
                                            data-bs-target="#statusModal{{ $barang->id_temuan }}"
                                            title="Ubah Status">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>

                                    {{-- Tombol Hapus --}}
                                    <form action="{{ route('user.barang-temuan.destroy', $barang->id_temuan) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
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

                {{-- Modal Ubah Status Barang Temuan --}}
                @foreach ($barangTemuan as $barang)
                    <div class="modal fade"
                        id="statusModal{{ $barang->id_temuan }}"
                        tabindex="-1"
                        aria-hidden="true">

                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">

                                <form action="{{ route('user.barang-temuan.updateStatus', $barang->id_temuan) }}"
                                    method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold">
                                            Ubah Status Barang Temuan
                                        </h5>
                                        <button type="button" class="btn-close"
                                                data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <p>
                                            Barang: <strong>{{ $barang->nama_barang }}</strong>
                                        </p>

                                        <label class="form-label">Pilih Status</label>

                                        <select name="status" class="form-select" required>
                                            <option value="belum_diambil"
                                                {{ $barang->status == 'belum_diambil' ? 'selected' : '' }}>
                                                Belum Diambil
                                            </option>

                                            <option value="sudah_diambil"
                                                {{ $barang->status == 'sudah_diambil' ? 'selected' : '' }}>
                                                Sudah Diambil
                                            </option>
                                        </select>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">
                                            Batal
                                        </button>

                                        <button type="submit"
                                                class="btn text-white"
                                                style="background: #37517e;">
                                            Simpan Status
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
        </div>
    </div>
</div>

@endsection
