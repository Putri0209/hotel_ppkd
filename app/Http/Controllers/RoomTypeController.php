<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::withCount('rooms')->latest()->get();
        return view('room_types.index', compact('roomTypes'));
    }

    public function create()
    {
        return view('room_types.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:100|unique:room_types,name',
            'description'    => 'nullable|string',
            'price_per_night'=> 'required|numeric|min:0',
            'max_occupancy'  => 'required|integer|min:1|max:20',
            'facilities'     => 'nullable|array',
            'facilities.*'   => 'string|max:50',
        ]);

        // Filter empty facilities
        if (!empty($data['facilities'])) {
            $data['facilities'] = array_values(array_filter($data['facilities']));
        }

        RoomType::create($data);

        return redirect()->route('room_types.index')
            ->with('success', 'Tipe kamar berhasil ditambahkan.');
    }

    public function edit(RoomType $roomType)
    {
        return view('room_types.edit', compact('roomType'));
    }

    public function update(Request $request, RoomType $roomType)
    {
        $data = $request->validate([
            'name'           => 'required|string|max:100|unique:room_types,name,' . $roomType->id,
            'description'    => 'nullable|string',
            'price_per_night'=> 'required|numeric|min:0',
            'max_occupancy'  => 'required|integer|min:1|max:20',
            'facilities'     => 'nullable|array',
            'facilities.*'   => 'string|max:50',
        ]);

        if (!empty($data['facilities'])) {
            $data['facilities'] = array_values(array_filter($data['facilities']));
        } else {
            $data['facilities'] = [];
        }

        $roomType->update($data);

        return redirect()->route('room_types.index')
            ->with('success', 'Tipe kamar berhasil diperbarui.');
    }

    public function destroy(RoomType $roomType)
    {
        if ($roomType->rooms()->exists()) {
            return back()->with('error', 'Tipe kamar tidak dapat dihapus karena masih memiliki kamar terdaftar.');
        }

        $roomType->delete();

        return redirect()->route('room_types.index')
            ->with('success', 'Tipe kamar berhasil dihapus.');
    }
}
