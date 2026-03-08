@extends('layouts.admin')

@section('title', 'স্টাফ হাজিরা গ্রহণ')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">দৈনিক স্টাফ হাজিরা</h4>
            <a href="{{ route('admin.staff-attendance.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i>
                ফিরে যান</a>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($existingAttendance)
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle-fill"></i> আজকের তারিখের ({{ date('d-M-Y', strtotime($date)) }}) হাজিরা
                    ইতিমধ্যে নেওয়া হয়েছে। পুনরায় সাবমিট করলে এটি আপডেট হবে।
                </div>
            @endif

            <form action="{{ route('admin.staff-attendance.store') }}" method="POST">
                @csrf

                <div class="row mb-4">
                    <div class="col-md-4">
                        <label for="date" class="form-label">তারিখ</label>
                        <input type="date" name="date" id="date" class="form-control" value="{{ $date }}" required>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>নাম</th>
                                <th>পদবী</th>
                                <th width="30%">স্ট্যাটাস</th>
                                <th>ইন টাইম</th>
                                <th>আউট টাইম</th>
                                <th>নোট</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($staffs as $staff)
                                <tr>
                                    <td>{{ $staff->user->id ?? $staff->id }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $staff->user->name ?? 'N/A' }}</div>
                                        <small class="text-muted">{{ $staff->user->email ?? '' }}</small>
                                    </td>
                                    <td>{{ $staff->designation }}</td>
                                    <td>
                                        <div class="row">
                                            <div class="col-12 mb-2">
                                                <div class="btn-group" role="group">
                                                    <input type="hidden" name="attendances[{{ $staff->id }}][staff_id]"
                                                        value="{{ $staff->id }}">
                                                    
                                                    @php
                                                        $status = $attendanceRecords[$staff->id]->status ?? 'present';
                                                        $checkIn = $attendanceRecords[$staff->id]->check_in_time ?? '';
                                                        $checkOut = $attendanceRecords[$staff->id]->check_out_time ?? '';
                                                        $note = $attendanceRecords[$staff->id]->note ?? '';
                                                        $leaveStart = $attendanceRecords[$staff->id]->leave_start_date ?? '';
                                                        $leaveEnd = $attendanceRecords[$staff->id]->leave_end_date ?? '';
                                                    @endphp
    
                                                    <input type="radio" class="btn-check status-radio" name="attendances[{{ $staff->id }}][status]"
                                                        id="present_{{ $staff->id }}" value="present" data-staff-id="{{ $staff->id }}" {{ $status == 'present' ? 'checked' : '' }}>
                                                    <label class="btn btn-outline-success"
                                                        for="present_{{ $staff->id }}">উপস্থিত</label>
    
                                                    <input type="radio" class="btn-check status-radio" name="attendances[{{ $staff->id }}][status]"
                                                        id="absent_{{ $staff->id }}" value="absent" data-staff-id="{{ $staff->id }}" {{ $status == 'absent' ? 'checked' : '' }}>
                                                    <label class="btn btn-outline-danger"
                                                        for="absent_{{ $staff->id }}">অনুপস্থিত</label>
    
                                                    <input type="radio" class="btn-check status-radio" name="attendances[{{ $staff->id }}][status]"
                                                        id="late_{{ $staff->id }}" value="late" data-staff-id="{{ $staff->id }}" {{ $status == 'late' ? 'checked' : '' }}>
                                                    <label class="btn btn-outline-warning" for="late_{{ $staff->id }}">দেরি</label>
    
                                                    <input type="radio" class="btn-check status-radio" name="attendances[{{ $staff->id }}][status]"
                                                        id="leave_{{ $staff->id }}" value="leave" data-staff-id="{{ $staff->id }}" {{ $status == 'leave' ? 'checked' : '' }}>
                                                    <label class="btn btn-outline-info" for="leave_{{ $staff->id }}">ছুটি</label>
                                                </div>
                                            </div>
                                            
                                            {{-- Leave Date Range (Initially Hidden) --}}
                                            <div class="col-12 leave-dates-{{ $staff->id }}" style="display: {{ $status == 'leave' ? 'block' : 'none' }};">
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text">শুরু</span>
                                                    <input type="date" name="attendances[{{ $staff->id }}][leave_start_date]" class="form-control" value="{{ $leaveStart }}">
                                                    <span class="input-group-text">শেষ</span>
                                                    <input type="date" name="attendances[{{ $staff->id }}][leave_end_date]" class="form-control" value="{{ $leaveEnd }}">
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="time" name="attendances[{{ $staff->id }}][check_in_time]"
                                            class="form-control form-control-sm" value="{{ $checkIn }}">
                                    </td>
                                    <td>
                                        <input type="time" name="attendances[{{ $staff->id }}][check_out_time]"
                                            class="form-control form-control-sm" value="{{ $checkOut }}">
                                    </td>
                                    <td>
                                        <input type="text" name="attendances[{{ $staff->id }}][note]"
                                            class="form-control form-control-sm" placeholder="মন্তব্য.." value="{{ $note }}">
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">কোনো স্টাফ পাওয়া যায়নি।</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-save"></i> হাজিরা সংরক্ষণ
                        করুন</button>
                </div>
            </form>
        </div>
    </div>
    </div>

    @push('scripts')
    <script>
        $(document).ready(function() {
            // Toggle leave dates based on status change
            $('.status-radio').on('change', function() {
                var staffId = $(this).data('staff-id');
                var status = $(this).val();
                
                if (status === 'leave') {
                    $('.leave-dates-' + staffId).slideDown();
                } else {
                    $('.leave-dates-' + staffId).slideUp();
                }
            });
        });
    </script>
    @endpush
@endsection