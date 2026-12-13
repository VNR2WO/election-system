<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    public function log(string $action, string $description, ?Model $subject = null, ?User $actor = null): ActivityLog
    {
        $resolvedActor = $actor ?? Auth::user();

        return ActivityLog::query()->create([
            'user_id' => $resolvedActor?->getKey(),
            'action' => $action,
            'description' => $description,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
        ]);
    }
}
