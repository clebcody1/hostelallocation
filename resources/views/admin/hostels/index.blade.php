<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Hostels') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Add New Hostel Button -->
            <div class="flex justify-end">
                <a href="{{ route('admin.hostels.create') }}"
                   class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded shadow">
                    + Add New Hostel
                </a>
            </div>

            <!-- Hostels Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($hostels->count())
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($hostels as $hostel)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $loop->iteration }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $hostel->name }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $hostel->location }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap flex gap-2">
                                            <a href="{{ route('admin.hostels.edit', $hostel->id) }}"
                                               class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 text-white rounded">Edit</a>
                                            <form action="{{ route('admin.hostels.destroy', $hostel->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="text-gray-500">No hostels found. Add a new hostel to get started.</p>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
