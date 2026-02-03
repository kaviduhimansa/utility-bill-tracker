<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('User Dashboard Overview') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('bills.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition shadow-md">
                    + Add New Bill
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border-b-4 border-blue-500">
                    <p class="text-xs font-bold text-gray-400 uppercase">Total Bills</p>
                    <p class="text-2xl font-black text-gray-800">{{ $totalBills }}</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border-b-4 border-green-500">
                    <p class="text-xs font-bold text-gray-400 uppercase">Paid Bills</p>
                    <p class="text-2xl font-black text-gray-800">{{ $paidBills }}</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border-b-4 border-red-500">
                    <p class="text-xs font-bold text-gray-400 uppercase">Pending Bills</p>
                    <p class="text-2xl font-black text-gray-800">{{ $pendingBills }}</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border-b-4 border-purple-600">
                    <p class="text-xs font-bold text-gray-400 uppercase">This Month's Expense</p>
                    <p class="text-2xl font-black text-purple-700">Rs. {{ number_format($monthlyExpense, 2) }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-1 bg-white p-6 rounded-xl shadow-sm">
                    <h3 class="font-bold text-gray-700 mb-4 text-center text-sm uppercase">Spending by Category</h3>
                    <canvas id="billChart"></canvas>
                </div>

                <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm">
                    <div class="flex justify-between mb-4">
                        <h3 class="font-bold text-gray-700 text-sm uppercase">Quick Management</h3>
                        <a href="{{ route('bills.index') }}" class="text-blue-600 text-xs font-bold hover:underline">View All Bills →</a>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="p-4 bg-gray-50 rounded-lg flex justify-between items-center">
                            <div>
                                <p class="text-sm font-bold text-gray-800">Monthly PDF Report</p>
                                <p class="text-xs text-gray-500">Generate a full report for {{ now()->format('F Y') }}.</p>
                            </div>
                            <a href="{{ route('bills.report.download') }}" class="bg-gray-800 text-white text-xs px-4 py-2 rounded-md font-bold hover:bg-black transition">
                                Download PDF
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('billChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($chartData->pluck('category')) !!},
                datasets: [{
                    data: {!! json_encode($chartData->pluck('total')) !!},
                    backgroundColor: ['#3B82F6', '#10B981', '#F59E0B', '#EF4444'],
                    borderWidth: 0
                }]
            },
            options: {
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    </script>
</x-app-layout>