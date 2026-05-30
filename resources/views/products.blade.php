<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Produk - Royal Gold Collection</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #0a0e1a;
            color: #e8e8e8;
        }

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
        }

        .nav-link {
            color: #b8b8b8 !important;
            font-weight: 500;
            transition: all 0.3s;
        }

        .nav-link:hover {
            color: #FFD700 !important;
            transform: translateY(-2px);
            text-shadow: 0 0 8px rgba(255, 215, 0, 0.5);
        }

        /* Hero Section */
        .hero-small {
            background: linear-gradient(135deg, #0d1222 0%, #0a0e1a 100%);
            border-radius: 30px;
            padding: 40px;
            margin: 20px 0 30px;
            text-align: center;
            border: 1px solid rgba(255, 215, 0, 0.3);
            position: relative;
            overflow: hidden;
        }

        .hero-small::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,215,0,0.05) 1%, transparent 1%);
            background-size: 50px 50px;
            animation: shimmer 20s linear infinite;
        }

        @keyframes shimmer {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }

        .hero-small h1 {
            font-size: 36px;
            font-weight: 800;
            background: linear-gradient(135deg, #FFD700 0%, #FFC107 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            position: relative;
            z-index: 1;
        }

        .hero-small p {
            color: #b8b8b8;
            position: relative;
            z-index: 1;
        }

        /* Filter Card */
        .filter-card {
            background: #131a2c;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid rgba(255, 215, 0, 0.2);
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }

        .filter-card .form-control,
        .filter-card .form-select {
            background: #0d1222;
            border: 1px solid rgba(255, 215, 0, 0.2);
            color: white;
            border-radius: 50px;
            padding: 10px 15px;
        }

        .filter-card .form-control:focus,
        .filter-card .form-select:focus {
            border-color: #FFD700;
            box-shadow: 0 0 10px rgba(255, 215, 0, 0.2);
            outline: none;
        }

        .filter-card .form-control::placeholder {
            color: #6b7280;
        }

        .btn-filter {
            background: linear-gradient(135deg, #FFD700 0%, #FFC107 100%);
            border: none;
            border-radius: 50px;
            padding: 10px 25px;
            color: #0a0e1a;
            font-weight: 700;
            transition: all 0.3s;
        }

        .btn-filter:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.4);
        }

        .btn-reset {
            background: #334155;
            border: none;
            border-radius: 50px;
            padding: 10px 25px;
            color: white;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-reset:hover {
            background: #475569;
            transform: translateY(-2px);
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
            height: 220px;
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
            font-size: 60px;
            color: rgba(255, 215, 0, 0.2);
        }

        .product-title {
            font-size: 18px;
            font-weight: 700;
            margin: 15px 0 10px;
            color: #f0f0f0;
        }

        .product-price {
            font-size: 22px;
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
            transition: all 0.3s;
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

        /* Pagination */
        .pagination {
            justify-content: center;
            margin-top: 30px;
        }

        .pagination .page-link {
            background: #131a2c;
            border: 1px solid rgba(255, 215, 0, 0.2);
            color: #FFD700;
            border-radius: 50px;
            margin: 0 5px;
            padding: 8px 16px;
        }

        .pagination .page-link:hover {
            background: #FFD700;
            color: #0a0e1a;
            border-color: #FFD700;
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #FFD700 0%, #FFC107 100%);
            color: #0a0e1a;
            border-color: #FFD700;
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
    </style>
</head>
<body>

<!-- Navbar Royal -->
<nav class="navbar navbar-expand-lg navbar-glass sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/"><i class="fas fa-crown me-2"></i>TokoKu Royal</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/"><i class="fas fa-home me-1"></i> Home</a></li>
                <li class="nav-item"><a class="nav-link position-relative" href="/cart"><i class="fas fa-shopping-cart me-1"></i> Keranjang
                    @if(isset($cartCount) && $cartCount > 0)<span class="cart-badge">{{ $cartCount }}</span>@endif
                </a></li>
                <li class="nav-item"><a class="nav-link" href="/admin"><i class="fas fa-user-shield me-1"></i> Admin</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <!-- Hero Section -->
    <div class="hero-small">
        <h1><i class="fas fa-crown me-2"></i>Royal Collection</h1>
        <p>Temukan produk premium favoritmu dengan kualitas terbaik</p>
    </div>

    <!-- Filter Card -->
    <div class="filter-card">
        <form method="GET" action="{{ route('products.index') }}" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="🔍 Cari produk..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <input type="number" name="min_price" class="form-control" placeholder="💰 Harga min" value="{{ request('min_price') }}">
            </div>
            <div class="col-md-2">
                <input type="number" name="max_price" class="form-control" placeholder="💰 Harga max" value="{{ request('max_price') }}">
            </div>
            <div class="col-md-3">
                <select name="sort" class="form-select">
                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>🆕 Terbaru</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>⬆️ Harga Terendah</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>⬇️ Harga Tertinggi</option>
                </select>
            </div>
            <div class="col-md-1">
                <button type="submit" class="btn-filter w-100"><i class="fas fa-search"></i></button>
            </div>
            <div class="col-md-1">
                <a href="{{ route('products.index') }}" class="btn-reset w-100 d-block text-center text-decoration-none"><i class="fas fa-sync-alt"></i></a>
            </div>
        </form>
    </div>

    <!-- Daftar Produk -->
    <div class="row">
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
                            <i class="fas fa-crown" style="font-size: 50px; color: #FFD700; opacity: 0.3;"></i>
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
        <div class="col-12 text-center">
            <div class="alert alert-info" style="background: #131a2c; border: 1px solid #FFD700; color: #FFD700;">
                <i class="fas fa-crown fa-3x mb-3 d-block"></i>
                <h5>Belum ada produk</h5>
                <p>Yuk tambahkan produk di admin panel!</p>
                <a href="/admin" class="btn-filter" style="display: inline-block; text-decoration: none;">Buka Admin Panel</a>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $products->withQueryString()->links('pagination::bootstrap-5') }}
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>