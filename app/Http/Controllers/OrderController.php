<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Commande::with('produit')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('orders.index', compact('orders'));
    }
    
    public function show($id)
    {
        $order = Commande::with('produit')
            ->where('user_id', auth()->id())
            ->findOrFail($id);
        
        return view('orders.show', compact('order'));
    }
    
    public function cancel($id)
    {
        $order = Commande::where('user_id', auth()->id())
            ->whereIn('etat', [0, 1]) // Only pending or processing orders
            ->findOrFail($id);
        
        // Restore stock
        $order->produit->increment('nb_rest', $order->Qte);
        
        $order->update(['etat' => 3]); // 3 = cancelled
        
        return redirect()->route('orders.show', $id)->with('success', 'Order cancelled successfully!');
    }
}