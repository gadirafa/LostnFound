<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BarangHilangController;
use App\Http\Controllers\BarangTemuanDetailController;
use App\Http\Controllers\BarangHilangDetailController;
use App\Http\Middleware\UserMiddleware;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\BarangHilangUserController;
use App\Http\Controllers\BarangTemuanUserController;
use App\Http\Middleware\AdminMiddleware;



Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/barang-hilang', [BarangHilangController::class, 'index'])->name('barang-hilang');

Route::get('/barang-temuan-detail/{id}', [BarangTemuanDetailController::class, 'detail'])->name('barang-temuan.detail');

Route::get('/barang-hilang-detail/{id}', [BarangHilangDetailController::class, 'detail'])->name('barang-hilang.detail');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::post('/register', [AuthController::class, 'register'])->name('register.process');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(UserMiddleware::class)->group(function () {

    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');

    // CRUD Barang Hilang
    Route::get('/user/barang-hilang', [BarangHilangUserController::class, 'index'])
        ->name('user.barang-hilang.index');

    Route::get('/user/barang-hilang/tambah', [BarangHilangUserController::class, 'create'])
        ->name('user.barang-hilang.create');

    Route::post('/user/barang-hilang', [BarangHilangUserController::class, 'store'])
        ->name('user.barang-hilang.store');

    Route::get('/user/barang-hilang/{id}/edit', [BarangHilangUserController::class, 'edit'])
    ->name('user.barang-hilang.edit');

    Route::put('/user/barang-hilang/{id}', [BarangHilangUserController::class, 'update'])
    ->name('user.barang-hilang.update');

    Route::patch('/user/barang-hilang/{id}/status', [BarangHilangUserController::class, 'updateStatus'])
    ->name('user.barang-hilang.updateStatus');

    Route::delete('/user/barang-hilang/{id}', [BarangHilangUserController::class, 'destroy'])
    ->name('user.barang-hilang.destroy');

    // CRUD Barang Temuan
    Route::get('/user/barang-temuan', [BarangTemuanUserController::class, 'index'])
        ->name('user.barang-temuan.index');

    Route::get('/user/barang-temuan/tambah', [BarangTemuanUserController::class, 'create'])
        ->name('user.barang-temuan.create');

    Route::post('/user/barang-temuan', [BarangTemuanUserController::class, 'store'])
        ->name('user.barang-temuan.store');

    Route::get('/user/barang-temuan/{id}/edit', [BarangTemuanUserController::class, 'edit'])
        ->name('user.barang-temuan.edit');

    Route::put('/user/barang-temuan/{id}', [BarangTemuanUserController::class, 'update'])
        ->name('user.barang-temuan.update');

    Route::patch('/user/barang-temuan/{id}/status', [BarangTemuanUserController::class, 'updateStatus'])
        ->name('user.barang-temuan.updateStatus');

    Route::delete('/user/barang-temuan/{id}', [BarangTemuanUserController::class, 'destroy'])
        ->name('user.barang-temuan.destroy');
    
});

Route::middleware(AdminMiddleware::class)->group(function () {

    
    Route::get('/admin/dashboard', function () {

        $totalUser = DB::table('users')
            ->where('role', 'user')
            ->count();

        $totalHilang = DB::table('barang_hilang')->count();

        $totalTemuan = DB::table('barang_temuan')->count();

        $totalLaporan = $totalHilang + $totalTemuan;


        // Statistik status barang temuan
        $temuanBelumDiambil = DB::table('barang_temuan')
            ->where('status', 'belum_diambil')
            ->count();

        $temuanSudahDiambil = DB::table('barang_temuan')
            ->where('status', 'sudah_diambil')
            ->count();

        // Statistik status barang hilang
        $barangMasihHilang = DB::table('barang_hilang')
            ->where('status', 'hilang')
            ->count();

        $barangDitemukan = DB::table('barang_hilang')
            ->where('status', 'ditemukan')
            ->count();

        $barangSelesai = DB::table('barang_hilang')
            ->where('status', 'selesai')
            ->count();

        // Menggabungkan laporan barang hilang dan barang temuan
        $laporanBarang = DB::table('barang_hilang')
            ->select('nama_barang')
            ->unionAll(
                DB::table('barang_temuan')->select('nama_barang')
            );

        // Menghitung barang yang paling sering dilaporkan
        $barangPopuler = DB::query()
            ->fromSub($laporanBarang, 'laporan')
            ->selectRaw('MIN(nama_barang) as nama_barang, COUNT(*) as total')
            ->whereNotNull('nama_barang')
            ->whereRaw("TRIM(nama_barang) <> ''")
            ->groupByRaw('LOWER(TRIM(nama_barang))')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        
        return view('admin.dashboard', compact(
            'totalUser',
            'totalHilang',
            'totalTemuan',
            'totalLaporan',
            'barangPopuler',
            'temuanBelumDiambil',
            'temuanSudahDiambil',
            'barangMasihHilang',
            'barangDitemukan',
            'barangSelesai'
        ));

    })->name('admin.dashboard');


    // DATA PENGGUNA ADMIN
    Route::get('/admin/pengguna', function () {
        $search = request('search');

        $pengguna = DB::table('users')
            ->where('role', 'user')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('kontak', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengguna.index', compact(
            'pengguna',
            'search'
        ));
    })->name('admin.pengguna.index');

    Route::get('/admin/barang-hilang', function () {
        $search = request('search');

        $barangHilang = DB::table('barang_hilang')
            ->join('users', 'barang_hilang.id_user', '=', 'users.id_user')
            ->select(
                'barang_hilang.*',
                'users.nama as nama_pelapor'
            )
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('barang_hilang.nama_barang', 'like', "%{$search}%")
                    ->orWhere('barang_hilang.kategori', 'like', "%{$search}%")
                    ->orWhere('barang_hilang.lokasi_hilang', 'like', "%{$search}%")
                    ->orWhere('barang_hilang.status', 'like', "%{$search}%")
                    ->orWhere('users.nama', 'like', "%{$search}%");
                });
            })
            ->orderBy('barang_hilang.created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.barang-hilang.index', compact(
            'barangHilang',
            'search'
        ));
    })->name('admin.barang-hilang.index');

    Route::get('/admin/barang-temuan', function () {
        $search = request('search');

        $barangTemuan = DB::table('barang_temuan')
            ->join('users', 'barang_temuan.id_user', '=', 'users.id_user')
            ->select(
                'barang_temuan.*',
                'users.nama as nama_pelapor'
            )
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('barang_temuan.nama_barang', 'like', "%{$search}%")
                    ->orWhere('barang_temuan.kategori', 'like', "%{$search}%")
                    ->orWhere('barang_temuan.lokasi_temuan', 'like', "%{$search}%")
                    ->orWhere('barang_temuan.status', 'like', "%{$search}%")
                    ->orWhere('users.nama', 'like', "%{$search}%");
                });
            })
            ->orderBy('barang_temuan.created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.barang-temuan.index', compact(
            'barangTemuan',
            'search'
        ));
    })->name('admin.barang-temuan.index');

});

