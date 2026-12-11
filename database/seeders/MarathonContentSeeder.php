<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\Race;
use App\Models\Section;
use Illuminate\Database\Seeder;

class MarathonContentSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Half Marathon', 21.1, 70000, 1],
            ['City Run', 10, 50000, 2],
            ['Family Fun Run', 5, 25000, 3],
        ] as [$name, $km, $tzs, $sort]) {
            Race::updateOrCreate(
                ['name' => $name],
                ['distance_km' => $km, 'price_tzs' => $tzs, 'sort' => $sort],
            );
        }

        foreach ([['About', '#about'], ['Races', '#cat'], ['How it works', '#how'], ['Register', '#reg'], ['Terms', '#terms']] as $i => [$label, $url]) {
            MenuItem::updateOrCreate(['label' => $label], ['url' => $url, 'sort' => $i]);
        }

        foreach ([
            ['about', 'About the race', 'Arusha is where Tanzania’s safari circuit starts. We built a marathon for runners who want the finish line and the wildlife in one trip.'],
            ['how', 'How it works', 'Register, choose your distance, pay your way, get your pass.'],
            ['terms', 'Terms & conditions', 'The organiser’s legal text goes here.'],
            ['footer', 'Footer', '© Safari International Marathon · Arusha, Tanzania'],
            ['hero', 'Homepage hero image', null],
        ] as [$key, $title, $body]) {
            Section::updateOrCreate(['key' => $key], ['title' => $title, 'body' => $body]);
        }
    }
}
