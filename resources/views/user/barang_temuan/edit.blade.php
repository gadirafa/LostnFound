
@extends('layouts.user')

@section('title', 'Edit Barang Temuan - LostnFound')
@section('page-title', 'Edit Temuan')

@section('content')

<div class="card">
    <div class="card-header bg-white p-4">
        <h5 class="fw-bold mb-1" style="color: #37517e;">
            Edit Laporan Barang Temuan
        </h5>
        <small class="text-muted">
            Perbarui informasi barang yang kamu temukan.
        </small>
    </div>

    <div class="card-body p-4">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('user.barang-temuan.update', $barang->id_temuan) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Barang</label>
                <input type="text" name="nama_barang"
                       class="form-control"
                       value="{{ old('nama_barang', $barang->nama_barang) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="">Pilih kategori</option>

                    @foreach (['elektronik', 'kartu', 'dokumen', 'aksesoris', 'pakaian', 'lainnya'] as $kategori)
                        <option value="{{ $kategori }}"
                            {{ old('kategori', $barang->kategori) == $kategori ? 'selected' : '' }}>
                            {{ ucfirst($kategori) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="deskripsi" class="form-control"
                          rows="4" required>{{ old('deskripsi', $barang->deskripsi) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Foto Barang</label>

                @if ($barang->foto)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $barang->foto) }}"
                             alt="Foto barang"
                             style="width: 130px; height: 100px; object-fit: cover;"
                             class="rounded">
                    </div>
                @endif

                <input type="file" name="foto"
                       class="form-control"
                       accept=".jpg,.jpeg,.png">

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Tanggal Temuan</label>
                <input type="date" name="tanggal_temuan"
                       class="form-control"
                       value="{{ old('tanggal_temuan', $barang->tanggal_temuan) }}"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Lokasi Temuan</label>
                <input type="text" name="lokasi_temuan"
                       class="form-control"
                       value="{{ old('lokasi_temuan', $barang->lokasi_temuan) }}"
                       required>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('user.barang-temuan.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

                <button type="submit" class="btn text-white"
                        style="background: #37517e;">
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
