
@extends('layouts.admin')

@section('title', 'Data Pengguna - LostnFound')
@section('page-title', 'Data Pengguna')

@section('content')

<div class="card overflow-hidden">

    <!-- HEADER -->
    <div class="card-header bg-white p-4">
        <h5 class="fw-bold mb-1" style="color: #37517e;">
            Data Pengguna
        </h5>
        <p class="text-muted small mb-0">
            Daftar seluruh pengguna yang terdaftar di LostnFound.
        </p>
    </div>

    <div class="card-body p-0">

        <!-- SEARCH -->
        <div class="p-3">
            <form action="{{ route('admin.pengguna.index') }}"
                  method="GET">

                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>

                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari nama, email, atau kontak..."
                           value="{{ $search }}">

                    <button type="submit"
                            class="btn text-white"
                            style="background: #37517e;">
                        Cari
                    </button>

                    @if ($search)
                        <a href="{{ route('admin.pengguna.index') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    @endif
                </div>

            </form>
        </div>

        <!-- TABEL -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th>Kontak</th>
                        <th>Role</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pengguna as $index => $user)
                        <tr>
                            <td>
                                {{ $pengguna->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $user->nama }}
                                </div>
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>{{ $user->kontak }}</td>

                            <td>
                                <span class="badge rounded-pill px-3 py-2"
                                      style="background: #e8f4ff; color: #3585c5;">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-people fs-1 text-secondary"></i>

                                <p class="text-muted mt-2 mb-0">
                                    @if ($search)
                                        Pengguna tidak ditemukan.
                                    @else
                                        Belum ada pengguna terdaftar.
                                    @endif
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <!-- PAGINATION -->
        @if ($pengguna->hasPages())
            <div class="p-3">
                {{ $pengguna->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>
</div>

@endsection
