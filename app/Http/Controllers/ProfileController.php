<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Wilaya;
use App\Models\Commune;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user()->load(['wilaya', 'commune']);
        $wilayas = Wilaya::all();
        $communes = Commune::where('wilaya_id', $user->wilaya_id)->get();
        
        $ordersCount = $user->commandes()->count();
        $reviewsCount = $user->stars()->count();
        
        return view('profile.index', compact('user', 'wilayas', 'communes', 'ordersCount', 'reviewsCount'));
    }
    
    public function update(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'tel' => 'required|string|max:20',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'wilaya_id' => 'nullable|exists:wilayas,id',
            'commune_id' => 'nullable|exists:communes,id'
        ]);
        
        $user->update([
            'name' => $request->name,
            'tel' => $request->tel,
            'email' => $request->email,
            'wilaya_id' => $request->wilaya_id,
            'commune_id' => $request->commune_id
        ]);
        
        return redirect()->route('profile.index')
            ->with('success', 'Profile updated successfully!');
    }
    
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed'
        ]);
        
        $user = auth()->user();
        
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect!']);
        }
        
        $user->update([
            'password' => Hash::make($request->password)
        ]);
        
        return redirect()->route('profile.index')
            ->with('success', 'Password updated successfully!');
    }
}