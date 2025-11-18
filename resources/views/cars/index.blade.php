<x-app-layout>
<div class="container mx-auto p-4" x-data="{ open: false }">

    <h1 class="text-2xl font-bold mb-4">Cars</h1>

    @if(auth()->user()->role !== 'admin')
    <button @click="open = true" class="px-4 py-2 bg-blue-500 text-white rounded mb-4">
        Add New Car
    </button>
    @endif

    <!-- Modal -->
    <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
            <h2 class="text-xl font-bold mb-4">Add New Car</h2>

            <form action="{{ route('cars.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="plate_number" class="block font-medium mb-1">Plate Number</label>
                    <input 
                    type="text" 
                    name="plate_number" 
                    id="plate_number" 
                    class="border rounded px-3 py-2 w-full" 
                    required
                    pattern="[A-Za-z]{3}\s?\d{3,4}"
                    title="Enter a valid plate number (e.g. ABC 123 or ABC 1234)" required>
                </div>

                <div>
                    <label for="model" class="block font-medium mb-1">Model</label>
                    <input type="text" name="model" id="model" class="border rounded px-3 py-2 w-full" required>
                </div>

                <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                <div class="flex justify-end space-x-2">
                    <button type="button" @click="open = false" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
                    <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Add Car</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Cars List / Dashboard -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-6">
        @foreach($cars as $car)
            <div class="border rounded shadow p-4 bg-white">
                <h2 class="font-semibold text-lg">Plate Number: {{ $car->plate_number }}</h2>
                <p class="text-gray-600">Car Model: {{ $car->model }}</p>
                <p class="text-gray-600 mt-1">Services: {{ $car->services->count() }}</p>

                <a href="{{ route('cars.show', $car->id) }}" class="mt-2 inline-block px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">
                    View Details
                </a>
            </div>
        @endforeach
    </div>

</div>
</x-app-layout>
