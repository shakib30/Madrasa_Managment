<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookIssue;
use App\Models\Student;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LibraryController extends Controller
{
    // 1. Book List & Search
    public function index(Request $request)
    {
        $query = Book::query();

        if ($request->filled('search')) {
            $query->where('title', 'LIKE', "%{$request->search}%")
                ->orWhere('author', 'LIKE', "%{$request->search}%")
                ->orWhere('category', 'LIKE', "%{$request->search}%");
        }

        $perPage = $request->input('per_page', 20);
        $allowedPerPages = [10, 20, 30, 50, 100, 500, 1000];
        if (!in_array($perPage, $allowedPerPages)) {
            $perPage = 20;
        }

        $books = $query->latest()->paginate($perPage)->withQueryString();

        // Issued Books List (Active)
        $issuedBooks = BookIssue::with(['book', 'student', 'user'])
            ->where('status', 'issued')
            ->latest()
            ->paginate(20, ['*'], 'issued_page')->withQueryString();

        return view('library.index', compact('books', 'issuedBooks'));
    }

    // 2. Store New Book
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'quantity' => 'required|integer|min:1',
        ]);

        Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'isbn' => $request->isbn,
            'category' => $request->category,
            'rack_no' => $request->rack_no,
            'quantity' => $request->quantity,
            'available_qty' => $request->quantity, // Initially same as total
        ]);

        return back()->with('success', 'নতুন কিতাব যুক্ত করা হয়েছে।');
    }

    // 3. Issue Book Form
    public function issueCreate()
    {
        $books = Book::where('available_qty', '>', 0)->get();
        return view('library.issue', compact('books'));
    }

    // 4. Store Issue
    public function issueStore(Request $request)
    {
        $request->validate([
            'book_id' => 'required',
            'student_id' => 'nullable|required_without:user_id',
            'issue_date' => 'required|date',
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($book->available_qty < 1) {
            return back()->with('error', 'দুঃখিত! এই কিতাবটি স্টকে নেই।');
        }

        BookIssue::create([
            'book_id' => $request->book_id,
            'student_id' => $request->student_id,
            'user_id' => $request->user_id, // For teachers (future)
            'issue_date' => $request->issue_date,
            'return_date' => $request->return_date,
            'status' => 'issued'
        ]);

        // Decrease Quantity
        $book->decrement('available_qty');

        return redirect()->route('admin.library.index')->with('success', 'কিতাব ইস্যু করা হয়েছে।');
    }

    // 5. Return Book
    public function returnBook($id)
    {
        $issue = BookIssue::findOrFail($id);

        if ($issue->status == 'returned') {
            return back()->with('error', 'এই কিতাবটি আগেই ফেরত নেওয়া হয়েছে।');
        }

        $issue->update([
            'status' => 'returned',
            'returned_at' => Carbon::now(),
        ]);

        // Increase Quantity
        $issue->book->increment('available_qty');

        return back()->with('success', 'কিতাব ফেরত নেওয়া হয়েছে।');
    }

    // 6. Delete Book
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();
        return back()->with('success', 'কিতাব ডিলিট করা হয়েছে।');
    }

    // 7. History
    public function history(Request $request)
    {
        $query = BookIssue::with(['book', 'student.academicClass', 'student.section', 'user']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('book', function ($bq) use ($search) {
                    $bq->where('title', 'LIKE', "%{$search}%");
                })->orWhereHas('student', function ($sq) use ($search) {
                    $sq->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('roll_no', 'LIKE', "%{$search}%")
                        ->orWhere('registration_id', 'LIKE', "%{$search}%");
                });
            });
        }

        if ($request->filled('class_id')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('academic_class_id', $request->class_id);
            });
        }

        if ($request->filled('section_id')) {
            $query->whereHas('student', function ($q) use ($request) {
                $q->where('section_id', $request->section_id);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $perPage = $request->input('per_page', 20);
        $allowedPerPages = [10, 20, 30, 50, 100, 500, 1000];
        if (!in_array($perPage, $allowedPerPages)) {
            $perPage = 20;
        }

        $history = $query->latest()->paginate($perPage)->withQueryString();
        $classes = \App\Models\AcademicClass::all();
        $sections = \App\Models\Section::all();

        return view('library.history', compact('history', 'classes', 'sections'));
    }
}
