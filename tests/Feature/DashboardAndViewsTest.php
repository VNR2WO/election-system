<?php

use App\Models\ActivityLog;
use App\Models\Candidate;
use App\Models\CandidateDeletionRequest;
use App\Models\CandidateEducation;
use App\Models\CandidateExperience;
use App\Models\Election;
use App\Models\PoliticalParty;
use App\Models\Position;
use App\Models\User;

test('administrator pages render without lazy loading or template errors', function () {
    $admin = User::factory()->admin()->create();
    $encoder = User::factory()->approved()->create();
    User::factory()->pending()->create();

    $candidate = Candidate::factory()->for($encoder)->create([
        'first_name' => 'Jose',
        'last_name' => 'Rizal',
    ]);
    CandidateEducation::factory()->for($candidate)->create();
    CandidateExperience::factory()->for($candidate)->create();
    CandidateDeletionRequest::factory()->create([
        'candidate_id' => $candidate->id,
        'requested_by' => $encoder->id,
    ]);
    ActivityLog::query()->create([
        'user_id' => $admin->id,
        'action' => 'test.audit',
        'description' => 'Sample audit log entry.',
    ]);

    $this->actingAs($admin)->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Total Candidates')
        ->assertSee('data-collapsed="true"', false)
        ->assertSee('data-sidebar-collapse', false)
        ->assertSee('lg:w-20', false)
        ->assertSee('Election Management')
        ->assertSee('Access & Requests')
        ->assertSee('System');
    $this->actingAs($admin)->get(route('admin.candidates.index'))->assertOk()->assertSee('Jose');
    $this->actingAs($admin)->get(route('admin.candidates.create'))
        ->assertOk()
        ->assertSee('data-camera-open', false)
        ->assertSee('data-camera-capture', false)
        ->assertSee('data-photo-input', false);
    $this->actingAs($admin)->get(route('admin.candidates.show', $candidate))->assertOk()->assertSee('Jose');
    $this->actingAs($admin)->get(route('admin.candidates.edit', $candidate))->assertOk();
    $this->actingAs($admin)->get(route('admin.elections.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.elections.create'))->assertOk();
    $this->actingAs($admin)->get(route('admin.positions.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.positions.create'))->assertOk();
    $this->actingAs($admin)->get(route('admin.political-parties.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.political-parties.create'))->assertOk();
    $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.users.edit', $encoder))->assertOk();
    $this->actingAs($admin)->get(route('admin.registrations.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.deletion-requests.index'))->assertOk();
    $this->actingAs($admin)->get(route('admin.activity-logs.index'))->assertOk()->assertSee('Sample audit log entry.');
    $this->actingAs($admin)->get(route('admin.settings.edit'))->assertOk();
});

test('regular user pages render without lazy loading or template errors', function () {
    $encoder = User::factory()->approved()->create();
    $candidate = Candidate::factory()->for($encoder)->create([
        'first_name' => 'Andres',
        'last_name' => 'Bonifacio',
    ]);
    CandidateEducation::factory()->for($candidate)->create();
    CandidateExperience::factory()->for($candidate)->create();
    CandidateDeletionRequest::factory()->create([
        'candidate_id' => $candidate->id,
        'requested_by' => $encoder->id,
    ]);

    $this->actingAs($encoder)->get(route('user.dashboard'))
        ->assertOk()
        ->assertSee('Andres')
        ->assertSee('data-collapsed="true"', false)
        ->assertSee('data-sidebar-collapse', false)
        ->assertSee('Candidate Management')
        ->assertSee('Requests')
        ->assertSee('Account');
    $this->actingAs($encoder)->get(route('user.candidates.index'))->assertOk()->assertSee('Andres');
    $this->actingAs($encoder)->get(route('user.candidates.create'))
        ->assertOk()
        ->assertSee('data-camera-open', false)
        ->assertSee('data-camera-capture', false)
        ->assertSee('data-photo-input', false);
    $this->actingAs($encoder)->get(route('user.candidates.show', $candidate))->assertOk()->assertSee('Andres');
    $this->actingAs($encoder)->get(route('user.candidates.edit', $candidate))->assertOk();
    $this->actingAs($encoder)->get(route('user.deletion-requests.index'))->assertOk()->assertSee('Andres');
    $this->actingAs($encoder)->get(route('user.profile.edit'))->assertOk()->assertSee($encoder->email);
});

test('all listing tables render pagination controls and support per_page across pages', function () {
    $admin = User::factory()->admin()->create();
    $encoder = User::factory()->approved()->create();

    Candidate::factory()->count(7)->for($encoder)->create();
    Election::factory()->count(7)->create();
    Position::factory()->count(7)->create();
    PoliticalParty::factory()->count(7)->create();
    User::factory()->count(7)->pending()->create();

    foreach (Candidate::query()->take(7)->get() as $item) {
        CandidateDeletionRequest::factory()->create([
            'candidate_id' => $item->id,
            'requested_by' => $encoder->id,
        ]);
    }

    for ($i = 1; $i <= 7; $i++) {
        ActivityLog::query()->create([
            'user_id' => $admin->id,
            'action' => 'test.pagination',
            'description' => "Pagination entry {$i}",
        ]);
    }

    $adminRoutes = [
        'admin.candidates.index',
        'admin.elections.index',
        'admin.positions.index',
        'admin.political-parties.index',
        'admin.users.index',
        'admin.registrations.index',
        'admin.deletion-requests.index',
        'admin.activity-logs.index',
    ];

    foreach ($adminRoutes as $routeName) {
        $this->actingAs($admin)
            ->get(route($routeName, ['per_page' => 5]))
            ->assertOk()
            ->assertSee('Per page:')
            ->assertSee('page=2');

        $this->actingAs($admin)
            ->get(route($routeName, ['per_page' => 5, 'page' => 2]))
            ->assertOk()
            ->assertSee('Showing');
    }

    $this->actingAs($encoder)
        ->get(route('user.candidates.index', ['per_page' => 5]))
        ->assertOk()
        ->assertSee('Per page:')
        ->assertSee('page=2');

    $this->actingAs($encoder)
        ->get(route('user.deletion-requests.index', ['per_page' => 5]))
        ->assertOk()
        ->assertSee('Per page:')
        ->assertSee('page=2');

    $this->actingAs($admin)
        ->get(route('admin.candidates.index', ['per_page' => 9999]))
        ->assertOk()
        ->assertSee('<option value="10" selected>', false);
});

test('admin table delete actions render the shared confirmation modal', function () {
    $admin = User::factory()->admin()->create();
    $encoder = User::factory()->approved()->create();
    Candidate::factory()->for($encoder)->create([
        'first_name' => 'Lina',
        'last_name' => 'Santos',
    ]);
    Election::factory()->create(['name' => '2028 Senate Election']);
    Position::factory()->create(['name' => 'Senator']);
    PoliticalParty::factory()->create(['name' => 'National Party']);

    $this->actingAs($admin)
        ->get(route('admin.candidates.index'))
        ->assertOk()
        ->assertSee('data-confirmation-title="Delete candidate?"', false)
        ->assertSee('data-confirmation-submit-label="Move to archive"', false);

    $this->actingAs($admin)
        ->get(route('admin.elections.index'))
        ->assertOk()
        ->assertSee('data-confirmation-title="Delete election?"', false)
        ->assertSee('data-confirmation-message="Delete 2028 Senate Election? This action cannot be undone."', false);

    $this->actingAs($admin)
        ->get(route('admin.positions.index'))
        ->assertOk()
        ->assertSee('data-confirmation-title="Delete position?"', false)
        ->assertSee('data-confirmation-message="Delete Senator? This action cannot be undone."', false);

    $this->actingAs($admin)
        ->get(route('admin.political-parties.index'))
        ->assertOk()
        ->assertSee('data-confirmation-title="Delete political party?"', false)
        ->assertSee('data-confirmation-message="Delete National Party? This action cannot be undone."', false);
});
