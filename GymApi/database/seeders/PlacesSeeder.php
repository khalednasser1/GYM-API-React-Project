<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Places;

class PlacesSeeder extends Seeder
{
    public function run(): void
    {
        $places = [
            // القاهرة
            ['title' => 'Iron Gym Nasr City', 'openTime' => '08:00 AM', 'closingTime' => '11:00 PM', 'phone' => '01011112222', 'governorate' => 'Cairo', 'location' => 'Nasr City'],
            ['title' => 'Power Gym Maadi', 'openTime' => '07:00 AM', 'closingTime' => '10:00 PM', 'phone' => '01033334444', 'governorate' => 'Cairo', 'location' => 'Maadi'],

            // الجيزة
            ['title' => 'Giza Gym Dokki', 'openTime' => '08:00 AM', 'closingTime' => '11:00 PM', 'phone' => '01177778888', 'governorate' => 'Giza', 'location' => 'Dokki'],
            ['title' => 'Elite Gym Mohandessin', 'openTime' => '06:00 AM', 'closingTime' => '10:00 PM', 'phone' => '01188889999', 'governorate' => 'Giza', 'location' => 'Mohandessin'],

            // أسيوط
            ['title' => 'Asyut Gym Center 1', 'openTime' => '08:00 AM', 'closingTime' => '10:00 PM', 'phone' => '01211112222', 'governorate' => 'Asyut', 'location' => 'City Center'],
            ['title' => 'Asyut Gym Center 2', 'openTime' => '07:00 AM', 'closingTime' => '09:00 PM', 'phone' => '01233334444', 'governorate' => 'Asyut', 'location' => 'El Badari'],

            // الإسماعيلية
            ['title' => 'Ismailia Fitness 1', 'openTime' => '06:00 AM', 'closingTime' => '10:00 PM', 'phone' => '01255556666', 'governorate' => 'Ismailia', 'location' => 'El Shatei'],
            ['title' => 'Ismailia Fitness 2', 'openTime' => '07:00 AM', 'closingTime' => '11:00 PM', 'phone' => '01277778888', 'governorate' => 'Ismailia', 'location' => 'El Kafr'],

            // الإسكندرية
            ['title' => 'Alex Gym Smouha', 'openTime' => '09:00 AM', 'closingTime' => '12:00 AM', 'phone' => '01299990000', 'governorate' => 'Alexandria', 'location' => 'Smouha'],
            ['title' => 'Alex Gym Montazah', 'openTime' => '08:00 AM', 'closingTime' => '11:00 PM', 'phone' => '01288881111', 'governorate' => 'Alexandria', 'location' => 'Montazah'],

            // مرسى مطروح
            ['title' => 'Matrouh Gym 1', 'openTime' => '07:00 AM', 'closingTime' => '10:00 PM', 'phone' => '01511112222', 'governorate' => 'Marsa Matrouh', 'location' => 'El Hamra'],
            ['title' => 'Matrouh Gym 2', 'openTime' => '08:00 AM', 'closingTime' => '11:00 PM', 'phone' => '01533334444', 'governorate' => 'Marsa Matrouh', 'location' => 'El Alamein'],

            // الغردقة
            ['title' => 'Hurghada Gym 1', 'openTime' => '06:00 AM', 'closingTime' => '10:00 PM', 'phone' => '01555556666', 'governorate' => 'Hurghada', 'location' => 'Sahl Hasheesh'],
            ['title' => 'Hurghada Gym 2', 'openTime' => '07:00 AM', 'closingTime' => '11:00 PM', 'phone' => '01577778888', 'governorate' => 'Hurghada', 'location' => 'El Kawther'],

            // الأقصر
            ['title' => 'Luxor Gym 1', 'openTime' => '08:00 AM', 'closingTime' => '10:00 PM', 'phone' => '01211113333', 'governorate' => 'Luxor', 'location' => 'Corniche'],
            ['title' => 'Luxor Gym 2', 'openTime' => '07:00 AM', 'closingTime' => '11:00 PM', 'phone' => '01222224444', 'governorate' => 'Luxor', 'location' => 'El Karnak'],

            // أسوان
            ['title' => 'Aswan Gym 1', 'openTime' => '06:00 AM', 'closingTime' => '10:00 PM', 'phone' => '01255557777', 'governorate' => 'Aswan', 'location' => 'City Center'],
            ['title' => 'Aswan Gym 2', 'openTime' => '07:00 AM', 'closingTime' => '11:00 PM', 'phone' => '01266668888', 'governorate' => 'Aswan', 'location' => 'Kom Ombo'],

            // الوادي الجديد
            ['title' => 'New Valley Gym 1', 'openTime' => '08:00 AM', 'closingTime' => '10:00 PM', 'phone' => '01511113333', 'governorate' => 'New Valley', 'location' => 'Dakhla'],
            ['title' => 'New Valley Gym 2', 'openTime' => '07:00 AM', 'closingTime' => '11:00 PM', 'phone' => '01522224444', 'governorate' => 'New Valley', 'location' => 'Kharga'],
        ];

        foreach ($places as $p) {
            Places::create($p); // بما أن المفاتيح مطابقة لأسماء الأعمدة، هذا السطر يكفي!
        }
    }
}