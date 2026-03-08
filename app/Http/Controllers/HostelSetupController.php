<?php
namespace App\Http\Controllers;
use App\Models\Hostel;
use App\Models\HostelRoom;
use Illuminate\Http\Request;

class HostelSetupController extends Controller
{
    // সেটআপ পেজ (বিল্ডিং ও রুম লিস্ট)
    public function index() {
        $hostels = Hostel::with('rooms.members')->get();
        return view('hostel.setup', compact('hostels'));
    }

    // নতুন বিল্ডিং যোগ করা
    public function storeHostel(Request $request) {
        $request->validate(['name' => 'required']);
        Hostel::create($request->all());
        return back()->with('success', 'নতুন ভবন যুক্ত হয়েছে।');
    }

    // নতুন রুম যোগ করা
    public function storeRoom(Request $request) {
        $request->validate([
            'hostel_id' => 'required',
            'room_number' => 'required',
            'capacity' => 'required|integer|min:1',
        ]);
        HostelRoom::create($request->all());
        return back()->with('success', 'রুম কনফিগারেশন সেভ হয়েছে।');
    }
    
    // ডিলিট
    public function destroyRoom($id) {
        HostelRoom::findOrFail($id)->delete();
        return back()->with('success', 'রুম ডিলিট হয়েছে।');
    }

    // রুম আপডেট
    public function updateRoom(Request $request, $id) {
        $request->validate([
            'room_number' => 'required',
            'capacity' => 'required|integer|min:1',
        ]);
        
        $room = HostelRoom::findOrFail($id);
        $room->update($request->only(['room_number', 'capacity']));
        
        return back()->with('success', 'রুম আপডেট হয়েছে।');
    }
}