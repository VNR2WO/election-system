<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ResolvesPerPage;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    use ResolvesPerPage;

    public function __invoke(Request $request): View
    {
        $actionFilter = trim((string) $request->string('action'));
        $userId = $request->integer('user_id');
        $search = trim((string) $request->string('search'));

        $logs = ActivityLog::query()
            ->with('user:id,name,email,role')
            ->when($actionFilter !== '', fn ($query) => $query->where('action', $actionFilter))
            ->when($userId > 0, fn ($query) => $query->where('user_id', $userId))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('description', 'like', "%{$search}%")
                        ->orWhere('action', 'like', "%{$search}%");
                });
            })
            ->latest('created_at')
            ->latest('id')
            ->paginate($this->resolvePerPage($request, 15))
            ->withQueryString();

        $actions = ActivityLog::query()
            ->select('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        $users = User::query()
            ->orderBy('name')
            ->get(['id', 'name', 'role']);

        return view('admin.activity-logs.index', [
            'logs' => $logs,
            'actions' => $actions,
            'users' => $users,
        ]);
    }
}
