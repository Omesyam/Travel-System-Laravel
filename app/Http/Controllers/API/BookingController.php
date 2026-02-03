<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
        public function index()
    {
        $bookings = Booking::with(['trip']) 
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
            
        return response()->json($bookings);
    }
    public function adminIndex()
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        
        $bookings = Booking::with(['trip', 'user']) 
            ->orderBy('created_at', 'desc')
            ->get();
            
        return response()->json($bookings);
    }

    public function store(Trip $trip)
    {
        if ($trip->seats <= 0) {
            return response()->json([
                'message' => 'No seats available'
            ], 400);
        }

        $existingBooking = Booking::where('user_id', Auth::id())
            ->where('trip_id', $trip->id)
            ->first();
            
        if ($existingBooking) {
            return response()->json([
                'message' => 'You have already booked this trip'
            ], 400);
        }

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'trip_id' => $trip->id,
            'price' => $trip->price,
            'status' => 'confirmed',
        ]);

        $trip->decrement('seats');

        return response()->json([
            'message' => 'Trip booked successfully',
            'booking' => $booking->load('trip')
        ], 201);
    }

    public function destroy(Booking $booking)
    {
        abort_unless($booking->user_id === auth()->id(), 403);

        $booking->trip->increment('seats');
        $booking->delete();

        return response()->json([
            'message' => 'Booking cancelled'
        ]);
    }
    public function adminDestroy(Booking $booking)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        
        $booking->trip->increment('seats');
        $booking->delete();

        return response()->json([
            'message' => 'Booking cancelled by admin'
        ]);
    }
}