<?php

namespace App\Models;

use Database\Factories\CandidateExperienceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'candidate_id',
    'organization',
    'job_title',
    'description',
    'start_date',
    'end_date',
    'is_current',
])]
class CandidateExperience extends Model
{
    /** @use HasFactory<CandidateExperienceFactory> */
    use HasFactory;

    protected $table = 'candidate_experiences';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
        ];
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }
}
