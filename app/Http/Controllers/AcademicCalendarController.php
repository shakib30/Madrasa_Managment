<?php
namespace App\Http\Controllers;

use App\Models\AcademicCalendar;
use Illuminate\Http\Request;

class AcademicCalendarController extends Controller
{
    public function index()
    {
        $events = AcademicCalendar::orderBy('start_date', 'desc')->get();
        return view('admin.calendar.index', compact('events'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'start_date' => 'required|date',
            'type' => 'required|in:holiday,exam,event,meeting,other',
        ]);

        $data = $request->all();
        $data['is_holiday'] = $request->type === 'holiday';

        // Auto color based on type
        $colors = ['holiday' => '#e63946', 'exam' => '#f77f00', 'event' => '#4361ee', 'meeting' => '#7209b7', 'other' => '#6c757d'];
        $data['color'] = $colors[$request->type] ?? '#4361ee';

        AcademicCalendar::create($data);
        return redirect()->back()->with('success', 'ইভেন্ট সফলভাবে যোগ করা হয়েছে।');
    }

    public function destroy($id)
    {
        AcademicCalendar::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'ইভেন্ট মুছে ফেলা হয়েছে।');
    }

    // API for FullCalendar
    public function apiEvents()
    {
        $events = AcademicCalendar::all()->map(fn($e) => [
            'id' => $e->id,
            'title' => $e->title,
            'start' => $e->start_date->format('Y-m-d'),
            'end' => $e->end_date ? $e->end_date->format('Y-m-d') : null,
            'color' => $e->color,
            'extendedProps' => ['type' => $e->type, 'description' => $e->description],
        ]);
        return response()->json($events);
    }
}
