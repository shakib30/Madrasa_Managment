@extends('layouts.admin')

@section('title', 'My Salary History')

@section('content')
    <div class="container-fluid p-0">
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="fw-bold text-dark">বেতন ইতিহাস</h2>
                <p class="text-muted">আপনার বেতনের বিস্তারিত রিপোর্ট।</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>মাস</th>
                                <th>সাল</th>
                                <th>পরিমাণ</th>
                                <th>প্রদানের তারিখ</th>
                                <th>স্ট্যাটাস</th>
                                <th class="text-end">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($salaries as $salary)
                                <tr>
                                    <td>{{ \Carbon\Carbon::create()->month($salary->month)->format('F') }}</td>
                                    <td>{{ $salary->year }}</td>
                                    <td class="fw-bold text-success">{{ number_format($salary->amount, 2) }} ৳</td>
                                    <td>{{ \Carbon\Carbon::parse($salary->payment_date)->format('d M, Y') }}</td>
                                    <td><span class="badge bg-success">পরিশোধিত</span></td>
                                    <td class="text-end">
                                        <button class="btn btn-sm btn-outline-primary"><i class="bi bi-printer"></i>
                                            স্লিপ</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">কোনো বেতনের তথ্য পাওয়া যায়নি।</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white">
                {{ $salaries->links() }}
            </div>
        </div>
    </div>
@endsection