<?php

namespace Database\Seeders;

use App\Models\PoliticalParty;
use Illuminate\Database\Seeder;

class PoliticalPartySeeder extends Seeder
{
    public function run(): void
    {
        $parties = [
            ['name' => 'Lakas-Christian Muslim Democrats', 'abbreviation' => 'Lakas-CMD', 'description' => 'Major centrist political party in the Philippines.'],
            ['name' => 'Partido Demokratiko Pilipino-Lakas ng Bayan', 'abbreviation' => 'PDP-Laban', 'description' => 'Democratic socialist and federalist political party.'],
            ['name' => 'Nacionalista Party', 'abbreviation' => 'NP', 'description' => 'Oldest political party in the Philippines and Southeast Asia.'],
            ['name' => 'Nationalist People\'s Coalition', 'abbreviation' => 'NPC', 'description' => 'Conservative political coalition founded in 1992.'],
            ['name' => 'Liberal Party of the Philippines', 'abbreviation' => 'LP', 'description' => 'Liberal democratic political party founded in 1946.'],
            ['name' => 'Partido Federal ng Pilipinas', 'abbreviation' => 'PFP', 'description' => 'Federalist political party founded in 2018.'],
            ['name' => 'National Unity Party', 'abbreviation' => 'NUP', 'description' => 'National political party formed in 2011.'],
            ['name' => 'Aksyon Demokratiko', 'abbreviation' => 'Aksyon', 'description' => 'Progressive political party founded by Raul Roco.'],
            ['name' => 'Laban ng Demokratikong Pilipino', 'abbreviation' => 'LDP', 'description' => 'Center-right political party founded in 1988.'],
            ['name' => 'Akbayan Citizens\' Action Party', 'abbreviation' => 'Akbayan', 'description' => 'Social democratic political party.'],
        ];

        foreach ($parties as $party) {
            PoliticalParty::query()->updateOrCreate(
                ['name' => $party['name']],
                [
                    'abbreviation' => $party['abbreviation'],
                    'description' => $party['description'],
                ],
            );
        }
    }
}
