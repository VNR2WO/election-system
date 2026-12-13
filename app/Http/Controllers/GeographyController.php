<?php

namespace App\Http\Controllers;

use App\Models\Barangay;
use App\Models\CityMunicipality;
use App\Models\Province;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GeographyController extends Controller
{
    public function provinces(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'region_id' => ['required', 'integer', 'exists:regions,id'],
        ]);

        $regionId = (int) $validated['region_id'];

        $provinces = Province::query()
            ->where('region_id', $regionId)
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        $hasIndependentCities = CityMunicipality::query()
            ->where('region_id', $regionId)
            ->whereNull('province_id')
            ->exists();

        return response()->json([
            'provinces' => $provinces,
            'has_independent_cities' => $hasIndependentCities,
        ]);
    }

    public function citiesMunicipalities(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'region_id' => ['required', 'integer', 'exists:regions,id'],
            'province_id' => ['nullable', 'integer', 'exists:provinces,id'],
        ]);

        $query = CityMunicipality::query()
            ->where('region_id', (int) $validated['region_id'])
            ->orderBy('name');

        if (! empty($validated['province_id'])) {
            $query->where('province_id', (int) $validated['province_id']);
        } else {
            $query->whereNull('province_id');
        }

        return response()->json([
            'cities_municipalities' => $query->get(['id', 'name', 'type', 'code', 'province_id']),
        ]);
    }

    public function barangays(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'city_municipality_id' => ['required', 'integer', 'exists:city_municipalities,id'],
        ]);

        $barangays = Barangay::query()
            ->where('city_municipality_id', (int) $validated['city_municipality_id'])
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        return response()->json([
            'barangays' => $barangays,
        ]);
    }
}
