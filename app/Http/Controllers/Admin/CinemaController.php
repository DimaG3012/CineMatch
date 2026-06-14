<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cinema;
use Illuminate\Http\Request;

class CinemaController extends Controller
{
    public function index()
    {
        $cinemas = Cinema::withCount('halls')->latest()->paginate(15);
        return view('admin.cinemas.index', compact('cinemas'));
    }

    public function create()
    {
        return view('admin.cinemas.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:200',
            'address'     => 'required|string|max:300',
            'city'        => 'required|string|max:100',
            'phone'       => 'nullable|string|max:20',
            'email'       => 'nullable|email',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('cinemas', 'public');
        }

        Cinema::create($data);

        return redirect()->route('admin.cinemas.index')->with('success', 'Кинотеатр добавлен');
    }

    public function edit(Cinema $cinema)
    {
        return view('admin.cinemas.edit', compact('cinema'));
    }

    public function update(Request $request, Cinema $cinema)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:200',
            'address'     => 'required|string|max:300',
            'city'        => 'required|string|max:100',
            'phone'       => 'nullable|string|max:20',
            'email'       => 'nullable|email',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|max:4096',
            'is_active'   => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('cinemas', 'public');
        }

        $cinema->update($data);

        return redirect()->route('admin.cinemas.index')->with('success', 'Кинотеатр обновлён');
    }

    public function destroy(Cinema $cinema)
    {
        $cinema->delete();
        return back()->with('success', 'Кинотеатр удалён');
    }
}
