<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;

class TripController extends Controller
{
    public function index()
{
    if (auth()->user()->isAdmin()) {
        $trips = Trip::all();
    } else {
        $trips = Trip::all(); 
    }

    return view('trips.index', compact('trips'));
    /*$trips = auth()->user()->trips;
    return view('trips.index', compact('trips'));*/
}

public function create()
{
    return view('trips.create');
}

public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
    ]);

    auth()->user()->trips()->create($request->all());

    return redirect()->route('trips.index');
}
public function edit(Trip $trip)
{
    abort_unless(auth()->user()->isAdmin(), 403);
    return view('trips.edit', compact('trip'));
}

public function update(Request $request, Trip $trip)
{
    abort_unless(auth()->user()->isAdmin(), 403);

    $request->validate([
        'title' => 'required',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
    ]);

    $trip->update($request->all());

    return redirect()->route('trips.index');
}

public function destroy(Trip $trip)
{
    abort_unless(auth()->user()->isAdmin(), 403);
    $trip->delete();

    return redirect()->route('trips.index');
}
}
