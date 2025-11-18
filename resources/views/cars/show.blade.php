<x-app-layout>
    <div class="container mx-auto p-4" x-data="serviceModal()">
        <h1 class="text-2xl font-bold mb-4">Car Details</h1>

        <!-- Car Info -->
        <div class="border rounded shadow p-4 bg-white mb-6">
            <h2 class="text-xl font-semibold">{{ $car->plate_number }}</h2>
            <p class="text-gray-600 mb-1">Model: {{ $car->model }}</p>
            <p class="text-gray-600 mb-1">Owner: {{ $car->user->name }}</p>
        </div>

        <!-- Add Service Button -->
        @if(auth()->user()->role === 'admin')
            <button @click="openModal()" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 mb-4">
                Add Service
            </button>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <strong>Warning!</strong> {{ $errors->first() }}
            </div>
        @endif

        <!-- Services Table -->
        <div class="overflow-x-auto bg-white rounded shadow">
            <table class="min-w-full w-full text-center table-auto border-collapse">
                <thead>
                    <tr class="bg-gray-800 text-white">
                        <th class="px-4 py-2">Date</th>
                        <th class="px-4 py-2">Service</th>
                        <th class="px-4 py-2">Performed By</th>
                        <th class="px-4 py-2">Materials</th>
                        <th class="px-4 py-2">Labor</th>
                        <th class="px-4 py-2">Other</th>
                        <th class="px-4 py-2">Total</th>
                        <th class="px-4 py-2">Status</th>
                        @if(auth()->user()->role === 'admin')
                            <th class="px-4 py-2">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
    @foreach($car->services as $service)
        <tr class="divide-y divide-gray-200">
            <td class="px-4 py-2">{{ $service->created_at->format('Y-m-d') }}</td>
            <td class="px-4 py-2">{{ $service->service_name }}</td>
            <td class="px-4 py-2">{{ $service->performed_by ?? 'N/A' }}</td>
            <td class="px-4 py-2">{{ number_format($service->materials ?? 0, 2) }}</td>
            <td class="px-4 py-2">{{ number_format($service->labor ?? 0, 2) }}</td>
            <td class="px-4 py-2">{{ number_format($service->other_cost ?? 0, 2) }}</td>
            <td class="px-4 py-2">
                {{ number_format(($service->materials ?? 0) + ($service->labor ?? 0) + ($service->other_cost ?? 0), 2) }}
            </td>
            <td class="px-4 py-2">
                <span class="px-2 py-1 rounded text-white {{ $service->status === 'Completed' ? 'bg-green-500' : ($service->status === 'Pending' ? 'bg-yellow-500' : 'bg-blue-500') }}">
                    {{ $service->status }}
                </span>
            </td>

            @if(auth()->user()->role === 'admin')
            <td class="px-4 py-2 flex justify-center space-x-2">
                <!-- Edit Button -->
                <button @click="editService({{ $service->id }})"
                    class="btn btn-primary btn-sm"
                    {{ $service->status === 'Completed' ? 'disabled' : '' }}>
                    Edit
                </button>

                <!-- Finish Button -->
                <form action="{{ route('services.finish', $service->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                        class="btn btn-success btn-sm"
                        {{ $service->status === 'Completed' ? 'disabled' : '' }}>
                        Finish
                    </button>
                </form>

                <!-- Delete Button -->
                <form action="{{ route('services.destroy', $service->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="btn btn-danger btn-sm"
                        {{ $service->status === 'Completed' ? 'disabled' : '' }}>
                        Delete
                    </button>
                </form>
            </td>
            @endif
        </tr>
    @endforeach
</tbody>
            </table>
        </div>

        <!-- Back Button -->
        <div class="mt-4 flex space-x-2">
            <a href="{{ route('cars.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Back to Cars</a>
        </div>

        <!-- Add/Edit Service Modal -->
        <div x-show="open" x-cloak class="fixed inset-0 flex items-center justify-center z-50 bg-black bg-opacity-50">
            <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
                <h2 class="text-xl font-bold mb-4" x-text="modalTitle"></h2>
                <form x-ref="serviceForm" :action="formAction" method="POST" class="space-y-4" @submit.prevent="submitForm">
                    @csrf
                    <input type="hidden" name="car_id" :value="carId">
                    <input type="hidden" name="_method" x-model="method">

                    <div>
                        <label class="block font-medium mb-1">Service Name</label>
                        <input type="text" name="service_name" class="border rounded px-3 py-2 w-full" x-model="service_name" required>
                    </div>

                    <div>
                        <label class="block font-medium mb-1">Performed By</label>
                        <input type="text" name="performed_by" class="border rounded px-3 py-2 w-full" x-model="performed_by">
                    </div>

                    <div>
                        <label class="block font-medium mb-1">Materials Cost</label>
                        <input type="number" name="materials" step="0.01" class="border rounded px-3 py-2 w-full" x-model.number="materials" min="0">
                    </div>

                    <div>
                        <label class="block font-medium mb-1">Labor Cost</label>
                        <input type="number" name="labor" step="0.01" class="border rounded px-3 py-2 w-full" x-model.number="labor" min="0">
                    </div>

                    <div>
                        <label class="block font-medium mb-1">Other Cost</label>
                        <input type="number" name="other_cost" step="0.01" class="border rounded px-3 py-2 w-full" x-model.number="other_cost" min="0">
                    </div>

                    <p class="mt-2 font-bold">Total: <span x-text="totalCost"></span></p>

                    <div class="flex justify-end space-x-2">
                        <button type="button" @click="closeModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function serviceModal() {
            return {
                open: false,
                modalTitle: 'Add Service',
                carId: {{ $car->id }},
                service_name: '',
                performed_by: '',
                materials: 0,
                labor: 0,
                other_cost: 0,
                method: 'POST',
                formAction: '{{ route("services.store") }}',
                get totalCost() {
                    return (parseFloat(this.materials || 0) + parseFloat(this.labor || 0) + parseFloat(this.other_cost || 0)).toFixed(2);
                },
                openModal() {
                    this.open = true;
                },
                closeModal() {
                    this.open = false;
                    this.resetFields();
                },
                resetFields() {
                    this.service_name = '';
                    this.performed_by = '';
                    this.materials = 0;
                    this.labor = 0;
                    this.other_cost = 0;
                    this.method = 'POST';
                    this.formAction = '{{ route("services.store") }}';
                    this.modalTitle = 'Add Service';
                },
                editService(id) {
                    fetch(`/services/${id}/edit`)
                        .then(res => res.json())
                        .then(data => {
                            this.service_name = data.service_name;
                            this.performed_by = data.performed_by;
                            this.materials = data.materials || 0;
                            this.labor = data.labor || 0;
                            this.other_cost = data.other_cost || 0;
                            this.method = 'PATCH';
                            this.formAction = `/services/${id}`;
                            this.modalTitle = 'Edit Service';
                            this.openModal();
                        });
                },
                submitForm() {
                    this.$refs.serviceForm.submit();
                }
            }
        }
    </script>
</x-app-layout>
