<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Store;
use Illuminate\Support\Facades\Schema;

class StoreSeeder extends Seeder
{
    public function run()
    {
        Schema::disableForeignKeyConstraints();
        Store::truncate();
        Schema::enableForeignKeyConstraints();

        $products = [
            // --- 1. Dumbbells & Weights (دامبلز وأوزان) ---
            ['id' => 1, 'name' => 'Hex Rubber Dumbbell 5kg', 'category' => 'Dumbbells', 'description' => 'Solid hex design for stable workouts.', 'price' => 600, 'image_url' => 'https://images.pexels.com/photos/3837393/pexels-photo-3837393.jpeg?auto=compress&w=800'],
            ['id' => 2, 'name' => 'Adjustable Dumbbells (Pair)', 'category' => 'Dumbbells', 'description' => 'Change weights from 2kg to 24kg instantly.', 'price' => 9500, 'image_url' => 'https://images.unsplash.com/photo-1584735935682-2f2b69dff9d2?q=80&w=800'],
            ['id' => 3, 'name' => 'Olympic Iron Barbell', 'category' => 'Dumbbells', 'description' => 'Professional 7ft bar for heavy lifting.', 'price' => 4800, 'image_url' => 'https://images.unsplash.com/photo-1541534741688-6078c6bfb5c5?q=80&w=800'],
            ['id' => 4, 'name' => 'Cast Iron Kettlebell 12kg', 'category' => 'Dumbbells', 'description' => 'Classic kettlebell for swings and functional power.', 'price' => 1400, 'image_url' => 'https://images.unsplash.com/photo-1620188467120-5042ed1eb5da?q=80&w=800'],
            ['id' => 5, 'name' => 'Rubber Bumper Plates 20kg', 'category' => 'Dumbbells', 'description' => 'Shock-absorbent plates for deadlifts.', 'price' => 2800, 'image_url' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=800'],
            ['id' => 6, 'name' => 'EZ Curl Barbell', 'category' => 'Dumbbells', 'description' => 'W-shaped bar for bicep and tricep isolation.', 'price' => 1950, 'image_url' => 'https://images.unsplash.com/photo-1581009146145-b5ef050c2e1e?q=80&w=800'],
            ['id' => 7, 'name' => 'Chrome Dumbbell Set', 'category' => 'Dumbbells', 'description' => 'Shiny chrome finish with comfortable grip.', 'price' => 3200, 'image_url' => 'https://images.unsplash.com/photo-1576678927484-cc907957088c?q=80&w=800'],
            ['id' => 8, 'name' => 'Sandbag Training Weight', 'category' => 'Dumbbells', 'description' => 'Adjustable sandbag for functional training.', 'price' => 1100, 'image_url' => 'https://images.pexels.com/photos/4327116/pexels-photo-4327116.jpeg?auto=compress&w=800'],
            ['id' => 9, 'name' => 'Kettlebell 24kg (Heavy)', 'category' => 'Dumbbells', 'description' => 'Elite level kettlebell for strength.', 'price' => 2600, 'image_url' => 'https://images.pexels.com/photos/4325451/pexels-photo-4325451.jpeg?auto=compress&w=800'],
            ['id' => 10, 'name' => 'Tri-Grip Weight Set', 'category' => 'Dumbbells', 'description' => 'Standard plates with handles for easy loading.', 'price' => 3900, 'image_url' => 'https://images.pexels.com/photos/1092878/pexels-photo-1092878.jpeg?auto=compress&w=800'],

            // --- 2. Machines (أجهزة جري وصدر ورجل) ---
            ['id' => 11, 'name' => 'Pro Running Treadmill', 'category' => 'Machines', 'description' => 'Foldable treadmill with heart rate monitor.', 'price' => 35000, 'image_url' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?q=80&w=800'],
            ['id' => 12, 'name' => '45 Degree Leg Press', 'category' => 'Machines', 'description' => 'Target quads and glutes with heavy resistance.', 'price' => 48000, 'image_url' => 'https://images.unsplash.com/photo-1591504712282-79e12c7823e1?q=80&w=800'],
            ['id' => 13, 'name' => 'Seated Chest Press', 'category' => 'Machines', 'description' => 'Isolate chest muscles safely.', 'price' => 32000, 'image_url' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?q=80&w=800'],
            ['id' => 14, 'name' => 'Magnetic Exercise Bike', 'category' => 'Machines', 'description' => 'Silent and smooth indoor cycling.', 'price' => 16500, 'image_url' => 'https://images.unsplash.com/photo-1594882645126-14020914d58d?q=80&w=800'],
            ['id' => 15, 'name' => 'Air Rower Machine', 'category' => 'Machines', 'description' => 'Full body cardio and back workout.', 'price' => 24000, 'image_url' => 'https://images.unsplash.com/photo-1599058945522-28d584b6f0ff?q=80&w=800'],
            ['id' => 16, 'name' => 'Smith Machine Station', 'category' => 'Machines', 'description' => 'Multi-purpose rack for safe squats.', 'price' => 55000, 'image_url' => 'https://images.unsplash.com/photo-1540497077202-7c8a3999166f?q=80&w=800'],
            ['id' => 17, 'name' => 'Dual Cable Crossover', 'category' => 'Machines', 'description' => 'Versatile pulley machine for whole body.', 'price' => 62000, 'image_url' => 'https://images.unsplash.com/photo-1540497077202-7c8a3999166f?q=80&w=800'],
            ['id' => 18, 'name' => 'Leg Extension Machine', 'category' => 'Machines', 'description' => 'Isolate quadriceps effectively.', 'price' => 29000, 'image_url' => 'https://images.unsplash.com/photo-1591504712282-79e12c7823e1?q=80&w=800'],
            ['id' => 19, 'name' => 'Professional Stair Master', 'category' => 'Machines', 'description' => 'Intense cardio and lower body training.', 'price' => 42000, 'image_url' => 'https://images.unsplash.com/photo-1571388340050-711756535560?q=80&w=800'],
            ['id' => 20, 'name' => 'Incline Weight Bench', 'category' => 'Machines', 'description' => 'Multi-adjustable bench for chest press.', 'price' => 7500, 'image_url' => 'https://images.unsplash.com/photo-1597452485669-2c7bb5fef90d?q=80&w=800'],

            // --- 3. Protein & Supplements (مكملات) ---
            ['id' => 21, 'name' => 'Whey Protein Isolate', 'category' => 'Protein', 'description' => 'Pure protein for muscle building.', 'price' => 4500, 'image_url' => 'https://images.pexels.com/photos/4058411/pexels-photo-4058411.jpeg?auto=compress&w=800'],
            ['id' => 22, 'name' => 'Creatine Monohydrate', 'category' => 'Protein', 'description' => 'Boost strength and muscle volume.', 'price' => 1600, 'image_url' => 'https://images.pexels.com/photos/927546/pexels-photo-927546.jpeg?auto=compress&w=800'],
            ['id' => 23, 'name' => 'Pre-Workout Energy', 'category' => 'Protein', 'description' => 'High focus and explosive energy.', 'price' => 2100, 'image_url' => 'https://images.pexels.com/photos/4058411/pexels-photo-4058411.jpeg?auto=compress&w=800'],
            ['id' => 24, 'name' => 'BCAA Amino Acids', 'category' => 'Protein', 'description' => 'Intra-workout recovery and hydration.', 'price' => 1250, 'image_url' => 'https://images.pexels.com/photos/927546/pexels-photo-927546.jpeg?auto=compress&w=800'],
            ['id' => 25, 'name' => 'Mass Gainer 5kg', 'category' => 'Protein', 'description' => 'High calorie for hard gainers.', 'price' => 4200, 'image_url' => 'https://images.pexels.com/photos/4058411/pexels-photo-4058411.jpeg?auto=compress&w=800'],
            ['id' => 26, 'name' => 'Casein Night Protein', 'category' => 'Protein', 'description' => 'Slow release protein for sleep recovery.', 'price' => 4800, 'image_url' => 'https://images.pexels.com/photos/4058411/pexels-photo-4058411.jpeg?auto=compress&w=800'],
            ['id' => 27, 'name' => 'Multi-Vitamin Pack', 'category' => 'Protein', 'description' => 'Daily essential nutrients for athletes.', 'price' => 950, 'image_url' => 'https://images.pexels.com/photos/5937039/pexels-photo-5937039.jpeg?auto=compress&w=800'],
            ['id' => 28, 'name' => 'Omega 3 Fish Oil', 'category' => 'Protein', 'description' => 'Heart and joint health support.', 'price' => 750, 'image_url' => 'https://images.pexels.com/photos/5937039/pexels-photo-5937039.jpeg?auto=compress&w=800'],
            ['id' => 29, 'name' => 'L-Carnitine Liquid', 'category' => 'Protein', 'description' => 'Metabolism and fat energy support.', 'price' => 1400, 'image_url' => 'https://images.pexels.com/photos/927546/pexels-photo-927546.jpeg?auto=compress&w=800'],
            ['id' => 30, 'name' => 'Energy Protein Bar', 'category' => 'Protein', 'description' => 'High protein snack for on-the-go.', 'price' => 150, 'image_url' => 'https://images.unsplash.com/photo-1622484211148-716598e04144?q=80&w=800'],

            // --- 4. Accessories (إكسسوارات) ---
            ['id' => 31, 'name' => 'Non-Slip Yoga Mat', 'category' => 'Accessories', 'description' => 'Extra thick 10mm cushioning.', 'price' => 700, 'image_url' => 'https://images.unsplash.com/photo-1592431690192-383794172f8a?q=80&w=800'],
            ['id' => 32, 'name' => 'High Speed Jump Rope', 'category' => 'Accessories', 'description' => 'Adjustable wire rope for cardio.', 'price' => 450, 'image_url' => 'https://images.unsplash.com/photo-1599058917233-35f939768668?q=80&w=800'],
            ['id' => 33, 'name' => 'Resistance Bands (Set)', 'category' => 'Accessories', 'description' => '5 different levels of resistance.', 'price' => 850, 'image_url' => 'https://images.unsplash.com/photo-1517130038641-a774d04afb3c?q=80&w=800'],
            ['id' => 34, 'name' => 'Leather Weightlifting Belt', 'category' => 'Accessories', 'description' => 'Support for lower back during squats.', 'price' => 1800, 'image_url' => 'https://images.unsplash.com/photo-1594381898411-846e7d193883?q=80&w=800'],
            ['id' => 35, 'name' => 'Foam Roller Pro', 'category' => 'Accessories', 'description' => 'Muscle recovery and massage tool.', 'price' => 600, 'image_url' => 'https://images.unsplash.com/photo-1600881333168-2ed492e54363?q=80&w=800'],
            ['id' => 36, 'name' => 'Gym Training Gloves', 'category' => 'Accessories', 'description' => 'Breathable and padded palm protection.', 'price' => 550, 'image_url' => 'https://images.pexels.com/photos/4327116/pexels-photo-4327116.jpeg?auto=compress&w=800'],
            ['id' => 37, 'name' => 'Protein Shaker 700ml', 'category' => 'Accessories', 'description' => 'Leak-proof with whisk ball.', 'price' => 350, 'image_url' => 'https://images.pexels.com/photos/4167541/pexels-photo-4167541.jpeg?auto=compress&w=800'],
            ['id' => 38, 'name' => 'Sports Duffel Bag', 'category' => 'Accessories', 'description' => 'Waterproof bag with shoe compartment.', 'price' => 2500, 'image_url' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?q=80&w=800'],
            ['id' => 39, 'name' => 'Wrist Support Wraps', 'category' => 'Accessories', 'description' => 'Maximum support for heavy presses.', 'price' => 400, 'image_url' => 'https://images.pexels.com/photos/4327024/pexels-photo-4327024.jpeg?auto=compress&w=800'],
            ['id' => 40, 'name' => 'Gym Towel Microfiber', 'category' => 'Accessories', 'description' => 'Super absorbent and quick drying.', 'price' => 250, 'image_url' => 'https://images.pexels.com/photos/1552249/pexels-photo-1552249.jpeg?auto=compress&w=800'],
        ];

        foreach ($products as $product) {
            Store::create($product);
        }
    }
}