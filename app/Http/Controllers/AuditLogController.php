<?php
namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:audit-log-view');
    }

    public function index(Request $request)
    {
        $query = AuditLog::with('user');

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        if ($request->filled('model_type')) {
            $query->where('model_type', 'like', "%{$request->model_type}%");
        }

        $perPage = $request->input('per_page', 20); // Default 20
        $logs = $query->latest()->paginate($perPage);

        $users = \App\Models\User::select('id', 'name')->get();

        // Extract distinct model types to populate dropdown
        $modelTypes = AuditLog::select('model_type')
            ->whereNotNull('model_type')
            ->distinct()
            ->pluck('model_type')
            ->map(function ($model) {
                return class_basename($model);
            })
            ->unique()
            ->sort()
            ->values();

        return view('admin.audit-logs.index', compact('logs', 'users', 'modelTypes'));
    }
}
