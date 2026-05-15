<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use App\Models\Produit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Stats
        $totalOrders = Commande::count();
        $pendingOrders = Commande::where('etat', 0)->count();
        $completedOrders = Commande::where('etat', 2)->count();
        $totalRevenue = Commande::where('etat', 2)->sum(DB::raw('Qte * (SELECT prix FROM produits WHERE produits.id = commands.produit_id)'));
        
        $totalProducts = Produit::count();
        $lowStockProducts = Produit::where('nb_rest', '<', 5)->count();
        $totalUsers = User::count();
        
        // Recent orders
        $recentOrders = Commande::with(['user', 'produit'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Top selling products
        $topProducts = Produit::withCount('commandes')
            ->orderBy('commandes_count', 'desc')
            ->limit(5)
            ->get();
        
        return view('admin.dashboard.index', compact(
            'totalOrders', 'pendingOrders', 'completedOrders', 'totalRevenue',
            'totalProducts', 'lowStockProducts', 'totalUsers',
            'recentOrders', 'topProducts'
        ));
    }
}