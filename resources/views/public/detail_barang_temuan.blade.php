
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>{{ $barang->nama_barang }} - Found Item Details</title>
    <meta name="description" content="Detail barang temuan Lost & Found">

    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.googleapis.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Jost:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">

    <style>
        .item-detail-section {
            padding: 80px 0 60px;
        }
        .page-title {
             padding-top: 100px !important;
        }

        .item-image-card,
        .item-info-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .item-image-wrapper {
            width: 100%;
            height: 420px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .item-image-wrapper img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            border-radius: 12px;
        }

        .item-info-card {
            padding: 28px;
            height: 100%;
        }

        .item-title {
            font-size: 28px;
            font-weight: 700;
            color: #37517e;
            margin-bottom: 20px;
        }

        .detail-list {
            list-style: none;
            padding: 0;
            margin: 0 0 20px 0;
        }

        .detail-list li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 10px 0;
            border-bottom: 1px solid #f1f1f1;
            font-size: 15px;
        }

        .detail-list li:last-child {
            border-bottom: none;
        }

        .detail-label {
            min-width: 140px;
            font-weight: 700;
            color: #37517e;
        }

        .detail-value {
            color: #444;
            flex: 1;
            word-break: break-word;
        }

        .desc-box {
            margin-top: 25px;
            padding: 18px;
            background: #f8f9fa;
            border-radius: 14px;
            border-left: 4px solid #47b2e4;
        }

        .desc-box h4 {
            font-size: 18px;
            margin-bottom: 10px;
            color: #37517e;
            font-weight: 700;
        }

        .desc-box p {
            margin: 0;
            color: #555;
            line-height: 1.8;
            white-space: pre-line;
        }

        .action-buttons {
            margin-top: 25px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-wa {
            background: #25D366;
            color: #fff;
            border: none;
            padding: 12px 22px;
            border-radius: 50px;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
        }

        .btn-wa:hover {
            background: #1ebe5d;
            color: #fff;
            transform: translateY(-2px);
        }

        .btn-back {
            background: #37517e;
            color: #fff;
            border: none;
            padding: 12px 22px;
            border-radius: 50px;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
        }

        .btn-back:hover {
            background: #2d4368;
            color: #fff;
            transform: translateY(-2px);
        }

        .badge-status {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            background: #e8f7ee;
            color: #198754;
        }

        @media (max-width: 991px) {
            .item-image-wrapper {
                height: 320px;
            }

            .item-title {
                font-size: 24px;
            }

            .detail-label {
                min-width: 120px;
            }
        }

        @media (max-width: 575px) {
            .item-image-wrapper {
                height: 260px;
            }

            .item-info-card {
                padding: 20px;
            }

            .detail-list li {
                flex-direction: column;
                gap: 4px;
            }

            .detail-label {
                min-width: auto;
            }
        }
    </style>
</head>

<body class="portfolio-details-page">

<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

        <a href="{{ route('home') }}" class="logo d-flex align-items-center me-auto">
            <h1 class="sitename">L&F</h1>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="{{ route('home') }}" class="active">Found Items</a></li>
                <li><a href="{{ route('barang-hilang') }}">Lost Items</a></li>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>

        <a class="btn-getstarted" href="{{ route('login') }}">Login</a>

    </div>
</header>

<main class="main">

    <div class="page-title" data-aos="fade">
        <div class="container">
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('home') }}">Found Items</a></li>
                    <li class="current">Detail Barang</li>
                </ol>
            </nav>
            <h1>Found Item Details</h1>
        </div>
    </div>

    <section class="item-detail-section">
        <div class="container" data-aos="fade-up">

            <div class="row g-4 align-items-start">

                <div class="col-lg-6">
                    <div class="item-image-card">
                        <div class="item-image-wrapper">

                            @php
                            $foto = asset('assets/img/no-image.png');

                            if (!empty($barang->foto)) {
                                $fotoAsli = 'storage/' . $barang->foto;

                                $namaFile = basename($barang->foto);
                                $fotoBlur = 'storage/blurred/barang_temuan/' . $namaFile;

                                if (in_array(strtolower($barang->kategori), ['kartu', 'dokumen'])) {
                                    if (file_exists(public_path($fotoBlur))) {
                                        $foto = asset($fotoBlur);
                                    }
                                } else {
                                    if (file_exists(public_path($fotoAsli))) {
                                        $foto = asset($fotoAsli);
                                    }
                                }
                            }
                            @endphp

                            <img src="{{ $foto }}" alt="{{ $barang->nama_barang }}">

                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="item-info-card">

                        <h2 class="item-title">{{ $barang->nama_barang }}</h2>

                        <ul class="detail-list">

                            <li>
                                <span class="detail-label">Kategori</span>
                                <span class="detail-value">{{ $barang->kategori }}</span>
                            </li>

                            <li>
                                <span class="detail-label">Lokasi Temuan</span>
                                <span class="detail-value">{{ $barang->lokasi_temuan }}</span>
                            </li>

                            <li>
                                <span class="detail-label">Tanggal Temuan</span>
                                <span class="detail-value">{{ $barang->tanggal_temuan }}</span>
                            </li>

                            <li>
                                <span class="detail-label">Status</span>
                                <span class="detail-value">
                                    <span class="badge-status">
                                        {{ $barang->status ?: '-' }}
                                    </span>
                                </span>
                            </li>

                            <li>
                                <span class="detail-label">Pelapor</span>
                                <span class="detail-value">
                                    {{ $barang->user->nama ?? '-' }}
                                </span>
                            </li>

                            <li>
                                <span class="detail-label">Kontak</span>
                                <span class="detail-value">
                                    {{ $barang->user->kontak ?? '-' }}
                                </span>
                            </li>
                            <li>
                                <span class="detail-label">Deskripsi Barang</span>
                                <span class="detail-value">
                                    {{ $barang->deskripsi ?: 'Belum ada deskripsi untuk barang ini.' }}
                                </span>
                            </li>
                        </ul>

                        

                        <div class="action-buttons">

                            @if(!empty($linkWa))
                                <a href="{{ $linkWa }}" target="_blank" rel="noopener noreferrer" class="btn-wa">
                                    <i class="bi bi-whatsapp"></i> Hubungi via WhatsApp
                                </a>
                            @endif

                            <a href="{{ route('home') }}" class="btn-back">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>

                        </div>

                    </div>
                </div>

            </div>

        </div>
    </section>

</main>

<footer id="footer" class="footer">
    <div class="container copyright text-center mt-4">
        <p>© <span>Copyright</span> <strong class="px-1 sitename">Lost & Found</strong> <span>All Rights Reserved</span></p>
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
