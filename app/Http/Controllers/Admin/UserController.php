<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Commande;
use App\Models\Wilaya;
use App\Models\Commune;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();
        
        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('tel', 'like', '%' . $search . '%');
            });
        }
        
        $users = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Stats
        $totalUsers = User::count();
        $newUsersThisMonth = User::whereMonth('created_at', now()->month)->count();
        $activeUsers = User::whereHas('commandes', function($q) {
            $q->where('etat', 2);
        })->count();
        
        return view('admin.users.index', compact('users', 'totalUsers', 'newUsersThisMonth', 'activeUsers'));
    }
    
    public function show($id)
    {
        $user = User::with(['wilaya', 'commune'])->findOrFail($id);
        
        // Get user orders
        $orders = Commande::with('produit')
            ->where('user_id', $id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        // Get user reviews
        $reviews = \App\Models\Star::with('produit')
            ->where('user_id', $id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Calculate total spent
        $totalSpent = 0;
        foreach ($orders as $order) {
            if ($order->etat == 2) {
                $totalSpent += ($order->produit->prix ?? 0) * $order->Qte;
            }
        }
        
        return view('admin.users.show', compact('user', 'orders', 'reviews', 'totalSpent'));
    }
    
    public function create()
    {
        $wilayas = Wilaya::all();
        return view('admin.users.create', compact('wilayas'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'tel' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'wilaya_id' => 'nullable|exists:wilayas,id',  // Changed from 'wilaya' to 'wilayas'
            'commune_id' => 'nullable|exists:communes,id'  // Changed from 'commune' to 'communes'
        ]);
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'tel' => $request->tel,
            'password' => Hash::make($request->password),
            'is_admin' => $request->is_admin ?? false,
            'wilaya_id' => $request->wilaya_id,
            'commune_id' => $request->commune_id
        ]);
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully!');
    }
    
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $wilayas = Wilaya::all();
        $communes = Commune::where('wilaya_id', $user->wilaya_id)->get();
        
        return view('admin.users.edit', compact('user', 'wilayas', 'communes'));
    }
    
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'tel' => 'nullable|string|max:20',
            'wilaya_id' => 'nullable|exists:wilayas,id',  // Changed from 'wilaya' to 'wilayas'
            'commune_id' => 'nullable|exists:communes,id'  // Changed from 'commune' to 'communes'
        ]);
        
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'tel' => $request->tel,
            'is_admin' => $request->is_admin ?? false,
            'wilaya_id' => $request->wilaya_id,
            'commune_id' => $request->commune_id
        ]);
        
        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8|confirmed']);
            $user->update(['password' => Hash::make($request->password)]);
        }
        
        return redirect()->route('admin.users.show', $user->id)
            ->with('success', 'User updated successfully!');
    }
    
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Don't allow deleting yourself
        if ($user->id == auth()->id()) {
            return redirect()->back()->with('error', 'You cannot delete your own account!');
        }
        
        // Check if user has orders
        if ($user->commandes()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete user with existing orders! Delete orders first.');
        }
        
        $user->delete();
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully!');
    }
}