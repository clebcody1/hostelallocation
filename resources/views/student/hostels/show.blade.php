<!-- resources/views/student/hostels/show.blade.php -->
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $hostel->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <!-- Hostel Details -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">Hostel Details</h3>
                    <p class="text-gray-600 mt-1"><strong>Location:</strong> {{ $hostel->location ?? 'N/A' }}</p>
                    <p class="text-gray-600"><strong>Type:</strong> {{ ucfirst($hostel->type) }}</p>
                </div>

                <!-- Rooms -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Rooms</h3>
                    @if($hostel->rooms->isEmpty())
                        <p class="text-gray-600">No rooms available in this hostel.</p>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($hostel->rooms as $room)
                                <div class="bg-gray-100 p-4 rounded shadow hover:shadow-md transition">
                                    <p class="text-gray-700"><strong>Room Number:</strong> {{ $room->room_number }}</p>
                                    <p class="text-gray-700"><strong>Capacity:</strong> {{ $room->capacity }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="mt-6">
                    <a href="{{ route('student.hostels.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">
                        Back to Hostels
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
