<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <title>Login</title>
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
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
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
            position: relative;
            z-index: 1020;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .navbar-brand img {
            height: 50px;
            width: 100px;
            object-fit: contain;
        }

        .login-title-header {
            font-size: 24px;
            color: var(--text-dark);
            margin-left: 15px;
            padding-left: 15px;
            border-left: 1px solid var(--pink-utama);
        }

        .login-section {
            background-color: var(--pink-tua);
            min-height: 85vh;
            display: flex;
            align-items: center;
            padding: 80px 0;
        }

        .login-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            padding: 45px;
            width: 100%;
            max-width: 450px;
            margin-left: auto;
            transition: transform 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
        }

        .form-group-custom {
            position: relative;
            margin-bottom: 20px;
        }

        .form-control-custom {
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 15px 15px 15px 45px;
            font-size: 14px;
            height: auto;
            transition: all 0.3s ease;
        }

        .form-control-custom:focus {
            border-color: var(--pink-utama);
            box-shadow: 0 0 0 0.2rem rgba(216, 204, 204, 0.25);
            outline: none;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--pink-tua);
            font-size: 18px;
            z-index: 10;
        }

        .btn-submit-login {
            background-color: var(--pink-utama);
            color: white;
            border: none;
            width: 100%;
            padding: 14px;
            border-radius: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-submit-login:hover {
            background-color: #c5b6b6;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .forgot-link {
            font-size: 13px;
            color: var(--pink-tua);
            text-decoration: none;
            font-weight: 500;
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
    </style>
</head>

<body>
    <div id="loader-wrapper">
        <div class="loader-spinner"></div>
        <div class="loader-text">MEMUAT KEAMANAN ANDA...</div>
    </div>

    <nav class="navbar navbar-expand-lg navbar-light custom-navbar">
        <div class="container-fluid d-flex align-items-center p-0">
            <a class="navbar-brand d-flex align-items-center" href="/">
                <img src="/storage/images/logo-rbg4.png" alt="Logo">
                <span class="login-title-header">Log In</span>
            </a>
        </div>
    </nav>

    <div class="login-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-7 d-none d-md-block text-center">
                    <img src="/storage/images/logo-rbg4.png" alt="Banner" style="width: 350px; height: auto;">
                    <div class="mt-4 text-white">
                        <h2 class="font-weight-bold">Solusi Keamanan Terpercaya</h2>
                        <p class="lead">Melindungi aset berharga Anda dengan standar internasional.</p>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="login-card">
                        <div class="mb-4">
                            <h3 class="font-weight-bold" style="color: var(--text-dark);">Log In</h3>
                            <!-- <p class="text-muted small">Akses akun CV Unggul Rejeki Anda</p> -->
                        </div>

                        <form action="#" method="POST">
                            <div class="form-group-custom">
                                <i class="bi bi-person input-icon"></i>
                                <input type="text" class="form-control form-control-custom"
                                    placeholder="Username / Email" required>
                            </div>

                            <div class="form-group-custom">
                                <i class="bi bi-lock input-icon"></i>
                                <input type="password" class="form-control form-control-custom" placeholder="Password"
                                    required>
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="remCheck">
                                    <label class="custom-control-label small text-muted" for="remCheck">Ingat
                                        Saya</label>
                                </div>
                                <a href="#" class="forgot-link">Lupa Password?</a>
                            </div>

                            <button type="submit" class="btn-submit-login">Masuk Akun</button>

                            <div class="text-center mt-4" style="font-size: 14px; color: #888;">
                                Belum punya akun? <a href="/daftar"
                                    style="color: var(--pink-tua); font-weight: bold; text-decoration: none;">Daftar
                                    Sekarang</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="container-fluid" style="padding: 0 75px;">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5 class="text-uppercase">CV UNGGUL REJEKI</h5>
                    <p class="small text-muted mb-4">Penyedia solusi keamanan brankas terpercaya dengan standar kualitas
                        internasional untuk melindungi aset berharga Anda.</p>
                    <div class="footer-social">
                        <a href="#" class="d-inline"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="d-inline"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="d-inline"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <h5>KONTAK KAMI</h5>
                    <p class="small mb-2"><i class="bi bi-geo-alt me-2 text-brown"></i> Jl. Raya Keamanan No. 123,
                        Jakarta</p>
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

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js"></script>
    <script>
        window.addEventListener('load', function () {
            const loader = document.getElementById('loader-wrapper');
            loader.classList.add('loader-hidden');
            setTimeout(() => { loader.style.display = 'none'; }, 500);
        });
    </script>
</body>

</html>