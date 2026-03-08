@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        {{-- বাম পাশ: প্রোফাইল কার্ড --}}
        <div class="col-md-4">
            <div class="card shadow-sm text-center p-3 mb-4">
                <div class="mb-3">
                    @if($staff->photo)
                        <img src="{{ asset('storage/' . $staff->photo) }}" class="rounded-circle img-thumbnail" width="150" height="150">
                    @else
                        <img src="https://via.placeholder.com/150" class="rounded-circle img-thumbnail">
                    @endif
                </div>
                <h4>{{ $staff->user->name }}</h4>
                <p class="text-muted mb-1">{{ $staff->designation }}</p>
                <span class="badge bg-primary">{{ $staff->department }}</span>
                
                <div class="mt-3 d-grid gap-2">
                    <a href="{{ route('admin.staff.edit', $staff->id) }}" class="btn btn-outline-primary">প্রোফাইল এডিট করুন</a>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-light fw-bold">সংক্ষিপ্ত তথ্য</div>
                <ul class="list-group list-group-flush text-start">
                    <li class="list-group-item"><strong>মোবাইল:</strong> {{ $staff->phone }}</li>
                    <li class="list-group-item"><strong>ইমেইল:</strong> {{ $staff->user->email }}</li>
                    <li class="list-group-item"><strong>জয়েনিং:</strong> {{ \Carbon\Carbon::parse($staff->join_date)->format('d M, Y') }}</li>
                    <li class="list-group-item"><strong>বর্তমান বেতন:</strong> {{ number_format($staff->basic_salary, 2) }} টাকা</li>
                </ul>
            </div>
        </div>

        {{-- ডান পাশ: বিস্তারিত ও হিস্ট্রি --}}
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header p-0 border-bottom-0">
                    <ul class="nav nav-tabs" id="staffTab" role="tablist">
                        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#details">বিস্তারিত তথ্য</button></li>
                        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#salary">বেতন হিস্ট্রি</button></li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        
                        {{-- ১. বিস্তারিত তথ্য --}}
                        <div class="tab-pane fade show active" id="details">
                            <h5 class="text-primary">ব্যক্তিগত তথ্য</h5>
                            <table class="table table-bordered table-sm mb-4">
                                <tr><th width="30%">পিতার নাম</th><td>{{ $staff->father_name }}</td></tr>
                                <tr><th>মাতার নাম</th><td>{{ $staff->mother_name }}</td></tr>
                                <tr><th>NID নম্বর</th><td>{{ $staff->nid }}</td></tr>
                                <tr><th>রক্তের গ্রুপ</th><td>{{ $staff->blood_group }}</td></tr>
                                <tr><th>জন্ম তারিখ</th><td>{{ $staff->date_of_birth }}</td></tr>
                                <tr><th>ঠিকানা</th><td>{{ $staff->address }}</td></tr>
                            </table>

                            <h5 class="text-primary">ব্যাংক তথ্য</h5>
                            <table class="table table-bordered table-sm">
                                <tr><th width="30%">ব্যাংকের নাম</th><td>{{ $staff->bank_name }}</td></tr>
                                <tr><th>একাউন্ট নাম</th><td>{{ $staff->bank_account_name }}</td></tr>
                                <tr><th>একাউন্ট নম্বর</th><td>{{ $staff->bank_account_no }}</td></tr>
                            </table>
                        </div>

                        {{-- ২. বেতন হিস্ট্রি --}}
                        <div class="tab-pane fade" id="salary">
                            <h5 class="mb-3">বেতন উত্তোলনের বিবরণ</h5>
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>তারিখ</th>
                                            <th>মাসের নাম</th>
                                            <th>বিবরণ</th>
                                            <th class="text-end">টাকা</th>
                                            <th>স্ট্যাটাস</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($staff->salaries as $salary)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($salary->payment_date)->format('d M, Y') }}</td>
                                            <td>{{ $salary->month }}, {{ $salary->year }}</td>
                                            <td>{{ $salary->note ?? '-' }}</td>
                                            <td class="text-end fw-bold">{{ number_format($salary->amount, 2) }}</td>
                                            <td><span class="badge bg-success">Paid</span></td>
                                        </tr>
                                        @empty
                                        <tr><td colspan="5" class="text-center">কোনো বেতনের তথ্য পাওয়া যায়নি।</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection