<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect('/cart')->with('error', 'Keranjang masih kosong!');
        }
        
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        $cartCount = array_sum(array_column($cart, 'quantity'));
        
        return view('checkout', compact('cart', 'total', 'cartCount'));
    }
    
    public function process(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect('/cart')->with('error', 'Keranjang kosong!');
        }
        
        // Validasi data
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
        ]);
        
        // Hitung total dan cek stok
        $total = 0;
        foreach ($cart as $id => $item) {
            $product = Product::find($id);
            
            // Cek apakah stok cukup
            if (!$product || $product->stock < $item['quantity']) {
                return redirect('/cart')->with('error', "Stok {$product->name} tidak cukup! Tersisa: {$product->stock}");
            }
            
            $total += $item['price'] * $item['quantity'];
        }
        
        // Simpan ke tabel orders
        $order = Order::create([
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'shipping_address' => $request->shipping_address,
            'total_amount' => $total,
            'status' => 'pending',
        ]);
        
        // Simpan ke tabel order_items dan kurangi stok
        foreach ($cart as $id => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
            
            // KURANGI STOK PRODUK
            $product = Product::find($id);
            $product->stock -= $item['quantity'];
            $product->save();
        }
        
        // Hapus keranjang
        session()->forget('cart');
        
        return redirect('/order/success/' . $order->id)->with('success', 'Pesanan berhasil dibuat!');
    }
    
    public function success($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        
        // Hitung total item di keranjang (setelah checkout pasti 0)
        $cartCount = 0;
        
        return view('order-success', compact('order', 'cartCount'));
    }
}