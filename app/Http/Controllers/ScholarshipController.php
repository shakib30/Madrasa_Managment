<?php
namespace App\Http\Controllers;

use App\Models\Scholarship;
use App\Models\ScholarshipFund; // Added this use statement
use App\Models\Setting;
use App\Services\SmsService;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    public function index(Request $request)
    {
        $query = Scholarship::withCount('students')->with('fund');

        // Stats
        $totalScholarships = Scholarship::count();
        $activeScholarships = Scholarship::where('status', true)->count();
        $totalRecipients = \App\Models\Student::whereNotNull('scholarship_id')->count();
        $totalDiscountAmount = Scholarship::sum('discount_amount'); // Approx total value

        // Filtering
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->has('fund_id') && $request->fund_id != '') {
            $query->where('fund_id', $request->fund_id);
        }
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $scholarships = $query->latest()->get();
        $funds = ScholarshipFund::where('status', true)->get();

        return view('admin.scholarships.index', compact(
            'scholarships',
            'funds',
            'totalScholarships',
            'activeScholarships',
            'totalRecipients',
            'totalDiscountAmount'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'fund_id' => 'nullable|exists:scholarship_funds,id',
            'type' => 'required|in:recurring,one_time',
        ]);
        Scholarship::create($request->all());
        return redirect()->back()->with('success', 'বৃত্তি সফলভাবে যোগ করা হয়েছে।');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:recurring,one_time',
        ]);
        Scholarship::findOrFail($id)->update($request->all());
        return redirect()->back()->with('success', 'বৃত্তি আপডেট করা হয়েছে।');
    }

    public function destroy($id)
    {
        Scholarship::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'বৃত্তি মুছে ফেলা হয়েছে।');
    }

    public function assign(Request $request)
    {
        $request->validate([
            'scholarship_id' => 'required|exists:scholarships,id',
            'student_id' => 'required|exists:students,id',
        ]);

        $student = \App\Models\Student::with('guardian')->findOrFail($request->student_id);
        $student->scholarship_id = $request->scholarship_id;
        $student->save();

        if (Setting::get('sms_is_active', '0') === '1') {
            $scholarship = Scholarship::find($request->scholarship_id);
            $phone = $student->phone ?? ($student->guardian ? $student->guardian->phone : null);

            if ($phone && $scholarship) {
                $amountText = $scholarship->discount_amount > 0 ? "{$scholarship->discount_amount} টাকা" : "{$scholarship->discount_percent}%";
                $message = "অভিনন্দন! আপনার সন্তান {$student->name} কে '{$scholarship->name}' ({$amountText} ছাড়) প্রদান করা হয়েছে। - " . Setting::get('site_name');
                SmsService::sendSms($phone, $message);
            }
        }

        return redirect()->back()->with('success', 'ছাত্রকে বৃত্তি প্রদান করা হয়েছে।');
    }

    public function revoke($student_id)
    {
        $student = \App\Models\Student::findOrFail($student_id);
        $student->scholarship_id = null;
        $student->save();

        return redirect()->back()->with('success', 'ছাত্রের বৃত্তি বাতিল করা হয়েছে।');
    }

    public function recipients($id)
    {
        $scholarship = Scholarship::with('students')->findOrFail($id);
        return response()->json($scholarship->students);
    }
}
