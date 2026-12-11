
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Lost Items</title>

    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@100;400;700;900&family=Jost:wght@100;400;700;900&display=swap" rel="stylesheet">

    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">
</head>

<body class="index-page">

<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

        <a href="{{ route('home') }}" class="logo d-flex align-items-center me-auto">
            <h1 class="sitename">L&F</h1>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="{{ route('home') }}" class="active">Found Items</a></li>
                <li><a href="{{ url('/barang-hilang') }}">Lost Items</a></li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <a class="btn-getstarted"
        href="{{ session()->has('id_user') 
                ? (session('role') == 'admin' ? url('/admin/dashboard') : route('user.dashboard')) 
                : route('login') }}">
            {{ session()->has('id_user') ? 'Dashboard' : 'Login' }}
        </a>

    </div>
</header>

<main class="main">

    <div class="modal fade" id="mustLoginModal" tabindex="-1" aria-labelledby="mustLoginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 18px; overflow: hidden;">

                <div class="modal-header" style="background-color: #37517e;">
                    <h5 class="modal-title fw-bold text-white" id="mustLoginModalLabel">Akses Ditolak</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body text-center p-4">
                    <i class="bi bi-person-lock" style="font-size: 55px; color: #37517e;"></i>
                    <h4 class="mt-3 fw-bold">Anda harus login terlebih dahulu</h4>
                    <p class="text-muted mb-4">
                        Untuk melaporkan barang hilang atau barang temuan, silakan login terlebih dahulu ke akun Anda.
                    </p>

                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                            Tutup
                        </button>
                        <a href="{{ route('login') }}" class="btn text-white px-4" style="background-color: #47b2e4; border: none;">
                            Login
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <section id="hero" class="hero section dark-background">
        <div class="container">
            <div class="row gy-4">

                <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center" data-aos="zoom-out">
                    <h1>Laporkan & Temukan Barang Anda Disini</h1>
                    <p>Login untuk laporkan barang</p>

                    <div class="d-flex">
                        <a href="#portfolio" class="btn-get-started">Lihat Barang Temuan</a>

                        @if (session()->has('id_user'))
                            <a href="{{ session('role') == 'admin' ? url('/admin/dashboard') : route('user.dashboard') }}"
                            class="btn-watch-video d-flex align-items-center">
                                <i class="bi bi-box-arrow-in-right"></i>
                                <span>Laporkan & Lihat Barang Saya</span>
                            </a>
                        @else
                            <a href="#" class="btn-watch-video d-flex align-items-center"
                            data-bs-toggle="modal" data-bs-target="#mustLoginModal">
                                <i class="bi bi-box-arrow-in-right"></i>
                                <span>Laporkan Barang</span>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out" data-aos-delay="200">
                    <img src="{{ asset('assets/img/hero.png') }}" class="img-fluid animated" alt="">
                </div>

            </div>
        </div>
    </section>

    <section id="portfolio" class="portfolio section">

        <div class="container section-title" data-aos="fade-up">
            <h2>Founded Items</h2>
            <p></p>
        </div>

        <div class="container">
            <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

                
                <form action="{{ route('home') }}" method="GET" class="text-center mb-4">
                    <div class="input-group mx-auto"
                        style="max-width: 450px; border-radius: 50px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">

                        <input
                            type="text"
                            name="search"
                            class="form-control border-0"
                            placeholder="Cari barang yang kamu inginkan..."
                            value="{{ request('search') }}"
                            style="padding: 13px 22px; background: #f5f8fc;"
                        >

                        <button
                            class="btn text-white px-4"
                            type="submit"
                            style="background-color: #47b2e4; border: none;"
                        >
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>


                <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
                    <li data-filter="*" class="filter-active">All</li>
                    <li data-filter=".filter-electronics">Electronics</li>
                    <li data-filter=".filter-cards">Cards</li>
                    <li data-filter=".filter-aksesoris">Aksesoris</li>
                    <li data-filter=".filter-pakaian">Pakaian</li>
                    <li data-filter=".filter-lainya">Lainya</li>
                </ul>

                <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">

                    @forelse($barangTemuan as $row)

                        @php
                            $kategori = strtolower(trim($row->kategori));

                            if ($kategori == 'elektronik') {
                                $filterClass = 'filter-electronics';
                            } elseif ($kategori == 'kartu' || $kategori == 'dokumen') {
                                $filterClass = 'filter-cards';
                            } elseif ($kategori == 'aksesoris') {
                                $filterClass = 'filter-aksesoris';
                            } elseif ($kategori == 'pakaian') {
                                $filterClass = 'filter-pakaian';
                            } else {
                                $filterClass = 'filter-lainya';
                            }

                            $fotoAsli = $row->foto
                                ? asset('storage/' . $row->foto)
                                : asset('assets/img/no-image.png');

                            if (in_array($kategori, ['kartu', 'dokumen'])) {
                                $namaFile = basename($row->foto);
                                $fotoBlurPath = 'blurred/barang_temuan/' . $namaFile;

                                $foto = file_exists(storage_path('app/public/' . $fotoBlurPath))
                                    ? asset('storage/' . $fotoBlurPath)
                                    : $fotoAsli;
                            } else {
                                $foto = $fotoAsli;
                            }
                        @endphp

                        <div class="col-lg-3 col-6 portfolio-item isotope-item {{ $filterClass }}">
                            @php
                                $popupDescription = '
                                    <div class="popup-detail-wrap">
                                        <p class="popup-description">'
                                            . e($row->deskripsi ?: 'Tidak ada deskripsi barang.')
                                        . '</p>

                                        <a href="' . e(route('barang-temuan.detail', $row->id_temuan)) . '"
                                        class="popup-detail-button">
                                            <i class="bi bi-box-arrow-up-right"></i>
                                            Lihat Detail Barang
                                        </a>
                                    </div>
                                ';
                            @endphp
                            <img src="{{ $foto }}"
                                class="img-fluid home-item-image mobile-item-trigger"
                                alt="{{ $row->nama_barang }}"
                                data-image="{{ $foto }}"
                                data-name="{{ $row->nama_barang }}"
                                data-description="{{ $row->deskripsi ?: 'Tidak ada deskripsi barang.' }}"
                                data-detail="{{ route('barang-temuan.detail', $row->id_temuan) }}">

                            <div class="portfolio-info">
                                <h4>{{ $row->nama_barang }}</h4>
                                <p>{{ $row->deskripsi }}</p>

                                <a href="{{ $foto }}"
                                title="{{ $row->nama_barang }}"
                                data-description="{{ $popupDescription }}"
                                data-gallery="portfolio-gallery-app"
                                class="glightbox preview-link desktop-item-trigger">
                                    <i class="bi bi-zoom-in"></i>
                                </a>

                                <a href="{{ route('barang-temuan.detail', $row->id_temuan) }}"
                                title="More Details"
                                class="details-link">
                                    <i class="bi bi-link-45deg"></i>
                                </a>
                            </div>

                        </div>
                    @empty

                        <div class="col-12">
                            <div class="alert alert-warning text-center">
                                Belum ada data barang temuan.
                            </div>
                        </div>

                    @endforelse
                    

                </div>
            </div>
        </div>

    </section>

</main>
                    <!-- Mobile Item Popup -->
                    <div id="mobile-item-modal" class="mobile-item-modal" aria-hidden="true">
                        <div class="mobile-item-modal__backdrop"></div>

                        <div class="mobile-item-modal__content" role="dialog" aria-modal="true">
                            <button type="button" class="mobile-item-modal__close" aria-label="Tutup">
                                &times;
                            </button>

                            <img id="mobile-item-image" src="" alt="">

                            <div class="mobile-item-modal__body">
                                <h3 id="mobile-item-name"></h3>
                                <p id="mobile-item-description"></p>

                                <a id="mobile-item-detail" href="#">
                                    Lihat Detail Barang
                                </a>
                            </div>
                        </div>
                    </div>
<footer id="footer" class="footer">
    <div class="container copyright text-center mt-4">
        <p>© <span>Copyright</span> <strong class="px-1 sitename">Lost&Found</strong> <span>All Rights Reserved</span></p>
    </div>
</footer>

<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
</a>

<div id="preloader"></div>

<script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
<script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js') }}"></script>
<script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('assets/vendor/waypoints/noframework.waypoints.js') }}"></script>
<script src="{{ asset('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>

</body>
</html>
