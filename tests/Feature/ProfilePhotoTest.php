<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function fakeProfilePng(string $name = 'profile.png'): UploadedFile
{
    $oneByOnePng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

    return UploadedFile::fake()->createWithContent($name, $oneByOnePng);
}

test('regular user can upload a profile photo and view it securely', function () {
    Storage::fake('local');
    $user = User::factory()->approved()->create();

    $this->actingAs($user)
        ->put(route('user.profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'photo' => fakeProfilePng(),
        ])
        ->assertRedirect(route('user.profile.edit'));

    $user->refresh();

    expect($user->photo)->toStartWith('users/');
    Storage::disk('local')->assertExists($user->photo);

    $this->actingAs($user)
        ->get(route('user.profile.photo'))
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff');
});

test('profile photo upload rejects a non-image file', function () {
    Storage::fake('local');
    $user = User::factory()->approved()->create();

    $this->actingAs($user)
        ->from(route('user.profile.edit'))
        ->put(route('user.profile.update'), [
            'name' => $user->name,
            'email' => $user->email,
            'photo' => UploadedFile::fake()->create('profile.txt', 10, 'text/plain'),
        ])
        ->assertRedirect(route('user.profile.edit'))
        ->assertSessionHasErrors('photo');

    expect($user->refresh()->photo)->toBeNull();
    Storage::disk('local')->assertDirectoryEmpty('users');
});

test('profile page exposes upload and camera controls', function () {
    $user = User::factory()->approved()->create();

    $this->actingAs($user)
        ->get(route('user.profile.edit'))
        ->assertOk()
        ->assertSee('data-photo-input', false)
        ->assertSee('data-camera-open', false)
        ->assertSee('data-camera-capture', false)
        ->assertSee('data-camera-facing-mode="user"', false)
        ->assertSee('data-profile-form', false)
        ->assertSee('data-profile-upload-loading', false)
        ->assertSee('data-profile-upload-submit', false);
});

test('administrator can access and update their profile', function () {
    Storage::fake('local');
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.profile.edit'))
        ->assertOk()
        ->assertSee($admin->email);

    $this->actingAs($admin)
        ->put(route('admin.profile.update'), [
            'name' => $admin->name,
            'email' => $admin->email,
            'photo' => fakeProfilePng('admin.png'),
        ])
        ->assertRedirect(route('admin.profile.edit'));

    expect($admin->refresh()->photo)->toStartWith('users/');
    Storage::disk('local')->assertExists($admin->photo);
});

test('profile photo route uses the default avatar when no photo exists', function () {
    Storage::fake('local');
    Storage::disk('local')->put('users/default-avatar.svg', '<svg xmlns="http://www.w3.org/2000/svg"></svg>');
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.profile.photo'))
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff');
});
