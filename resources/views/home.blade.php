<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TokoKu - Royal Gold Collection</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #0a0e1a;
            color: #e8e8e8;
        }

        /* REAL GOLD COLOR */
        :root {
            --gold: #FFD700;
            --gold-dark: #DAA520;
            --gold-light: #FFE55C;
            --navy: #0a0e1a;
            --navy-light: #131a2c;
        }

        /* Navbar Royal */
        .navbar-glass {
            background: rgba(10, 14, 26, 0.95);
            backdrop-filter: blur(10px);
            padding: 15px 0;
            border-bottom: 2px solid rgba(255, 215, 0, 0.3);
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.1);
        }

        .navbar-brand {
            font-size: 28px;
            font-weight: 800;
            background: linear-gradient(135deg, #FFD700 0%, #FFC107 50%, #FFA500 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 30px rgba(255, 215, 0, 0.5);
        }

        .nav-link {
            color: #b8b8b8 !important;
            font-weight: 500;
            transition: all 0.3s;
            margin: 0 5px;
        }

        .nav-link:hover {
            color: #FFD700 !important;
            transform: translateY(-2px);
            text-shadow: 0 0 8px rgba(255, 215, 0, 0.5);
        }

        /* Hero Section Royal Gold */
        .hero-premium {
            background: linear-gradient(135deg, #0d1222 0%, #0a0e1a 100%);
            border-radius: 30px;
            padding: 80px 40px;
            margin: 30px 0;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 215, 0, 0.3);
            box-shadow: 0 20px 40px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,215,0,0.1);
        }

        .hero-premium::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,215,0,0.08) 1%, transparent 1%);
            background-size: 50px 50px;
            animation: shimmer 20s linear infinite;
        }

        @keyframes shimmer {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        .hero-title {
            font-size: 56px;
            font-weight: 800;
            margin-bottom: 20px;
            background: linear-gradient(135deg, #FFD700 0%, #FFC107 40%, #FFE55C 60%, #FFD700 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 20px rgba(255, 215, 0, 0.3);
            animation: fadeInUp 0.8s ease;
        }

        .hero-subtitle {
            font-size: 20px;
            margin-bottom: 30px;
            color: #b8b8b8;
            animation: fadeInUp 0.8s ease 0.2s both;
        }

        .btn-hero {
            background: linear-gradient(135deg, #FFD700 0%, #FFC107 50%, #FFA500 100%);
            color: #0a0e1a;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 700;
            transition: all 0.3s ease;
            animation: fadeInUp 0.8s ease 0.4s both;
            display: inline-block;
            text-decoration: none;
            border: none;
            box-shadow: 0 5px 20px rgba(255, 215, 0, 0.3);
        }

        .btn-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(255, 215, 0, 0.5);
            color: #0a0e1a;
            background: linear-gradient(135deg, #FFE55C 0%, #FFD700 50%, #FFC107 100%);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Product Card Royal */
        .product-card-premium {
            background: linear-gradient(145deg, #131a2c 0%, #0d1222 100%);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-bottom: 30px;
            border: 1px solid rgba(255, 215, 0, 0.2);
            position: relative;
        }

        .product-card-premium:hover {
            transform: translateY(-10px);
            border-color: rgba(255, 215, 0, 0.6);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4), 0 0 30px rgba(255, 215, 0, 0.2);
        }

        .product-card-premium::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #FFD700, #FFC107, #FFA500);
            transform: scaleX(0);
            transition: transform 0.4s;
        }

        .product-card-premium:hover::after {
            transform: scaleX(1);
        }

        .product-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: linear-gradient(135deg, #FFD700 0%, #FFC107 100%);
            color: #0a0e1a;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            z-index: 1;
            box-shadow: 0 2px 10px rgba(255, 215, 0, 0.3);
        }

        .product-image {
            height: 250px;
            background: #0d1222;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s;
        }

        .product-card-premium:hover .product-image img {
            transform: scale(1.08);
        }

        .product-image i {
            font-size: 80px;
            color: rgba(255, 215, 0, 0.2);
        }

        .product-title {
            font-size: 18px;
            font-weight: 700;
            margin: 15px 0 10px;
            color: #f0f0f0;
        }

        .product-price {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(135deg, #FFD700 0%, #FFC107 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 10px 0;
        }

        .btn-detail {
            background: linear-gradient(135deg, #FFD700 0%, #FFC107 100%);
            color: #0a0e1a;
            border: none;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: 700;
            transition: all 0.3s ease;
            width: 100%;
            display: inline-block;
            text-align: center;
            text-decoration: none;
        }

        .btn-detail:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.4);
            color: #0a0e1a;
        }

        .stock-badge {
            position: absolute;
            bottom: 15px;
            left: 15px;
            background: rgba(0,0,0,0.7);
            color: #FFD700;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 500;
            border: 1px solid rgba(255, 215, 0, 0.3);
        }

        /* Section Title */
        .section-title {
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 40px;
            position: relative;
            display: inline-block;
            background: linear-gradient(135deg, #FFD700 0%, #FFC107 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #FFD700, #FFC107);
            border-radius: 2px;
        }

        /* Cart Badge */
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: linear-gradient(135deg, #FFD700 0%, #FFC107 100%);
            color: #0a0e1a;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 50%;
            font-weight: bold;
        }

        /* Footer Royal */
        .footer-premium {
            background: #0a0e1a;
            border-top: 2px solid rgba(255, 215, 0, 0.2);
            padding: 60px 0 30px;
            margin-top: 60px;
        }

        .footer-premium h5 {
            font-weight: 700;
            margin-bottom: 20px;
            color: #FFD700;
            letter-spacing: 1px;
        }

        .footer-premium .text-muted {
            color: #8a8a8a !important;
            line-height: 1.8;
        }

        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            background: rgba(255, 215, 0, 0.1);
            border-radius: 50%;
            margin-right: 12px;
            transition: all 0.3s;
            color: #FFD700;
            text-decoration: none;
            border: 1px solid rgba(255, 215, 0, 0.3);
        }

        .social-icon:hover {
            background: linear-gradient(135deg, #FFD700 0%, #FFC107 100%);
            transform: translateY(-5px) scale(1.1);
            color: #0a0e1a;
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
        }

        .footer-link {
            color: #8a8a8a;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
        }

        .footer-link:hover {
            color: #FFD700;
            transform: translateX(8px);
            text-shadow: 0 0 5px rgba(255, 215, 0, 0.3);
        }

        .newsletter-input {
            background: rgba(255, 215, 0, 0.05);
            border: 1px solid rgba(255, 215, 0, 0.2);
            color: white;
            border-radius: 50px 0 0 50px;
            padding: 12px 20px;
        }

        .newsletter-input:focus {
            background: rgba(255, 215, 0, 0.08);
            border-color: #FFD700;
            box-shadow: none;
            outline: none;
        }

        .btn-newsletter {
            background: linear-gradient(135deg, #FFD700 0%, #FFC107 100%);
            border: none;
            border-radius: 0 50px 50px 0;
            padding: 12px 28px;
            color: #0a0e1a;
            font-weight: 700;
            transition: all 0.3s;
        }

        .btn-newsletter:hover {
            opacity: 0.9;
            box-shadow: 0 3px 15px rgba(255, 215, 0, 0.3);
        }

        .footer-divider {
            border-color: rgba(255, 215, 0, 0.1);
            margin: 30px 0;
        }
    </style>
</head>
<body>

<!-- Navbar Royal -->
<nav class="navbar navbar-expand-lg navbar-glass sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/"><i class="fas fa-crown me-2"></i>TokoKu</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/products"><i class="fas fa-box-open me-1"></i> Produk</a></li>
                <li class="nav-item"><a class="nav-link position-relative" href="/cart"><i class="fas fa-shopping-cart me-1"></i> Keranjang
                    @if(isset($cartCount) && $cartCount > 0)<span class="cart-badge">{{ $cartCount }}</span>@endif
                </a></li>
                <li class="nav-item"><a class="nav-link" href="/admin"><i class="fas fa-user-shield me-1"></i> Admin</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <!-- Hero Section Royal -->
    <div class="hero-premium text-center">
        <h1 class="hero-title"><i class="fas fa-gem me-3"></i>Royal Gold Collection</h1>
        <p class="hero-subtitle">Temukan produk-produk premium dengan kualitas terbaik</p>
        <a href="/products" class="btn-hero"><i class="fas fa-shopping-bag me-2"></i>Belanja Sekarang</a>
    </div>

    <!-- Produk Terbaru -->
    <div class="text-center"><h2 class="section-title"><i class="fas fa-fire me-2"></i>Produk Terbaru</h2></div>

    <div class="row mt-4">
        @forelse($products as $product)
        <div class="col-md-3">
            <div class="product-card-premium">
                @if($product->stock <= 5 && $product->stock > 0)
                    <div class="product-badge"><i class="fas fa-exclamation-triangle me-1"></i>Sisa {{ $product->stock }}</div>
                @endif
                @if($product->stock <= 0)
                    <div class="product-badge" style="background: #dc2626; color: white;"><i class="fas fa-times-circle me-1"></i>Habis</div>
                @endif
                <div class="product-image">
                    @if($product->image && file_exists(public_path('storage/' . $product->image)))
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%;">
                            <i class="fas fa-crown" style="font-size: 60px; color: #FFD700; opacity: 0.3;"></i>
                            <small class="text-muted mt-2">No Image</small>
                        </div>
                    @endif
                </div>
                <div class="p-3">
                    <h5 class="product-title">{{ Str::limit($product->name, 30) }}</h5>
                    <p class="text-muted small">{{ Str::limit($product->description, 50) }}</p>
                    <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    @if($product->stock > 0)
                        <a href="/product/{{ $product->slug }}" class="btn-detail"><i class="fas fa-eye me-2"></i>Lihat Detail</a>
                    @else
                        <button class="btn-detail" style="background: #475569; cursor: not-allowed;" disabled><i class="fas fa-times-circle me-2"></i>Stok Habis</button>
                    @endif
                </div>
                <div class="stock-badge"><i class="fas fa-boxes me-1"></i>Stok: {{ $product->stock }}</div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center"><div class="alert alert-info">Belum ada produk. Yuk tambahkan produk di admin panel!</div></div>
        @endforelse
    </div>
</div>

<!-- Footer Royal -->
<footer class="footer-premium">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5><i class="fas fa-crown me-2"></i>TokoKu Royal</h5>
                <p class="text-muted">Premium E-Commerce platform untuk kebutuhan Anda. Nikmati pengalaman belanja mewah dengan sentuhan emas.</p>
                <div class="mt-4">
                    <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <h5><i class="fas fa-link me-2"></i>Link Cepat</h5>
                <ul class="list-unstyled">
                    <li><a href="/" class="footer-link"><i class="fas fa-chevron-right"></i> Beranda</a></li>
                    <li><a href="/products" class="footer-link"><i class="fas fa-chevron-right"></i> Semua Produk</a></li>
                    <li><a href="/cart" class="footer-link"><i class="fas fa-chevron-right"></i> Keranjang Belanja</a></li>
                    <li><a href="/admin" class="footer-link"><i class="fas fa-chevron-right"></i> Admin Panel</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h5><i class="fas fa-envelope me-2"></i>Newsletter</h5>
                <p class="text-muted">Dapatkan promo menarik setiap minggu!</p>
                <div class="input-group mt-3">
                    <input type="email" class="form-control newsletter-input" placeholder="Masukkan email Anda">
                    <button class="btn btn-newsletter" type="button"><i class="fas fa-paper-plane me-1"></i>Subscribe</button>
                </div>
                <small class="text-muted d-block mt-2"><i class="fas fa-star" style="color: #FFD700;"></i> Gratis! Tidak ada spam.</small>
            </div>
        </div>
        <hr class="footer-divider">
        <div class="text-center"><small class="text-muted">&copy; 2024 TokoKu Royal Gold Collection. All rights reserved.</small></div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>