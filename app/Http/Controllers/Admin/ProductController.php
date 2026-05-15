<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produit;
use App\Models\Category;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Produit::with(['categorie', 'images']);
        
        // Search
        if ($request->has('search') && $request->search) {
            $query->where('nom_produit', 'like', '%' . $request->search . '%');
        }
        
        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('categorie_id', $request->category);
        }
        
        // Filter by stock status
        if ($request->has('stock')) {
            if ($request->stock === 'low') {
                $query->where('nb_rest', '<', 5);
            } elseif ($request->stock === 'out') {
                $query->where('nb_rest', 0);
            }
        }
        
        $products = $query->orderBy('created_at', 'desc')->paginate(15);
        $categories = Category::all();
        
        return view('admin.products.index', compact('products', 'categories'));
    }
    
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nom_produit' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'description' => 'required|string',
            'nb_rest' => 'required|integer|min:0',
            'categorie_id' => 'required|exists:categories,id',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        $product = Produit::create([
            'nom_produit' => $request->nom_produit,
            'prix' => $request->prix,
            'description' => $request->description,
            'nb_rest' => $request->nb_rest,
            'categorie_id' => $request->categorie_id
        ]);
        
        // Handle image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                Image::create([
                    'image_path' => $path,
                    'produit_id' => $product->id
                ]);
            }
        }
        
        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully!');
    }
    
    /*public function edit($id)
    {
        $product = Produit::with('images')->findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }
    
    public function update(Request $request, $id)
    {
        $product = Produit::findOrFail($id);
        
        $request->validate([
            'nom_produit' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'description' => 'required|string',
            'nb_rest' => 'required|integer|min:0',
            'categorie_id' => 'required|exists:categories,id',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        $product->update([
            'nom_produit' => $request->nom_produit,
            'prix' => $request->prix,
            'description' => $request->description,
            'nb_rest' => $request->nb_rest,
            'categorie_id' => $request->categorie_id
        ]);
        
        // Handle new image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                Image::create([
                    'image_path' => $path,
                    'produit_id' => $product->id
                ]);
            }
        }
        
        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully!');
    }*/
    public function edit($id)
{
    $product = Produit::with('images')->findOrFail($id);
    $categories = Category::all();
    return view('admin.products.edit', compact('product', 'categories'));
}

public function update(Request $request, $id)
{
    $product = Produit::findOrFail($id);
    
    $request->validate([
        'nom_produit' => 'required|string|max:255',
        'prix' => 'required|numeric|min:0',
        'description' => 'required|string',
        'nb_rest' => 'required|integer|min:0',
        'categorie_id' => 'required|exists:categories,id',
        'images' => 'nullable|array',
        'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);
    
    $product->update([
        'nom_produit' => $request->nom_produit,
        'prix' => $request->prix,
        'description' => $request->description,
        'nb_rest' => $request->nb_rest,
        'categorie_id' => $request->categorie_id
    ]);
    
    // Handle new image uploads
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $path = $image->store('products', 'public');
            \App\Models\Image::create([
                'image_path' => $path,
                'produit_id' => $product->id
            ]);
        }
    }
    
    return redirect()->route('admin.products.index')
        ->with('success', 'Product updated successfully!');
}

public function deleteImage($productId, $imageId)
{
    $image = \App\Models\Image::where('produit_id', $productId)->findOrFail($imageId);
    \Illuminate\Support\Facades\Storage::disk('public')->delete($image->image_path);
    $image->delete();
    
    return response()->json(['success' => true]);
}
    
    public function destroy($id)
    {
        $product = Produit::findOrFail($id);
        
        // Delete associated images
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }
        
        $product->delete();
        
        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully!');
    }
    
    public function toggleStatus($id)
    {
        $product = Produit::findOrFail($id);
        // You can add an 'is_active' column to your produits table
        // For now, we'll just update stock or add soft deletes
        
        return redirect()->back()->with('success', 'Product status updated!');
    }
    
    /*public function deleteImage($productId, $imageId)
    {
        $image = Image::where('produit_id', $productId)->findOrFail($imageId);
        Storage::disk('public')->delete($image->image_path);
        $image->delete();
        
        return response()->json(['success' => true]);
    }*/
}