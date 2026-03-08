<?php
namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Setting;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index()
    {
        return view('admin.certificates.index');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'registration_id' => 'required|exists:students,registration_id',
            'type' => 'required|in:character,transfer,experience,appreciation',
        ]);

        $student = Student::with('academicClass', 'section')->where('registration_id', $request->registration_id)->firstOrFail();
        $settings = Setting::getAll();

        return view('admin.certificates.print', compact('student', 'settings', 'request'));
    }
}
