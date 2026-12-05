<?php

namespace Database\Seeders;

use App\Models\Conference;
use Illuminate\Database\Seeder;

class ConferenceSeeder extends Seeder
{
    public function run(): void
    {
        $conferences = [
            [
                'key' => 'web',
                'days' => 14,
                'time' => '10:00',
                'speaker' => 'Jonas Jonaitis',
                'address' => 'Vilniaus g. 10, Vilnius',
            ],
            [
                'key' => 'security',
                'days' => 21,
                'time' => '14:00',
                'speaker' => 'Ieva Petrauskaitė',
                'address' => 'Kauno g. 15, Vilnius',
            ],
            [
                'key' => 'archive',
                'days' => -7,
                'time' => '09:00',
                'speaker' => 'Tomas Jankus',
                'address' => 'Parko g. 5, Kaunas',
            ],
        ];

        foreach ($conferences as $conference) {
            Conference::firstOrCreate(
                [
                    'title' => __('messages.conference_' . $conference['key'] . '_title'),
                ],
                [
                    'description' => __('messages.conference_' . $conference['key'] . '_description'),
                    'date' => now('Europe/Vilnius')
                        ->addDays($conference['days'])
                        ->toDateString(),
                    'time' => $conference['time'],
                    'speaker' => $conference['speaker'],
                    'address' => $conference['address'],
                ]
            );
        }
    }
}