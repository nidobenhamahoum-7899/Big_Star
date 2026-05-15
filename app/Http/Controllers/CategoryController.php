<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Produit;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('produits')->get();
        return view('categories.index', compact('categories'));
    }
    public function show($id)
    {
        $category = Category::withCount('produits')->findOrFail($id);
        
        $products = Produit::with('images')
            ->where('categorie_id', $id)
            ->paginate(12);
        
        $categories = Category::all();
        
        return view('categories.show', compact('category', 'products', 'categories'));
    }
}