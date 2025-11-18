<x-app-layout>
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-6">Welcome, {{ auth()->user()->name }}!</h1>

        <!-- Recent Services -->
        <div class="bg-white rounded shadow p-4">
            <h2 class="text-xl font-semibold mb-2">Recent Services</h2>
            @php
                $recentServices = auth()->user()->cars()->with('services')->get()
                    ->flatMap(fn($car) => $car->services)
                    ->sortByDesc('created_at')
                    ->take(5);
            @endphp

            @if($recentServices->count())
                <ul class="list-disc pl-5">
                    @foreach($recentServices as $service)
                        <li>
                            <strong>{{ $service->service_name }}</strong> 
                            for <em>{{ $service->car->plate_number }}</em> 
                            ({{ $service->status }}) - {{ $service->created_at->format('Y-m-d') }}
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-500">No recent services found.</p>
            @endif
        </div>
    </div>
</x-app-layout>
