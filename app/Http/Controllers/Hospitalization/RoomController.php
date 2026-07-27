<?php

namespace App\Http\Controllers\Hospitalization;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\TenantContext;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
        $tenantId = TenantContext::getTenantId();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('room_types', 'name')->where(function ($query) use ($tenantId) {
                    return $query->where('tenant_id', $tenantId);
                }),
            ],
            'per_day_rate' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        RoomType::create($validated);

        return redirect()->route('rooms.index')->with('success', 'Room category created successfully.');
    }

    public function updateRoomType(Request $request, RoomType $roomType)
    {
        $tenantId = TenantContext::getTenantId();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('room_types', 'name')->ignore($roomType->id)->where(function ($query) use ($tenantId) {
                    return $query->where('tenant_id', $tenantId);
                }),
            ],
            'per_day_rate' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $roomType->update($validated);

        return redirect()->route('rooms.index')->with('success', 'Room category updated successfully.');
    }

    public function storeRoom(Request $request)
    {
        $tenantId = TenantContext::getTenantId();

        $validated = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rooms', 'room_number')->where(function ($query) use ($tenantId) {
                    return $query->where('tenant_id', $tenantId);
                }),
            ],
            'floor' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:available,occupied,maintenance',
        ]);

        Room::create($validated);

        return redirect()->route('rooms.index')->with('success', 'Room added successfully.');
    }

    public function updateRoom(Request $request, Room $room)
    {
        $tenantId = TenantContext::getTenantId();

        $validated = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rooms', 'room_number')->ignore($room->id)->where(function ($query) use ($tenantId) {
                    return $query->where('tenant_id', $tenantId);
                }),
            ],
            'floor' => 'required|string|max:50',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:available,occupied,maintenance',
        ]);

        $room->update($validated);

        return redirect()->route('rooms.index')->with('success', 'Room details updated successfully.');
    }
}
