<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Club;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::with('club')->get();
        return view('activities.index', compact('activities'));
    }
    public function create()
    {
        $clubs = Club::all();
        return view('activities.create', compact('clubs'));
    }
    public function store(Request $r)
    {
        Activity::create($r->all());
        return redirect()->route('activities.index');
    }
    public function edit(Activity $activity)
    {
        $clubs = Club::all();
        return view('activities.edit', compact('activity', 'clubs'));
    }
    public function update(Request $r, Activity $activity)
    {
        $activity->update($r->all());
        return redirect()->route('activities.index');
    }
    public function destroy(Activity $activity)
    {
        $activity->delete();
        return redirect()->route('activities.index');
    }
}
