<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RegionSeeder::class,
            ProvinceSeeder::class,
            CityMunicipalitySeeder::class,
            BarangaySeeder::class,
            PositionSeeder::class,
            PoliticalPartySeeder::class,
            ElectionSeeder::class,
            UserSeeder::class,
            SettingSeeder::class,
            CandidateSeeder::class,
        ]);
    }
}
