<!-- resources/views/student/hostels/index.blade.php -->
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Hostels') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if(session('success'))
                    <div class="mb-4 text-green-600">
                        {{ session('success') }}
                    </div>
                @endif

                @if($hostels->isEmpty())
                    <p class="text-gray-600">No hostels available.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($hostels as $hostel)
                            <div class="bg-gray-100 p-4 rounded-lg shadow hover:shadow-md transition">
                                <h3 class="text-lg font-semibold text-gray-800">{{ $hostel->name }}</h3>
                                <p class="text-gray-600">Location: {{ $hostel->location ?? 'N/A' }}</p>
                                <p class="text-gray-600">Type: {{ ucfirst($hostel->type) }}</p>
                                <a href="{{ route('student.hostels.show', $hostel->id) }}" 
                                   class="mt-2 inline-block px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                                    View Details
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
