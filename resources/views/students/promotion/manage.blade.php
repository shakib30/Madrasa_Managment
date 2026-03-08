@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-clock-history"></i> প্রমোশন হিস্ট্রি এবং রোলব্যাক</h3>
        <a href="{{ route('admin.promotion.index') }}" class="btn btn-primary">নতুন প্রমোশন দিন</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>তারিখ</th>
                        <th>আগের ক্লাস</th>
                        <th>নতুন ক্লাস</th>
                        <th>মোট ছাত্র</th>
                        <th>অ্যাকশন (Undo)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td>
                            {{ $log->created_at->format('d M, Y h:i A') }}<br>
                            <small class="text-muted">By: {{ $log->user->name }}</small>
                        </td>
                        <td>{{ $log->prevClass->name ?? 'N/A' }}</td>
                        <td>{{ $log->newClass->name ?? 'N/A' }}</td>
                        <td class="fw-bold text-center">{{ $log->student_count }}</td>
                        <td>
                            <form action="{{ route('admin.promotion.revert', $log->batch_id) }}" method="POST" onsubmit="return confirm('সতর্কতা: আপনি কি নিশ্চিত যে এই প্রমোশন বাতিল করতে চান? ছাত্ররা আগের ক্লাসে ফিরে যাবে।')">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="bi bi-arrow-counterclockwise"></i> Undo / বাতিল করুন
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center p-4">কোনো প্রমোশন রেকর্ড নেই।</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection