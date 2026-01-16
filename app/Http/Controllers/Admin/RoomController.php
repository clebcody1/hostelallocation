<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Hostel;

class RoomController extends Controller
{
    // Show all rooms
    public function index() {
        $rooms = Room::with('hostel')->get();
        return view('admin.rooms.index', compact('rooms'));
    }

    // Show create form
    public function create() {
        $hostels = Hostel::all(); // fetch all hostels for dropdown
        return view('admin.rooms.create', compact('hostels'));
    }

    // Store new room
    public function store(Request $request) {
        $request->validate([
            'room_number' => 'required|string|max:255',
            'hostel_id' => 'required|exists:hostels,id',
        ]);

        Room::create([
            'room_number' => $request->room_number,
            'hostel_id' => $request->hostel_id,
        ]);

        return redirect()->route('admin.rooms.index')->with('success', 'Room created successfully!');
    }

    // Edit form
    public function edit(Room $room) {
        $hostels = Hostel::all();
        return view('admin.rooms.edit', compact('room', 'hostels'));
    }

    // Update room
    public function update(Request $request, Room $room) {
        $request->validate([
            'room_number' => 'required|string|max:255',
            'hostel_id' => 'required|exists:hostels,id',
        ]);

        $room->update([
            'room_number' => $request->room_number,
            'hostel_id' => $request->hostel_id,
        ]);

        return redirect()->route('admin.rooms.index')->with('success', 'Room updated successfully!');
    }

    // Delete room
    public function destroy(Room $room) {
        $room->delete();
        return redirect()->route('admin.rooms.index')->with('success', 'Room deleted successfully!');
    }
}
