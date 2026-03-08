<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = \App\Models\Vehicle::latest()->get();
        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_number' => 'required|string|max:255',
            'vehicle_model' => 'nullable|string|max:255',
            'driver_name' => 'required|string|max:255',
            'driver_phone' => 'required|string|max:20',
            'seat_capacity' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);

        \App\Models\Vehicle::create($request->all());

        return redirect()->route('admin.transport-vehicles.index')->with('success', 'গাড়ি সফলভাবে যোগ করা হয়েছে।');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'vehicle_number' => 'required|string|max:255',
            'vehicle_model' => 'nullable|string|max:255',
            'driver_name' => 'required|string|max:255',
            'driver_phone' => 'required|string|max:20',
            'seat_capacity' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);

        $vehicle = \App\Models\Vehicle::findOrFail($id);
        $data = $request->all();
        $data['status'] = $request->has('status'); // checkbox
        $vehicle->update($data);

        return redirect()->route('admin.transport-vehicles.index')->with('success', 'গাড়ির তথ্য আপডেট করা হয়েছে।');
    }

    public function destroy($id)
    {
        $vehicle = \App\Models\Vehicle::findOrFail($id);
        $vehicle->delete();

        return redirect()->route('admin.transport-vehicles.index')->with('success', 'গাড়ি মুছে ফেলা হয়েছে।');
    }
}
