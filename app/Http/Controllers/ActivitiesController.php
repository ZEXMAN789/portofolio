<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;

class ActivitiesController extends Controller
{
    function index()
    {
        $activities = Activity::latest()->get();
        return view('activity', compact('activities'));
    }
    public function create()
    {
        return view('activity_create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_activity' => 'required|string|max:100',
            'deskripsi' => 'required|string|max:255',
            'tanggal' => 'required|date',
        ]);

        Activity::create($validated);

        return redirect()->route('activity')->with('success', 'Activity created successfully.');
    }

    public function edit ($id)
    {
        $activity = Activity::findOrFail($id);
        return view('activity_edit', compact('activity'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_activity' => 'required|string|max:100',
            'deskripsi' => 'required|string|max:255',
            'tanggal' => 'required|date',
            'status' => 'required|boolean',
        ]);

        $activity = Activity::findOrFail($id);
        $activity->update($validated);

        return redirect()->route('activity')->with('success', 'Activity updated successfully.');
    }

    public function destroy($id)
    {
        $activity = Activity::findOrFail($id);
        $activity->delete();

        return redirect()->route('activity')->with('success', 'Activity deleted successfully.');
    }
}
