<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Guardian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminGuardianMessageController extends Controller
{
    // List all guardians with messages
    public function index()
    {
        // Get all guardians who have sent messages or have received messages
        // Or simply list all guardians with a link to chat
        // Better: List guardians sorted by latest message

        $guardians = Guardian::whereHas('contactMessages')->with([
            'contactMessages' => function ($q) {
                $q->latest();
            }
        ])->get()->sortByDesc(function ($guardian) {
            return $guardian->contactMessages->max('created_at');
        });

        // Also fetch guardians who haven't messaged yet, if we want to start a chat
        $allGuardians = Guardian::orderBy('name')->get();

        return view('admin.guardian_messages.index', compact('guardians', 'allGuardians'));
    }

    // Show chat with a specific guardian
    public function show($guardianId)
    {
        $guardian = Guardian::findOrFail($guardianId);
        $messages = ContactMessage::where('guardian_id', $guardianId)->oldest()->get();

        // Mark guardian messages as read
        ContactMessage::where('guardian_id', $guardianId)
            ->where('sender_type', 'guardian')
            ->where('status', 'unread')
            ->update(['status' => 'read']);

        return view('admin.guardian_messages.show', compact('guardian', 'messages'));
    }

    // Send a message to a guardian
    public function store(Request $request, $guardianId)
    {
        $request->validate([
            'message' => 'required'
        ]);

        ContactMessage::create([
            'guardian_id' => $guardianId,
            'subject' => 'Admin Reply', // Default subject for replies
            'message' => $request->message,
            'sender_type' => 'admin',
            'status' => 'unread'
        ]);

        return back()->with('success', 'বার্তা পাঠানো হয়েছে।');
    }
}
