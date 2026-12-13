<?php

namespace Database\Seeders;

use App\Models\Province;
use App\Models\Region;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

class ProvinceSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/psgc/provinces.json');

        if (! File::exists($path)) {
            throw new RuntimeException("PSGC provinces dataset missing at {$path}");
        }

        $items = json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);
        $regionIds = Region::query()->pluck('id', 'code');
        $now = now();

        $rows = [];

        foreach ($items as $item) {
            $regionId = $regionIds->get((string) $item['regionCode']);

            if ($regionId === null) {
                continue;
            }

            $rows[] = [
                'region_id' => $regionId,
                'code' => (string) $item['code'],
                'name' => $item['name'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::transaction(function () use ($rows): void {
            foreach (array_chunk($rows, 200) as $chunk) {
                Province::query()->upsert($chunk, ['code'], ['region_id', 'name', 'updated_at']);
            }
        });
    }
}
