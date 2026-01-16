<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    public function index()
{
    $bookings = Booking::with(['user', 'room'])->orderBy('created_at', 'desc')->get();
    
    return response()->json([
        'success' => true,
        'bookings' => $bookings
    ]);
}
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_id' => 'required|exists:rooms,id',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
            'guests' => 'required|integer|min:1',
            'special_requests' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $room = Room::find($request->room_id);
        
        if ($request->guests > $room->max_guests) {
            return response()->json([
                'success' => false,
                'message' => 'Number of guests exceeds room capacity'
            ], 422);
        }

        // Check room availability for the requested dates
        $conflictingBooking = Booking::where('room_id', $request->room_id)
    ->whereIn('status', ['pending', 'confirmed']) // Only check active bookings
    ->where(function ($query) use ($request) {
        $query->whereBetween('check_in_date', [$request->check_in_date, $request->check_out_date])
              ->orWhereBetween('check_out_date', [$request->check_in_date, $request->check_out_date])
              ->orWhere(function ($q) use ($request) {
                  $q->where('check_in_date', '<=', $request->check_in_date)
                    ->where('check_out_date', '>=', $request->check_out_date);
              });
    })
    ->exists();

        if ($conflictingBooking) {
            return response()->json([
                'success' => false,
                'message' => 'Room is not available for the selected dates'
            ], 422);
        }

        // Calculate total price
        $checkIn = new \DateTime($request->check_in_date);
        $checkOut = new \DateTime($request->check_out_date);
        $nights = $checkIn->diff($checkOut)->days;
        $totalPrice = $nights * $room->price_per_night;

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'room_id' => $request->room_id,
            'check_in_date' => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'guests' => $request->guests,
            'total_price' => $totalPrice,
            'special_requests' => $request->special_requests,
            'status' => 'pending',
        ]);

        $booking->load(['room', 'user']);

        return response()->json([
            'success' => true,
            'message' => 'Booking created successfully',
            'booking' => $booking
        ], 201);
    }

    public function getUserBookings($userId)
    {
        $bookings = Booking::where('user_id', $userId)
            ->with(['room'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'bookings' => $bookings
        ]);
    }

    public function show($id)
    {
        $booking = Booking::with(['room', 'user'])->find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'booking' => $booking
        ]);
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found'
            ], 404);
        }

        $request->validate([
            'status' => 'sometimes|in:confirmed,cancelled,completed',
            'special_requests' => 'sometimes|string',
        ]);

        $booking->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Booking updated successfully',
            'booking' => $booking
        ]);
    }
public function updateStatus(Request $request, $id)
{
    $booking = Booking::find($id);

    if (!$booking) {
        return response()->json([
            'success' => false,
            'message' => 'Booking not found'
        ], 404);
    }

    $request->validate([
        'status' => 'required|in:confirmed,cancelled,completed',
    ]);

    $booking->update(['status' => $request->status]);

    $booking->load(['room', 'user']);

    return response()->json([
        'success' => true,
        'message' => 'Booking status updated successfully',
        'booking' => $booking
    ]);
}
    public function cancel($id)
    {
        $booking = Booking::find($id);

        if (!$booking) {
            return response()->json([
                'success' => false,
                'message' => 'Booking not found'
            ], 404);
        }

        $booking->update(['status' => 'cancelled']);

        return response()->json([
            'success' => true,
            'message' => 'Booking cancelled successfully'
        ]);
    }
}
