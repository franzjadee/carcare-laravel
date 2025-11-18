<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    // Show all services (admin view)
    public function index()
    {
        $services = Service::all();
        return view('services.index', compact('services'));
    }

    // Show form to create a new service
    public function create()
    {
        return view('services.create');
    }

    // Store new service in DB
    public function store(Request $request)
    {
        $request->validate([
            'service_name' => 'required|string|max:255',
            'car_id' => 'required|integer|exists:cars,id',
            'performed_by' => 'nullable|string|max:255',
            'materials' => 'nullable|numeric|min:0',
            'labor' => 'nullable|numeric|min:0',
            'other_cost' => 'nullable|numeric|min:0',
        ]);

        $materials = $request->input('materials', 0);
        $labor = $request->input('labor', 0);
        $other = $request->input('other_cost', 0);
        $total = $materials + $labor + $other;

        // Prevent cost from exceeding ₱1,000,000
        if ($total > 1000000) {
            return back()
                ->withErrors(['total' => 'Total cost cannot exceed ₱1,000,000.'])
                ->withInput();
        }

        Service::create([
            'service_name' => $request->service_name,
            'car_id' => $request->car_id,
            'performed_by' => $request->performed_by,
            'materials' => $materials,
            'labor' => $labor,
            'other_cost' => $other,
            'cost' => $total,
            'status' => 'Pending', // default status
        ]);

        return redirect()->route('cars.show', $request->car_id)
                         ->with('success', 'Service added successfully!');
    }

    // Mark service as completed
    public function finish(Service $service)
    {
        // Only update if not already completed
        if ($service->status !== 'Completed') {
            $service->update(['status' => 'Completed']);
        }

        return redirect()->back()->with('success', 'Service marked as completed!');
    }

    // Show a single service
    public function show(Service $service)
    {
        return view('services.show', compact('service'));
    }

    // Return service data for editing (AJAX support)
    public function edit(Service $service)
    {
        return response()->json($service);
    }

    // Update service
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'service_name' => 'required|string|max:255',
            'performed_by' => 'nullable|string|max:255',
            'materials' => 'nullable|numeric|min:0',
            'labor' => 'nullable|numeric|min:0',
            'other_cost' => 'nullable|numeric|min:0',
        ]);

        $materials = $request->input('materials', 0);
        $labor = $request->input('labor', 0);
        $other = $request->input('other_cost', 0);
        $total = $materials + $labor + $other;

        // Prevent cost from exceeding ₱1,000,000
        if ($total > 1000000) {
            return back()
                ->withErrors(['total' => 'Total cost cannot exceed ₱1,000,000.'])
                ->withInput();
        }

        $service->update([
            'service_name' => $request->service_name,
            'performed_by' => $request->performed_by,
            'materials' => $materials,
            'labor' => $labor,
            'other_cost' => $other,
            'cost' => $total,
        ]);

        return redirect()->route('cars.show', $service->car_id)
                         ->with('success', 'Service updated successfully!');
    }

    // Delete service
    public function destroy(Service $service)
    {
        $carId = $service->car_id;
        $service->delete();

        return redirect()->route('cars.show', $carId)
                         ->with('success', 'Service deleted successfully!');
    }
}
