<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add New Utility Bill') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                
                <form action="{{ route('bills.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <x-input-label for="title" :value="__('Bill Title (e.g. Jan Electricity)')" />
                        <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" required autofocus />
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <x-input-label for="category" :value="__('Category')" />
                            <select name="category" id="category" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="Electricity">Electricity</option>
                                <option value="Water">Water</option>
                                <option value="Internet">Internet</option>
                                <option value="Phone">Phone</option>
                            </select>
                        </div>

                        <div>
                            <x-input-label for="amount" :value="__('Amount (Rs.)')" />
                            <x-text-input id="amount" class="block mt-1 w-full" type="number" step="0.01" name="amount" required />
                        </div>
                    </div>

                    <div class="mb-6">
                        <x-input-label for="due_date" :value="__('Due Date')" />
                        <x-text-input id="due_date" class="block mt-1 w-full" type="date" name="due_date" required />
                    </div>

                    <div class="flex items-center justify-end">
                        <a href="{{ route('bills.index') }}" class="text-sm text-gray-600 underline hover:text-gray-900 mr-4">Cancel</a>
                        <x-primary-button>
                            {{ __('Save Bill') }}
                        </x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>