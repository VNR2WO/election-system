<?php

namespace Database\Seeders;

use App\Models\Election;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaultElectionId = Election::query()
            ->where('status', 'ongoing')
            ->value('id') ?? Election::query()->value('id');

        Setting::setValue('site_name', 'Nationwide Philippine Election Candidate Management System');
        Setting::setValue('default_election_id', $defaultElectionId ? (string) $defaultElectionId : null);
        Setting::setValue('registration_notice', 'All newly registered field encoders require administrator verification before accessing candidate encoding.');
    }
}
