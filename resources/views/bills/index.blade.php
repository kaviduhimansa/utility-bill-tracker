<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('My Utility Bills') }}
            </h2>
            <a href="{{ route('bills.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition shadow-md">
                + Add New Bill
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg shadow-sm border border-green-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b bg-gray-50">
                                <th class="px-4 py-3 text-sm font-bold text-gray-600 uppercase">Bill Title</th>
                                <th class="px-4 py-3 text-sm font-bold text-gray-600 uppercase">Category</th>
                                <th class="px-4 py-3 text-sm font-bold text-gray-600 uppercase">Amount</th>
                                <th class="px-4 py-3 text-sm font-bold text-gray-600 uppercase">Due Date</th>
                                <th class="px-4 py-3 text-sm font-bold text-gray-600 uppercase">Status</th>
                                <th class="px-4 py-3 text-sm font-bold text-gray-600 uppercase text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bills as $bill)
                                <tr class="border-b hover:bg-gray-50 transition">
                                    <td class="px-4 py-4 font-medium">{{ $bill->title }}</td>
                                    <td class="px-4 py-4">{{ $bill->category }}</td>
                                    <td class="px-4 py-4 font-bold text-blue-600">Rs. {{ number_format($bill->amount, 2) }}</td>
                                    <td class="px-4 py-4 text-gray-600">{{ $bill->due_date }}</td>
                                    <td class="px-4 py-4">
                                        <span class="px-3 py-1 rounded-full text-xs font-bold 
                                            {{ $bill->status == 'Paid' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                            {{ $bill->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        @if($bill->status == 'Pending')
                                            <form action="{{ route('bills.markPaid', $bill) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white text-xs font-bold py-1 px-3 rounded shadow transition">
                                                    Mark as Paid
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-400 text-xs italic font-semibold">No Actions</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-10 text-center text-gray-500 italic">
                                        No bills found. Click "+ Add New Bill" to get started!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>