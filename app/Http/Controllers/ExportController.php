<?php
namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Staff;
use App\Models\Invoice;
use App\Models\Attendance;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function index()
    {
        return view('admin.export.index');
    }

    public function students(Request $request)
    {
        $students = Student::with('academicClass', 'section')->get();
        $filename = 'students_' . date('Y-m-d') . '.csv';

        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => "attachment; filename=\"$filename\""];

        $callback = function () use ($students) {
            $file = fopen('php://output', 'w');
            // BOM for Excel UTF-8
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, ['আইডি', 'নাম', 'রোল', 'ক্লাস', 'সেকশন', 'পিতার নাম', 'মাতার নাম', 'ফোন', 'ভর্তির তারিখ']);
            foreach ($students as $s) {
                fputcsv($file, [
                    $s->id,
                    $s->name,
                    $s->roll_no,
                    $s->academicClass->name ?? '',
                    $s->section->name ?? '',
                    $s->father_name,
                    $s->mother_name,
                    $s->phone,
                    $s->admission_date
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function staff()
    {
        $staffList = Staff::with('user')->get();
        $filename = 'staff_' . date('Y-m-d') . '.csv';

        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => "attachment; filename=\"$filename\""];

        $callback = function () use ($staffList) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, ['আইডি', 'নাম', 'ইমেইল', 'ফোন', 'রোল', 'যোগদান']);
            foreach ($staffList as $s) {
                fputcsv($file, [
                    $s->id,
                    $s->user->name ?? '',
                    $s->user->email ?? '',
                    $s->phone ?? '',
                    $s->user->getRoleNames()->implode(', ') ?? '',
                    $s->joining_date ?? ''
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function feeCollection(Request $request)
    {
        $invoices = Invoice::with('student')
            ->when($request->from, fn($q) => $q->whereDate('invoice_date', '>=', $request->from))
            ->when($request->to, fn($q) => $q->whereDate('invoice_date', '<=', $request->to))
            ->get();

        $filename = 'fee_collection_' . date('Y-m-d') . '.csv';
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => "attachment; filename=\"$filename\""];

        $callback = function () use ($invoices) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, ['ইনভয়েস #', 'ছাত্রের নাম', 'তারিখ', 'মোট', 'পরিশোধ', 'বাকি']);
            foreach ($invoices as $i) {
                fputcsv($file, [
                    $i->id,
                    $i->student->name ?? '',
                    $i->invoice_date,
                    $i->total_amount,
                    $i->paid_amount,
                    $i->due_amount
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function attendance(Request $request)
    {
        $records = Attendance::with('student')
            ->when($request->date, fn($q) => $q->whereDate('attendance_date', $request->date))
            ->get();

        $filename = 'attendance_' . ($request->date ?? date('Y-m-d')) . '.csv';
        $headers = ['Content-Type' => 'text/csv', 'Content-Disposition' => "attachment; filename=\"$filename\""];

        $callback = function () use ($records) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, ['তারিখ', 'ছাত্রের নাম', 'রোল', 'স্ট্যাটাস']);
            foreach ($records as $r) {
                fputcsv($file, [$r->attendance_date, $r->student->name ?? '', $r->student->roll_no ?? '', $r->status]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
