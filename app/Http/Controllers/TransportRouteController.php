<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TransportRouteController extends Controller
{
    public function index()
    {
        $routes = \App\Models\TransportRoute::with(['stops', 'vehicles'])->latest()->get();
        $vehicles = \App\Models\Vehicle::where('status', 1)->get();
        return view('admin.transport_routes.index', compact('routes', 'vehicles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'start_point' => 'nullable|string|max:255',
            'end_point' => 'nullable|string|max:255',
            'vehicles' => 'nullable|array',
            'vehicles.*' => 'exists:vehicles,id',
            'stops' => 'required|array|min:1',
            'stops.*.stop_name' => 'required|string|max:255',
            'stops.*.pickup_time' => 'nullable|string',
            'stops.*.drop_time' => 'nullable|string',
            'stops.*.monthly_fee' => 'required|numeric|min:0',
        ]);

        $data = $request->only(['title', 'start_point', 'end_point']);
        $data['status'] = $request->has('status');

        $route = \App\Models\TransportRoute::create($data);

        if ($request->has('vehicles')) {
            $route->vehicles()->sync($request->vehicles);
        }

        foreach ($request->stops as $stopData) {
            $route->stops()->create($stopData);
        }

        return redirect()->route('admin.transport-routes.index')->with('success', 'রুট ও স্টপেজ সফলভাবে যোগ করা হয়েছে।');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'start_point' => 'nullable|string|max:255',
            'end_point' => 'nullable|string|max:255',
            'vehicles' => 'nullable|array',
            'vehicles.*' => 'exists:vehicles,id',
            'stops' => 'required|array|min:1',
            'stops.*.id' => 'nullable|exists:transport_stops,id',
            'stops.*.stop_name' => 'required|string|max:255',
            'stops.*.pickup_time' => 'nullable|string',
            'stops.*.drop_time' => 'nullable|string',
            'stops.*.monthly_fee' => 'required|numeric|min:0',
        ]);

        $route = \App\Models\TransportRoute::findOrFail($id);

        $data = $request->only(['title', 'start_point', 'end_point']);
        $data['status'] = $request->has('status');

        $route->update($data);

        if ($request->has('vehicles')) {
            $route->vehicles()->sync($request->vehicles);
        } else {
            $route->vehicles()->sync([]);
        }

        $existingStopIds = $route->stops()->pluck('id')->toArray();
        $updatedStopIds = [];

        foreach ($request->stops as $stopData) {
            if (isset($stopData['id']) && in_array($stopData['id'], $existingStopIds)) {
                $stop = \App\Models\TransportStop::find($stopData['id']);
                $stop->update($stopData);
                $updatedStopIds[] = $stop->id;
            } else {
                $newStop = $route->stops()->create($stopData);
                $updatedStopIds[] = $newStop->id;
            }
        }

        $stopsToDelete = array_diff($existingStopIds, $updatedStopIds);
        \App\Models\TransportStop::whereIn('id', $stopsToDelete)->delete();

        return redirect()->route('admin.transport-routes.index')->with('success', 'রুট ও স্টপেজ আপডেট করা হয়েছে।');
    }

    public function destroy($id)
    {
        $route = \App\Models\TransportRoute::findOrFail($id);
        $route->delete();

        return redirect()->route('admin.transport-routes.index')->with('success', 'রুট মুছে ফেলা হয়েছে।');
    }
}
