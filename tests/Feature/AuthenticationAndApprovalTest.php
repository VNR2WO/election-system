<?php

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;

test('public registration creates a pending regular user even if role or status is tampered', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Ana Reyes',
        'email' => 'ana.reyes@example.ph',
        'password' => 'SecurePass123!',
        'password_confirmation' => 'SecurePass123!',
        'role' => 'admin',
        'status' => 'approved',
    ]);

    $response->assertRedirect(route('login'));
    $response->assertSessionHas('status');
    $this->assertGuest();

    $user = User::query()->where('email', 'ana.reyes@example.ph')->firstOrFail();
    expect($user->role)->toBe(UserRole::User)
        ->and($user->status)->toBe(UserStatus::Pending);

    $this->assertDatabaseHas('activity_logs', [
        'action' => 'user.registered',
        'subject_type' => User::class,
        'subject_id' => $user->id,
    ]);
});

test('pending, rejected, and inactive users cannot log in', function (UserStatus $status, ?string $reason) {
    $user = User::factory()->create([
        'status' => $status,
        'rejection_reason' => $reason,
        'password' => 'Password123!',
    ]);

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'Password123!',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertGuest();
})->with([
    'pending account' => [UserStatus::Pending, null],
    'rejected account' => [UserStatus::Rejected, 'Incomplete documentation.'],
    'inactive account' => [UserStatus::Inactive, null],
]);

test('approved regular user and administrator redirect to their respective dashboards on login', function () {
    $admin = User::factory()->admin()->create(['password' => 'Password123!']);
    $encoder = User::factory()->approved()->create(['password' => 'Password123!']);

    $this->post(route('login.store'), [
        'email' => $admin->email,
        'password' => 'Password123!',
    ])->assertRedirect(route('admin.dashboard'));

    $this->post(route('logout'))->assertRedirect(route('login'));

    $this->post(route('login.store'), [
        'email' => $encoder->email,
        'password' => 'Password123!',
    ])->assertRedirect(route('user.dashboard'));
});

test('administrator can approve a pending registration and the user can then log in', function () {
    $admin = User::factory()->admin()->create();
    $pendingUser = User::factory()->pending()->create(['password' => 'Password123!']);

    $this->actingAs($admin)
        ->post(route('admin.registrations.approve', $pendingUser))
        ->assertRedirect(route('admin.registrations.index', ['status' => 'pending']));

    $pendingUser->refresh();
    expect($pendingUser->status)->toBe(UserStatus::Approved)
        ->and($pendingUser->reviewed_by)->toBe($admin->id)
        ->and($pendingUser->reviewed_at)->not->toBeNull();

    $this->assertDatabaseHas('activity_logs', [
        'action' => 'user.approved',
        'user_id' => $admin->id,
        'subject_id' => $pendingUser->id,
    ]);

    $this->post(route('logout'));

    $this->post(route('login.store'), [
        'email' => $pendingUser->email,
        'password' => 'Password123!',
    ])->assertRedirect(route('user.dashboard'));
});

test('administrator can reject a pending registration with a reason', function () {
    $admin = User::factory()->admin()->create();
    $pendingUser = User::factory()->pending()->create();

    $this->actingAs($admin)
        ->post(route('admin.registrations.reject', $pendingUser), [
            'rejection_reason' => 'Unable to verify official municipal assignment.',
        ])
        ->assertRedirect(route('admin.registrations.index', ['status' => 'pending']));

    $pendingUser->refresh();
    expect($pendingUser->status)->toBe(UserStatus::Rejected)
        ->and($pendingUser->rejection_reason)->toBe('Unable to verify official municipal assignment.')
        ->and($pendingUser->reviewed_by)->toBe($admin->id);

    $this->assertDatabaseHas('activity_logs', [
        'action' => 'user.rejected',
        'user_id' => $admin->id,
        'subject_id' => $pendingUser->id,
    ]);
});

test('deactivated user is logged out and blocked on next protected request', function () {
    $user = User::factory()->approved()->create();

    $this->actingAs($user);
    $user->status = UserStatus::Inactive;
    $user->save();

    $this->get(route('user.dashboard'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});
