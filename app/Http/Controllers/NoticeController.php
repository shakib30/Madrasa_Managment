<?php

namespace App\Http\Controllers;

use App\Models\Notice;
use Illuminate\Http\Request;

class NoticeController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 20);
        $allowedPerPages = [10, 20, 30, 50, 100, 500, 1000];
        if (!in_array($perPage, $allowedPerPages)) {
            $perPage = 20;
        }

        $query = Notice::query();

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $notices = $query->latest()->paginate($perPage)->withQueryString();
        return view('admin.notices.index', compact('notices'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'type' => 'required',
            'audience' => 'required',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120', // 5MB limit
        ]);

        $data = $request->except('file');

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('notices', $filename, 'public');
            $data['file_path'] = $path;
        }

        Notice::create($data + ['published_at' => now()]);

        return back()->with('success', 'নোটিশ প্রকাশ করা হয়েছে।');
    }

    public function destroy($id)
    {
        Notice::findOrFail($id)->delete();
        return back()->with('success', 'নোটিশ ডিলিট করা হয়েছে।');
    }
}
