<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seat;
use App\Models\Studio;
use Illuminate\Http\Request;

class AdminStudioController extends Controller
{
    public function index()
    {
        $studios = Studio::withCount('seats')->get();
        return view('admin.studios.index', compact('studios'));
    }

    public function create()
    {
        return view('admin.studios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:100',
            'type'  => 'required|in:regular,vip,imax',
            'rows'  => 'required|integer|min:1|max:26',
            'cols'  => 'required|integer|min:1|max:20',
        ]);

        $studio = Studio::create([
            'name'        => $request->name,
            'type'        => $request->type,
            'total_seats' => $request->rows * $request->cols,
        ]);

        foreach (range('A', chr(ord('A') + $request->rows - 1)) as $row) {
            foreach (range(1, $request->cols) as $number) {
                Seat::create([
                    'studio_id' => $studio->id,
                    'row'       => $row,
                    'number'    => $number,
                    'label'     => $row . $number,
                ]);
            }
        }

        return redirect()->route('admin.studios.index')->with('success', 'Studio berhasil ditambahkan.');
    }

    public function edit(Studio $studio)
    {
        return view('admin.studios.edit', compact('studio'));
    }

    public function update(Request $request, Studio $studio)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:regular,vip,imax',
        ]);

        $studio->update($request->only('name', 'type'));

        return redirect()->route('admin.studios.index')->with('success', 'Studio berhasil diupdate.');
    }

    public function destroy(Studio $studio)
    {
        $studio->delete();
        return back()->with('success', 'Studio berhasil dihapus.');
    }
}
