<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
    public function index()
{
    $bookings = auth()->user()->isAdmin()
        ? Booking::with('trip', 'user')->get()
        : auth()->user()->bookings()->with('trip')->get();

    return view('bookings.index', compact('bookings'));
}

public function store(Request $request)
{
    $request->validate([
        'trip_id' => 'required|exists:trips,id',
    ]);

    Booking::create([
        'user_id' => auth()->id(),
        'trip_id' => $request->trip_id,
    ]);

    return redirect()->back();
}
public function destroy(Booking $booking)
{
    if (
        auth()->user()->isAdmin() ||
        $booking->user_id === auth()->id()
    ) {
        $booking->delete();
        return redirect()->back();
    }

    abort(403);
}
}
