<?php

namespace Database\Seeders; // أضف هذا السطر

use Illuminate\Database\Seeder;
use App\Models\GYM;

class GYMSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'title' => 'Basic Gym',
                'fontawesome' => 'fa-dumbbell',
                'description' => 'Basic gym access',
                'price' => 300,
            ],
            [
                'title' => 'Standard Gym',
                'fontawesome' => 'fa-fire',
                'description' => 'Gym + cardio',
                'price' => 500,
            ],
            [
                'title' => 'Premium Gym',
                'fontawesome' => 'fa-crown',
                'description' => 'All access + trainer',
                'price' => 800,
            ],
            [
                'title' => 'Student Gym',
                'fontawesome' => 'fa-graduation-cap',
                'description' => 'Discount plan for students',
                'price' => 200,
            ],
            [
                'title' => 'VIP Gym',
                'fontawesome' => 'fa-star',
                'description' => 'VIP access and services',
                'price' => 1200,
            ],
        ];

        foreach ($data as $item) {
            GYM::create($item);
        }
    }
}