@extends('Guest.layouts.main')
@section('title', 'CV Unggul Rejeki | Brankas dan Safety Box Terpercaya')

@section('content')
    <style>
        :root {
            --pink-utama: #8d6e63;
            --pink-tua: #5d4037;
            --pink-bg: #efebe9;
            --pink-muda: #d7ccc8;
            --text-dark: #3e2723;
        }

        body {
            background-color: #f5f5f5;
            font-family: 'Inter', 'Segoe UI', sans-serif;
        }

        .category-icon {
            width: 80px;
            height: 80px;
            background-color: #ffffff;
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--pink-utama);
            transition: all 0.3s ease;
            border: 1px solid #f0f0f0;
        }

        .category-card:hover .category-icon {
            background-color: var(--pink-utama);
            color: white;
            transform: translateY(-5px);
        }

        .product-section-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 1px 12px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,0,0,0.03);
            margin-bottom: 25px;
            position: relative;
        }

        .slider-container {
            position: relative;
        }

        .swiper-button-next,
        .swiper-button-prev {
            background-color: #ffffff !important;
            width: 40px !important;
            height: 40px !important;
            border-radius: 50% !important;
            box-shadow: 0 1px 12px 0 rgba(0,0,0,0.12) !important;
            color: rgba(0,0,0,0.54) !important;
            border: 1px solid rgba(0,0,0,0.05);
            transition: all 0.2s ease;
            z-index: 10;
        }

        .swiper-button-next { right: -20px !important; }
        .swiper-button-prev { left: -20px !important; }

        .swiper-button-next:hover,
        .swiper-button-prev:hover {
            color: var(--pink-utama) !important;
            transform: scale(1.1);
        }

        .swiper-button-next:after,
        .swiper-button-prev:after {
            font-size: 14px !important;
            font-weight: bold;
        }

        .product-card {
            border: 1px solid rgba(0,0,0,.05);
            border-radius: 8px;
            transition: all 0.2s ease;
            background: #fff;
            height: 100%;
            overflow: hidden;
            position: relative; 
        }

        .product-card:hover {
            box-shadow: 0 4px 10px 0 rgba(0,0,0,.1);
            transform: translateY(-2px);
            border-color: var(--pink-muda);
        }

        .discount-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #ff5252;
            color: white;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            z-index: 2;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .product-img {
            width: 100%;
            aspect-ratio: 1/1;
            object-fit: cover;
            border-radius: 8px 8px 0 0;
        }

        .product-info { padding: 12px; }

        .product-title {
            font-size: 13px;
            color: var(--text-dark);
            height: 36px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            line-height: 1.4;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .product-price {
            color: var(--pink-utama);
            font-weight: 700;
            font-size: 16px;
        }

        .price-original {
            text-decoration: line-through;
            color: #9e9e9e;
            font-size: 11px;
            font-weight: normal;
        }

        .section-title-line {
            border-bottom: 2px solid var(--pink-utama);
            width: 50px;
            margin: 10px auto 30px;
        }

        .ls-2 { letter-spacing: 2px; }

        .badge-keterangan {
            display: inline-block;
            border: 1px solid var(--pink-utama);
            color: var(--pink-utama);
            background-color: #ffffff;
            font-size: 10px;
            padding: 1px 6px;
            border-radius: 4px;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .terjual-text {
            font-size: 11px;
            color: #6c757d;
            margin-top: 5px;
        }
    </style>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <div class="container py-5">
        <div class="row align-items-center mb-5 p-4 p-md-5 rounded-5"
            style="background-color: var(--pink-bg); border: 1px solid var(--pink-muda);">
            <div class="col-lg-6">
                <h6 class="text-uppercase ls-2 text-muted mb-3">CV Unggul Rejeki</h6>
                <h1 class="display-5 fw-light mb-4" style="color: var(--text-dark);">Menjaga <span class="fw-bold"
                        style="color: var(--pink-tua);">Apa yang Paling Berharga</span> dalam Hidup Anda</h1>
                <p class="lead text-muted mb-4">Lebih dari sekadar baja. Kami menghadirkan ketenangan pikiran untuk
                    melindungi dokumen, perhiasan, dan kenangan keluarga Anda.</p>
            </div>
            <div class="col-lg-6 d-none d-lg-block text-end">
                <img src="/storage/images/logo-perusahaan.jpg" class="img-fluid rounded-4 shadow-sm" alt="Safety Logo">
            </div>
        </div>

        <div class="row g-4 mb-5">
            @php 
                $cats = [
                    ['bi-house-heart', 'Brankas Rumah'], 
                    ['bi-building', 'Solusi Kantor'], 
                    ['bi-fingerprint', 'Smart Digital'], 
                    ['bi-fire', 'Tahan Api']
                ]; 
            @endphp
            @foreach($cats as $c)
            <div class="col-md-3 col-6 text-center">
                <div class="category-card">
                    <div class="category-icon mb-2 mx-auto shadow-sm">
                        <i class="bi {{ $c[0] }} fs-2"></i>
                    </div>
                    <small class="fw-bold">{{ $c[1] }}</small>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mb-4">
            <h4 class="fw-bold" style="color: var(--text-dark);">PRODUK UNTUK ANDA</h4>
            <div class="section-title-line"></div>
        </div>

        @foreach($categories as $cat)
        <div class="product-section-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0" style="font-size: 16px; color: rgba(0,0,0,0.54); text-transform: uppercase;">
                    {{ $cat->jenis_kategori_barang }}
                </h5>
                <a href="#" class="text-decoration-none" style="color: var(--pink-tua); font-size: 14px;">
                    Lihat Semua <i class="bi bi-chevron-right"></i>
                </a>
            </div>

            <div class="slider-container">
                <div class="swiper bestSellerSwiper">
                    <div class="swiper-wrapper">
                        @foreach($cat->barang as $item)
                        <div class="swiper-slide">
                            <div class="product-card">
                                @if($item->diskon > 0)
                                    <div class="discount-badge">-{{ $item->diskon }}%</div>
                                @endif

                                <img src="{{ asset('storage/' . str_replace(' ', '_', strtolower($cat->jenis_kategori_barang)) . '/' . $item->gambar_barang) }}" 
                                    class="product-img" 
                                    alt="{{ $item->nama_barang }}">
                                
                                <div class="product-info">
                                    <div class="product-title">{{ $item->nama_barang }}</div>
                                    <div class="badge-keterangan">{{ $item->keterangan_singkat }}</div>
                                    
                                    <div class="product-price">
                                        @if($item->diskon > 0)
                                            <div class="price-original">Rp {{ number_format($item->harga_barang, 0, ',', '.') }}</div>
                                            Rp {{ number_format($item->harga_barang * (1 - $item->diskon/100), 0, ',', '.') }}
                                        @else
                                            Rp {{ number_format($item->harga_barang, 0, ',', '.') }}
                                        @endif
                                    </div>

                                    <div class="terjual-text">
                                        <i class="bi bi-bag-check"></i> {{ $item->terjual ?? 0 }} Terjual
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-button-next"></div>
            </div>
        </div>
        @endforeach
    </div>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        document.querySelectorAll('.product-section-card').forEach(function(element) {
            const swiperContainer = element.querySelector('.bestSellerSwiper');
            const nextBtn = element.querySelector('.swiper-button-next');
            const prevBtn = element.querySelector('.swiper-button-prev');

            new Swiper(swiperContainer, {
                slidesPerView: 2,
                spaceBetween: 15,
                navigation: {
                    nextEl: nextBtn,
                    prevEl: prevBtn,
                },
                breakpoints: {
                    640: { slidesPerView: 3 },
                    768: { slidesPerView: 4 },
                    1024: { slidesPerView: 5 },
                },
            });
        });
    </script>
@endsection