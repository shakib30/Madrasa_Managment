@extends('layouts.admin')
@section('title', 'গার্ডিয়ান প্রোফাইল')
@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4><i class="bi bi-person-badge"></i> গার্ডিয়ান প্রোফাইল</h4>
        <a href="{{ route('admin.guardians.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> সকল গার্ডিয়ান</a>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body text-center pt-5 pb-4">
                    @if($guardian->photo)
                        <img src="{{ asset('storage/'.$guardian->photo) }}" class="rounded-circle mb-3 border shadow-sm" width="120" height="120">
                    @else
                        <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3 border" style="width:120px;height:120px">
                            <i class="bi bi-person fs-1 text-secondary"></i>
                        </div>
                    @endif
                    <h4 class="mb-1">{{ $guardian->name }}</h4>
                    <span class="badge bg-primary mb-3">{{ ucfirst($guardian->relation) }}</span>
                    
                    <div class="text-start mt-4 px-3">
                        <div class="mb-3">
                            <label class="text-muted small d-block">ফোন নম্বর</label>
                            <span class="fw-bold fs-5">{{ $guardian->phone }}</span>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted small d-block">ইমেইল</label>
                            <span>{{ $guardian->email ?? 'N/A' }}</span>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted small d-block">পেশা</label>
                            <span>{{ $guardian->occupation ?? 'N/A' }}</span>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted small d-block">ঠিকানা</label>
                            <span>{{ $guardian->address ?? 'N/A' }}</span>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted small d-block">যোগদান</label>
                            <span>{{ $guardian->created_at->format('d M, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-people"></i> সন্তানদের তালিকা ({{ $guardian->students->count() }})</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>রোল</th>
                                <th>শার্থী</th>
                                <th>ক্লাস</th>
                                <th>সেকশন</th>
                                <th>স্ট্যাটাস</th>
                                <th class="text-end">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($guardian->students as $student)
                                <tr>
                                    <td>{{ $student->roll_no }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($student->photo)
                                                <img src="{{ asset('storage/'.$student->photo) }}" class="rounded-circle me-2" width="35" height="35">
                                            @else
                                                <div class="rounded-circle bg-light me-2 d-flex align-items-center justify-content-center" style="width:35px;height:35px"><i class="bi bi-person-fill text-muted"></i></div>
                                            @endif
                                            <div>
                                                <div class="fw-bold">{{ $student->name }}</div>
                                                <div class="small text-muted">{{ $student->admission_date ? \Carbon\Carbon::parse($student->admission_date)->format('Y') : '' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $student->academicClass->name ?? '-' }}</td>
                                    <td>{{ $student->section->name ?? '-' }}</td>
                                    <td>
                                        @if($student->status == 1)
                                            <span class="badge bg-success">Active</span>
                                        @elseif($student->status == 0)
                                            <span class="badge bg-danger">Inactive</span>
                                        @else
                                            <span class="badge bg-warning">Transferred</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-sm btn-outline-primary" title="বিস্তারিত"><i class="bi bi-eye"></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-5">
                                        <i class="bi bi-people display-4 d-block mb-3"></i>
                                        কোনো সন্তান যুক্ত করা হয়নি
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
