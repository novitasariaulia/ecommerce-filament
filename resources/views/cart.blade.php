<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Royal Gold</title>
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

        /* Cart Container */
        .cart-container {
            background: #131a2c;
            border-radius: 20px;
            padding: 30px;
            margin-top: 30px;
            border: 1px solid rgba(255, 215, 0, 0.2);
        }

        .cart-title {
            color: #FFD700;
            font-weight: 700;
            margin-bottom: 25px;
            border-left: 4px solid #FFD700;
            padding-left: 15px;
        }

        /* Table Styling */
        .table-custom {
            width: 100%;
            border-collapse: collapse;
            color: #e8e8e8;
        }

        .table-custom th {
            background: #0d1222;
            color: #FFD700;
            padding: 15px;
            text-align: left;
            border-bottom: 2px solid #FFD700;
        }

        .table-custom td {
            padding: 15px;
            border-bottom: 1px solid rgba(255, 215, 0, 0.15);
            vertical-align: middle;
        }

        .table-custom tr:hover {
            background: rgba(255, 215, 0, 0.05);
        }

        /* Total Row */
        .total-row {
            background: rgba(255, 215, 0, 0.1);
            border-top: 2px solid #FFD700;
        }

        .total-row td {
            font-weight: bold;
            color: #FFD700;
            font-size: 18px;
        }

        /* Form Input */
        .quantity-input {
            background: #0d1222;
            border: 1px solid rgba(255, 215, 0, 0.3);
            color: white;
            width: 70px;
            padding: 5px 10px;
            border-radius: 8px;
            text-align: center;
        }

        .quantity-input:focus {
            outline: none;
            border-color: #FFD700;
            box-shadow: 0 0 10px rgba(255, 215, 0, 0.2);
        }

        /* Buttons */
        .btn-danger-custom {
            background: #dc2626;
            border: none;
            border-radius: 50px;
            padding: 5px 15px;
            color: white;
            transition: all 0.3s;
        }

        .btn-danger-custom:hover {
            background: #ef4444;
            transform: scale(1.05);
        }

        .btn-gold {
            background: linear-gradient(135deg, #FFD700 0%, #FFC107 100%);
            border: none;
            border-radius: 50px;
            padding: 12px 35px;
            color: #0a0e1a;
            font-weight: bold;
            font-size: 16px;
            transition: all 0.3s;
        }

        .btn-gold:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(255, 215, 0, 0.4);
        }

        /* Alert */
        .alert-success-custom {
            background: rgba(255, 215, 0, 0.1);
            border: 1px solid #FFD700;
            color: #FFD700;
            border-radius: 15px;
            padding: 12px 20px;
        }

        .alert-warning-custom {
            background: rgba(220, 38, 38, 0.1);
            border: 1px solid #ef4444;
            color: #f87171;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
        }

        .alert-warning-custom a {
            color: #FFD700;
            text-decoration: none;
        }

        .alert-warning-custom a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-gold">
    <div class="container">
        <a class="navbar-brand" href="/"><i class="fas fa-crown me-2"></i>TokoKu Royal</a>
        <a href="/" class="btn btn-outline-gold"><i class="fas fa-arrow-left me-1"></i> Lanjut Belanja</a>
    </div>
</nav>

<div class="container">
    <div class="cart-container">
        <h3 class="cart-title"><i class="fas fa-shopping-cart me-2"></i> Keranjang Belanja</h3>
        
        @if(session('success'))
            <div class="alert alert-success-custom">{{ session('success') }}</div>
        @endif
        
        @if(!empty($cart))
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0 @endphp
                        @foreach($cart as $id => $item)
                        @php $subtotal = $item['price'] * $item['quantity'] @endphp
                        @php $total += $subtotal @endphp
                        <tr>
                            <td><i class="fas fa-box-open me-2" style="color: #FFD700;"></i> {{ $item['name'] }}</td>
                            <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('cart.update', $id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="quantity-input" onchange="this.form.submit()">
                                </form>
                            </td>
                            <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger-custom"><i class="fas fa-trash me-1"></i> Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                        <tr class="total-row">
                            <td colspan="3" style="text-align: right; font-weight: bold;">TOTAL</td>
                            <td colspan="2" style="font-weight: bold; font-size: 20px;">Rp {{ number_format($total, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="text-center mt-4">
                <a href="/checkout" class="btn-gold"><i class="fas fa-check-circle me-2"></i> Checkout Sekarang</a>
            </div>
        @else
            <div class="alert-warning-custom">
                <i class="fas fa-shopping-cart fa-2x mb-3 d-block"></i>
                <h5>Keranjang masih kosong</h5>
                <p>Yuk <a href="/">belanja dulu</a> di TokoKu Royal!</p>
            </div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>