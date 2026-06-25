<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rate;

class RateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if a row already exists
        if (Rate::count() === 0) {
            Rate::create([
                'monday_rate'    => 0.80,
                'tuesday_rate'   => 0.80,
                'wednesday_rate' => 0.80,
                'thursday_rate'  => 0.80,
                'friday_rate'    => 0.80,
                'saturday_rate'  => 0.90,
                'sunday_rate'    => 1.10,
                'special_rate'   => 1.20,
            ]);
        }
    }
}
