<?php

use App\Enums\CandidateStatus;
use App\Enums\PositionLevel;
use App\Models\Barangay;
use App\Models\Candidate;
use App\Models\CityMunicipality;
use App\Models\Election;
use App\Models\PoliticalParty;
use App\Models\Position;
use App\Models\Province;
use App\Models\Region;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function fakeValidPng(string $name = 'candidate.png'): UploadedFile
{
    $oneByOnePng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

    return UploadedFile::fake()->createWithContent($name, $oneByOnePng);
}

test('regular user can encode a candidate with educations, experiences, and secure photo', function () {
    Storage::fake('local');

    $encoder = User::factory()->approved()->create();
    $election = Election::factory()->create();
    $position = Position::factory()->level(PositionLevel::Barangay)->create(['name' => 'Barangay Captain']);
    $party = PoliticalParty::factory()->create();

    $region = Region::factory()->create();
    $province = Province::factory()->for($region)->create();
    $city = CityMunicipality::factory()->forProvince($province)->create(['type' => 'City']);
    $barangay = Barangay::factory()->for($city)->create();

    $photo = fakeValidPng('portrait.png');

    $response = $this->actingAs($encoder)->post(route('user.candidates.store'), [
        'election_id' => $election->id,
        'position_id' => $position->id,
        'political_party_id' => $party->id,
        'region_id' => $region->id,
        'province_id' => $province->id,
        'city_municipality_id' => $city->id,
        'barangay_id' => $barangay->id,
        'first_name' => 'Carlos',
        'middle_name' => 'Diaz',
        'last_name' => 'Mendoza',
        'suffix' => 'Jr.',
        'birth_date' => '1982-05-14',
        'occupation' => 'Civic Leader',
        'contact_number' => '+639171234567',
        'contact_email' => 'carlos@example.ph',
        'residential_address' => '123 Rizal St.',
        'biography' => 'Dedicated grassroots advocate.',
        'photo' => $photo,
        'educations' => [
            [
                'qualification' => 'Bachelor of Science',
                'field_of_study' => 'Public Administration',
                'institution' => 'University of the Philippines',
                'start_year' => 2000,
                'end_year' => 2004,
                'is_highest' => '1',
            ],
        ],
        'experiences' => [
            [
                'organization' => 'Barangay Council',
                'job_title' => 'Barangay Kagawad',
                'description' => 'Served in health and education committee.',
                'start_date' => '2018-06-30',
                'is_current' => '1',
            ],
        ],
    ]);

    $candidate = Candidate::query()->where('first_name', 'Carlos')->firstOrFail();
    $response->assertRedirect(route('user.candidates.show', $candidate));

    expect($candidate->user_id)->toBe($encoder->id)
        ->and($candidate->status)->toBe(CandidateStatus::Active)
        ->and($candidate->photo)->not->toBeNull()
        ->and($candidate->educations)->toHaveCount(1)
        ->and($candidate->experiences)->toHaveCount(1);

    Storage::disk('local')->assertExists($candidate->photo);

    $this->assertDatabaseHas('candidate_status_logs', [
        'candidate_id' => $candidate->id,
        'user_id' => $encoder->id,
        'new_status' => 'active',
    ]);

    $this->assertDatabaseHas('activity_logs', [
        'action' => 'candidate.created',
        'user_id' => $encoder->id,
        'subject_id' => $candidate->id,
    ]);

    $this->actingAs($encoder)
        ->get(route('candidates.photo', $candidate))
        ->assertOk();
});

test('independent city without a province is supported for city positions', function () {
    $encoder = User::factory()->approved()->create();
    $election = Election::factory()->create();
    $position = Position::factory()->level(PositionLevel::City)->create(['name' => 'Mayor']);
    $ncr = Region::factory()->create(['name' => 'NCR']);
    $manila = CityMunicipality::factory()->independent()->create(['region_id' => $ncr->id, 'name' => 'City of Manila']);

    $this->actingAs($encoder)
        ->post(route('user.candidates.store'), [
            'election_id' => $election->id,
            'position_id' => $position->id,
            'political_party_id' => null,
            'region_id' => $ncr->id,
            'province_id' => null,
            'city_municipality_id' => $manila->id,
            'first_name' => 'Elena',
            'last_name' => 'Aquino',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('candidates', [
        'first_name' => 'Elena',
        'province_id' => null,
        'city_municipality_id' => $manila->id,
        'political_party_id' => null,
    ]);
});

test('geographical hierarchy and position level validation rejects mismatched locations', function () {
    $encoder = User::factory()->approved()->create();
    $election = Election::factory()->create();
    $governorPos = Position::factory()->level(PositionLevel::Provincial)->create(['name' => 'Governor']);

    $region1 = Region::factory()->create();
    $region2 = Region::factory()->create();
    $provinceInRegion2 = Province::factory()->for($region2)->create();

    $this->actingAs($encoder)
        ->post(route('user.candidates.store'), [
            'election_id' => $election->id,
            'position_id' => $governorPos->id,
            'region_id' => $region1->id,
            'province_id' => $provinceInRegion2->id,
            'first_name' => 'Bad',
            'last_name' => 'Geography',
        ])
        ->assertSessionHasErrors('province_id');

    $this->actingAs($encoder)
        ->post(route('user.candidates.store'), [
            'election_id' => $election->id,
            'position_id' => $governorPos->id,
            'region_id' => $region1->id,
            'province_id' => null,
            'first_name' => 'Missing',
            'last_name' => 'Province',
        ])
        ->assertSessionHasErrors('province_id');
});

test('regular user cannot view, edit, update, or access photo of another users candidate', function () {
    Storage::fake('local');

    $owner = User::factory()->approved()->create();
    $otherUser = User::factory()->approved()->create();

    $photoPath = fakeValidPng()->store('candidates', 'local');
    $candidate = Candidate::factory()->for($owner)->create([
        'first_name' => 'Private',
        'middle_name' => null,
        'last_name' => 'Candidate',
        'photo' => $photoPath,
    ]);

    $this->actingAs($otherUser)
        ->get(route('user.candidates.index'))
        ->assertOk()
        ->assertDontSee('Private Candidate');

    $this->actingAs($otherUser)->get(route('user.candidates.show', $candidate))->assertForbidden();
    $this->actingAs($otherUser)->get(route('user.candidates.edit', $candidate))->assertForbidden();
    $this->actingAs($otherUser)->get(route('candidates.photo', $candidate))->assertForbidden();

    $this->actingAs($otherUser)
        ->put(route('user.candidates.update', $candidate), [
            'election_id' => $candidate->election_id,
            'position_id' => $candidate->position_id,
            'region_id' => $candidate->region_id,
            'first_name' => 'Tampered',
            'last_name' => 'Name',
        ])
        ->assertForbidden();

    expect($candidate->fresh()->first_name)->toBe('Private');
});

test('owner can edit their own candidate and administrator can view, edit, soft-delete, restore, and force-delete any candidate', function () {
    Storage::fake('local');

    $admin = User::factory()->admin()->create();
    $owner = User::factory()->approved()->create();
    $region = Region::factory()->create();
    $senatorPos = Position::factory()->level(PositionLevel::National)->create(['name' => 'Senator']);
    $election = Election::factory()->create();

    $photoPath = fakeValidPng()->store('candidates', 'local');
    $candidate = Candidate::factory()->for($owner)->create([
        'election_id' => $election->id,
        'position_id' => $senatorPos->id,
        'region_id' => $region->id,
        'first_name' => 'Ramon',
        'middle_name' => null,
        'last_name' => 'Magsaysay',
        'photo' => $photoPath,
    ]);

    $this->actingAs($owner)
        ->put(route('user.candidates.update', $candidate), [
            'election_id' => $election->id,
            'position_id' => $senatorPos->id,
            'region_id' => $region->id,
            'first_name' => 'Ramon',
            'last_name' => 'Magsaysay',
            'occupation' => 'Updated Occupation',
        ])
        ->assertRedirect(route('user.candidates.show', $candidate));

    expect($candidate->fresh()->occupation)->toBe('Updated Occupation');

    $this->actingAs($admin)
        ->get(route('admin.candidates.show', $candidate))
        ->assertOk()
        ->assertSee('Ramon Magsaysay');

    $this->actingAs($admin)
        ->delete(route('admin.candidates.destroy', $candidate))
        ->assertRedirect(route('admin.candidates.index'));

    expect($candidate->fresh()->trashed())->toBeTrue();

    $this->actingAs($admin)
        ->post(route('admin.candidates.restore', $candidate))
        ->assertRedirect(route('admin.candidates.show', $candidate));

    expect($candidate->fresh()->trashed())->toBeFalse();

    $this->actingAs($admin)
        ->delete(route('admin.candidates.destroy', $candidate));

    $this->actingAs($admin)
        ->delete(route('admin.candidates.force-delete', $candidate))
        ->assertRedirect(route('admin.candidates.index', ['trashed' => 'trashed']));

    expect(Candidate::withTrashed()->find($candidate->id))->toBeNull();
    Storage::disk('local')->assertMissing($photoPath);
});
