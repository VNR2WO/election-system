<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Barangay;
use App\Models\Candidate;
use App\Models\CityMunicipality;
use App\Models\Election;
use App\Models\PoliticalParty;
use App\Models\Position;
use App\Models\Province;
use App\Models\Region;
use App\Models\Setting;
use Illuminate\Http\Request;

trait LoadsCandidateFormOptions
{
    /**
     * Prepare dropdown options and preselected geographical lists for candidate forms.
     *
     * @return array<string, mixed>
     */
    protected function formOptions(Request $request, ?Candidate $candidate = null): array
    {
        $selectedRegionId = $request->old('region_id', $candidate?->region_id);
        $selectedProvinceId = $request->old('province_id', $candidate?->province_id);
        $selectedCityId = $request->old('city_municipality_id', $candidate?->city_municipality_id);

        $provinces = $selectedRegionId
            ? Province::query()->where('region_id', (int) $selectedRegionId)->orderBy('name')->get(['id', 'name'])
            : collect();

        $hasIndependentCities = $selectedRegionId
            ? CityMunicipality::query()->where('region_id', (int) $selectedRegionId)->whereNull('province_id')->exists()
            : false;

        $citiesMunicipalities = collect();
        if ($selectedRegionId) {
            $cityQuery = CityMunicipality::query()->where('region_id', (int) $selectedRegionId)->orderBy('name');
            if ($selectedProvinceId) {
                $cityQuery->where('province_id', (int) $selectedProvinceId);
                $citiesMunicipalities = $cityQuery->get(['id', 'name', 'type']);
            } elseif ($hasIndependentCities) {
                $cityQuery->whereNull('province_id');
                $citiesMunicipalities = $cityQuery->get(['id', 'name', 'type']);
            }
        }

        $barangays = $selectedCityId
            ? Barangay::query()->where('city_municipality_id', (int) $selectedCityId)->orderBy('name')->get(['id', 'name'])
            : collect();

        return [
            'elections' => Election::query()->orderByDesc('election_date')->get(['id', 'name', 'status']),
            'positions' => Position::query()->orderBy('id')->get(['id', 'name', 'level']),
            'politicalParties' => PoliticalParty::query()->orderBy('name')->get(['id', 'name', 'abbreviation']),
            'regions' => Region::query()->orderBy('code')->get(['id', 'name', 'code']),
            'provinces' => $provinces,
            'hasIndependentCities' => $hasIndependentCities,
            'citiesMunicipalities' => $citiesMunicipalities,
            'barangays' => $barangays,
            'defaultElectionId' => Setting::getValue('default_election_id'),
        ];
    }
}
