<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <title>@yield('title', 'CV Unggul Rejeki')</title>
    <style>
        :root {
            --pink-utama: #D8CCCC;
            --pink-muda: #E6DAD9;
            --pink-bg: #FFF9F9;
            --pink-tua: #8D7B7B;
            --text-dark: #4A4A4A;
            --brown-footer: #8d6e63;
        }

        body {
            background-color: #ffffff;
        }

        #loader-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 9999;
            background-color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        .loader-spinner {
            width: 50px;
            height: 50px;
            border: 5px solid var(--pink-bg);
            border-top: 5px solid var(--pink-tua);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 15px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loader-text {
            font-size: 12px;
            color: var(--pink-tua);
            font-weight: bold;
            letter-spacing: 2px;
        }

        .loader-hidden {
            opacity: 0;
            visibility: hidden;
        }

        .custom-navbar {
            background-color: var(--pink-bg) !important;
            border-bottom: 1px solid var(--pink-muda);
            padding: 10px 75px !important;
            position: sticky;
            top: 0;
            z-index: 1020; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.05); 
        }

        .navbar-brand img {
            height: 50px;
            width: 100px;
            object-fit: contain;
        }

        .search-container {
            flex-grow: 1;
            margin: 0 30px;
        }

        .search-group {
            display: flex;
            align-items: center;
            background: #fff;
            border: 1.5px solid var(--pink-utama);
            border-radius: 8px;
            padding: 2px 15px;
        }

        .search-input {
            border: none;
            width: 100%;
            padding: 6px;
            outline: none;
            font-size: 14px;
            background: transparent;
        }

        .search-button {
            background: none;
            border: none;
            padding: 0;
            color: var(--pink-utama);
            cursor: pointer;
            display: flex;
            align-items: center;
        }

        .cart-icon-btn {
            background: transparent;
            color: var(--pink-tua);
            font-size: 22px;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
            cursor: pointer;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .cart-icon-btn:hover {
            background-color: var(--pink-muda);
            color: white;
        }

        .cart-dropdown {
            position: relative;
        }

        .dropdown-menu-cart {
            display: block;
            visibility: hidden;
            opacity: 0;
            width: 320px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--pink-muda);
            text-align: center;
            transition: all 0.2s ease;
            transform: translateY(10px);
            pointer-events: none;
            z-index: 1000;
            position: absolute;
            right: 0;
            background: white;
            top: 100%;
        }

        .cart-dropdown:hover .dropdown-menu-cart {
            visibility: visible;
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }

        .btn-login {
            color: var(--pink-tua) !important;
            font-weight: 600;
            margin-right: 12px;
            border: 1.5px solid var(--pink-utama);
            padding: 6px 20px;
            border-radius: 8px;
            font-size: 14px;
            text-decoration: none !important;
        }

        .btn-register {
            background-color: var(--pink-utama);
            color: white !important;
            font-weight: 600;
            padding: 7px 20px;
            border-radius: 8px;
            font-size: 14px;
            text-decoration: none !important;
        }

        .main-content {
            padding: 25px 75px;
            min-height: 60vh;
        }

        footer {
            background-color: #2d2d2d;
            color: #e0e0e0;
            padding-top: 60px;
        }

        footer h5 {
            color: #ffffff;
            font-weight: 700;
            margin-bottom: 25px;
            font-size: 16px;
        }

        footer a {
            color: #b0b0b0;
            text-decoration: none;
            transition: 0.3s;
            display: block;
            margin-bottom: 12px;
            font-size: 14px;
        }

        footer a:hover {
            color: var(--brown-footer);
            padding-left: 5px;
            text-decoration: none;
        }

        .footer-social .bi {
            font-size: 1.5rem;
            margin-right: 15px;
            color: var(--brown-footer);
        }

        .footer-bottom {
            background-color: #222222;
            padding: 20px 0;
            margin-top: 50px;
        }
        
        .text-brown {
            color: var(--brown-footer);
        }

        .whatsapp-float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 40px;
            right: 40px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
            z-index: 1030;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none !important;
            transition: all 0.3s ease;
        }

        .whatsapp-float:hover {
            background-color: #128c7e;
            color: #fff;
            transform: scale(1.1);
        }
    </style>
</head>

<body>
    <div id="loader-wrapper">
        <div class="loader-spinner"></div>
        <div class="loader-text">MEMUAT KEAMANAN ANDA...</div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-light custom-navbar">
        <div class="container-fluid d-flex align-items-center p-0">
            <a class="navbar-brand" href="/">
                <img src="/storage/images/logo-rbg4.png" alt="Logo">
            </a>

            <div class="search-container">
                <form action="/search" method="GET">
                    <div class="search-group">
                        <button type="submit" class="search-button">
                            <i class="bi bi-search"></i>
                        </button>
                        <input type="text" name="keywords" class="search-input" placeholder="Cari brankas unggulan..." value="{{ request('query') }}">
                    </div>
                </form>
            </div>

            <div class="d-flex align-items-center">
                <div class="dropdown cart-dropdown">
                    <div onclick="window.location.href='/login';" class="cart-icon-btn">
                        <i class="bi bi-cart"></i>
                    </div>
                    <div class="dropdown-menu dropdown-menu-right dropdown-menu-cart">
                        <img src="/storage/images/keranjang-kosong.png" alt="Kosong" class="cart-empty-img" style="width:100px;">
                        <h6 class="font-weight-bold">Wah, keranjang belanjamu kosong</h6>
                        <p class="text-muted small">Yuk, isi dengan barang-barang impianmu!</p>
                        <a href="/" class="btn btn-sm btn-outline-secondary">Mulai Belanja</a>
                    </div>
                </div>

                <div style="width: 1px; height: 20px; background: var(--pink-muda); margin-right: 20px;"></div>

                <a href="/login" class="btn btn-login">Masuk</a>
                <a href="/register" class="btn btn-register">Daftar</a>
            </div>
        </div>
    </nav>

    <div class="main-content">
        @yield('content')
    </div>

    <footer>
        <div class="container-fluid" style="padding: 0 75px;">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5 class="text-uppercase">CV UNGGUL REJEKI</h5>
                    <p class="small text-muted mb-4">Penyedia solusi keamanan brankas terpercaya dengan standar kualitas internasional untuk melindungi aset berharga Anda.</p>
                    <div class="footer-social">
                        <a href="#" class="d-inline"><i class="bi bi-facebook"></i></a>
                        <a href="https://www.instagram.com/omahebrankassemarang/" class="d-inline" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="#" class="d-inline"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4 mb-4 mb-lg-0">
                    <h5>KOLEKSI</h5>
                    <a href="#">Brankas Rumah</a>
                    <a href="#">Brankas Kantor</a>
                    <a href="#">Pintu Khazanah</a>
                    <a href="#">Smart Lock</a>
                </div>
                <div class="col-lg-2 col-md-4 mb-4 mb-lg-0">
                    <h5>BANTUAN</h5>
                    <a href="#">Cara Pemesanan</a>
                    <a href="#">Pengiriman</a>
                    <a href="#">Garansi Produk</a>
                    <a href="#">Layanan Servis</a>
                </div>
                <div class="col-lg-4 col-md-4">
                    <h5>KONTAK KAMI</h5>
                    <p class="small mb-2"><i class="bi bi-geo-alt me-2 text-brown"></i> Jl. Raya Keamanan No. 123, Jakarta</p>
                    <p class="small mb-2"><i class="bi bi-envelope me-2 text-brown"></i> info@unggulrejeki.com</p>
                    <p class="small mb-2"><i class="bi bi-telephone me-2 text-brown"></i> (021) 555-0123</p>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container text-center">
                <p class="small mb-0">&copy; CV Unggul Rejeki 2026</p>
            </div>
        </div>
    </footer>

    <a href="https://wa.me/6281234567890" class="whatsapp-float" target="_blank">
        <i class="bi bi-whatsapp"></i>
    </a>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>
    <script>
        window.addEventListener('load', function() {
            const loader = document.getElementById('loader-wrapper');
            loader.classList.add('loader-hidden');
            setTimeout(() => { loader.style.display = 'none'; }, 500);
        });
    </script>
</body>

</html>