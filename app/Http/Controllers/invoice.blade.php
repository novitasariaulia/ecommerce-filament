<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Order #{{ $order->id }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 14px;
            padding: 20px;
        }
        .invoice-header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .invoice-title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .invoice-info {
            margin-bottom: 30px;
        }
        .info-row {
            margin-bottom: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .total-row {
            font-weight: bold;
            background-color: #f9f9f9;
        }
        .footer {
            text-align: center;
            margin-top: 50px;
            font-size: 12px;
            color: #666;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-pending { background-color: #ffc107; color: #000; }
        .badge-processing { background-color: #17a2b8; color: #fff; }
        .badge-completed { background-color: #28a745; color: #fff; }
        .badge-cancelled { background-color: #dc3545; color: #fff; }
    </style>
</head>
<body>

<div class="invoice-header">
    <div class="invoice-title">🛒 TOKOKU</div>
    <div>Jl. Contoh No. 123, Kota Contoh</div>
    <div>Email: info@tokoku.com | Telp: (021) 1234567</div>
</div>

<h2 style="text-align: center;">INVOICE</h2>

<div class="invoice-info">
    <div class="info-row"><strong>No. Order:</strong> #{{ $order->id }}</div>
    <div class="info-row"><strong>Tanggal:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</div>
    <div class="info-row"><strong>Status:</strong> 
        <span class="badge badge-{{ $order->status }}">
            {{ ucfirst($order->status) }}
        </span>
    </div>
</div>

<div class="invoice-info">
    <div class="info-row"><strong>Nama Customer:</strong> {{ $order->customer_name }}</div>
    <div class="info-row"><strong>Email:</strong> {{ $order->customer_email }}</div>
    <div class="info-row"><strong>Telepon:</strong> {{ $order->customer_phone }}</div>
    <div class="info-row"><strong>Alamat Pengiriman:</strong> {{ $order->shipping_address }}</div>
</div>

<table>
    <thead>
        <tr>
            <th>Produk</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @php $total = 0; @endphp
        @foreach($order->items as $item)
        @php $subtotal = $item['price'] * $item['quantity']; @endphp
        @php $total += $subtotal; @endphp
        <tr>
            <td>{{ $item->product->name }}</td>
            <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
            <td>{{ $item['quantity'] }}</td>
            <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
        </tr>
        @endforeach
        <tr class="total-row">
            <td colspan="3" style="text-align: right;"><strong>TOTAL</strong></td>
            <td><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></td>
        </tr>
    </tbody>
</table>

<div class="footer">
    <p>Terima kasih telah berbelanja di TokoKu!</p>
    <p>Invoice ini dibuat secara otomatis oleh sistem.</p>
</div>

</body>
</html>