<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hostel;

class HostelController extends Controller
{
    // ================= ADMIN =================

    public function index()
    {
        $hostels = Hostel::all();
        return view('admin.hostels.index', compact('hostels'));
    }

    public function create()
    {
        return view('admin.hostels.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'type' => 'required|in:male,female,mixed',
        ]);

        Hostel::create($request->all());

        return redirect()
            ->route('admin.hostels.index')
            ->with('success', 'Hostel created successfully');
    }

    public function edit(Hostel $hostel)
    {
        return view('admin.hostels.edit', compact('hostel'));
    }

    public function update(Request $request, Hostel $hostel)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'type' => 'required|in:male,female,mixed',
        ]);

        $hostel->update($request->all());

        return redirect()
            ->route('admin.hostels.index')
            ->with('success', 'Hostel updated successfully');
    }

    public function destroy(Hostel $hostel)
    {
        $hostel->delete();

        return redirect()
            ->route('admin.hostels.index')
            ->with('success', 'Hostel deleted successfully');
    }

    // ================= STUDENT =================

    public function studentIndex()
    {
        $hostels = Hostel::all();
        return view('student.hostels.index', compact('hostels'));
    }

    public function studentShow(Hostel $hostel)
    {
        return view('student.hostels.show', compact('hostel'));
    }
}
