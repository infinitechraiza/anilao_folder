<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::where('is_available', true)->get();

        return response()->json([
            'success' => true,
            'rooms' => $rooms
        ]);
    }

    public function show($id)
    {
        $room = Room::find($id);

        if (!$room) {
            return response()->json([
                'success' => false,
                'message' => 'Room not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'room' => $room
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|max:100',
            'description' => 'required|string',
            'price_per_night' => 'required|numeric|min:0',
            'max_guests' => 'required|integer|min:1',
            'amenities' => 'nullable|array',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imageUrl = null;
        
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            
            // Move image to public/images directory
            $image->move(public_path('images'), $imageName);
            $imageUrl = '/images/' . $imageName;
        }

        $roomData = $request->except(['image']);
        $roomData['image_url'] = $imageUrl;

        $room = Room::create($roomData);

        return response()->json([
            'success' => true,
            'message' => 'Room created successfully',
            'room' => $room
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $room = Room::find($id);

        if (!$room) {
            return response()->json([
                'success' => false,
                'message' => 'Room not found'
            ], 404);
        }

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'type' => 'sometimes|string|max:100',
            'description' => 'sometimes|string',
            'price_per_night' => 'sometimes|numeric|min:0',
            'max_guests' => 'sometimes|integer|min:1',
            'amenities' => 'sometimes|array',
            'image' => 'sometimes|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_available' => 'sometimes|boolean',
        ]);

        $updateData = $request->except(['image']);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($room->image_url && file_exists(public_path($room->image_url))) {
                unlink(public_path($room->image_url));
            }
            
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            
            // Move new image to public/images directory
            $image->move(public_path('images'), $imageName);
            $updateData['image_url'] = '/images/' . $imageName;
        }

        $room->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Room updated successfully',
            'room' => $room
        ]);
    }

    public function destroy($id)
    {
        $room = Room::find($id);

        if (!$room) {
            return response()->json([
                'success' => false,
                'message' => 'Room not found'
            ], 404);
        }

        if ($room->image_url && file_exists(public_path($room->image_url))) {
            unlink(public_path($room->image_url));
        }

        $room->delete();

        return response()->json([
            'success' => true,
            'message' => 'Room deleted successfully'
        ]);
    }
}
