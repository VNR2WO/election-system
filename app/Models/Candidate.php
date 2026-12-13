<?php

namespace App\Models;

use App\Enums\CandidateStatus;
use App\Enums\DeletionRequestStatus;
use Database\Factories\CandidateFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'election_id',
    'position_id',
    'political_party_id',
    'region_id',
    'province_id',
    'city_municipality_id',
    'barangay_id',
    'first_name',
    'middle_name',
    'last_name',
    'suffix',
    'birth_date',
    'occupation',
    'contact_number',
    'contact_email',
    'residential_address',
    'photo',
    'biography',
])]
class Candidate extends Model
{
    /** @use HasFactory<CandidateFactory> */
    use HasFactory, SoftDeletes;

    /**
     * @var array<string, string>
     */
    protected $attributes = [
        'status' => 'active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'status' => CandidateStatus::class,
        ];
    }

    protected function fullName(): Attribute
    {
        return Attribute::get(function (): string {
            $parts = array_filter([
                $this->first_name,
                $this->middle_name,
                $this->last_name,
                $this->suffix,
            ], fn (?string $value): bool => filled($value));

            return implode(' ', $parts);
        });
    }

    public function hasPendingDeletionRequest(): bool
    {
        if ($this->relationLoaded('pendingDeletionRequest')) {
            return $this->pendingDeletionRequest !== null;
        }

        return $this->deletionRequests()
            ->where('status', DeletionRequestStatus::Pending)
            ->exists();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function politicalParty(): BelongsTo
    {
        return $this->belongsTo(PoliticalParty::class);
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function cityMunicipality(): BelongsTo
    {
        return $this->belongsTo(CityMunicipality::class);
    }

    public function barangay(): BelongsTo
    {
        return $this->belongsTo(Barangay::class);
    }

    public function educations(): HasMany
    {
        return $this->hasMany(CandidateEducation::class)->orderByDesc('is_highest')->orderByDesc('end_year');
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(CandidateExperience::class)->orderByDesc('is_current')->orderByDesc('start_date');
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(CandidateStatusLog::class)->latest('created_at')->latest('id');
    }

    public function deletionRequests(): HasMany
    {
        return $this->hasMany(CandidateDeletionRequest::class)->latest('created_at')->latest('id');
    }

    public function pendingDeletionRequest(): HasOne
    {
        return $this->hasOne(CandidateDeletionRequest::class)
            ->where('status', DeletionRequestStatus::Pending)
            ->latestOfMany();
    }

    #[Scope]
    protected function ownedBy(Builder $query, User $user): Builder
    {
        return $query->where('user_id', $user->id);
    }
}
