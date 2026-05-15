<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        $cartItems = [];
        $total = 0;
        
        foreach ($cart as $productId => $details) {
            $product = Produit::find($productId);
            if ($product) {
                $subtotal = $product->prix * $details['quantity'];
                $total += $subtotal;
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $details['quantity'],
                    'subtotal' => $subtotal
                ];
            }
        }
        
        return view('cart.index', compact('cartItems', 'total'));
    }
    
    public function add($productId, Request $request)
    {
        $product = Produit::findOrFail($productId);
        $quantity = $request->get('quantity', 1);
        
        // Check stock
        if ($product->nb_rest < $quantity) {
            return back()->with('error', 'Not enough stock available!');
        }
        
        $cart = Session::get('cart', []);
        
        if (isset($cart[$productId])) {
            $newQuantity = $cart[$productId]['quantity'] + $quantity;
            if ($product->nb_rest < $newQuantity) {
                return back()->with('error', 'Cannot add more items than available stock!');
            }
            $cart[$productId]['quantity'] = $newQuantity;
        } else {
            $cart[$productId] = [
                'name' => $product->nom_produit,
                'quantity' => $quantity,
                'price' => $product->prix
            ];
        }
        
        Session::put('cart', $cart);
        
        return redirect()->route('cart.index')->with('success', 'Product added to cart!');
    }
    
    public function update($productId, Request $request)
    {
        $product = Produit::findOrFail($productId);
        $quantity = $request->get('quantity');
        
        // Validate quantity
        if ($quantity < 1) {
            return $this->remove($productId);
        }
        
        if ($product->nb_rest < $quantity) {
            return response()->json(['error' => 'Not enough stock'], 422);
        }
        
        $cart = Session::get('cart', []);
        
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $quantity;
            Session::put('cart', $cart);
        }
        
        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }
        
        return redirect()->route('cart.index')->with('success', 'Cart updated!');
    }
    
    public function remove($productId)
    {
        $cart = Session::get('cart', []);
        
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            Session::put('cart', $cart);
        }
        
        return redirect()->route('cart.index')->with('success', 'Product removed from cart!');
    }
    
    public function clear()
    {
        Session::forget('cart');
        return redirect()->route('cart.index')->with('success', 'Cart cleared!');
    }
}