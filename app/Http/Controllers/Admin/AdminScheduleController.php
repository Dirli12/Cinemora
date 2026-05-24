<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Schedule;
use App\Models\Studio;
use Illuminate\Http\Request;

class AdminScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with('movie', 'studio')
            ->orderBy('show_date')->orderBy('show_time')
            ->paginate(20);

        return view('admin.schedules.index', compact('schedules'));
    }

    public function create()
    {
        $movies  = Movie::orderBy('title')->get();
        $studios = Studio::all();
        return view('admin.schedules.create', compact('movies', 'studios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'movie_id'  => 'required|exists:movies,id',
            'studio_id' => 'required|exists:studios,id',
            'show_date' => 'required|date|after_or_equal:today',
            'show_time' => 'required',
            'price'     => 'required|numeric|min:0',
        ]);

        Schedule::create($request->only('movie_id', 'studio_id', 'show_date', 'show_time', 'price'));

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Schedule $schedule)
    {
        $movies  = Movie::orderBy('title')->get();
        $studios = Studio::all();
        return view('admin.schedules.edit', compact('schedule', 'movies', 'studios'));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $request->validate([
            'movie_id'  => 'required|exists:movies,id',
            'studio_id' => 'required|exists:studios,id',
            'show_date' => 'required|date',
            'show_time' => 'required',
            'price'     => 'required|numeric|min:0',
        ]);

        $schedule->update($request->only('movie_id', 'studio_id', 'show_date', 'show_time', 'price'));

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal berhasil diupdate.');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return back()->with('success', 'Jadwal berhasil dihapus.');
    }
}
