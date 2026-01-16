<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Student Allocations') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-200 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left">Student</th>
                                <th class="px-6 py-3 text-left">Hostel</th>
                                <th class="px-6 py-3 text-left">Room</th>
                                <th class="px-6 py-3 text-left">Status</th>
                                <th class="px-6 py-3 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($allocations as $allocation)
                            <tr>
                                <td class="px-6 py-4">{{ $allocation->user->name }}</td>
                                <td class="px-6 py-4">{{ $allocation->hostel->name }}</td>
                                <td class="px-6 py-4">{{ $allocation->room->room_number }}</td>
                                <td class="px-6 py-4 capitalize">{{ $allocation->status }}</td>
                                <td class="px-6 py-4 space-x-2">
                                    @if($allocation->status === 'pending')
                                        <form action="{{ route('admin.allocations.approve', $allocation) }}" method="POST" class="inline">
                                            @csrf
                                            <button class="px-3 py-1 bg-green-500 text-white rounded">Approve</button>
                                        </form>
                                        <form action="{{ route('admin.allocations.reject', $allocation) }}" method="POST" class="inline">
                                            @csrf
                                            <button class="px-3 py-1 bg-red-500 text-white rounded">Reject</button>
                                        </form>
                                    @else
                                        <span class="text-gray-500">No actions</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
