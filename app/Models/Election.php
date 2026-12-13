<?php

namespace App\Models;

use App\Enums\ElectionStatus;
use Database\Factories\ElectionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'election_type', 'election_date', 'description', 'status'])]
class Election extends Model
{
    /** @use HasFactory<ElectionFactory> */
    use HasFactory;

    /**
     * @var array<string, string>
     */
    protected $attributes = [
        'status' => 'upcoming',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'election_date' => 'date',
            'status' => ElectionStatus::class,
        ];
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class);
    }
}
