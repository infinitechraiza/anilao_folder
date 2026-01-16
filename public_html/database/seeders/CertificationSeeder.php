<?php

namespace Database\Seeders;

use App\Models\Certification;
use Illuminate\Database\Seeder;

class CertificationSeeder extends Seeder
{
    public function run(): void
    {
        Certification::create([
            'name' => 'PADI Open Water Diver',
            'level' => 1,
            'description' => 'Your first step into the underwater world. Learn basic diving skills and safety.',
            'prerequisites' => ['Must be 10+ years old', 'Basic swimming ability', 'Medical clearance'],
            'duration_days' => 3,
            'price' => 450.00,
            'min_age' => 10,
            'max_depth' => 18,
        ]);

        Certification::create([
            'name' => 'PADI Advanced Open Water Diver',
            'level' => 2,
            'description' => 'Advance your diving skills with specialty dives and deeper exploration.',
            'prerequisites' => ['PADI Open Water Diver certification', 'Must be 12+ years old'],
            'duration_days' => 2,
            'price' => 350.00,
            'min_age' => 12,
            'max_depth' => 30,
        ]);

        Certification::create([
            'name' => 'PADI Rescue Diver',
            'level' => 3,
            'description' => 'Learn to prevent and manage problems underwater and become a more confident diver.',
            'prerequisites' => ['PADI Advanced Open Water Diver', 'PADI Emergency First Response certification', 'Must be 12+ years old'],
            'duration_days' => 4,
            'price' => 500.00,
            'min_age' => 12,
            'max_depth' => 30,
        ]);

        Certification::create([
            'name' => 'PADI Divemaster',
            'level' => 4,
            'description' => 'Your first step into the professional diving world. Lead dives and assist instructors.',
            'prerequisites' => ['PADI Rescue Diver certification', '40+ logged dives', 'Must be 18+ years old', 'Medical clearance'],
            'duration_days' => 14,
            'price' => 800.00,
            'min_age' => 18,
            'max_depth' => 40,
        ]);

        Certification::create([
            'name' => 'PADI Open Water Scuba Instructor',
            'level' => 5,
            'description' => 'Become a certified diving instructor and teach others the joy of diving.',
            'prerequisites' => ['PADI Divemaster certification', '100+ logged dives', 'Must be 18+ years old', 'Instructor Development Course completion'],
            'duration_days' => 21,
            'price' => 1200.00,
            'min_age' => 18,
            'max_depth' => 40,
        ]);
    }
}
