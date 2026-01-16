<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Allocations') }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow-sm sm:rounded-lg p-6">

            @if(auth()->user()->allocations()->doesntExist())
                <a href="{{ route('student.allocations.create') }}" 
                   class="px-4 py-2 bg-indigo-600 text-white rounded mb-4 inline-block">
                    Apply for Accommodation
                </a>
            @else
                <p class="mb-4 text-red-500">
                    You have already applied for accommodation. You cannot apply again.
                </p>
            @endif

            @if($allocations->isEmpty())
                <p>No allocations yet.</p>
            @else
                <table class="min-w-full table-auto border border-gray-200">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-4 py-2 border">Hostel</th>
                            <th class="px-4 py-2 border">Room</th>
                            <th class="px-4 py-2 border">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allocations as $allocation)
                            <tr>
                                <td class="px-4 py-2 border">{{ $allocation->hostel->name }}</td>
                                <td class="px-4 py-2 border">{{ $allocation->room->room_number }}</td>
                                <td class="px-4 py-2 border capitalize">{{ $allocation->status }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

        </div>
    </div>
</x-app-layout>
