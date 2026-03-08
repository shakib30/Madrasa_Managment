<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\User;
use App\Models\Staff;
use Illuminate\Support\Facades\Auth;

class AdminMessageController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $userType = get_class(Auth::user());

        // Get all messages where auth user is sender OR receiver
        $messages = Message::where(function ($q) use ($userId, $userType) {
            $q->where('receiver_id', $userId)->where('receiver_type', $userType);
        })->orWhere(function ($q) use ($userId, $userType) {
            $q->where('sender_id', $userId)->where('sender_type', $userType);
        })
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function ($msg) use ($userId, $userType) {
                // Group by the OTHER party
                if ($msg->sender_id == $userId && $msg->sender_type == $userType) {
                    return $msg->receiver_type . '_' . $msg->receiver_id;
                }
                return $msg->sender_type . '_' . $msg->sender_id;
            });

        // Lists for "New Message" modal
        $classes = \App\Models\AcademicClass::where('status', 1)->get();
        $staffs = Staff::with('user')->get(); // For staff selection

        return view('admin.messages.index', compact('messages', 'classes', 'staffs'));
    }

    public function show($type, $id)
    {
        // Decode type string to Class Name
        $modelClass = match ($type) {
            'student' => \App\Models\Student::class,
            'guardian' => \App\Models\Guardian::class,
            'user' => \App\Models\User::class,
            default => null,
        };

        if (!$modelClass) {
            abort(404, 'Invalid recipient type');
        }

        $receiver = $modelClass::findOrFail($id);
        $sender_id = Auth::id();
        $sender_type = get_class(Auth::user());

        // Fetch conversation
        $messages = Message::where(function ($q) use ($sender_id, $sender_type, $id, $modelClass) {
            $q->where('sender_id', $sender_id)
                ->where('sender_type', $sender_type)
                ->where('receiver_id', $id)
                ->where('receiver_type', $modelClass);
        })
            ->orWhere(function ($q) use ($sender_id, $sender_type, $id, $modelClass) {
                $q->where('sender_id', $id)
                    ->where('sender_type', $modelClass)
                    ->where('receiver_id', $sender_id)
                    ->where('receiver_type', $sender_type);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark as read
        Message::where('sender_id', $id)
            ->where('sender_type', $modelClass)
            ->where('receiver_id', $sender_id)
            ->where('receiver_type', $sender_type)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('admin.messages.show', compact('receiver', 'messages', 'type'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'recipient_type' => 'required|in:student,guardian,user',
            'receiver_id' => 'required|integer',
            'message' => 'required',
        ]);

        $receiverType = match ($request->recipient_type) {
            'student' => \App\Models\Student::class,
            'guardian' => \App\Models\Guardian::class,
            default => \App\Models\User::class,
        };

        // If sending to User (Staff), ensure it exists
        if ($receiverType == \App\Models\User::class) {
            if (!\App\Models\User::find($request->receiver_id)) {
                return back()->with('error', 'User not found.');
            }
        }

        Message::create([
            'sender_id' => Auth::id(),
            'sender_type' => get_class(Auth::user()), // Admin is a User
            'receiver_id' => $request->receiver_id,
            'receiver_type' => $receiverType,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Message sent successfully.');
    }
}
