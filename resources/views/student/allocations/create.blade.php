<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Apply for Accommodation') }}
        </h2>
    </x-slot>

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            {{ session('error') }}
        </div>
    @endif

    <div class="py-6 max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">

            @if(auth()->user()->allocations()->exists())
                <p class="text-red-500">You have already applied for accommodation and cannot apply again.</p>
            @else
                <form action="{{ route('student.allocations.store') }}" method="POST" id="allocationForm">
                    @csrf

                    <!-- Hostel Selection -->
                    <div class="mb-4">
                        <x-input-label for="hostel_id" :value="__('Select Hostel')" />
                        <select id="hostel_id" name="hostel_id" class="block mt-1 w-full border-gray-300 rounded" required>
                            <option value="">Select a hostel</option>
                            @foreach($hostels as $hostel)
                                <option value="{{ $hostel->id }}">
                                    {{ $hostel->name }} ({{ ucfirst($hostel->type) }})
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('hostel_id')" class="mt-2" />
                    </div>

                    <!-- Room Selection -->
                    <div class="mb-4">
                        <x-input-label for="room_id" :value="__('Select Room')" />
                        <select id="room_id" name="room_id" class="block mt-1 w-full border-gray-300 rounded" required>
                            <option value="">Select a hostel first</option>
                        </select>
                        <x-input-error :messages="$errors->get('room_id')" class="mt-2" />
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button type="submit">
                            {{ __('Apply') }}
                        </x-primary-button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <!-- Dynamic rooms via JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const hostelSelect = document.getElementById('hostel_id');
            const roomSelect = document.getElementById('room_id');

            hostelSelect.addEventListener('change', function () {
                const hostelId = this.value;

                roomSelect.innerHTML = '<option>Loading rooms...</option>';

                if (!hostelId) {
                    roomSelect.innerHTML = '<option value="">Select a hostel first</option>';
                    return;
                }

                fetch(`/student/hostels/${hostelId}/rooms`)
                    .then(response => response.json())
                    .then(data => {
                        roomSelect.innerHTML = '';
                        if (data.length > 0) {
                            data.forEach(room => {
                                const option = document.createElement('option');
                                option.value = room.id;
                                option.text = room.room_number + ' (Capacity: ' + room.capacity + ')';
                                roomSelect.appendChild(option);
                            });
                        } else {
                            const option = document.createElement('option');
                            option.value = '';
                            option.text = 'No available rooms';
                            roomSelect.appendChild(option);
                        }
                    })
                    .catch(() => {
                        roomSelect.innerHTML = '<option value="">Error loading rooms</option>';
                    });
            });
        });
    </script>
</x-app-layout>
