<?php

namespace Database\Seeders;

use App\Enums\ElectionStatus;
use App\Models\Election;
use Illuminate\Database\Seeder;

class ElectionSeeder extends Seeder
{
    public function run(): void
    {
        $elections = [
            [
                'name' => '2025 National and Local Elections',
                'election_type' => 'National & Local',
                'election_date' => '2025-05-12',
                'description' => 'Midterm national, congressional, provincial, city, and municipal elections across the Philippines.',
                'status' => ElectionStatus::Completed,
            ],
            [
                'name' => '2026 Barangay and Sangguniang Kabataan Elections',
                'election_type' => 'Barangay & SK',
                'election_date' => '2026-11-02',
                'description' => 'Nationwide grassroots elections for Punong Barangay, Barangay Kagawad, SK Chairperson, and SK Kagawad.',
                'status' => ElectionStatus::Ongoing,
            ],
            [
                'name' => '2028 Presidential and National Elections',
                'election_type' => 'National & Local',
                'election_date' => '2028-05-08',
                'description' => 'Synchronized presidential, senatorial, congressional, and local elections.',
                'status' => ElectionStatus::Upcoming,
            ],
        ];

        foreach ($elections as $election) {
            Election::query()->updateOrCreate(
                ['name' => $election['name']],
                [
                    'election_type' => $election['election_type'],
                    'election_date' => $election['election_date'],
                    'description' => $election['description'],
                    'status' => $election['status'],
                ],
            );
        }
    }
}
