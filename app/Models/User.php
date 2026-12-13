<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Default model attribute values mirroring database defaults.
     *
     * @var array<string, string>
     */
    protected $attributes = [
        'role' => 'user',
        'status' => 'pending',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'status' => UserStatus::class,
            'reviewed_at' => 'datetime',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isUser(): bool
    {
        return $this->role === UserRole::User;
    }

    public function isApproved(): bool
    {
        return $this->status === UserStatus::Approved;
    }

    public function isPending(): bool
    {
        return $this->status === UserStatus::Pending;
    }

    public function isRejected(): bool
    {
        return $this->status === UserStatus::Rejected;
    }

    public function isInactive(): bool
    {
        return $this->status === UserStatus::Inactive;
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reviewed_by');
    }

    public function reviewedUsers(): HasMany
    {
        return $this->hasMany(self::class, 'reviewed_by');
    }

    public function candidates(): HasMany
    {
        return $this->hasMany(Candidate::class);
    }

    public function deletionRequests(): HasMany
    {
        return $this->hasMany(CandidateDeletionRequest::class, 'requested_by');
    }

    public function reviewedDeletionRequests(): HasMany
    {
        return $this->hasMany(CandidateDeletionRequest::class, 'reviewed_by');
    }

    public function candidateStatusLogs(): HasMany
    {
        return $this->hasMany(CandidateStatusLog::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    #[Scope]
    protected function approved(Builder $query): Builder
    {
        return $query->where('status', UserStatus::Approved);
    }

    #[Scope]
    protected function pending(Builder $query): Builder
    {
        return $query->where('status', UserStatus::Pending);
    }

    #[Scope]
    protected function regularUsers(Builder $query): Builder
    {
        return $query->where('role', UserRole::User);
    }
}
