<?php

namespace Database\Seeders;

use App\Models\Barangay;
use App\Models\CityMunicipality;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

class BarangaySeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/psgc/barangays.json');

        if (! File::exists($path)) {
            throw new RuntimeException("PSGC barangays dataset missing at {$path}");
        }

        DB::disableQueryLog();

        $items = json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);
        $cityMunicipalityIds = CityMunicipality::query()->pluck('id', 'code');
        $now = now();

        $rows = [];

        foreach ($items as $item) {
            $parentCode = $item['cityCode'] ?: ($item['municipalityCode'] ?: null);

            if (! $parentCode) {
                continue;
            }

            $cityMunicipalityId = $cityMunicipalityIds->get((string) $parentCode);

            if ($cityMunicipalityId === null) {
                continue;
            }

            $rows[] = [
                'city_municipality_id' => $cityMunicipalityId,
                'code' => (string) $item['code'],
                'name' => $item['name'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        unset($items);

        DB::transaction(function () use ($rows): void {
            foreach (array_chunk($rows, 1000) as $chunk) {
                Barangay::query()->upsert($chunk, ['code'], ['city_municipality_id', 'name', 'updated_at']);
            }
        });
    }
}
