<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;

class CarController extends Controller
{
    public function index()
{
    $user = auth()->user();
    $cars = $user->role === 'admin' ? Car::all() : $user->cars;

    return view('cars.index', compact('cars'));
}

    public function edit(Car $car)
    {
        if(auth()->user()->role !== 'admin' && auth()->id() !== $car->user_id) {
            abort(403);
        }

        return view('cars.edit', compact('car'));
    }

        public function store(Request $request)
    {
        $request->validate([
            'plate_number' => ['required', 'regex:/^[A-Z]{3}\s?\d{3,4}$/i'],
            'model' => 'required|string|max:255',
            'user_id' => 'required|integer',
        ]);

        $plate = strtoupper(preg_replace('/\s+/', ' ', trim($request->plate_number)));
        $plate = preg_replace('/^([A-Z]{3})\s*([0-9]{3,4})$/', '$1 $2', $plate);

        Car::create([
            'user_id' => auth()->id(),
            'plate_number' => $plate,
            'model' => $request->model,
        ]);

        return redirect()->route('cars.index')->with('success', 'Car added successfully.');
    }

    public function show(Car $car)
    {
        // Load services with the car
        $car->load('services');

        // Only allow admins or the car owner to view
        if (auth()->user()->role !== 'admin' && auth()->id() !== $car->user_id) {
            abort(403, 'Unauthorized access');
        }

        return view('cars.show', compact('car'));
    }


}
