<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\User;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Commande::with(['user', 'produit']);
        
        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('etat', $request->status);
        }
        
        // Filter by delivery status
        if ($request->has('delivery_status') && $request->delivery_status !== '') {
            $query->where('etat_de_livraison', $request->delivery_status);
        }
        
        // Filter by date
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Search by order ID or user name
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('id', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', '%' . $search . '%')
                                ->orWhere('email', 'like', '%' . $search . '%');
                  });
            });
        }
        
        $orders = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Stats
        $pendingCount = Commande::where('etat', 0)->count();
        $processingCount = Commande::where('etat', 1)->count();
        $completedCount = Commande::where('etat', 2)->count();
        $cancelledCount = Commande::where('etat', 3)->count();
        
        return view('admin.orders.index', compact(
            'orders', 'pendingCount', 'processingCount', 
            'completedCount', 'cancelledCount'
        ));
    }

    
    public function show($id)
    {
        $order = Commande::with(['user', 'produit'])->findOrFail($id);
        
        // Get all orders from same user (for customer history)
        $userOrders = Commande::where('user_id', $order->user_id)
            ->with('produit')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('admin.orders.show', compact('order', 'userOrders'));
    }
    
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:0,1,2,3'
        ]);
        
        $order = Commande::findOrFail($id);
        $oldStatus = $order->etat;
        $order->etat = $request->status;
        $order->save();
        
        // Handle stock if order is cancelled
        if ($request->status == 3 && $oldStatus != 3) {
            $order->produit->increment('nb_rest', $order->Qte);
        }
        
        // Handle stock if order is restored from cancelled
        if ($oldStatus == 3 && $request->status != 3) {
            $order->produit->decrement('nb_rest', $order->Qte);
        }
        
        return redirect()->back()->with('success', 'Order status updated successfully!');
    }
    
    public function updateDeliveryStatus(Request $request, $id)
    {
        $request->validate([
            'delivery_status' => 'required|in:0,1,2,3'
        ]);
        
        $order = Commande::findOrFail($id);
        $order->etat_de_livraison = $request->delivery_status;
        $order->save();
        
        return redirect()->back()->with('success', 'Delivery status updated successfully!');
    }
    
    public function invoice($id)
    {
        $order = Commande::with(['user', 'produit'])->findOrFail($id);
        
        // Generate invoice view or PDF
        return view('admin.orders.invoice', compact('order'));
    }
}