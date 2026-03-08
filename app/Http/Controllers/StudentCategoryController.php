<?php

namespace App\Http\Controllers;

use App\Models\StudentCategory;
use Illuminate\Http\Request;

class StudentCategoryController extends Controller
{
    public function index()
    {
        $categories = StudentCategory::all();
        return view('admin.student-categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required|unique:student_categories,name']);
        StudentCategory::create(['name' => $request->name]);
        return back()->with('success', 'নতুন ক্যাটাগরি তৈরি হয়েছে।');
    }

    public function destroy($id)
    {
        // চেক করতে পারেন এই ক্যাটাগরিতে ছাত্র আছে কিনা, থাকলে ডিলিট আটকাবেন
        StudentCategory::findOrFail($id)->delete();
        return back()->with('success', 'ক্যাটাগরি ডিলিট করা হয়েছে।');
    }
}