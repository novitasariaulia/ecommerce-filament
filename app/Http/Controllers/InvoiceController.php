<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function generate($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        
        $pdf = Pdf::loadView('invoice', compact('order'));
        
        return $pdf->download('invoice-order-' . $order->id . '.pdf');
    }
    
    public function preview($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        
        return view('invoice', compact('order'));
    }
}