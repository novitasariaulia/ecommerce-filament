<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Royal Gold</title>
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

        /* Cards */
        .card-gold {
            background: #131a2c;
            border: 1px solid rgba(255, 215, 0, 0.2);
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .card-header-gold {
            background: linear-gradient(135deg, #0d1222 0%, #131a2c 100%);
            border-bottom: 2px solid #FFD700;
            padding: 15px 20px;
        }

        .card-header-gold h4 {
            color: #FFD700;
            margin: 0;
            font-weight: 600;
        }

        .card-body-gold {
            padding: 25px;
        }

        /* Form Styling */
        .form-label {
            color: #FFD700;
            font-weight: 500;
            margin-bottom: 8px;
        }

        .form-control-gold {
            background: #0d1222;
            border: 1px solid rgba(255, 215, 0, 0.2);
            border-radius: 12px;
            padding: 12px 15px;
            color: white;
            width: 100%;
            transition: all 0.3s;
        }

        .form-control-gold:focus {
            outline: none;
            border-color: #FFD700;
            box-shadow: 0 0 10px rgba(255, 215, 0, 0.2);
        }

        textarea.form-control-gold {
            resize: vertical;
        }

        /* Button */
        .btn-gold {
            background: linear-gradient(135deg, #FFD700 0%, #FFC107 100%);
            border: none;
            border-radius: 50px;
            padding: 14px;
            color: #0a0e1a;
            font-weight: bold;
            font-size: 16px;
            width: 100%;
            transition: all 0.3s;
        }

        .btn-gold:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(255, 215, 0, 0.4);
        }

        /* Ringkasan Pesanan */
        .order-item {
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 215, 0, 0.1);
        }

        .order-item strong {
            color: #FFD700;
        }

        .total-amount {
            font-size: 24px;
            font-weight: bold;
            color: #FFD700;
            text-align: right;
            margin-top: 15px;
        }

        hr {
            border-color: rgba(255, 215, 0, 0.2);
            margin: 15px 0;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-gold">
    <div class="container">
        <a class="navbar-brand" href="/"><i class="fas fa-crown me-2"></i>TokoKu Royal</a>
        <a href="/cart" class="btn btn-outline-gold"><i class="fas fa-arrow-left me-1"></i> Kembali ke Keranjang</a>
    </div>
</nav>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-7">
            <div class="card-gold">
                <div class="card-header-gold">
                    <h4><i class="fas fa-truck me-2"></i> Informasi Pengiriman</h4>
                </div>
                <div class="card-body-gold">
                    <form action="{{ route('checkout.process') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="customer_name" class="form-control-gold" required placeholder="Masukkan nama lengkap Anda">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="customer_email" class="form-control-gold" required placeholder="contoh@email.com">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">No. Telepon</label>
                            <input type="text" name="customer_phone" class="form-control-gold" required placeholder="08123456789">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Alamat Lengkap</label>
                            <textarea name="shipping_address" class="form-control-gold" rows="3" required placeholder="Jl. Contoh No. 123, Kota, Kode Pos"></textarea>
                        </div>
                        
                        <button type="submit" class="btn-gold"><i class="fas fa-check-circle me-2"></i> Pesan Sekarang</button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-5">
            <div class="card-gold">
                <div class="card-header-gold">
                    <h4><i class="fas fa-receipt me-2"></i> Ringkasan Pesanan</h4>
                </div>
                <div class="card-body-gold">
                    @foreach($cart as $item)
                    <div class="order-item">
                        <strong><i class="fas fa-box-open me-1" style="color: #FFD700;"></i> {{ $item['name'] }}</strong>
                        <div class="d-flex justify-content-between mt-1">
                            <span>{{ $item['quantity'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                            <span style="color: #FFD700;">= Rp {{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }}</span>
                        </div>
                    </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong style="font-size: 18px;">Total</strong>
                        <strong class="total-amount">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>