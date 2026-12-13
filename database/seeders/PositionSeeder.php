<?php

namespace Database\Seeders;

use App\Enums\PositionLevel;
use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            ['name' => 'President', 'level' => PositionLevel::National, 'description' => 'Head of State and Head of Government of the Republic of the Philippines.'],
            ['name' => 'Vice President', 'level' => PositionLevel::National, 'description' => 'Second-highest executive official of the Republic of the Philippines.'],
            ['name' => 'Senator', 'level' => PositionLevel::National, 'description' => 'Member of the Senate of the Philippines elected nationwide.'],
            ['name' => 'House Representative', 'level' => PositionLevel::Regional, 'description' => 'Member of the House of Representatives representing a legislative district or sector.'],
            ['name' => 'Governor', 'level' => PositionLevel::Provincial, 'description' => 'Chief executive of a provincial government.'],
            ['name' => 'Vice Governor', 'level' => PositionLevel::Provincial, 'description' => 'Presiding officer of the Sangguniang Panlalawigan.'],
            ['name' => 'Provincial Board Member', 'level' => PositionLevel::Provincial, 'description' => 'Member of the Sangguniang Panlalawigan.'],
            ['name' => 'Mayor', 'level' => PositionLevel::City, 'description' => 'Chief executive of a city or municipal government.'],
            ['name' => 'Vice Mayor', 'level' => PositionLevel::City, 'description' => 'Presiding officer of the Sangguniang Panlungsod or Sangguniang Bayan.'],
            ['name' => 'City Councilor', 'level' => PositionLevel::City, 'description' => 'Member of the Sangguniang Panlungsod.'],
            ['name' => 'Municipal Councilor', 'level' => PositionLevel::Municipal, 'description' => 'Member of the Sangguniang Bayan.'],
            ['name' => 'Barangay Captain', 'level' => PositionLevel::Barangay, 'description' => 'Punong Barangay, chief executive of the barangay.'],
            ['name' => 'Barangay Kagawad', 'level' => PositionLevel::Barangay, 'description' => 'Member of the Sangguniang Barangay.'],
            ['name' => 'SK Chairperson', 'level' => PositionLevel::Barangay, 'description' => 'Chairperson of the Sangguniang Kabataan.'],
            ['name' => 'SK Kagawad', 'level' => PositionLevel::Barangay, 'description' => 'Member of the Sangguniang Kabataan council.'],
        ];

        foreach ($positions as $position) {
            Position::query()->updateOrCreate(
                ['name' => $position['name']],
                [
                    'level' => $position['level'],
                    'description' => $position['description'],
                ],
            );
        }
    }
}
