@extends('layouts.admin')
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><i class="bi bi-clock-history text-primary"></i> অডিট লগ</h4>
            <span class="text-muted">সিস্টেমের সকল কার্যকলাপের রেকর্ড</span>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <form action="{{ route('admin.audit-logs.index') }}" method="GET">
                    <div class="row g-3">
                        <div class="col-md-2">
                            <label class="form-label text-muted small fw-bold mb-1">Date Range</label>
                            <div class="input-group input-group-sm">
                                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                                <span class="input-group-text bg-white border-start-0 border-end-0 text-muted">to</span>
                                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-muted small fw-bold mb-1">Action</label>
                            <select name="action" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">All Actions</option>
                                <option value="Created" @selected(request('action') == 'Created')>Created</option>
                                <option value="Updated" @selected(request('action') == 'Updated')>Updated</option>
                                <option value="Deleted" @selected(request('action') == 'Deleted')>Deleted</option>
                                <option value="Approved" @selected(request('action') == 'Approved')>Approved</option>
                                <option value="Rejected" @selected(request('action') == 'Rejected')>Rejected</option>
                                <option value="Login" @selected(request('action') == 'Login')>Login</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-muted small fw-bold mb-1">Module</label>
                            <select name="model_type" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">All Modules</option>
                                @foreach($modelTypes as $type)
                                    <option value="{{ $type }}" @selected(request('model_type') == $type)>{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-muted small fw-bold mb-1">User</label>
                            <select name="user_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">All Users</option>
                                @foreach($users as $u)
                                    <option value="{{ $u->id }}" @selected(request('user_id') == $u->id)>{{ $u->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-muted small fw-bold mb-1">Per Page</label>
                            <select name="per_page" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="10" @selected(request('per_page', 20) == 10)>10 Rows</option>
                                <option value="20" @selected(request('per_page', 20) == 20)>20 Rows</option>
                                <option value="50" @selected(request('per_page') == 50)>50 Rows</option>
                                <option value="100" @selected(request('per_page') == 100)>100 Rows</option>
                                <option value="1000" @selected(request('per_page') == 1000)>1000 Rows</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-sm btn-primary w-100 me-2"><i class="bi bi-funnel"></i></button>
                            <a href="{{ route('admin.audit-logs.index') }}" class="btn btn-sm btn-outline-secondary w-100" title="Clear Filters"><i class="bi bi-x-circle"></i></a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Time</th>
                            <th>User</th>
                            <th>Module Component</th>
                            <th>Action</th>
                            <th>Description</th>
                            <th>Details</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            @php 
                                $colors = [
                                    'Created' => 'success', 
                                    'Updated' => 'warning', 
                                    'Deleted' => 'danger', 
                                    'Approved' => 'success',
                                    'Rejected' => 'danger',
                                    'Login' => 'info', 
                                    'Logout' => 'secondary'
                                ]; 
                                $modelBasename = $log->model_type ? class_basename($log->model_type) : '-';
                            @endphp
                            <tr>
                                <td><small>{{ $log->created_at->format('d M, Y h:i A') }}</small></td>
                                <td>{{ $log->user->name ?? 'System' }}</td>
                                <td><span class="badge bg-light text-dark border">{{ $modelBasename }}</span></td>
                                <td><span class="badge bg-{{ $colors[$log->action] ?? 'primary' }}">{{ $log->action }}</span></td>
                                <td>{{ $log->description }}</td>
                                <td>
                                    @if($log->old_values || $log->new_values)
                                        <button class="btn btn-sm btn-outline-info" 
                                            onclick="showLogDetails({{ json_encode($log->old_values) }}, {{ json_encode($log->new_values) }})">
                                            <i class="bi bi-eye"></i> View
                                        </button>
                                    @endif
                                </td>
                                <td><small class="text-muted">{{ $log->ip_address }}</small></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">কোনো লগ নেই</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($logs->hasPages())
                <div class="card-footer">{{ $logs->appends(request()->except('page'))->links('pagination::bootstrap-5') }}</div>
            @endif
        </div>
    </div>

    <!-- Details Modal -->
    <div class="modal fade" id="logDetailsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modification Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-danger fw-bold border-bottom pb-2">Old Values</h6>
                            <pre id="oldValuesPre" class="bg-light p-3 rounded" style="white-space: pre-wrap; font-size:12px;"></pre>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-success fw-bold border-bottom pb-2">New Values</h6>
                            <pre id="newValuesPre" class="bg-light p-3 rounded" style="white-space: pre-wrap; font-size:12px;"></pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function showLogDetails(oldValues, newValues) {
            document.getElementById('oldValuesPre').innerText = oldValues ? JSON.stringify(oldValues, null, 2) : 'N/A';
            document.getElementById('newValuesPre').innerText = newValues ? JSON.stringify(newValues, null, 2) : 'N/A';
            new bootstrap.Modal(document.getElementById('logDetailsModal')).show();
        }
    </script>
@endsection