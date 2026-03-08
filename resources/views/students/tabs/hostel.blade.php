<div class="tab-pane fade" id="hostel" role="tabpanel">
    <div class="mt-4">
        
        {{-- ১. যদি ছাত্র বর্তমানে হোস্টেলে থাকে --}}
        @if($student->activeHostel)
            <div class="card border-success mb-3">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-check-circle-fill"></i> বর্তমান আবাসন তথ্য</h5>
                    <span class="badge bg-light text-success">Active</span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center border-end">
                            <h1 class="display-4 text-success"><i class="bi bi-building"></i></h1>
                            <h4>{{ $student->activeHostel->building_name }}</h4>
                            <p class="text-muted">বিল্ডিং নাম</p>
                        </div>
                        <div class="col-md-4 text-center border-end">
                            <h1 class="display-4 text-primary">{{ $student->activeHostel->room_number }}</h1>
                            <p class="text-muted">রুম নম্বর</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <h1 class="display-4 text-info">{{ $student->activeHostel->seat_number ?? '-' }}</h1>
                            <p class="text-muted">সিট নম্বর</p>
                        </div>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong>জয়েনিং তারিখ:</strong> {{ \Carbon\Carbon::parse($student->activeHostel->join_date)->format('d M, Y') }}
                        </div>
                        
                        {{-- সিকিউরড অ্যাকশন: বাটনটি শুধু পারমিশন থাকলে দেখাবে --}}
                        @can('hostel-management')
                            <form action="{{ route('admin.hostel.vacate', $student->activeHostel->id) }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই ছাত্র হোস্টেল ছেড়ে দিচ্ছে?')">
                                @csrf 
                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-box-arrow-right"></i> সিট বাতিল করুন (Leave)
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>

        {{-- ২. যদি ছাত্র হোস্টেলে না থাকে --}}
        @else
            <div class="alert alert-secondary text-center p-4">
                <h4><i class="bi bi-house-door"></i> বর্তমানে কোনো সিট বরাদ্দ নেই</h4>
                
                {{-- নতুন বরাদ্দ বাটন (শুধুমাত্র পারমিশন থাকলে) --}}
                @can('hostel-management')
                    <div class="mt-3">
                        <a href="{{ route('admin.hostel.create') }}?student_id={{ $student->id }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> নতুন সিট বরাদ্দ দিন
                        </a>
                    </div>
                @else
                    <p class="text-muted mt-2 text-danger">
                        <i class="bi bi-lock"></i> সিট বরাদ্দ দেওয়ার অনুমতি আপনার নেই। কর্তৃপক্ষের সাথে যোগাযোগ করুন।
                    </p>
                @endcan
            </div>
        @endif

        {{-- ৩. হোস্টেল হিস্ট্রি টেবিল (সবার জন্য উন্মুক্ত) --}}
        <h5 class="mt-4 text-muted"><i class="bi bi-clock-history"></i> পূর্ববর্তী আবাসন ইতিহাস</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead class="table-light">
                    <tr>
                        <th>বিল্ডিং</th>
                        <th>রুম</th>
                        <th>সিট</th>
                        <th>শুরু</th>
                        <th>শেষ</th>
                        <th>স্ট্যাটাস</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($student->hostelHistory as $history)
                    <tr>
                        <td>{{ $history->building_name }}</td>
                        <td>{{ $history->room_number }}</td>
                        <td>{{ $history->seat_number ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($history->join_date)->format('d M, Y') }}</td>
                        <td>
                            @if($history->leave_date)
                                {{ \Carbon\Carbon::parse($history->leave_date)->format('d M, Y') }}
                            @else
                                <span class="text-success">বর্তমান</span>
                            @endif
                        </td>
                        <td>
                            @if($history->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Left</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">কোনো ইতিহাস নেই।</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>