<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingsRequest;
use App\Models\Election;
use App\Models\Setting;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'siteName' => Setting::getValue('site_name', 'Nationwide Philippine Election Candidate Management System'),
            'defaultElectionId' => Setting::getValue('default_election_id'),
            'registrationNotice' => Setting::getValue('registration_notice'),
            'elections' => Election::query()->orderByDesc('election_date')->get(['id', 'name', 'status']),
        ]);
    }

    public function update(UpdateSettingsRequest $request, ActivityLogger $activityLogger): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $request, $activityLogger): void {
            Setting::setValue('site_name', $validated['site_name']);
            Setting::setValue(
                'default_election_id',
                ! empty($validated['default_election_id']) ? (string) $validated['default_election_id'] : null,
            );
            Setting::setValue('registration_notice', $validated['registration_notice'] ?? null);

            $activityLogger->log(
                'settings.updated',
                'Updated system configuration settings.',
                null,
                $request->user(),
            );
        });

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'System settings saved successfully.');
    }
}
