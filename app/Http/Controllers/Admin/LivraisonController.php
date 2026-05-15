<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Livraison;
use App\Models\Wilaya;
use Illuminate\Http\Request;

class LivraisonController extends Controller
{
    public function index(Request $request)
    {
        $query = Livraison::query();
        
        // Search
        if ($request->has('search') && $request->search) {
            $query->where('nom_entrprise', 'like', '%' . $request->search . '%');
        }
        
        // Filter by wilaya
        if ($request->has('wilaya') && $request->wilaya) {
            $query->where('wilaya', 'like', '%' . $request->wilaya . '%');
        }
        
        $livraisons = $query->orderBy('nom_entrprise')->paginate(15);
        $wilayas = Wilaya::all();
        
        return view('admin.livraisons.index', compact('livraisons', 'wilayas'));
    }
    
    public function create()
    {
        $wilayas = Wilaya::all();
        return view('admin.livraisons.create', compact('wilayas'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nom_entrprise' => 'required|string|max:255',
            'wilaya' => 'required|string|max:255',
            'tarif' => 'nullable|integer|min:0',
            'stop_desk' => 'nullable|integer|min:0'
        ]);
        
        Livraison::create([
            'nom_entrprise' => $request->nom_entrprise,
            'wilaya' => $request->wilaya,
            'tarif' => $request->tarif,
            'stop_desk' => $request->stop_desk,
            'annule' => $request->has('annule') ? 1 : 0
        ]);
        
        return redirect()->route('admin.livraisons.index')
            ->with('success', 'Delivery company added successfully!');
    }
    
    public function edit($id)
    {
        $livraison = Livraison::findOrFail($id);
        $wilayas = Wilaya::all();
        return view('admin.livraisons.edit', compact('livraison', 'wilayas'));
    }
    
    public function update(Request $request, $id)
    {
        $livraison = Livraison::findOrFail($id);
        
        $request->validate([
            'nom_entrprise' => 'required|string|max:255',
            'wilaya' => 'required|string|max:255',
            'tarif' => 'nullable|integer|min:0',
            'stop_desk' => 'nullable|integer|min:0'
        ]);
        
        $livraison->update([
            'nom_entrprise' => $request->nom_entrprise,
            'wilaya' => $request->wilaya,
            'tarif' => $request->tarif,
            'stop_desk' => $request->stop_desk,
            'annule' => $request->has('annule') ? 1 : 0
        ]);
        
        return redirect()->route('admin.livraisons.index')
            ->with('success', 'Delivery company updated successfully!');
    }
    
    public function destroy($id)
    {
        $livraison = Livraison::findOrFail($id);
        $livraison->delete();
        
        return redirect()->route('admin.livraisons.index')
            ->with('success', 'Delivery company deleted successfully!');
    }
    
    public function toggleStatus($id)
    {
        $livraison = Livraison::findOrFail($id);
        $livraison->annule = !$livraison->annule;
        $livraison->save();
        
        $status = $livraison->annule ? 'deactivated' : 'activated';
        return redirect()->back()->with('success', "Delivery company {$status} successfully!");
    }
}