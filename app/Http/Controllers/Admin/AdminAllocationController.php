<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Allocation;

class AdminAllocationController extends Controller
{
    public function index() {
        $allocations = Allocation::with('user', 'hostel', 'room')->get();
        return view('admin.allocations.index', compact('allocations'));
    }

    public function approve(Allocation $allocation) {
        $allocation->update(['status' => 'approved']);
        return back()->with('success', 'Allocation approved.');
    }

    public function reject(Allocation $allocation) {
        $allocation->update(['status' => 'rejected']);
        return back()->with('success', 'Allocation rejected.');
    }
}
