<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hostel;
use App\Models\Room;
use App\Models\Allocation;
use Illuminate\Support\Facades\Auth;

class StudentAllocationController extends Controller
{
    // Show all allocations for the student
    public function index() {
        $allocations = Auth::user()->allocations()->with('hostel', 'room')->get();
        return view('student.allocations.index', compact('allocations'));
    }

    // Show create form
    public function create() {
        $user = Auth::user();

        // Prevent multiple applications
        $existing = Allocation::where('user_id', $user->id)->first();
        if($existing) {
            return redirect()->route('student.allocations.index')
                             ->with('error', 'You have already applied for accommodation.');
        }

        $hostels = Hostel::all();
        return view('student.allocations.create', compact('hostels'));
    }

    // Store allocation
    public function store(Request $request) {
        $user = Auth::user();

        // Check again to prevent duplicate applications
        if (Allocation::where('user_id', $user->id)->exists()) {
            return redirect()->route('student.allocations.index')
                             ->with('error', 'You have already applied for accommodation.');
        }

        $request->validate([
            'hostel_id' => 'required|exists:hostels,id',
            'room_id'   => 'required|exists:rooms,id',
        ]);

        Allocation::create([
            'user_id'   => $user->id,
            'hostel_id' => $request->hostel_id,
            'room_id'   => $request->room_id,
            'status'    => 'pending',
        ]);

        return redirect()->route('student.allocations.index')
                         ->with('success', 'Your application has been submitted!');
    }
}
