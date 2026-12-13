<?php

use App\Models\User;

test('privacy policy is public and explains the required data privacy topics', function () {
    $this->get(route('privacy-policy'))
        ->assertOk()
        ->assertSee('Republic Act No. 10173')
        ->assertSee('Data Privacy Act of 2012')
        ->assertSee('Information We Collect')
        ->assertSee('Storage and Security')
        ->assertSee('Data Privacy Rights')
        ->assertSee('Contact Information');
});

test('privacy policy is linked from guest and authenticated page footers', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee(route('privacy-policy'), false);

    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee(route('privacy-policy'), false);
});
