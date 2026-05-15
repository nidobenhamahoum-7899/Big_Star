<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Produit;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        // Get all categories with product count
        $categories = Category::withCount('produits')->get();
        
        // Get featured products (latest 8 products)
        $featuredProducts = Produit::with('images')
            ->latest()
            ->take(8)
            ->get();
        
        return view('landing.index', compact('categories', 'featuredProducts'));
    }
}