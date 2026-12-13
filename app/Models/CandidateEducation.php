<?php

namespace App\Models;

use Database\Factories\CandidateEducationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'candidate_id',
    'qualification',
    'field_of_study',
    'institution',
    'start_year',
    'end_year',
    'is_highest',
])]
class CandidateEducation extends Model
{
    /** @use HasFactory<CandidateEducationFactory> */
    use HasFactory;

    protected $table = 'candidate_educations';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_year' => 'integer',
            'end_year' => 'integer',
            'is_highest' => 'boolean',
        ];
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }
}
