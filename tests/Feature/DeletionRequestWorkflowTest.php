<?php

use App\Enums\DeletionRequestStatus;
use App\Models\Candidate;
use App\Models\CandidateDeletionRequest;
use App\Models\User;

test('regular user can submit a deletion request while candidate stays active and duplicate pending requests are prevented', function () {
    $owner = User::factory()->approved()->create();
    $candidate = Candidate::factory()->for($owner)->create();

    $this->actingAs($owner)
        ->post(route('user.candidates.deletion-requests.store', $candidate), [
            'reason' => 'Candidate officially withdrew candidacy prior to ballot printing.',
        ])
        ->assertRedirect(route('user.candidates.show', $candidate));

    expect($candidate->fresh()->trashed())->toBeFalse()
        ->and(CandidateDeletionRequest::query()->where('candidate_id', $candidate->id)->count())->toBe(1);

    $this->actingAs($owner)
        ->post(route('user.candidates.deletion-requests.store', $candidate), [
            'reason' => 'Submitting duplicate request for same candidate.',
        ])
        ->assertSessionHasErrors('reason');

    expect(CandidateDeletionRequest::query()->where('candidate_id', $candidate->id)->count())->toBe(1);
});

test('regular user cannot request deletion of another users candidate', function () {
    $owner = User::factory()->approved()->create();
    $otherUser = User::factory()->approved()->create();
    $candidate = Candidate::factory()->for($owner)->create();

    $this->actingAs($otherUser)
        ->post(route('user.candidates.deletion-requests.store', $candidate), [
            'reason' => 'Unauthorized deletion attempt by another user.',
        ])
        ->assertForbidden();

    expect(CandidateDeletionRequest::query()->count())->toBe(0);
});

test('administrator approving a deletion request soft-deletes candidate and records remarks', function () {
    $admin = User::factory()->admin()->create();
    $owner = User::factory()->approved()->create();
    $candidate = Candidate::factory()->for($owner)->create();
    $deletionRequest = CandidateDeletionRequest::factory()->create([
        'candidate_id' => $candidate->id,
        'requested_by' => $owner->id,
        'reason' => 'Duplicate encoding detected.',
    ]);

    $this->actingAs($admin)
        ->post(route('admin.deletion-requests.approve', $deletionRequest), [
            'admin_remarks' => 'Verified duplicate entry and approved removal.',
        ])
        ->assertRedirect(route('admin.deletion-requests.index', ['status' => 'pending']));

    $deletionRequest->refresh();
    expect($deletionRequest->status)->toBe(DeletionRequestStatus::Approved)
        ->and($deletionRequest->reviewed_by)->toBe($admin->id)
        ->and($deletionRequest->reviewed_at)->not->toBeNull()
        ->and($deletionRequest->admin_remarks)->toBe('Verified duplicate entry and approved removal.')
        ->and($candidate->fresh()->trashed())->toBeTrue();

    $this->actingAs($owner)
        ->get(route('user.deletion-requests.index'))
        ->assertOk()
        ->assertSee('Verified duplicate entry and approved removal.');

    $this->assertDatabaseHas('activity_logs', [
        'action' => 'deletion_request.approved',
        'user_id' => $admin->id,
        'subject_id' => $deletionRequest->id,
    ]);
});

test('administrator rejecting a deletion request keeps candidate active, records remarks, and allows future re-submission', function () {
    $admin = User::factory()->admin()->create();
    $owner = User::factory()->approved()->create();
    $candidate = Candidate::factory()->for($owner)->create();
    $deletionRequest = CandidateDeletionRequest::factory()->create([
        'candidate_id' => $candidate->id,
        'requested_by' => $owner->id,
        'reason' => 'Mistaken click.',
    ]);

    $this->actingAs($admin)
        ->post(route('admin.deletion-requests.reject', $deletionRequest), [
            'admin_remarks' => 'Candidate filing remains valid per regional office.',
        ])
        ->assertRedirect(route('admin.deletion-requests.index', ['status' => 'pending']));

    $deletionRequest->refresh();
    expect($deletionRequest->status)->toBe(DeletionRequestStatus::Rejected)
        ->and($deletionRequest->reviewed_by)->toBe($admin->id)
        ->and($deletionRequest->admin_remarks)->toBe('Candidate filing remains valid per regional office.')
        ->and($candidate->fresh()->trashed())->toBeFalse();

    $this->actingAs($owner)
        ->get(route('user.deletion-requests.index'))
        ->assertOk()
        ->assertSee('Candidate filing remains valid per regional office.');

    $this->actingAs($owner)
        ->post(route('user.candidates.deletion-requests.store', $candidate), [
            'reason' => 'Updated official withdrawal letter attached at regional office.',
        ])
        ->assertRedirect(route('user.candidates.show', $candidate));

    expect(CandidateDeletionRequest::query()->where('candidate_id', $candidate->id)->count())->toBe(2);
});
