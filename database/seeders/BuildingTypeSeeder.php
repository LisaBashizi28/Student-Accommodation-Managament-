<?php

namespace Database\Seeders;

use App\Models\BuildingType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BuildingTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        BuildingType::create([
            'name' => 'Student',
            'slug' => 'student',
            'description' => 'Student accommodation buildings',
            'is_active' => true,
        ]);

        BuildingType::create([
            'name' => 'Residential',
            'slug' => 'residential',
            'description' => 'Residential accommodation buildings',
            'is_active' => true,
        ]);
    }
}
