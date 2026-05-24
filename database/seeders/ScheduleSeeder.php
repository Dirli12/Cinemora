<?php

namespace Database\Seeders;

use App\Models\Movie;
use App\Models\Schedule;
use App\Models\Studio;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Schedule::truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $movies  = Movie::all();
        $studios = Studio::all();
        $times   = ['10:00', '13:00', '16:00', '19:00', '21:30'];
        $prices  = ['regular' => 50000, 'vip' => 100000, 'imax' => 150000];

        foreach ($movies as $i => $movie) {
            $studio = $studios[$i % $studios->count()];

            // Setiap film dapat 7 hari jadwal ke depan
            foreach (range(0, 6) as $dayOffset) {
                Schedule::create([
                    'movie_id'  => $movie->id,
                    'studio_id' => $studio->id,
                    'show_date' => now()->addDays($dayOffset)->toDateString(),
                    'show_time' => $times[$i % count($times)],
                    'price'     => $prices[$studio->type] ?? 50000,
                ]);
            }
        }

        $this->command->info('Schedules created: ' . Schedule::count());
    }
}
