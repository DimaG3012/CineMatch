<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hall;
use App\Models\Cinema;
use App\Models\Seat;
use Illuminate\Http\Request;

class HallController extends Controller
{
    public function index()
    {
        $halls = Hall::with('cinema')->latest()->paginate(15);
        return view('admin.halls.index', compact('halls'));
    }

    public function create()
    {
        $cinemas = Cinema::where('is_active', true)->get();
        return view('admin.halls.create', compact('cinemas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cinema_id'     => 'required|exists:cinemas,id',
            'name'          => 'required|string|max:100',
            'rows'          => 'required|integer|min:1|max:30',
            'seats_per_row' => 'required|integer|min:1|max:50',
            'type'          => 'required|in:standard,vip,imax,3d',
        ]);

        $data['capacity'] = $data['rows'] * $data['seats_per_row'];

        $hall = Hall::create($data);

        // Auto-generate seats
        for ($row = 1; $row <= $data['rows']; $row++) {
            for ($num = 1; $num <= $data['seats_per_row']; $num++) {
                $type = ($row <= 2) ? 'vip' : 'standard';
                Seat::create([
                    'hall_id' => $hall->id,
                    'row'     => $row,
                    'number'  => $num,
                    'type'    => $type,
                ]);
            }
        }

        return redirect()->route('admin.halls.index')->with('success', 'Зал создан, места сгенерированы');
    }

    public function destroy(Hall $hall)
    {
        $hall->delete();
        return back()->with('success', 'Зал удалён');
    }
}
