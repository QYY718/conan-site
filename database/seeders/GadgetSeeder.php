<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gadget;

class GadgetSeeder extends Seeder
{
    public function run(): void
    {
        $gadgets = [
    [
        'name' => 'Stun-Gun Wristwatch',
        'image' => 'watch.webp',
        'description' => 'A special wristwatch invented by Professor Agasa that can fire tranquilizer darts, often used by Conan to put Kogoro to sleep.'
    ],
    [
        'name' => 'Voice-Changing Bowtie',
        'image' => 'tie.webp',
        'description' => 'A bowtie capable of mimicking various voices, used by Conan to disguise himself as Kogoro or other people.'
    ],
    [
        'name' => 'Power-Enhancing Kick Belt',
        'image' => 'belt.webp',
        'description' => 'A belt that emits electromagnetic waves to boost kicking power, allowing Conan to shoot powerful long-distance kicks.'
    ],
    [
        'name' => 'Detective Boys Badge',
        'image' => 'badge.webp',
        'description' => 'A badge owned by every member of the Detective Boys, enabling wireless communication and tracking during missions.'
    ],
    [
        'name' => 'Turbo-Engine Skateboard',
        'image' => 'skateboard.webp',
        'description' => 'A solar-powered and turbo-boosted skateboard that lets Conan chase criminals at high speed in the city.'
    ],
    [
        'name' => 'Tracking Glasses',
        'image' => 'glasses.webp',
        'description' => 'Glasses equipped with a tracking system and transmitter detector, helping Conan locate suspects.'
    ],
];


        foreach ($gadgets as $data) {
            Gadget::create($data);
        }
    }
}
