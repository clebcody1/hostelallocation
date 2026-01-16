<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Hostel') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form action="{{ route('admin.hostels.update', $hostel->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Hostel Name -->
                        <div class="mb-4">
                            <label for="name" class="block text-gray-700 font-medium mb-1">Hostel Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" id="name" 
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500"
                                   value="{{ old('name', $hostel->name) }}" required>
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Hostel Location -->
                        <div class="mb-4">
                            <label for="location" class="block text-gray-700 font-medium mb-1">Location</label>
                            <input type="text" name="location" id="location" 
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500"
                                   value="{{ old('location', $hostel->location) }}">
                            @error('location')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Hostel Type -->
                        <div class="mb-4">
                            <label for="type" class="block text-gray-700 font-medium mb-1">Hostel Type <span class="text-red-500">*</span></label>
                            <select name="type" id="type" required
                                    class="w-full border-gray-300 rounded-md shadow-sm focus:ring-purple-500 focus:border-purple-500">
                                <option value="" disabled>Select Type</option>
                                <option value="male" {{ old('type', $hostel->type) == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ old('type', $hostel->type) == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="mixed" {{ old('type', $hostel->type) == 'mixed' ? 'selected' : '' }}>Mixed</option>
                            </select>
                            @error('type')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="flex justify-end">
                            <a href="{{ route('admin.hostels.index') }}" 
                               class="px-4 py-2 mr-2 bg-gray-500 hover:bg-gray-600 text-white rounded shadow">Cancel</a>
                            <button type="submit" 
                                    class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded shadow">
                                Update Hostel
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
