<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $student->name }} - তথ্য</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }

        .top-bar {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 15px 0;
        }
    </style>
</head>

<body>
    <div class="top-bar">
        <div class="container d-flex justify-content-between align-items-center">
            <h5 class="m-0"><i class="bi bi-shield-check"></i> গার্ডিয়ান পোর্টাল</h5>
            <a href="{{ route('guardian.dashboard') }}" class="btn btn-sm btn-light">← ড্যাশবোর্ড</a>
        </div>
    </div>
    <div class="container py-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h4><i class="bi bi-person-circle text-primary"></i> {{ $student->name }}</h4>
                <div class="row mt-3">
                    <div class="col-md-3"><strong>ক্লাস:</strong> {{ $student->academicClass->name ?? '' }}</div>
                    <div class="col-md-3"><strong>সেকশন:</strong> {{ $student->section->name ?? '' }}</div>
                    <div class="col-md-3"><strong>রোল:</strong> {{ $student->roll_no }}</div>
                    <div class="col-md-3"><strong>রেজিঃ আইডি:</strong> {{ $student->registration_id ?? 'N/A' }}</div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            {{-- Attendance --}}
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-calendar-check text-success"></i> সাম্প্রতিক হাজিরা (৩০
                            দিন)</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>তারিখ</th>
                                    <th>স্ট্যাটাস</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($attendance as $a)
                                    <tr>
                                        <td>{{ $a->attendance_date }}</td>
                                        <td><span
                                                class="badge bg-{{ $a->status == 'present' ? 'success' : ($a->status == 'absent' ? 'danger' : 'warning') }}">{{ $a->status == 'present' ? 'উপস্থিত' : ($a->status == 'absent' ? 'অনুপস্থিত' : 'ছুটি') }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted py-3">কোনো রেকর্ড নেই</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Invoices --}}
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-receipt text-warning"></i> সাম্প্রতিক ফি</h6>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>তারিখ</th>
                                    <th>মোট</th>
                                    <th>পরিশোধ</th>
                                    <th>বাকি</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($invoices as $i)
                                    <tr>
                                        <td>{{ $i->invoice_date }}</td>
                                        <td>৳{{ number_format($i->total_amount) }}</td>
                                        <td class="text-success">৳{{ number_format($i->paid_amount) }}</td>
                                        <td class="text-danger">৳{{ number_format($i->due_amount) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-3">কোনো ইনভয়েস নেই</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>