<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }
        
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
        
        $user = auth()->user();
        $wilayas = \App\Models\Wilaya::all();
        
        return view('checkout.index', compact('cartItems', 'total', 'user', 'wilayas'));
    }
    
    public function process(Request $request)
    {
        $request->validate([
            'delivery_type' => 'required|string',
            'wilaya_id' => 'required_if:delivery_type,delivery',
            'commune_id' => 'required_if:delivery_type,delivery',
            'address' => 'required_if:delivery_type,delivery|string|max:500'
        ]);
        
        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }
        
        DB::beginTransaction();
        
        try {
            foreach ($cart as $productId => $details) {
                $product = Produit::find($productId);
                
                // Check stock again before finalizing
                if (!$product || $product->nb_rest < $details['quantity']) {
                    throw new \Exception("Product {$product->nom_produit} is out of stock!");
                }
            }
            
            // Create order for each product (or combine into one order)
            $orders = [];
            foreach ($cart as $productId => $details) {
                $product = Produit::find($productId);
                
                $order = Commande::create([
                    'user_id' => auth()->id(),
                    'produit_id' => $productId,
                    'Qte' => $details['quantity'],
                    'etat' => 0, // 0 = pending
                    'etat_de_livraison' => 0,
                    'type_de_livraison' => $request->delivery_type,
                    'toggale' => false
                ]);
                
                // Decrease stock
                $product->decrement('nb_rest', $details['quantity']);
                
                $orders[] = $order;
            }
            
            // Clear the cart
            Session::forget('cart');
            
            DB::commit();
            
            return redirect()->route('checkout.confirmation', ['orderId' => $orders[0]->id])
                ->with('success', 'Order placed successfully!');
                
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to process order: ' . $e->getMessage());
        }
    }
    
    public function confirmation($orderId)
    {
        $order = Commande::with('produit')->findOrFail($orderId);
        
        // Make sure the order belongs to the authenticated user
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }
        
        return view('checkout.confirmation', compact('order'));
    }
}