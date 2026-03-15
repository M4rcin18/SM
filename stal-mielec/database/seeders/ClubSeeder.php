<?php

namespace Database\Seeders;

use App\Models\Club;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ClubSeeder extends Seeder
{
    public function run(): void
    {
        $clubs = [
            [
                'name'           => 'Stal Mielec',
                'short_name'     => 'STL',
                'city'           => 'Mielec',
                'stadium'        => 'Stadion Miejski w Mielcu',
                'stadium_address'=> 'ul. Solskiego 1, 39-300 Mielec',
                'founded_year'   => 1939,
                'primary_color'  => '#003DA5',
                'secondary_color'=> '#FFFFFF',
                'is_main_club'   => true,
                'description'    => 'Stal Mielec to klub piłkarski z Mielca, założony w 1939 roku. Jeden z najbardziej utytułowanych klubów w historii polskiej piłki nożnej, dwukrotny mistrz Polski.',
            ],
            [
                'name'        => 'Legia Warszawa',
                'short_name'  => 'LEG',
                'city'        => 'Warszawa',
                'stadium'     => 'Stadion im. Marszałka Józefa Piłsudskiego',
                'founded_year'=> 1916,
                'primary_color' => '#006633',
                'secondary_color' => '#FFFFFF',
                'is_main_club'=> false,
            ],
            [
                'name'        => 'Wisła Kraków',
                'short_name'  => 'WIS',
                'city'        => 'Kraków',
                'stadium'     => 'Stadion Miejski im. Henryka Reymana',
                'founded_year'=> 1906,
                'primary_color' => '#CC0000',
                'secondary_color' => '#FFFFFF',
                'is_main_club'=> false,
            ],
            [
                'name'        => 'Lech Poznań',
                'short_name'  => 'LCH',
                'city'        => 'Poznań',
                'stadium'     => 'INEA Stadion',
                'founded_year'=> 1922,
                'primary_color' => '#135394',
                'secondary_color' => '#F5E000',
                'is_main_club'=> false,
            ],
            [
                'name'        => 'Górnik Zabrze',
                'short_name'  => 'GRN',
                'city'        => 'Zabrze',
                'stadium'     => 'Arena Zabrze',
                'founded_year'=> 1948,
                'primary_color' => '#00529B',
                'secondary_color' => '#FFFFFF',
                'is_main_club'=> false,
            ],
            [
                'name'        => 'Zagłębie Lubin',
                'short_name'  => 'ZGL',
                'city'        => 'Lubin',
                'stadium'     => 'Zagłębie Lubin Stadium',
                'founded_year'=> 1945,
                'primary_color' => '#003087',
                'secondary_color' => '#FFCD00',
                'is_main_club'=> false,
            ],
            [
                'name'        => 'Raków Częstochowa',
                'short_name'  => 'RAK',
                'city'        => 'Częstochowa',
                'stadium'     => 'Stadion Miejski w Częstochowie',
                'founded_year'=> 1921,
                'primary_color' => '#CC0000',
                'secondary_color' => '#FFD700',
                'is_main_club'=> false,
            ],
            [
                'name'        => 'Pogoń Szczecin',
                'short_name'  => 'POG',
                'city'        => 'Szczecin',
                'stadium'     => 'Stadion Florian Krygier',
                'founded_year'=> 1948,
                'primary_color' => '#CC0000',
                'secondary_color' => '#003DA5',
                'is_main_club'=> false,
            ],
            [
                'name'        => 'Śląsk Wrocław',
                'short_name'  => 'SLS',
                'city'        => 'Wrocław',
                'stadium'     => 'Stadion Wrocław',
                'founded_year'=> 1947,
                'primary_color' => '#00529B',
                'secondary_color' => '#FFFFFF',
                'is_main_club'=> false,
            ],
            [
                'name'        => 'Cracovia',
                'short_name'  => 'CRC',
                'city'        => 'Kraków',
                'stadium'     => 'Stadion im. Józefa Piłsudskiego',
                'founded_year'=> 1906,
                'primary_color' => '#CC0000',
                'secondary_color' => '#FFFFFF',
                'is_main_club'=> false,
            ],
        ];

        foreach ($clubs as $data) {
            Club::updateOrCreate(
                ['name' => $data['name']],
                array_merge($data, ['slug' => Str::slug($data['name'])])
            );
        }
    }
}
