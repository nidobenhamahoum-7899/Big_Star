<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Star;
use App\Models\User;
use App\Models\Produit;
use App\Models\Commande;

class DetailedStarSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $products = Produit::all();
        
        // Detailed review comments by rating
        $reviews = [
            1 => [
                'Terrible quality, fell apart after one wash.',
                'Very disappointed, not as described at all.',
                'Waste of money, would not recommend.',
                'Poor quality material and bad stitching.',
                'Size completely wrong, doesn\'t fit.',
                'Color is完全不同 from the picture.',
                'Delivery took forever and product is cheap.',
            ],
            2 => [
                'Not great quality, but okay for the price.',
                'Could be better, expected more.',
                'Decent but has some issues.',
                'Average at best, nothing special.',
                'Slightly disappointed with the quality.',
            ],
            3 => [
                'It\'s okay, nothing special but works.',
                'Average product, meets basic expectations.',
                'Good enough for the price point.',
                'Decent quality, but delivery was slow.',
                'Fair product, would buy again if on sale.',
            ],
            4 => [
                'Very good product, almost perfect!',
                'Great quality and fast shipping.',
                'Really nice, would recommend to friends.',
                'Good value for money, satisfied with purchase.',
                'Comfortable and looks great!',
            ],
            5 => [
                'Absolutely perfect! Love everything about it.',
                'Best purchase ever! Excellent quality!',
                'Amazing product, exceeded all expectations!',
                'Perfect fit, great material, will buy again!',
                'Outstanding quality and fast delivery!',
                'Could not be happier with this purchase!',
                'Highly recommended! Worth every penny.',
            ],
        ];
        
        foreach ($products as $product) {
            // Get users who actually purchased this product
            $usersWhoPurchased = Commande::where('produit_id', $product->id)
                ->where('etat', 2) // Only completed orders
                ->pluck('user_id')
                ->unique();
            
            // If no purchases, use random users
            if ($usersWhoPurchased->isEmpty()) {
                $usersWhoPurchased = $users->random(min(5, $users->count()))->pluck('id');
            }
            
            // Generate reviews from users who purchased
            foreach ($usersWhoPurchased as $userId) {
                // 80% chance that a user who purchased leaves a review
                if (rand(1, 100) <= 80) {
                    $rating = $this->getRealisticRating();
                    $reviewsForRating = $reviews[$rating];
                    
                    Star::create([
                        'produit_id' => $product->id,
                        'user_id' => $userId,
                        'value' => $rating,
                        'comment' => $reviewsForRating[array_rand($reviewsForRating)],
                        'created_at' => now()->subDays(rand(1, 60)),
                    ]);
                }
            }
            
            // Add some anonymous reviews (users who didn't purchase but reviewed)
            $anonymousReviews = rand(0, 2);
            for ($i = 0; $i < $anonymousReviews; $i++) {
                $randomUser = $users->random();
                $rating = rand(3, 5); // Anonymous reviews tend to be positive
                $reviewsForRating = $reviews[$rating];
                
                // Check if this user already reviewed
                $existingReview = Star::where('produit_id', $product->id)
                    ->where('user_id', $randomUser->id)
                    ->exists();
                
                if (!$existingReview) {
                    Star::create([
                        'produit_id' => $product->id,
                        'user_id' => $randomUser->id,
                        'value' => $rating,
                        'comment' => $reviewsForRating[array_rand($reviewsForRating)],
                        'created_at' => now()->subDays(rand(1, 90)),
                    ]);
                }
            }
        }
    }
    
    /**
     * Get realistic rating distribution (more likely to get 4-5 stars)
     */
    private function getRealisticRating(): int
    {
        $rand = mt_rand(1, 100);
        
        if ($rand <= 8) {
            return 1; // 8% 1-star
        } elseif ($rand <= 18) {
            return 2; // 10% 2-star
        } elseif ($rand <= 30) {
            return 3; // 12% 3-star
        } elseif ($rand <= 55) {
            return 4; // 25% 4-star
        } else {
            return 5; // 45% 5-star
        }
    }
}