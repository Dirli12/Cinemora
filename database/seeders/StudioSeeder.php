<?php

namespace Database\Seeders;

use App\Models\Seat;
use App\Models\Studio;
use Illuminate\Database\Seeder;

class StudioSeeder extends Seeder
{
    public function run(): void
    {
        $studios = [
            ['name' => 'Studio 1', 'type' => 'regular', 'rows' => 6, 'cols' => 10],
            ['name' => 'Studio 2', 'type' => 'regular', 'rows' => 6, 'cols' => 10],
            ['name' => 'Studio VIP', 'type' => 'vip',  'rows' => 4, 'cols' => 8],
        ];

        foreach ($studios as $data) {
            $rows = $data['rows'];
            $cols = $data['cols'];

            $studio = Studio::create([
                'name'        => $data['name'],
                'type'        => $data['type'],
                'total_seats' => $rows * $cols,
            ]);

            // Buat kursi otomatis: A1, A2, ..., B1, B2, ...
            foreach (range('A', chr(ord('A') + $rows - 1)) as $row) {
                foreach (range(1, $cols) as $number) {
                    Seat::create([
                        'studio_id' => $studio->id,
                        'row'       => $row,
                        'number'    => $number,
                        'label'     => $row . $number,
                    ]);
                }
            }
        }
    }
}
