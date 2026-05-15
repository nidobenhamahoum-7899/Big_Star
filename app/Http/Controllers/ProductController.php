<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use App\Models\Category;
use App\Models\Commande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Produit::with(['categorie', 'images']);
        
        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('categorie_id', $request->category);
        }
        
        // Search products
        if ($request->has('search') && $request->search) {
            $query->where('nom_produit', 'like', '%' . $request->search . '%');
        }
        
        // Price filter
        if ($request->has('min_price')) {
            $query->where('prix', '>=', $request->min_price);
        }
        
        if ($request->has('max_price')) {
            $query->where('prix', '<=', $request->max_price);
        }
        
        // Sort products
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_asc':
                $query->orderBy('prix', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('prix', 'desc');
                break;
            case 'popular':
                $query->withCount('commandes')->orderBy('commandes_count', 'desc');
                break;
            default:
                $query->latest();
        }
        
        $products = $query->paginate(12);
        $categories = Category::all();
        
        return view('products.index', compact('products', 'categories'));
    }
    
    public function show($id)
    {
        $product = Produit::with(['categorie', 'images', 'stars.user'])
            ->findOrFail($id);
        
        // Calculate average rating
        $avgRating = $product->stars()->avg('value') ?? 0;
        $reviewsCount = $product->stars()->count();
        
        // Get related products from same category
        $relatedProducts = Produit::where('categorie_id', $product->categorie_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();
        
        // Check if user has purchased this product
        $hasPurchased = false;
        if (auth()->check()) {
            $hasPurchased = Commande::where('user_id', auth()->id())
                ->where('etat', 2) // Completed orders
                ->whereHas('produit', function($q) use ($id) {
                    $q->where('produit_id', $id);
                })
                ->exists();
        }
        
        return view('products.show', compact('product', 'avgRating', 'reviewsCount', 'relatedProducts', 'hasPurchased'));
    }
}