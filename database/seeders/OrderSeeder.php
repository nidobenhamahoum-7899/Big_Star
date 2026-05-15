<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Commande;
use App\Models\User;
use App\Models\Produit;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $products = Produit::all();
        
        foreach ($users as $user) {
            // Create 2-3 orders per user
            $orderCount = rand(2, 3);
            
            for ($i = 0; $i < $orderCount; $i++) {
                $product = $products->random();
                $quantity = rand(1, 3);
                
                Commande::create([
                    'user_id' => $user->id,
                    'produit_id' => $product->id,
                    'Qte' => $quantity,
                    'etat' => rand(0, 2), // 0=pending, 1=processing, 2=completed
                    'etat_de_livraison' => rand(0, 2),
                    'type_de_livraison' => rand(0, 1) ? 'delivery' : 'pickup',
                    'toggale' => false,
                ]);
            }
        }
    }
}