<?php

namespace App\Http\Controllers\Hospitalization;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::withCount('rooms')->orderBy('name')->get();
        $rooms = Room::with('roomType')->orderBy('room_number')->paginate(20);

        return view('hospitalization.rooms.index', compact('roomTypes', 'rooms'));
    }

    public function storeRoomType(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:room_types,name',
            'per_day_rate' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        RoomType::create($validated);

        return redirect()->route('rooms.index')->with('success', 'Room category created successfully.');
    }

    public function updateRoomType(Request $request, RoomType $roomType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:room_types,name,' . $roomType->id,
            'per_day_rate' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $roomType->update($validated);

        return redirect()->route('rooms.index')->with('success', 'Room category updated successfully.');
    }

    public function storeRoom(Request $request)
    {
        $validated = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_number' => 'required|string|max:50|unique:rooms,room_number',
            'floor' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:available,occupied,maintenance',
        ]);

        Room::create($validated);

        return redirect()->route('rooms.index')->with('success', 'Room added successfully.');
    }

    public function updateRoom(Request $request, Room $room)
    {
        $validated = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_number' => 'required|string|max:50|unique:rooms,room_number,' . $room->id,
            'floor' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:available,occupied,maintenance',
        ]);

        $room->update($validated);

        return redirect()->route('rooms.index')->with('success', 'Room details updated successfully.');
    }
}
