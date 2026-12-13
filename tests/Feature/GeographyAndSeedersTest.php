<?php

use App\Models\Barangay;
use App\Models\CityMunicipality;
use App\Models\Position;
use App\Models\Province;
use App\Models\Region;
use App\Models\User;
use Database\Seeders\PoliticalPartySeeder;
use Database\Seeders\PositionSeeder;
use Database\Seeders\ProvinceSeeder;
use Database\Seeders\RegionSeeder;

test('dependent geography endpoints return accurate cascading records including independent cities', function () {
    $user = User::factory()->approved()->create();

    $region = Region::factory()->create(['name' => 'Region IV-A']);
    $province = Province::factory()->for($region)->create(['name' => 'Cavite']);
    $city = CityMunicipality::factory()->forProvince($province)->create(['name' => 'City of Bacoor', 'type' => 'City']);
    $barangay = Barangay::factory()->for($city)->create(['name' => 'Molino I']);

    $ncr = Region::factory()->create(['name' => 'NCR']);
    $manila = CityMunicipality::factory()->independent()->create(['region_id' => $ncr->id, 'name' => 'City of Manila']);

    $this->actingAs($user)
        ->getJson(route('geography.provinces', ['region_id' => $region->id]))
        ->assertOk()
        ->assertJsonPath('has_independent_cities', false)
        ->assertJsonFragment(['name' => 'Cavite']);

    $this->actingAs($user)
        ->getJson(route('geography.provinces', ['region_id' => $ncr->id]))
        ->assertOk()
        ->assertJsonPath('has_independent_cities', true)
        ->assertJsonCount(0, 'provinces');

    $this->actingAs($user)
        ->getJson(route('geography.cities', ['region_id' => $region->id, 'province_id' => $province->id]))
        ->assertOk()
        ->assertJsonFragment(['name' => 'City of Bacoor']);

    $this->actingAs($user)
        ->getJson(route('geography.cities', ['region_id' => $ncr->id]))
        ->assertOk()
        ->assertJsonFragment(['name' => 'City of Manila']);

    $this->actingAs($user)
        ->getJson(route('geography.barangays', ['city_municipality_id' => $city->id]))
        ->assertOk()
        ->assertJsonFragment(['name' => 'Molino I']);
});

test('official seeders populate all 15 election positions, political parties, and PSGC regions and provinces', function () {
    $this->seed([
        RegionSeeder::class,
        ProvinceSeeder::class,
        PositionSeeder::class,
        PoliticalPartySeeder::class,
    ]);

    expect(Region::query()->count())->toBe(17)
        ->and(Province::query()->count())->toBe(81)
        ->and(Position::query()->count())->toBe(15);

    $requiredPositions = [
        'President',
        'Vice President',
        'Senator',
        'House Representative',
        'Governor',
        'Vice Governor',
        'Provincial Board Member',
        'Mayor',
        'Vice Mayor',
        'City Councilor',
        'Municipal Councilor',
        'Barangay Captain',
        'Barangay Kagawad',
        'SK Chairperson',
        'SK Kagawad',
    ];

    foreach ($requiredPositions as $positionName) {
        $this->assertDatabaseHas('positions', ['name' => $positionName]);
    }
});
