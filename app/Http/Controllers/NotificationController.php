<?php
namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Admin notification center page
    public function index()
    {
        $notifications = Notification::latest()->paginate(30);
        return view('admin.notifications.index', compact('notifications'));
    }

    // Send new notification
    public function store(Request $request)
    {
        $request->validate(['title' => 'required|string|max:255']);

        Notification::send(
            $request->title,
            $request->message,
            $request->user_id ?: null,
            $request->type ?? 'info',
            $request->link,
            $request->icon ?? 'bi-bell'
        );

        return redirect()->back()->with('success', 'নোটিফিকেশন পাঠানো হয়েছে।');
    }

    // API: Get unread notifications for current user (for dropdown)
    public function unread()
    {
        $notifications = Notification::forUser(auth()->id());
        return response()->json($notifications);
    }

    // API: Mark as read
    public function markRead($id)
    {
        Notification::where('id', $id)->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }

    // Mark all as read
    public function markAllRead()
    {
        Notification::where(function ($q) {
            $q->where('user_id', auth()->id())->orWhere('is_global', true);
        })->update(['is_read' => true]);
        return redirect()->back()->with('success', 'সব পড়া হয়েছে হিসেবে চিহ্নিত।');
    }

    public function destroy($id)
    {
        Notification::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'নোটিফিকেশন মুছে ফেলা হয়েছে।');
    }
}
