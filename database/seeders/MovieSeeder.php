<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Movie;

class MovieSeeder extends Seeder
{
    public function run(): void
    {
        $data = [

            // 1997
            ['title' => 'The Time Bombed Skyscraper', 'year' => 1997, 'image' => 'movie-01.webp', 'description' => 'Conan races to stop a series of bombs planted across Tokyo.'],

            // 1998
            ['title' => 'The Fourteenth Target', 'year' => 1998, 'image' => 'movie-02.webp', 'description' => 'A serial attacker targets people connected to Kogoro Mouri.'],

            // 1999
            ['title' => 'The Last Wizard of the Century', 'year' => 1999, 'image' => 'movie-03.webp', 'description' => 'Conan and Kaito Kid chase a Russian treasure linked to dark assassins.'],

            // 2000
            ['title' => 'Captured in Her Eyes', 'year' => 2000, 'image' => 'movie-04.webp', 'description' => 'Ran loses her memory after witnessing a murder, putting her life in danger.'],

            // 2001
            ['title' => 'Countdown to Heaven', 'year' => 2001, 'image' => 'movie-05.webp', 'description' => 'A series of murders is connected to twin towers targeted by a bomber.'],

            // 2002
            ['title' => 'The Phantom of Baker Street', 'year' => 2002, 'image' => 'movie-06.webp', 'description' => 'Children trapped in a VR game must solve a historical mystery to survive.'],

            // 2003
            ['title' => 'Crossroad in the Ancient Capital', 'year' => 2003, 'image' => 'movie-07.webp', 'description' => 'Conan and Heiji investigate murders tied to Kyoto’s ancient legends.'],

            // 2004
            ['title' => 'Magician of the Silver Sky', 'year' => 2004, 'image' => 'movie-08.webp', 'description' => 'A murder aboard a plane forces Conan to take control mid-flight.'],

            // 2005
            ['title' => 'Strategy Above the Depths', 'year' => 2005, 'image' => 'movie-09.webp', 'description' => 'A cruise ship murder reveals a revenge plot tied to a tragic past.'],

            // 2006
            ['title' => 'The Private Eyes’ Requiem', 'year' => 2006, 'image' => 'movie-10.webp', 'description' => 'A mysterious client forces Conan and Heiji into a deadly competition.'],

            // 2007
            ['title' => 'Jolly Roger in the Deep Azure', 'year' => 2007, 'image' => 'movie-11.webp', 'description' => 'A treasure hunt on an island leads to modern-day danger and crime.'],

            // 2008
            ['title' => 'Full Score of Fear', 'year' => 2008, 'image' => 'movie-12.webp', 'description' => 'A musician uses deadly acoustics to exact revenge during a concert.'],

            // 2009
            ['title' => 'The Raven Chaser', 'year' => 2009, 'image' => 'movie-13.webp', 'description' => 'The Black Organization launches a deadly operation involving police officers.'],

            // 2010
            ['title' => 'The Lost Ship in the Sky', 'year' => 2010, 'image' => 'movie-14.webp', 'description' => 'A terrorist group hijacks a giant airship carrying a deadly virus.'],

            // 2011
            ['title' => 'Quarter of Silence', 'year' => 2011, 'image' => 'movie-15.webp', 'description' => 'A bombing leads Conan to uncover a hidden truth in a snowy village.'],

            // 2012
            ['title' => 'The Eleventh Striker', 'year' => 2012, 'image' => 'movie-16.webp', 'description' => 'A bomber gives Conan puzzles related to soccer during a major match.'],

            // 2013
            ['title' => 'Private Eye in the Distant Sea', 'year' => 2013, 'image' => 'movie-17.webp', 'description' => 'A murder aboard a military vessel reveals espionage secrets.'],

            // 2014
            ['title' => 'Dimensional Sniper', 'year' => 2014, 'image' => 'movie-18.webp', 'description' => 'A mysterious sniper begins shooting targets across Tokyo.'],

            // 2015
            ['title' => 'Sunflowers of Inferno', 'year' => 2015, 'image' => 'movie-19.webp', 'description' => 'Conan and Kaito Kid clash over Van Gogh paintings threatened by arson.'],

            // 2016
            ['title' => 'The Darkest Nightmare', 'year' => 2016, 'image' => 'movie-20.webp', 'description' => 'A spy conflict erupts as the Black Organization launches an attack.'],

            // 2017
            ['title' => 'Crimson Love Letter', 'year' => 2017, 'image' => 'movie-21.webp', 'description' => 'A bombing pulls Conan into a karuta mystery linked to Heiji’s love life.'],

            // 2018
            ['title' => 'Zero the Enforcer', 'year' => 2018, 'image' => 'movie-22.webp', 'description' => 'A political conspiracy emerges after an explosion implicates Amuro.'],

            // 2019
            ['title' => 'The Fist of Blue Sapphire', 'year' => 2019, 'image' => 'movie-23.webp', 'description' => 'Conan and Kaito Kid face off in Singapore over a legendary blue gem.'],

            // 2021
            ['title' => 'The Scarlet Bullet', 'year' => 2021, 'image' => 'movie-24.webp', 'description' => 'High-profile kidnappings occur during the unveiling of a new linear train.'],

            // 2022
            ['title' => 'The Bride of Halloween', 'year' => 2022, 'image' => 'movie-25.webp', 'description' => 'A masked bomber resurfaces during a police wedding in Shibuya.'],

            // 2023
            ['title' => 'Black Iron Submarine', 'year' => 2023, 'image' => 'movie-26.webp', 'description' => 'The Black Organization targets an underwater surveillance facility.'],

            // 2024
            ['title' => 'The Million-Dollar Pentagram', 'year' => 2024, 'image' => 'movie-27.webp', 'description' => 'Conan and Heiji pursue a samurai treasure while confronting Kaito Kid.'],

        ];

        foreach ($data as $movie) {
            Movie::create($movie);
        }
    }
}
