<?php

namespace Database\Seeders;

use App\Models\CityMunicipality;
use App\Models\Province;
use App\Models\Region;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

class CityMunicipalitySeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/psgc/cities_municipalities.json');

        if (! File::exists($path)) {
            throw new RuntimeException("PSGC cities/municipalities dataset missing at {$path}");
        }

        $items = json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);
        $regionIds = Region::query()->pluck('id', 'code');
        $provinceIds = Province::query()->pluck('id', 'code');
        $now = now();

        $rows = [];

        foreach ($items as $item) {
            $regionId = $regionIds->get((string) $item['regionCode']);

            if ($regionId === null) {
                continue;
            }

            $provinceId = ! empty($item['provinceCode'])
                ? $provinceIds->get((string) $item['provinceCode'])
                : null;

            $rows[] = [
                'region_id' => $regionId,
                'province_id' => $provinceId,
                'code' => (string) $item['code'],
                'name' => $item['name'],
                'type' => ! empty($item['isCity']) ? 'City' : 'Municipality',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::transaction(function () use ($rows): void {
            foreach (array_chunk($rows, 500) as $chunk) {
                CityMunicipality::query()->upsert($chunk, ['code'], ['region_id', 'province_id', 'name', 'type', 'updated_at']);
            }
        });
    }
}
