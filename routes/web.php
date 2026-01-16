<?php

use App\Http\Controllers\Admin\AdminAllocationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Student\StudentAllocationController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\HostelController;
use App\Http\Controllers\Admin\RoomController;

Route::get('/', function () {
    return view('welcome');
});

// -------------------- STUDENT ROUTES --------------------
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    
    Route::get('/dashboard', function () {
        return view('student.dashboard');
    })->name('dashboard');

    // Hostels
    Route::get('hostels', [HostelController::class, 'studentIndex'])->name('hostels.index');
    Route::get('hostels/{hostel}', [HostelController::class, 'studentShow'])->name('hostels.show');

    // Allocations
    Route::get('allocations', [StudentAllocationController::class, 'index'])->name('allocations.index');
    Route::get('allocations/create', [StudentAllocationController::class, 'create'])->name('allocations.create');
    Route::post('allocations', [StudentAllocationController::class, 'store'])->name('allocations.store');

    // Dynamic rooms: only rooms with available capacity
    Route::get('hostels/{hostel}/rooms', function (\App\Models\Hostel $hostel) {
        $rooms = $hostel->rooms()->withCount(['allocations' => function ($query) {
            $query->whereIn('status', ['approved', 'pending']); // exclude already allocated or pending
        }])->get()->filter(function ($room) {
            return $room->allocations_count < $room->capacity;
        });

        return response()->json($rooms);
    })->name('hostels.rooms');
});

// -------------------- ADMIN ROUTES --------------------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Hostel & Room CRUD
    Route::resource('hostels', HostelController::class);
    Route::resource('rooms', RoomController::class);

    // Admin allocation control
    Route::get('allocations', [AdminAllocationController::class, 'index'])->name('allocations.index');
    Route::post('allocations/{allocation}/approve', [AdminAllocationController::class, 'approve'])->name('allocations.approve');
    Route::post('allocations/{allocation}/reject', [AdminAllocationController::class, 'reject'])->name('allocations.reject');
});

// -------------------- LOGIN REDIRECT --------------------
Route::get('/redirect', function () {
    $user = Auth::user();
    if (!$user) abort(403, 'Not logged in');

    return $user->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('student.dashboard');
})->middleware('auth');

// -------------------- DEFAULT DASHBOARD --------------------
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// -------------------- PROFILE --------------------
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
