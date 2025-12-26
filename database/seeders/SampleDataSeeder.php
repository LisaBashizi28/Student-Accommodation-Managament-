<?php

namespace Database\Seeders;

use App\Models\BuildingType;
use App\Models\Site;
use App\Models\Block;
use App\Models\Unit;
use App\Models\Floor;
use App\Models\Room;
use App\Models\Bed;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get student building type
        $studentType = BuildingType::where('slug', 'student')->first();

        // Create Ekaïa site
        $site = Site::create([
            'building_type_id' => $studentType->id,
            'name' => 'Ekhaya',
            'code' => 'EKHAYA',
            'address' => '123 Main Campus Street',
            'city' => 'Pretoria',
            'province' => 'Gauteng',
            'postal_code' => '2000',
            'is_active' => true,
        ]);

        // Create 3 blocks (instead of 27 for demo)
        for ($b = 1; $b <= 3; $b++) {
            $block = Block::create([
                'site_id' => $site->id,
                'name' => "Block {$b}",
                'code' => "EKHAYA-B{$b}",
                'total_floors' => 5,
                'is_active' => true,
            ]);

            // Create 2 units per block
            for ($u = 1; $u <= 2; $u++) {
                $unit = Unit::create([
                    'block_id' => $block->id,
                    'name' => "Unit {$u}",
                    'unique_number' => "EKHAYA-B{$b}-U{$u}",
                    'description' => "Unit {$u} in Block {$b}",
                    'is_active' => true,
                ]);

                // Create 3 floors per unit
                for ($f = 1; $f <= 3; $f++) {
                    $floor = Floor::create([
                        'unit_id' => $unit->id,
                        'name' => "Floor {$f}",
                        'floor_number' => $f,
                        'total_rooms' => 10,
                        'is_active' => true,
                    ]);

                    // Create 10 rooms per floor
                    for ($r = 1; $r <= 10; $r++) {
                        $roomType = ($r % 3 === 0) ? 'sharing' : 'single';
                        $capacity = $roomType === 'sharing' ? 2 : 1;

                        $room = Room::create([
                            'floor_id' => $floor->id,
                            'room_number' => sprintf('%d%02d', $f, $r),
                            'room_type' => $roomType,
                            'capacity' => $capacity,
                            'price_per_month' => $roomType === 'sharing' ? 2500 : 5000,
                            'status' => 'vacant',
                            'is_active' => true,
                        ]);

                        // Create beds for the room
                        if ($roomType === 'sharing') {
                            Bed::create([
                                'room_id' => $room->id,
                                'bed_label' => 'A',
                                'is_occupied' => false,
                            ]);
                            Bed::create([
                                'room_id' => $room->id,
                                'bed_label' => 'B',
                                'is_occupied' => false,
                            ]);
                        } else {
                            Bed::create([
                                'room_id' => $room->id,
                                'bed_label' => 'Single',
                                'is_occupied' => false,
                            ]);
                        }
                    }
                }
            }
        }
    }
}
