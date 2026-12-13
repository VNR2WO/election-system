<?php

namespace App\Models;

use Database\Factories\RegionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['code', 'name'])]
class Region extends Model
{
    /** @use HasFactory<RegionFactory> */
    use HasFactory;

    public function provinces(): HasMany
    {
        return $this->hasMany(Province::class);
    }

    public function cityMunicipalities(): HasMany
    {
        return $this->hasMany(CityMunicipality::class);
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class);
    }
}
