<?php

use App\Enums\ElectionStatus;
use App\Enums\PositionLevel;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\User;

test('guests are redirected to login for protected routes', function (string $routeName) {
    $this->get(route($routeName))->assertRedirect(route('login'));
})->with([
    'user dashboard' => ['user.dashboard'],
    'user candidates' => ['user.candidates.index'],
    'user deletion requests' => ['user.deletion-requests.index'],
    'admin dashboard' => ['admin.dashboard'],
    'admin candidates' => ['admin.candidates.index'],
    'admin registrations' => ['admin.registrations.index'],
    'admin activity logs' => ['admin.activity-logs.index'],
]);

test('regular user is forbidden from accessing administrator routes', function () {
    $encoder = User::factory()->approved()->create();
    $pendingUser = User::factory()->pending()->create();

    $this->actingAs($encoder)->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs($encoder)->get(route('admin.candidates.index'))->assertForbidden();
    $this->actingAs($encoder)->get(route('admin.elections.index'))->assertForbidden();
    $this->actingAs($encoder)->get(route('admin.positions.index'))->assertForbidden();
    $this->actingAs($encoder)->get(route('admin.political-parties.index'))->assertForbidden();
    $this->actingAs($encoder)->get(route('admin.users.index'))->assertForbidden();
    $this->actingAs($encoder)->get(route('admin.registrations.index'))->assertForbidden();
    $this->actingAs($encoder)->post(route('admin.registrations.approve', $pendingUser))->assertForbidden();
    $this->actingAs($encoder)->get(route('admin.deletion-requests.index'))->assertForbidden();
    $this->actingAs($encoder)->get(route('admin.activity-logs.index'))->assertForbidden();
    $this->actingAs($encoder)->get(route('admin.settings.edit'))->assertForbidden();
    $this->actingAs($encoder)
        ->post(route('admin.users.deactivate', $pendingUser))
        ->assertForbidden();
});

test('administrator cannot access regular user-only encoding routes directly', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get(route('user.dashboard'))->assertForbidden();
    $this->actingAs($admin)->get(route('user.candidates.index'))->assertForbidden();
});

test('administrator can manage elections, positions, political parties, users, and settings', function () {
    $admin = User::factory()->admin()->create();
    $encoder = User::factory()->approved()->create();

    $this->actingAs($admin)
        ->post(route('admin.elections.store'), [
            'name' => '2027 Special Provincial Plebiscite',
            'election_type' => 'Special',
            'election_date' => '2027-03-15',
            'description' => 'Special election test.',
            'status' => ElectionStatus::Upcoming->value,
        ])
        ->assertRedirect(route('admin.elections.index'));

    $this->assertDatabaseHas('elections', ['name' => '2027 Special Provincial Plebiscite']);

    $this->actingAs($admin)
        ->post(route('admin.positions.store'), [
            'name' => 'Regional Assembly Member',
            'level' => PositionLevel::Regional->value,
            'description' => 'Custom regional legislative office.',
        ])
        ->assertRedirect(route('admin.positions.index'));

    $this->assertDatabaseHas('positions', ['name' => 'Regional Assembly Member']);

    $this->actingAs($admin)
        ->post(route('admin.political-parties.store'), [
            'name' => 'Bagong Pilipinas Coalition',
            'abbreviation' => 'BPC',
            'description' => 'National coalition.',
        ])
        ->assertRedirect(route('admin.political-parties.index'));

    $this->assertDatabaseHas('political_parties', ['abbreviation' => 'BPC']);

    $this->actingAs($admin)
        ->put(route('admin.users.update', $encoder), [
            'name' => 'Juan Updated',
            'email' => $encoder->email,
            'role' => UserRole::User->value,
            'status' => UserStatus::Inactive->value,
        ])
        ->assertRedirect(route('admin.users.index'));

    expect($encoder->fresh()->status)->toBe(UserStatus::Inactive);

    $election = Election::query()->first();
    $this->actingAs($admin)
        ->put(route('admin.settings.update'), [
            'site_name' => 'COMELEC PH Registry',
            'default_election_id' => $election->id,
            'registration_notice' => 'Updated notice.',
        ])
        ->assertRedirect(route('admin.settings.edit'));

    $this->assertDatabaseHas('settings', ['key' => 'site_name', 'value' => 'COMELEC PH Registry']);
});

test('candidate policy enforces strict ownership and admin privileges', function () {
    $admin = User::factory()->admin()->create();
    $owner = User::factory()->approved()->create();
    $otherUser = User::factory()->approved()->create();
    $candidate = Candidate::factory()->for($owner)->create();

    expect($owner->can('view', $candidate))->toBeTrue()
        ->and($owner->can('update', $candidate))->toBeTrue()
        ->and($owner->can('requestDeletion', $candidate))->toBeTrue()
        ->and($owner->can('delete', $candidate))->toBeFalse()
        ->and($otherUser->can('view', $candidate))->toBeFalse()
        ->and($otherUser->can('update', $candidate))->toBeFalse()
        ->and($otherUser->can('requestDeletion', $candidate))->toBeFalse()
        ->and($admin->can('view', $candidate))->toBeTrue()
        ->and($admin->can('update', $candidate))->toBeTrue()
        ->and($admin->can('delete', $candidate))->toBeTrue();
});

test('administrator user list shows a confirmation dialog for account deactivation', function () {
    $admin = User::factory()->admin()->create();
    $encoder = User::factory()->approved()->create();

    $this->actingAs($admin)
        ->get(route('admin.users.index'))
        ->assertOk()
        ->assertSee('Deactivate')
        ->assertSee($encoder->name)
        ->assertSee('id="user-deactivation-confirmation"', false);
});

test('administrator can deactivate another account while preserving its records', function () {
    $admin = User::factory()->admin()->create();
    $encoder = User::factory()->approved()->create();
    $candidate = Candidate::factory()->for($encoder)->create();

    $this->actingAs($admin)
        ->post(route('admin.users.deactivate', $encoder))
        ->assertRedirect(route('admin.users.index'))
        ->assertSessionHas('status', "Account for {$encoder->name} has been deactivated.");

    expect($encoder->fresh()->status)->toBe(UserStatus::Inactive);
    $this->assertModelExists($candidate);
    $this->assertDatabaseHas('activity_logs', [
        'user_id' => $admin->id,
        'action' => 'user.deactivated',
        'subject_type' => User::class,
        'subject_id' => $encoder->id,
    ]);
});

test('deactivation policy requires an approved administrator and a different target account', function () {
    $admin = User::factory()->admin()->create();
    $encoder = User::factory()->approved()->create();

    expect($admin->can('deactivate', $encoder))->toBeTrue()
        ->and($admin->can('deactivate', $admin))->toBeFalse()
        ->and($encoder->can('deactivate', $admin))->toBeFalse();
});

test('guest is redirected to login when trying to deactivate an account', function () {
    $encoder = User::factory()->approved()->create();

    $this->post(route('admin.users.deactivate', $encoder))
        ->assertRedirect(route('login'));
});

test('administrator cannot deactivate their own account', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.users.deactivate', $admin))
        ->assertForbidden();

    expect($admin->fresh()->status)->toBe(UserStatus::Approved);
});
