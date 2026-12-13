<?php

namespace App\Models;

use App\Enums\DeletionRequestStatus;
use Database\Factories\CandidateDeletionRequestFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'candidate_id',
    'reason',
])]
class CandidateDeletionRequest extends Model
{
    /** @use HasFactory<CandidateDeletionRequestFactory> */
    use HasFactory;

    protected $table = 'candidate_deletion_requests';

    /**
     * @var array<string, string>
     */
    protected $attributes = [
        'status' => 'pending',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => DeletionRequestStatus::class,
            'reviewed_at' => 'datetime',
        ];
    }

    public function isPending(): bool
    {
        return $this->status === DeletionRequestStatus::Pending;
    }

    public function isApproved(): bool
    {
        return $this->status === DeletionRequestStatus::Approved;
    }

    public function isRejected(): bool
    {
        return $this->status === DeletionRequestStatus::Rejected;
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class)->withTrashed();
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    #[Scope]
    protected function pending(Builder $query): Builder
    {
        return $query->where('status', DeletionRequestStatus::Pending);
    }
}
