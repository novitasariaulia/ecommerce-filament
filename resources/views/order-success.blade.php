<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - Royal Gold</title>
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

        /* Alert Success */
        .alert-success-gold {
            background: linear-gradient(135deg, rgba(255, 215, 0, 0.15) 0%, rgba(255, 193, 7, 0.1) 100%);
            border: 2px solid #FFD700;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 0 30px rgba(255, 215, 0, 0.2);
        }

        .alert-success-gold h2 {
            color: #FFD700;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .alert-success-gold p {
            color: #e8e8e8;
            font-size: 16px;
        }

        /* Card */
        .card-gold {
            background: #131a2c;
            border: 1px solid rgba(255, 215, 0, 0.2);
            border-radius: 20px;
            margin-top: 30px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .card-body-gold {
            padding: 30px;
        }

        .card-body-gold h4 {
            color: #FFD700;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid rgba(255, 215, 0, 0.3);
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid rgba(255, 215, 0, 0.1);
        }

        .detail-label {
            font-weight: 600;
            color: #b8b8b8;
        }

        .detail-value {
            color: #FFD700;
            font-weight: 500;
        }

        .total-row {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #FFD700;
        }

        .total-label {
            font-size: 20px;
            font-weight: 700;
            color: #FFD700;
        }

        .total-value {
            font-size: 24px;
            font-weight: 800;
            color: #FFD700;
        }

        /* Badge */
        .badge-gold {
            background: linear-gradient(135deg, #FFD700 0%, #FFC107 100%);
            color: #0a0e1a;
            padding: 8px 20px;
            border-radius: 50px;
            font-weight: 700;
        }

        /* Buttons */
        .btn-gold {
            background: linear-gradient(135deg, #FFD700 0%, #FFC107 100%);
            border: none;
            border-radius: 50px;
            padding: 12px 25px;
            color: #0a0e1a;
            font-weight: 700;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-gold:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(255, 215, 0, 0.4);
            color: #0a0e1a;
        }

        .btn-outline-gold {
            background: transparent;
            border: 1px solid #FFD700;
            border-radius: 50px;
            padding: 12px 25px;
            color: #FFD700;
            font-weight: 700;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-outline-gold:hover {
            background: #FFD700;
            color: #0a0e1a;
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(255, 215, 0, 0.3);
        }

        .button-group {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 25px;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-gold">
    <div class="container">
        <a class="navbar-brand" href="/"><i class="fas fa-crown me-2"></i>TokoKu Royal</a>
    </div>
</nav>

<div class="container mt-5">
    <div class="alert-success-gold">
        <i class="fas fa-check-circle fa-4x mb-3" style="color: #FFD700;"></i>
        <h2>🎉 Pesanan Berhasil! 🎉</h2>
        <p>Terima kasih sudah berbelanja di TokoKu Royal Collection!</p>
    </div>
    
    <div class="card-gold">
        <div class="card-body-gold">
            <h4><i class="fas fa-receipt me-2"></i> Detail Pesanan #{{ $order->id }}</h4>
            
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-user me-2"></i> Nama</span>
                <span class="detail-value">{{ $order->customer_name }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-envelope me-2"></i> Email</span>
                <span class="detail-value">{{ $order->customer_email }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-phone me-2"></i> Telepon</span>
                <span class="detail-value">{{ $order->customer_phone }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-map-marker-alt me-2"></i> Alamat</span>
                <span class="detail-value">{{ $order->shipping_address }}</span>
            </div>
            <div class="detail-row total-row">
                <span class="total-label"><i class="fas fa-money-bill-wave me-2"></i> Total</span>
                <span class="total-value">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-clock me-2"></i> Status</span>
                <span class="detail-value"><span class="badge-gold"><i class="fas fa-hourglass-half me-1"></i> Pending</span></span>
            </div>
        </div>
    </div>
    
    <div class="button-group">
        <a href="{{ route('invoice.download', $order->id) }}" class="btn-gold">
            <i class="fas fa-download"></i> Download Invoice PDF
        </a>
        <a href="{{ route('invoice.preview', $order->id) }}" class="btn-outline-gold">
            <i class="fas fa-eye"></i> Preview Invoice
        </a>
        <a href="/" class="btn-outline-gold">
            <i class="fas fa-home"></i> Kembali ke Home
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>