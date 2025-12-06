<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CaseFile;

class CaseFileSeeder extends Seeder
{
    public function run(): void
    {
        $cases = [
            [
                'title' => 'Jet Coaster Murder Case',
                'image' => 'case-rollercoaster.webp',
                'description' => 'The first episode of the animation features a case involving a murder in a roller coaster. Detective Conan deduced the modus operandi of the murderer based on the victims head wound and the seat safety mechanism.'
            ],
            [
                'title' => 'The Moonlight Sonata Murder Case',
                'image' => 'case-moonlight.webp',
                'description' => 'The consecutive murder cases involving pianos on an isolated island. The culprit used playing the "Moonlight Sonata" to conceal the time of the crime. The tragic ending of the case left a deep impression on Conan.'
            ],
            [
                'title' => 'The Shinkansen explosion',
                'image' => 'case-shinkansen.webp',
                'description' => 'The terrorists planted bombs on the new railway line. Conan was trying to track down their identities while racing against time to defuse the bombs, presenting a tense and exciting pace.'
            ],
            [
                'title' => 'The Mystery of the Blue Antique Car',
                'image' => 'case-bluecar.webp',
                'description' => 'A mystery game set around a precious antique car, involving inheritance disputes and a fake accident. Detective Conan uncovered the truth through tire marks and rainwater marks.'
            ],
            [
                'title' => 'Library murder case',
                'image' => 'case-library.webp',
                'description' => 'The case was centered around a dense web of logical clues and the arrangement of the librarys collection. Detective Conan reconstructed the criminals actions based on the order of the bookshelves and the traces of dust.'
            ],
            [
                'title' => 'Metropolitan Police Department Love Story',
                'image' => 'case-stage.webp',
                'description' => 'In the romance series, when the police officers in the precinct went on a date together, they unexpectedly encountered a murder case. They skillfully concealed their police identities as plainclothes officers and solved many cases.'
            ],
        ];

        foreach ($cases as $data) {
            CaseFile::create($data);
        }
    }
}
