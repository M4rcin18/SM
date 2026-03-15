<?php

namespace Database\Seeders;

use App\Models\Player;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PlayerSeeder extends Seeder
{
    public function run(): void
    {
        $players = [
            // Goalkeepers
            [
                'full_name'    => 'Krzysztof Baran',
                'birth_date'   => '1997-03-15',
                'nationality'  => 'Polish',
                'nationality_code' => 'POL',
                'position'     => 'GK',
                'shirt_number' => 1,
                'height'       => 190,
                'status_in_club' => 'active',
            ],
            [
                'full_name'    => 'Arkadiusz Malarz',
                'birth_date'   => '1980-06-19',
                'nationality'  => 'Polish',
                'nationality_code' => 'POL',
                'position'     => 'GK',
                'shirt_number' => 22,
                'height'       => 188,
                'status_in_club' => 'inactive',
                'is_stal_mielec_legend' => true,
            ],
            // Defenders
            [
                'full_name'    => 'Tomasz Różański',
                'birth_date'   => '1995-09-22',
                'nationality'  => 'Polish',
                'nationality_code' => 'POL',
                'position'     => 'DEF',
                'shirt_number' => 4,
                'height'       => 183,
                'status_in_club' => 'active',
            ],
            [
                'full_name'    => 'Konrad Poprawa',
                'birth_date'   => '1993-04-11',
                'nationality'  => 'Polish',
                'nationality_code' => 'POL',
                'position'     => 'DEF',
                'shirt_number' => 5,
                'height'       => 185,
                'status_in_club' => 'active',
            ],
            [
                'full_name'    => 'Mateusz Matras',
                'birth_date'   => '1998-12-03',
                'nationality'  => 'Polish',
                'nationality_code' => 'POL',
                'position'     => 'DEF',
                'shirt_number' => 2,
                'height'       => 178,
                'status_in_club' => 'active',
            ],
            [
                'full_name'    => 'Ivan Čelebić',
                'birth_date'   => '1994-07-27',
                'nationality'  => 'Montenegrin',
                'nationality_code' => 'MNE',
                'position'     => 'DEF',
                'shirt_number' => 6,
                'height'       => 187,
                'status_in_club' => 'inactive',
            ],
            // Midfielders
            [
                'full_name'    => 'Łukasz Podolski',
                'birth_date'   => '1996-05-14',
                'nationality'  => 'Polish',
                'nationality_code' => 'POL',
                'position'     => 'MID',
                'shirt_number' => 8,
                'height'       => 176,
                'status_in_club' => 'active',
            ],
            [
                'full_name'    => 'Marcin Flis',
                'birth_date'   => '1992-11-08',
                'nationality'  => 'Polish',
                'nationality_code' => 'POL',
                'position'     => 'MID',
                'shirt_number' => 10,
                'height'       => 180,
                'status_in_club' => 'active',
                'is_stal_mielec_legend' => false,
            ],
            [
                'full_name'    => 'Bartosz Śpiączka',
                'birth_date'   => '1997-02-20',
                'nationality'  => 'Polish',
                'nationality_code' => 'POL',
                'position'     => 'MID',
                'shirt_number' => 14,
                'height'       => 174,
                'status_in_club' => 'active',
            ],
            [
                'full_name'    => 'Miłosz Trojak',
                'birth_date'   => '2000-08-30',
                'nationality'  => 'Polish',
                'nationality_code' => 'POL',
                'position'     => 'MID',
                'shirt_number' => 17,
                'height'       => 177,
                'status_in_club' => 'active',
            ],
            [
                'full_name'    => 'Piotr Śliwka',
                'birth_date'   => '1994-01-15',
                'nationality'  => 'Polish',
                'nationality_code' => 'POL',
                'position'     => 'MID',
                'shirt_number' => 7,
                'height'       => 175,
                'status_in_club' => 'active',
            ],
            // Forwards
            [
                'full_name'    => 'Grzegorz Tomasiewicz',
                'birth_date'   => '1991-07-10',
                'nationality'  => 'Polish',
                'nationality_code' => 'POL',
                'position'     => 'FWD',
                'shirt_number' => 9,
                'height'       => 183,
                'status_in_club' => 'active',
            ],
            [
                'full_name'    => 'Rafał Kurzawa',
                'birth_date'   => '1993-03-06',
                'nationality'  => 'Polish',
                'nationality_code' => 'POL',
                'position'     => 'FWD',
                'shirt_number' => 11,
                'height'       => 176,
                'status_in_club' => 'active',
            ],
            [
                'full_name'    => 'Sasa Zivec',
                'birth_date'   => '1992-04-18',
                'nationality'  => 'Slovenian',
                'nationality_code' => 'SVN',
                'position'     => 'FWD',
                'shirt_number' => 77,
                'height'       => 181,
                'status_in_club' => 'inactive',
            ],
            [
                'full_name'    => 'Andrzej Niedzielan',
                'birth_date'   => '1979-08-23',
                'nationality'  => 'Polish',
                'nationality_code' => 'POL',
                'position'     => 'FWD',
                'shirt_number' => 9,
                'height'       => 182,
                'status_in_club' => 'inactive',
                'is_stal_mielec_legend' => true,
            ],
        ];

        foreach ($players as $data) {
            Player::updateOrCreate(
                ['full_name' => $data['full_name']],
                array_merge($data, [
                    'slug'                  => Str::slug($data['full_name']),
                    'is_stal_mielec_legend' => $data['is_stal_mielec_legend'] ?? false,
                ])
            );
        }
    }
}
