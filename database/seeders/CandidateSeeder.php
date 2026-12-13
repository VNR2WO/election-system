<?php

namespace Database\Seeders;

use App\Enums\CandidateStatus;
use App\Models\Barangay;
use App\Models\Candidate;
use App\Models\CityMunicipality;
use App\Models\Election;
use App\Models\PoliticalParty;
use App\Models\Position;
use App\Models\Province;
use App\Models\Region;
use App\Models\User;
use Illuminate\Database\Seeder;

class CandidateSeeder extends Seeder
{
    public function run(): void
    {
        if (Candidate::withTrashed()->exists()) {
            return;
        }

        $encoder = User::query()->where('email', 'encoder@elections.ph')->first();
        $admin = User::query()->where('email', 'admin@elections.ph')->first();

        if (! $encoder || ! $admin) {
            return;
        }

        $nationalElection = Election::query()->where('name', 'like', '%2028%')->first() ?? Election::query()->first();
        $barangayElection = Election::query()->where('name', 'like', '%Barangay%')->first() ?? $nationalElection;

        $ncr = Region::query()->where('code', '130000000')->first();
        $manila = CityMunicipality::query()->where('code', '133900000')->first();
        $manilaBarangay = $manila ? Barangay::query()->where('city_municipality_id', $manila->id)->first() : null;

        $region4a = Region::query()->where('code', '040000000')->first();
        $cavite = $region4a ? Province::query()->where('region_id', $region4a->id)->first() : null;
        $caviteCity = $cavite ? CityMunicipality::query()->where('province_id', $cavite->id)->first() : null;

        $senatorPos = Position::query()->where('name', 'Senator')->first();
        $mayorPos = Position::query()->where('name', 'Mayor')->first();
        $govPos = Position::query()->where('name', 'Governor')->first();
        $brgyCaptPos = Position::query()->where('name', 'Barangay Captain')->first();

        $np = PoliticalParty::query()->where('abbreviation', 'NP')->first();
        $lakas = PoliticalParty::query()->where('abbreviation', 'Lakas-CMD')->first();

        if ($nationalElection && $ncr && $senatorPos) {
            $senator = new Candidate([
                'election_id' => $nationalElection->id,
                'position_id' => $senatorPos->id,
                'political_party_id' => $np?->id,
                'region_id' => $ncr->id,
                'first_name' => 'Ramon',
                'middle_name' => 'Bautista',
                'last_name' => 'Magsaysay',
                'suffix' => 'Jr.',
                'birth_date' => '1975-04-12',
                'occupation' => 'Public Policy Advocate & Lawyer',
                'contact_number' => '+639171234567',
                'contact_email' => 'ramon.magsaysay@example.ph',
                'residential_address' => 'Ermita, City of Manila',
                'biography' => 'Dedicated public servant focusing on digital governance and electoral transparency across all regions.',
            ]);
            $senator->user_id = $encoder->id;
            $senator->status = CandidateStatus::Active;
            $senator->save();

            $senator->educations()->create([
                'qualification' => 'Juris Doctor',
                'field_of_study' => 'Law',
                'institution' => 'University of the Philippines Diliman',
                'start_year' => 1997,
                'end_year' => 2001,
                'is_highest' => true,
            ]);

            $senator->experiences()->create([
                'organization' => 'Senate Policy Advisory Council',
                'job_title' => 'Chief Legal Counsel',
                'description' => 'Drafted national transparency and local governance modernization bills.',
                'start_date' => '2016-07-01',
                'end_date' => null,
                'is_current' => true,
            ]);
        }

        if ($nationalElection && $ncr && $manila && $mayorPos) {
            $mayor = new Candidate([
                'election_id' => $nationalElection->id,
                'position_id' => $mayorPos->id,
                'political_party_id' => null,
                'region_id' => $ncr->id,
                'province_id' => null,
                'city_municipality_id' => $manila->id,
                'first_name' => 'Elena',
                'middle_name' => 'Reyes',
                'last_name' => 'Aquino',
                'birth_date' => '1980-09-21',
                'occupation' => 'Urban Planner',
                'contact_number' => '+639189876543',
                'contact_email' => 'elena.aquino@example.ph',
                'residential_address' => 'Sampaloc, City of Manila',
                'biography' => 'Independent candidate running for sustainable urban renewal and disaster resilience.',
            ]);
            $mayor->user_id = $encoder->id;
            $mayor->status = CandidateStatus::Active;
            $mayor->save();
        }

        if ($nationalElection && $region4a && $cavite && $govPos) {
            $governor = new Candidate([
                'election_id' => $nationalElection->id,
                'position_id' => $govPos->id,
                'political_party_id' => $lakas?->id,
                'region_id' => $region4a->id,
                'province_id' => $cavite->id,
                'city_municipality_id' => $caviteCity?->id,
                'first_name' => 'Mateo',
                'middle_name' => 'Villanueva',
                'last_name' => 'Navarro',
                'birth_date' => '1972-11-03',
                'occupation' => 'Provincial Administrator',
                'contact_number' => '+639195550101',
                'contact_email' => 'mateo.navarro@example.ph',
                'biography' => 'Advocating provincial infrastructure modernization and agricultural support.',
            ]);
            $governor->user_id = $admin->id;
            $governor->status = CandidateStatus::Active;
            $governor->save();
        }

        if ($barangayElection && $ncr && $manila && $manilaBarangay && $brgyCaptPos) {
            $captain = new Candidate([
                'election_id' => $barangayElection->id,
                'position_id' => $brgyCaptPos->id,
                'political_party_id' => null,
                'region_id' => $ncr->id,
                'province_id' => null,
                'city_municipality_id' => $manila->id,
                'barangay_id' => $manilaBarangay->id,
                'first_name' => 'Liza',
                'middle_name' => 'Castro',
                'last_name' => 'Mercado',
                'birth_date' => '1986-02-14',
                'occupation' => 'Community Organizer',
                'contact_number' => '+639271112233',
                'biography' => 'Grassroots leader focused on barangay health, youth education, and peace and order.',
            ]);
            $captain->user_id = $encoder->id;
            $captain->status = CandidateStatus::Active;
            $captain->save();
        }
    }
}
