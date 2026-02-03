<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-red-600 leading-tight">
            {{ __('System Administrator Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-white p-6 rounded-lg shadow border-b-4 border-blue-600">
                    <p class="text-gray-500 text-sm font-bold uppercase">Total Users</p>
                    <p class="text-3xl font-bold">{{ $data['totalUsers'] }}</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow border-b-4 border-green-600">
                    <p class="text-gray-500 text-sm font-bold uppercase">Total Paid (LKR)</p>
                    <p class="text-3xl font-bold">{{ number_format($data['totalPaid'], 2) }}</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow border-b-4 border-amber-500">
                    <p class="text-gray-500 text-sm font-bold uppercase">Pending Bills</p>
                    <p class="text-3xl font-bold">{{ $data['pendingCount'] }}</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow border-b-4 border-purple-600">
                    <p class="text-gray-500 text-sm font-bold uppercase">Categories</p>
                    <p class="text-3xl font-bold">{{ $data['categoryCount'] }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-bold mb-4 flex justify-between">
                        Recent Users 
                        <a href="#" class="text-sm text-blue-600 underline">View All</a>
                    </h3>
                    <table class="w-full text-left text-sm">
                        <tr class="border-b bg-gray-50">
                            <th class="p-2">Name</th>
                            <th class="p-2">Email</th>
                            <th class="p-2">Status</th>
                        </tr>
                        @foreach($recentUsers as $user)
                        <tr class="border-b">
                            <td class="p-2">{{ $user->name }}</td>
                            <td class="p-2">{{ $user->email }}</td>
                            <td class="p-2"><span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Active</span></td>
                        </tr>
                        @endforeach
                    </table>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-bold mb-4 text-gray-700">Administrative Actions</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <button class="p-4 bg-gray-100 hover:bg-gray-200 rounded-xl text-center transition">
                            <span class="block text-2xl">📂</span> Manage Categories
                        </button>
                        <button class="p-4 bg-gray-100 hover:bg-gray-200 rounded-xl text-center transition">
                            <span class="block text-2xl">📥</span> Generate PDF Report
                        </button>
                        <button class="p-4 bg-gray-100 hover:bg-gray-200 rounded-xl text-center transition">
                            <span class="block text-2xl">🔔</span> Send Reminders
                        </button>
                        <button class="p-4 bg-gray-100 hover:bg-gray-200 rounded-xl text-center transition">
                            <span class="block text-2xl">⚙️</span> System Settings
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>