<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\Coach;
use App\Models\CoachPeriod;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CoachSeeder extends Seeder
{
    public function run(): void
    {
        $stal = Club::where('is_main_club', true)->first();

        $coaches = [
            [
                'full_name'   => 'Marek Papszun',
                'birth_date'  => '1976-08-13',
                'birth_place' => 'Częstochowa',
                'nationality' => 'Polish',
                'nationality_code' => 'POL',
                'period' => ['start_date' => '2022-07-01', 'end_date' => '2023-06-30'],
            ],
            [
                'full_name'   => 'Kamil Kiereś',
                'birth_date'  => '1980-02-26',
                'birth_place' => 'Mielec',
                'nationality' => 'Polish',
                'nationality_code' => 'POL',
                'period' => ['start_date' => '2023-07-01', 'end_date' => null],
            ],
            [
                'full_name'   => 'Wojciech Łobodziński',
                'birth_date'  => '1971-04-05',
                'birth_place' => 'Warszawa',
                'nationality' => 'Polish',
                'nationality_code' => 'POL',
                'period' => ['start_date' => '2020-07-01', 'end_date' => '2022-06-30'],
            ],
            [
                'full_name'   => 'Adam Majewski',
                'birth_date'  => '1969-11-17',
                'birth_place' => 'Mielec',
                'nationality' => 'Polish',
                'nationality_code' => 'POL',
                'period' => ['start_date' => '2018-01-01', 'end_date' => '2020-06-30'],
            ],
        ];

        foreach ($coaches as $data) {
            $period = $data['period'];
            unset($data['period']);

            $coach = Coach::updateOrCreate(
                ['full_name' => $data['full_name']],
                array_merge($data, ['slug' => Str::slug($data['full_name'])])
            );

            if ($stal) {
                CoachPeriod::updateOrCreate(
                    ['coach_id' => $coach->id, 'club_id' => $stal->id, 'start_date' => $period['start_date']],
                    ['end_date' => $period['end_date'], 'role' => 'head_coach']
                );
            }
        }
    }
}
