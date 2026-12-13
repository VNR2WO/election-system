<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/psgc/regions.json');

        if (! File::exists($path)) {
            throw new RuntimeException("PSGC regions dataset missing at {$path}");
        }

        $items = json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);
        $now = now();

        $rows = array_map(function (array $item) use ($now): array {
            $name = $item['regionName'] !== $item['name']
                ? "{$item['regionName']} - {$item['name']}"
                : $item['name'];

            return [
                'code' => (string) $item['code'],
                'name' => $name,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }, $items);

        DB::transaction(function () use ($rows): void {
            Region::query()->upsert($rows, ['code'], ['name', 'updated_at']);
        });
    }
}
