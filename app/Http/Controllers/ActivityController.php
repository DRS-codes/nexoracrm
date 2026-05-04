<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Activity;
use App\Http\Requests\StoreActivityRequest;
use App\Http\Requests\UpdateActivityRequest;

class ActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {
        return view('activities.index', ['activities' => Activity::latest()->get()]);
    }

    public function store(StoreActivityRequest $request) {
        Activity::create($request->validated());
        return redirect()->route('activities.index')->with('success', 'Activity created!');
    }

    public function update(UpdateActivityRequest $request, Activity $activity) {
        $activity->update($request->validated());
        return redirect()->route('activities.index')->with('success', 'Activity updated!');
    }

    public function destroy(Activity $activity) {
        $activity->delete();
        return redirect()->route('activities.index');
    }
}
