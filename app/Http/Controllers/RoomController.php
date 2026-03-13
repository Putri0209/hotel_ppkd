<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $query = Room::with('roomType');

        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->floor) {
            $query->where('floor', $request->floor);
        }
        if ($request->room_type_id) {
            $query->where('room_type_id', $request->room_type_id);
        }

        $rooms      = $query->orderBy('room_number')->paginate(20);
        $roomTypes  = RoomType::all();
        $floors     = Room::distinct()->pluck('floor')->sort();

        return view('rooms.index', compact('rooms', 'roomTypes', 'floors'));
    }

    public function create()
    {
        $roomTypes = RoomType::all();
        return view('rooms.create', compact('roomTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_number'  => 'required|string|unique:rooms,room_number',
            'room_type_id' => 'required|exists:room_types,id',
            'floor'        => 'required|integer|min:1',
            'status'       => 'required|in:available,occupied,maintenance,cleaning',
            'notes'        => 'nullable|string',
        ]);

        Room::create($validated);
        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        $roomTypes = RoomType::all();
        return view('rooms.edit', compact('room', 'roomTypes'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'room_number'  => 'required|string|unique:rooms,room_number,' . $room->id,
            'room_type_id' => 'required|exists:room_types,id',
            'floor'        => 'required|integer|min:1',
            'status'       => 'required|in:available,occupied,maintenance,cleaning',
            'notes'        => 'nullable|string',
        ]);

        $room->update($validated);
        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        if ($room->reservations()->whereIn('status', ['confirmed', 'checked_in'])->exists()) {
            return back()->with('error', 'Kamar tidak dapat dihapus karena masih ada reservasi aktif.');
        }
        $room->delete();
        return redirect()->route('rooms.index')->with('success', 'Kamar berhasil dihapus.');
    }

    // AJAX: cek kamar tersedia
    public function checkAvailability(Request $request)
    {
        $request->validate([
            'check_in_date'  => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'room_type_id'   => 'nullable|exists:room_types,id',
        ]);

        $bookedRoomIds = \App\Models\Reservation::whereBetween('check_in_date', [$request->check_in_date, $request->check_out_date])
            ->orWhereBetween('check_out_date', [$request->check_in_date, $request->check_out_date])
            ->whereNotIn('status', ['cancelled', 'no_show', 'checked_out'])
            ->pluck('room_id');

        $query = Room::with('roomType')
            ->where('status', 'available')
            ->whereNotIn('id', $bookedRoomIds);

        if ($request->room_type_id) {
            $query->where('room_type_id', $request->room_type_id);
        }

        $availableRooms = $query->get();

        return response()->json($availableRooms);
    }
}