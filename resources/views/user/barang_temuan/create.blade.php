
@extends('layouts.user')

@section('title', 'Tambah Barang Temuan - LostnFound')
@section('page-title', 'Tambah Temuan')

@section('content')

<div class="card">
    <div class="card-header bg-white p-4">
        <h5 class="fw-bold mb-1" style="color: #37517e;">
            Form Laporan Barang Temuan
        </h5>
        <small class="text-muted">
            Lengkapi informasi barang yang ditemukan.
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

        <form action="{{ route('user.barang-temuan.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Barang</label>
                <input type="text" name="nama_barang"
                       class="form-control"
                       value="{{ old('nama_barang') }}"
                       placeholder="Contoh: Dompet hitam" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="">Pilih kategori</option>
                    @foreach (['elektronik', 'kartu', 'dokumen', 'aksesoris', 'pakaian', 'lainnya'] as $kategori)
                        <option value="{{ $kategori }}"
                            {{ old('kategori') == $kategori ? 'selected' : '' }}>
                            {{ ucfirst($kategori) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="deskripsi" class="form-control"
                          rows="4"
                          placeholder="Jelaskan ciri-ciri barang yang ditemukan..."
                          required>{{ old('deskripsi') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Foto Barang</label>
                <input type="file" name="foto"
                       class="form-control"
                       accept=".jpg,.jpeg,.png" required>
                <small class="text-muted">Format JPG, JPEG, PNG. Maksimal 2 MB.</small>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Tanggal Temuan</label>
                <input type="date" name="tanggal_temuan"
                       class="form-control"
                       value="{{ old('tanggal_temuan') }}" required>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Lokasi Temuan</label>
                <input type="text" name="lokasi_temuan"
                       class="form-control"
                       value="{{ old('lokasi_temuan') }}"
                       placeholder="Contoh: Gedung Tokong Nanas" required>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('user.barang-temuan.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

                <button type="submit" class="btn text-white"
                        style="background: #37517e;">
                    Simpan Laporan
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
