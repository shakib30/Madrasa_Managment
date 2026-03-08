<?php

namespace App\Http\Controllers;

use App\Models\HostelMember;
use App\Models\Student;
use App\Models\AcademicClass;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HostelController extends Controller
{

    // ১. ইনডেক্স (রিপোর্ট ও লিস্ট)
    public function index(Request $request)
    {
        // is_active ফিল্টার বাদ দিয়েছি যাতে সব রেকর্ড দেখা যায়
        $query = HostelMember::with(['student', 'room.hostel']);

        // অ্যাডভান্সড ফিল্টার
        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        // বিল্ডিং অনুযায়ী ফিল্টার (Relation দিয়ে)
        if ($request->filled('hostel_id')) {
            $query->whereHas('room', function ($q) use ($request) {
                $q->where('hostel_id', $request->hostel_id);
            });
        }

        // সার্চ ফিল্টার (ছাত্রের নাম বা রোল নম্বর দিয়ে)
        if ($request->filled('search')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('name', 'LIKE', "%{$request->search}%")
                    ->orWhere('roll_no', 'LIKE', "%{$request->search}%");
            });
        }

        // প্রতি পেজে কতগুলো আইটেম থাকবে তার জন্য
        $perPage = $request->input('per_page', 20);
        $allowedPerPages = [10, 20, 30, 50, 100, 500, 1000];
        if (!in_array($perPage, $allowedPerPages)) {
            $perPage = 20; // ডিফল্ট
        }

        $members = $query->latest('join_date')->paginate($perPage)->withQueryString();

        // ড্রপডাউনের জন্য ডাটা + সামারি ডাটা
        $hostels = \App\Models\Hostel::with([
            'rooms' => function ($q) {
                $q->withCount([
                    'members as occupied_count' => function ($query) {
                        $query->where('is_active', 1);
                    }
                ]);
            }
        ])->get();

        // মোট সিট ও খালি সিট হিসাব
        $totalCapacity = \App\Models\HostelRoom::sum('capacity');
        $totalOccupied = \App\Models\HostelMember::where('is_active', 1)->count();
        $totalVacant = $totalCapacity - $totalOccupied;

        return view('hostel.index', compact('members', 'hostels', 'totalCapacity', 'totalOccupied', 'totalVacant'));
    }

    // ডাটা ফিক্স করার মেথড (Temporary Fix)
    public function fixData()
    {
        $members = HostelMember::whereNull('hostel_room_id')->where('is_active', 1)->get();
        $count = 0;

        foreach ($members as $member) {
            // বিল্ডিং নাম দিয়ে হোস্টেল খোঁজা
            $hostel = \App\Models\Hostel::where('name', 'LIKE', '%' . $member->building_name . '%')->first();

            if ($hostel) {
                // রুম নম্বর দিয়ে রুম খোঁজা
                $room = \App\Models\HostelRoom::where('hostel_id', $hostel->id)
                    ->where('room_number', $member->room_number)
                    ->first();

                if ($room) {
                    $member->update(['hostel_room_id' => $room->id]);
                    $count++;
                }
            }
        }

        return back()->with('success', $count . ' টি ডাটা ফিক্স করা হয়েছে।');
    }

    // ২. রুম লোড করার API (AJAX)
    public function getRooms($hostel_id)
    {
        $rooms = \App\Models\HostelRoom::where('hostel_id', $hostel_id)
            ->withCount([
                'members as occupied_count' => function ($q) {
                    $q->where('is_active', 1);
                }
            ])->get();

        // খালি সিট ক্যালকুলেট করে পাঠানো
        $rooms->map(function ($room) {
            $room->vacant = $room->capacity - $room->occupied_count;
            return $room;
        });

        return response()->json($rooms);
    }

    // ৩. সিট বরাদ্দ (Store) - আপডেটেড
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|unique:hostel_members,student_id,NULL,id,is_active,1', // একটিভ থাকলে ইউনিক
            'hostel_room_id' => 'required',
            'join_date' => 'required|date',
        ]);

        // সিট খালি আছে কিনা চেক
        $room = \App\Models\HostelRoom::withCount([
            'members' => function ($q) {
                $q->where('is_active', 1);
            }
        ])->findOrFail($request->hostel_room_id);

        if ($room->members_count >= $room->capacity) {
            return back()->with('error', 'দুঃখিত! এই রুমে কোনো সিট খালি নেই।');
        }

        // আগের ম্যানুয়াল কলামে ডাটা রাখার দরকার নেই, বা চাইলে রাখতে পারেন
        \App\Models\HostelMember::create([
            'student_id' => $request->student_id,
            'hostel_room_id' => $request->hostel_room_id,
            'building_name' => $room->hostel->name, // ব্যাকওয়ার্ড কম্প্যাটিবিলিটি
            'room_number' => $room->room_number,    // ব্যাকওয়ার্ড কম্প্যাটিবিলিটি
            'seat_number' => $request->seat_number, // Added this
            'join_date' => $request->join_date,
            'is_active' => 1
        ]);

        return redirect()->route('admin.hostel.index')->with('success', 'সিট বরাদ্দ সফল হয়েছে।');
    }


    // ২. সিট বরাদ্দ পেজ (Create Form)
    public function create()
    {
        $hostels = \App\Models\Hostel::all();
        return view('hostel.assign', compact('hostels'));
    }

    // Edit Form
    public function edit($id)
    {
        $member = HostelMember::with('room.hostel')->findOrFail($id);
        $hostels = \App\Models\Hostel::all();
        return view('hostel.edit', compact('member', 'hostels'));
    }

    // Update Logic
    public function update(Request $request, $id)
    {
        $request->validate([
            'student_id' => 'required',
            'hostel_room_id' => 'required',
        ]);

        $member = HostelMember::findOrFail($id);

        // যদি রুম পরিবর্তন হয়, তাহলে ক্যাপাসিটি চেক করতে হবে
        if ($member->hostel_room_id != $request->hostel_room_id) {
            $newRoom = \App\Models\HostelRoom::withCount([
                'members' => function ($q) {
                    $q->where('is_active', 1);
                }
            ])->findOrFail($request->hostel_room_id);

            if ($newRoom->members_count >= $newRoom->capacity) {
                return back()->with('error', 'দুঃখিত! নির্বাচিত রুমে কোনো সিট খালি নেই।');
            }

            // নতুন রুমের তথ্য আপডেট
            $member->hostel_room_id = $request->hostel_room_id;
            $member->building_name = $newRoom->hostel->name;
            $member->room_number = $newRoom->room_number;
        }

        // বাকি তথ্য আপডেট
        $member->student_id = $request->student_id;
        $member->seat_number = $request->seat_number;
        $member->join_date = $request->join_date;
        $member->save();

        return redirect()->route('admin.hostel.index')->with('success', 'সিট বরাদ্দ আপডেট করা হয়েছে।');
    }


    // ৪. সিট বাতিল (Vacate)
    public function vacate($id)
    {
        $record = HostelMember::findOrFail($id);
        $record->update(['is_active' => 0, 'leave_date' => Carbon::now()]);
        return back()->with('success', 'সিট বাতিল করা হয়েছে।');
    }



    public function __construct()
    {
        // শুধুমাত্র পারমিশন প্রাপ্তরাই এক্সেস পাবে
        $this->middleware('permission:hostel-management');
    }
}