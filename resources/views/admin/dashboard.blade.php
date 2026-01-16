<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Welcome Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h1 class="text-2xl font-bold mb-2">Welcome, Admin</h1>
                    <p class="text-gray-700">Manage your hostels and rooms efficiently from here.</p>
                </div>
            </div>

            <!-- Dashboard Action Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- Manage Hostels Card -->
                <a href="{{ route('admin.hostels.index') }}" 
                   class="block bg-green-600 hover:bg-green-700 transition rounded-lg shadow-lg p-6 text-white">
                    <h2 class="text-xl font-semibold mb-2">Manage Hostels</h2>
                    <p class="text-white/90">Add, edit, or delete hostels in your system.</p>
                </a>

                <!-- Manage Rooms Card -->
                <a href="{{ route('admin.rooms.index') }}" 
                   class="block bg-blue-600 hover:bg-blue-700 transition rounded-lg shadow-lg p-6 text-white">
                    <h2 class="text-xl font-semibold mb-2">Manage Rooms</h2>
                    <p class="text-white/90">Add, edit, or delete rooms for each hostel.</p>
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
