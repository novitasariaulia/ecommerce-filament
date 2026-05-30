<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - Royal Gold</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: #0a0e1a;
            font-family: 'Poppins', sans-serif;
            color: #e8e8e8;
        }

        /* Navbar */
        .navbar-gold {
            background: rgba(10, 14, 26, 0.95);
            border-bottom: 2px solid #FFD700;
            padding: 15px 0;
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.2);
        }

        .navbar-brand {
            font-size: 28px;
            font-weight: 800;
            color: #FFD700;
        }

        .btn-outline-gold {
            border: 1px solid #FFD700;
            color: #FFD700;
            background: transparent;
            border-radius: 50px;
            padding: 8px 20px;
            transition: all 0.3s;
        }

        .btn-outline-gold:hover {
            background: #FFD700;
            color: #0a0e1a;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 215, 0, 0.3);
        }

        /* Product Card */
        .product-detail-card {
            background: #131a2c;
            border: 1px solid rgba(255, 215, 0, 0.2);
            border-radius: 25px;
            padding: 30px;
            margin-top: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .product-image {
            background: #0d1222;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid rgba(255, 215, 0, 0.2);
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .product-image img:hover {
            transform: scale(1.02);
        }

        .product-title {
            font-size: 32px;
            font-weight: 800;
            background: linear-gradient(135deg, #FFD700 0%, #FFC107 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 15px;
        }

        .product-category {
            color: #b8b8b8;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 215, 0, 0.2);
        }

        .product-category i {
            color: #FFD700;
            margin-right: 8px;
        }

        .product-price {
            font-size: 36px;
            font-weight: 800;
            background: linear-gradient(135deg, #FFD700 0%, #FFC107 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin: 20px 0;
        }

        .product-description {
            color: #c8c8c8;
            line-height: 1.8;
            margin: 20px 0;
        }

        /* Badge */
        .badge-gold {
            background: linear-gradient(135deg, #FFD700 0%, #FFC107 100%);
            color: #0a0e1a;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 700;
            display: inline-block;
            margin-bottom: 20px;
        }

        .badge-danger {
            background: #dc2626;
            color: white;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 700;
            display: inline-block;
        }

        /* Form */
        .quantity-input {
            background: #0d1222;
            border: 1px solid rgba(255, 215, 0, 0.3);
            color: white;
            width: 80px;
            padding: 12px;
            border-radius: 12px;
            text-align: center;
            margin-right: 10px;
        }

        .quantity-input:focus {
            outline: none;
            border-color: #FFD700;
            box-shadow: 0 0 10px rgba(255, 215, 0, 0.2);
        }

        .btn-gold {
            background: linear-gradient(135deg, #FFD700 0%, #FFC107 100%);
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
            color: #0a0e1a;
            font-weight: 700;
            transition: all 0.3s;
        }

        .btn-gold:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(255, 215, 0, 0.4);
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-gold">
    <div class="container">
        <a class="navbar-brand" href="/"><i class="fas fa-crown me-2"></i>TokoKu Royal</a>
        <a href="/cart" class="btn-outline-gold"><i class="fas fa-shopping-cart me-1"></i> Keranjang</a>
    </div>
</nav>

<div class="container">
    <div class="product-detail-card">
        <div class="row">
            <div class="col-md-6">
                <div class="product-image">
                    @if($product->image && file_exists(public_path('storage/' . $product->image)))
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 400px; background: #0d1222;">
                            <i class="fas fa-crown" style="font-size: 80px; color: #FFD700; opacity: 0.3;"></i>
                            <small class="text-muted mt-3">No Image</small>
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-md-6">
                <h1 class="product-title">{{ $product->name }}</h1>
                <div class="product-category">
                    <i class="fas fa-tag"></i> Kategori: {{ $product->category->name ?? '-' }}
                </div>
                
                <div class="product-price">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </div>
                
                <div class="product-description">
                    <i class="fas fa-align-left me-2" style="color: #FFD700;"></i> Deskripsi Produk:
                    <p class="mt-2">{{ $product->description }}</p>
                </div>
                
                @if($product->stock > 0)
                    <div class="badge-gold">
                        <i class="fas fa-boxes me-1"></i> Stok Tersedia: {{ $product->stock }}
                    </div>
                    <form action="/cart/add/{{ $product->id }}" method="POST" class="mt-3">
                        @csrf
                        <div class="d-flex align-items-center">
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="quantity-input">
                            <button type="submit" class="btn-gold">
                                <i class="fas fa-cart-plus me-2"></i> Tambah ke Keranjang
                            </button>
                        </div>
                    </form>
                @else
                    <div class="badge-danger">
                        <i class="fas fa-times-circle me-1"></i> Stok Habis
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>