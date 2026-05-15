<?php

namespace App\Http\Controllers;

use App\Models\Star;
use App\Models\Produit;
use App\Models\Commande;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, $productId)
    {
        $request->validate([
            'value' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000'
        ]);
        
        $product = Produit::findOrFail($productId);
        
        // Check if user has purchased this product
        $hasPurchased = Commande::where('user_id', auth()->id())
            ->where('etat', 2) // Completed orders
            ->where('produit_id', $productId)
            ->exists();
        
        if (!$hasPurchased) {
            return back()->with('error', 'You can only review products you have purchased!');
        }
        
        // Check if user already reviewed
        $existingReview = Star::where('user_id', auth()->id())
            ->where('produit_id', $productId)
            ->first();
        
        if ($existingReview) {
            return back()->with('error', 'You have already reviewed this product!');
        }
        
        Star::create([
            'produit_id' => $productId,
            'user_id' => auth()->id(),
            'value' => $request->value,
            'comment' => $request->comment
        ]);
        
        return back()->with('success', 'Thank you for your review!');
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'value' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000'
        ]);
        
        $review = Star::where('user_id', auth()->id())->findOrFail($id);
        
        $review->update([
            'value' => $request->value,
            'comment' => $request->comment
        ]);
        
        return back()->with('success', 'Review updated successfully!');
    }
    
    public function destroy($id)
    {
        $review = Star::where('user_id', auth()->id())->findOrFail($id);
        $review->delete();
        
        return back()->with('success', 'Review deleted successfully!');
    }
}