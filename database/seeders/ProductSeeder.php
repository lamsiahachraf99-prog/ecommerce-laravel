<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Category name => list of [name, description, price (MAD), stock]
        $catalog = [
            'Kits' => [
                ['Football Home Kit', 'Jersey and shorts set in breathable, moisture-wicking fabric.', 449.00, 40],
                ['Football Away Kit', 'Lightweight jersey and shorts set with a contrast collar.', 449.00, 35],
                ['Goalkeeper Kit', 'Padded long-sleeve jersey, shorts and protective sleeves.', 399.00, 20],
                ['Kids Football Kit', 'Soft jersey and shorts set for ages 6 to 12.', 299.00, 45],
                ['Basketball Kit', 'Sleeveless jersey and mesh shorts set for indoor and outdoor play.', 349.00, 30],
                ['Running Kit', 'Quick-dry t-shirt and shorts with reflective details.', 299.00, 50],
                ['Training Tracksuit Kit', 'Zip jacket and tapered pants for warm-ups and training.', 499.00, 25],
                ['Cycling Kit', 'Jersey and padded bib shorts with a full-length zip.', 549.00, 18],
            ],
            'Shoes' => [
                ['Turf Football Boots', 'Lightweight boots with multi-stud soles for artificial turf.', 449.00, 30],
                ['Firm Ground Football Boots', 'Studded boots for natural grass pitches.', 599.00, 22],
                ['Indoor Futsal Shoes', 'Flat gum-rubber sole for indoor courts.', 349.00, 35],
                ['Lightweight Running Shoes', 'Cushioned road shoes for daily training and races.', 599.00, 40],
                ['Trail Running Shoes', 'Grippy outsole and reinforced toe for rough terrain.', 649.00, 20],
                ['Basketball High-Top Shoes', 'High-top shoes with ankle support and a cushioned sole.', 699.00, 18],
                ['Cross-Training Shoes', 'Stable flat sole for gym workouts and lifting.', 549.00, 28],
                ['Kids Football Boots', 'Flexible boots with easy-fit straps for young players.', 249.00, 38],
            ],
        ];

        Product::unguard();

        foreach ($catalog as $categoryName => $products) {
            $category = Category::where('name', $categoryName)->firstOrFail();

            foreach ($products as [$name, $description, $price, $stock]) {
                Product::updateOrCreate(
                    ['name' => $name, 'category_id' => $category->id],
                    ['description' => $description, 'price' => $price, 'stock' => $stock]
                );
            }
        }

        Product::reguard();
    }
}

