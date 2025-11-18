<x-app-layout>
    <div class="container mx-auto p-4">

        <h1 class="text-3xl font-bold mb-6">Admin Dashboard</h1>

        <!-- Metrics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <!-- Total Services -->
            <div class="bg-white rounded-lg shadow p-4">
                <h2 class="text-gray-500 text-sm">Total Services</h2>
                <p class="text-2xl font-bold">{{ $totalServices }}</p>
            </div>

            <!-- Pending Services -->
            <div class="bg-white rounded-lg shadow p-4">
                <h2 class="text-gray-500 text-sm">Pending Services</h2>
                <p class="text-2xl font-bold">{{ $pendingServices }}</p>
            </div>

            <!-- Completed Services -->
            <div class="bg-white rounded-lg shadow p-4">
                <h2 class="text-gray-500 text-sm">Completed Services</h2>
                <p class="text-2xl font-bold">{{ $completedServices }}</p>
            </div>

            <!-- Total Revenue -->
            <div class="bg-white rounded-lg shadow p-4">
                <h2 class="text-gray-500 text-sm">Total Revenue</h2>
                <p class="text-2xl font-bold">{{ number_format($totalRevenue, 2) }}</p>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
            <!-- Services by Status Chart -->
            <div class="bg-white rounded-lg w-75 h-100 shadow p-4">
                <h2 class="text-lg font-semibold mb-4">Services by Status</h2>
                <canvas id="statusChart"></canvas>
            </div>

            <!-- Revenue by Month Chart -->
            <div class="bg-white rounded-lg shadow p-4">
                <h2 class="text-lg font-semibold mb-4">Revenue by Month</h2>
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Recent Services Table -->
        <div class="bg-white rounded shadow p-4">
            <h2 class="text-lg font-semibold mb-4">Recent Services</h2>
            <table class="min-w-full text-center table-auto border-collapse">
                <thead>
                    <tr class="bg-gray-800 text-white">
                        <th class="px-4 py-2">Date</th>
                        <th class="px-4 py-2">Car</th>
                        <th class="px-4 py-2">Service</th>
                        <th class="px-4 py-2">Performed By</th>
                        <th class="px-4 py-2">Cost</th>
                        <th class="px-4 py-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentServices as $service)
                        <tr class="divide-y divide-gray-200">
                            <td class="px-4 py-2">{{ $service->created_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-2">{{ $service->car->plate_number }}</td>
                            <td class="px-4 py-2">{{ $service->service_name }}</td>
                            <td class="px-4 py-2">{{ $service->performed_by ?? 'N/A' }}</td>
                            <td class="px-4 py-2">${{ number_format($service->cost, 2) }}</td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 rounded text-white {{ $service->status === 'Completed' ? 'bg-green-500' : ($service->status === 'Pending' ? 'bg-yellow-500' : 'bg-blue-500') }}">
                                    {{ $service->status }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        const statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Completed'],
                datasets: [{
                    label: 'Services',
                    data: [{{ $pendingServices }}, {{ $completedServices }}],
                    backgroundColor: ['#FBBF24', '#22C55E']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    },
                }
            }
        });

        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(revenueCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($months) !!},
                datasets: [{
                    label: 'Revenue ($)',
                    data: {!! json_encode($monthlyRevenue) !!},
                    backgroundColor: '#3B82F6'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
</x-app-layout>
