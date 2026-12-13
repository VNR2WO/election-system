<?php

namespace App\Services;

use App\Models\Barangay;
use App\Models\CityMunicipality;
use App\Models\Position;
use App\Models\Province;
use Illuminate\Validation\Validator;

class GeographyValidationService
{
    /**
     * Validate geographical hierarchy and position-level requirements.
     *
     * @param  array<string, mixed>  $input
     */
    public function validateCandidateGeography(Validator $validator, array $input): void
    {
        if ($validator->errors()->hasAny([
            'position_id',
            'region_id',
            'province_id',
            'city_municipality_id',
            'barangay_id',
        ])) {
            return;
        }

        $positionId = $input['position_id'] ?? null;
        $regionId = $input['region_id'] ?? null;

        if (! $positionId || ! $regionId) {
            return;
        }

        $position = Position::query()->find((int) $positionId);

        if (! $position) {
            return;
        }

        $regionId = (int) $regionId;
        $provinceId = ! empty($input['province_id']) ? (int) $input['province_id'] : null;
        $cityId = ! empty($input['city_municipality_id']) ? (int) $input['city_municipality_id'] : null;
        $barangayId = ! empty($input['barangay_id']) ? (int) $input['barangay_id'] : null;

        if ($provinceId !== null) {
            $provinceMatchesRegion = Province::query()
                ->whereKey($provinceId)
                ->where('region_id', $regionId)
                ->exists();

            if (! $provinceMatchesRegion) {
                $validator->errors()->add('province_id', 'The selected province does not belong to the selected region.');

                return;
            }
        }

        $city = null;

        if ($cityId !== null) {
            $city = CityMunicipality::query()->find($cityId);

            if (! $city || $city->region_id !== $regionId) {
                $validator->errors()->add('city_municipality_id', 'The selected city or municipality does not belong to the selected region.');

                return;
            }

            if ($provinceId !== null && $city->province_id !== $provinceId) {
                $validator->errors()->add('city_municipality_id', 'The selected city or municipality does not belong to the selected province.');

                return;
            }

            if ($provinceId === null && $city->province_id !== null) {
                $validator->errors()->add('province_id', 'Please select the province that this city or municipality belongs to.');

                return;
            }
        }

        if ($barangayId !== null) {
            if ($cityId === null) {
                $validator->errors()->add('city_municipality_id', 'Please select a city or municipality before selecting a barangay.');

                return;
            }

            $barangayMatchesCity = Barangay::query()
                ->whereKey($barangayId)
                ->where('city_municipality_id', $cityId)
                ->exists();

            if (! $barangayMatchesCity) {
                $validator->errors()->add('barangay_id', 'The selected barangay does not belong to the selected city or municipality.');

                return;
            }
        }

        if ($position->requiresProvince() && $provinceId === null) {
            $validator->errors()->add('province_id', "A province is required for the {$position->name} position.");
        }

        if ($position->requiresCityMunicipality()) {
            if ($city === null) {
                $validator->errors()->add('city_municipality_id', "A city or municipality is required for the {$position->name} position.");
            } elseif (! $position->allowsCityMunicipalityType($city->type)) {
                $validator->errors()->add('city_municipality_id', "The selected {$city->type} is not eligible for the {$position->name} position.");
            }
        }

        if ($position->requiresBarangay() && $barangayId === null) {
            $validator->errors()->add('barangay_id', "A barangay is required for the {$position->name} position.");
        }
    }
}
