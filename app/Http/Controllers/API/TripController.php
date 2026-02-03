<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use Illuminate\Http\Request;

class TripController extends Controller
{
    public function index()
    {
        return response()->json(Trip::all());
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
        $data = $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'price' => 'required|numeric',
            'seats' => 'required|integer',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);

        $data['user_id'] = auth()->id();

        return Trip::create($data);
    }

    public function show(Trip $trip)
    {
        return $trip;
    }

    public function update(Request $request, Trip $trip)
    {
        abort_unless(auth()->user()->role === 'admin', 403);
    $data = $request->validate([
    'title' => 'required',
    'description' => 'nullable',
    'price' => 'required|numeric',
    'seats' => 'required|integer',
    'start_date' => 'required|date',
    'end_date' => 'required|date',
    ]);
    $trip->update($data);
    return $trip;
    }

    public function destroy(Trip $trip)
    {
        $trip->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
