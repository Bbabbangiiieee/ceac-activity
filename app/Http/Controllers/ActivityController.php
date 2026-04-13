<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ActivityController extends Controller
{

    // READ
    public function index(Request $request)
    {
    $query = Activity::query();

    if ($request->search) {
        $query->where(function ($q) use ($request) {
            $q->where('activity_name', 'like', "%{$request->search}%")
              ->orWhere('barangay', 'like', "%{$request->search}%");
        });
    }

    if ($request->status) {
        $query->where('status', $request->status);
    }

    return Inertia::render('Dashboard', [
        'tableHeaders' => ['Activity Name', 'Barangay', 'Date', 'Status', 'Action'],
        'activities' => $query->latest()->get(),
        'filter' => $request->only(['search', 'status'])
    ]);
}


    // CREATE
    public function store(Request $request)
    {
        $validated = $request->validate([
            'activity_name' => 'required|string',
            'barangay' => 'required|string',
            'date' => 'required|date',
            'status' => 'required|in:planned,done',
        ]);

        Activity::create($validated);

        return redirect()->back();
    }

    // UPDATE
    public function update(Request $request, Activity $activity)
    {
        $validated = $request->validate([
            'activity_name' => 'required|string',
            'barangay' => 'required|string',
            'date' => 'required|date',
            'status' => 'required|in:planned,done',
        ]);

        $activity->update($validated);

        return redirect()->back();
    }

    // DELETE
    public function destroy(Activity $activity)
    {
        $activity->delete();

        return redirect()->back();
    }
}