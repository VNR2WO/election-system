<?php

namespace App\Models;

use App\Enums\PositionLevel;
use Database\Factories\PositionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'level', 'description'])]
class Position extends Model
{
    /** @use HasFactory<PositionFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'level' => PositionLevel::class,
        ];
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class);
    }

    public function requiresProvince(): bool
    {
        return $this->level === PositionLevel::Provincial;
    }

    public function requiresCityMunicipality(): bool
    {
        return in_array($this->level, [
            PositionLevel::City,
            PositionLevel::Municipal,
            PositionLevel::Barangay,
        ], true);
    }

    public function requiresBarangay(): bool
    {
        return $this->level === PositionLevel::Barangay;
    }

    public function allowsCityMunicipalityType(string $type): bool
    {
        $normalizedName = strtolower($this->name);

        if (str_contains($normalizedName, 'city')) {
            return $type === 'City';
        }

        if (str_contains($normalizedName, 'municipal')) {
            return $type === 'Municipality';
        }

        return in_array($type, ['City', 'Municipality'], true);
    }
}
