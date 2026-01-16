<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Room') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form action="{{ route('rooms.update', $room->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Select Hostel -->
                        <div class="mb-4">
                            <label for="hostel_id" class="block text-gray-700 font-medium mb-1">Hostel <span class="text-red-500">*</span></label>
                            <select name="hostel_id" id="hostel_id" required
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="" disabled>Select Hostel</option>
                                @foreach($hostels as $hostel)
                                    <option value="{{ $hostel->id }}" {{ old('hostel_id', $room->hostel_id) == $hostel->id ? 'selected' : '' }}>{{ $hostel->name }}</option>
                                @endforeach
                            </select>
                            @error('hostel_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Room Number -->
                        <div class="mb-4">
                            <label for="room_number" class="block text-gray-700 font-medium mb-1">Room Number <span class="text-red-500">*</span></label>
                            <input type="text" name="room_number" id="room_number" 
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                   value="{{ old('room_number', $room->room_number) }}" required>
                            @error('room_number')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Capacity -->
                        <div class="mb-4">
                            <label for="capacity" class="block text-gray-700 font-medium mb-1">Capacity <span class="text-red-500">*</span></label>
                            <input type="number" name="capacity" id="capacity" 
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                   value="{{ old('capacity', $room->capacity) }}" min="1" required>
                            @error('capacity')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-end">
                            <a href="{{ route('rooms.index') }}" 
                               class="px-4 py-2 mr-2 bg-gray-500 hover:bg-gray-600 text-white rounded shadow">Cancel</a>
                            <button type="submit" 
                                    class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded shadow">
                                Update Room
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
