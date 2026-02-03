<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Registered Users') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 border-b">
                            <th class="px-4 py-3 text-sm font-bold text-gray-600">Name</th>
                            <th class="px-4 py-3 text-sm font-bold text-gray-600">Email</th>
                            <th class="px-4 py-3 text-sm font-bold text-gray-600">Total Bills</th>
                            <th class="px-4 py-3 text-sm font-bold text-gray-600">Role</th>
                            <th class="px-4 py-3 text-sm font-bold text-gray-600 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="px-4 py-4">{{ $user->name }}</td>
                            <td class="px-4 py-4">{{ $user->email }}</td>
                            <td class="px-4 py-4">
                                <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2 py-1 rounded">
                                    {{ $user->bills_count }} Bills
                                </span>
                            </td>
                            <td class="px-4 py-4 capitalize">{{ $user->role }}</td>
                            <td class="px-4 py-4 text-center">
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600 hover:text-red-900 font-bold text-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>