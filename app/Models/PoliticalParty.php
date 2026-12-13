<?php

namespace App\Models;

use Database\Factories\PoliticalPartyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'abbreviation', 'description'])]
class PoliticalParty extends Model
{
    /** @use HasFactory<PoliticalPartyFactory> */
    use HasFactory;

    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class);
    }
}
