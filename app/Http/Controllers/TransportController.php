<?php
namespace App\Http\Controllers;

use App\Models\Transport;
use Illuminate\Http\Request;

class TransportController extends Controller
{
    public function index()
    {
        $routes = Transport::withCount('students')->get();
        return view('admin.transport.index', compact('routes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'route_name' => 'required|string|max:255',
            'monthly_fee' => 'required|numeric|min:0',
        ]);
        Transport::create($request->all());
        return redirect()->back()->with('success', 'রুট সফলভাবে যোগ করা হয়েছে।');
    }

    public function update(Request $request, $id)
    {
        $route = Transport::findOrFail($id);
        $route->update($request->all());
        return redirect()->back()->with('success', 'রুট আপডেট করা হয়েছে।');
    }

    public function destroy($id)
    {
        Transport::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'রুট মুছে ফেলা হয়েছে।');
    }
}
