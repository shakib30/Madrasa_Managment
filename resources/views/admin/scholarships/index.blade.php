@extends('layouts.admin')
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><i class="bi bi-award text-warning"></i> বৃত্তি ব্যবস্থাপনা</h4>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.scholarship-applications.index') }}" class="btn btn-outline-warning">
                    <i class="bi bi-file-earmark-text me-1"></i> আবেদনসমূহ
                </a>
                <a href="{{ route('admin.scholarship-funds.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-piggy-bank me-1"></i> তহবিল ব্যবস্থাপনা
                </a>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createScholarshipModal">
                    <i class="bi bi-plus-circle me-1"></i> নতুন বৃত্তি
                </button>
            </div>
        </div>

        <!-- Statistics Dashboard -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">মোট বৃত্তি</h6>
                        <h2 class="mb-0">{{ $totalScholarships }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">সক্রিয় বৃত্তি</h6>
                        <h2 class="mb-0">{{ $activeScholarships }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-dark border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">মোট সুবিধাভোগী</h6>
                        <h2 class="mb-0">{{ $totalRecipients }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-dark border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">ফিক্সড ডিসকাউন্ট ভ্যালু</h6>
                        <h2 class="mb-0">৳{{ number_format($totalDiscountAmount) }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Options -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3">
                <form action="{{ route('admin.scholarships.index') }}" method="GET" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small text-muted">খুঁজুন (নাম)</label>
                        <input type="text" name="search" class="form-control" placeholder="বৃত্তির নাম লিখুন..."
                            value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small text-muted">তহবিল</label>
                        <select name="fund_id" class="form-select">
                            <option value="">সকল তহবিল</option>
                            @foreach($funds as $fund)
                                <option value="{{ $fund->id }}" {{ request('fund_id') == $fund->id ? 'selected' : '' }}>
                                    {{ $fund->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small text-muted">স্ট্যাটাস</label>
                        <select name="status" class="form-select">
                            <option value="">সকল</option>
                            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>সক্রিয়</option>
                            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>নিষ্ক্রিয়</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel"></i> ফিল্টার</button>
                    </div>
                </form>
            </div>
        </div>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button"
        class="btn-close" data-bs-dismiss="alert"></button></div>@endif

        <div class="row g-3">
            @forelse($scholarships as $s)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="fw-bold text-primary"><i class="bi bi-mortarboard"></i> {{ $s->name }}</h5>
                            @if($s->fund)
                                <span class="badge bg-light text-dark border mb-2"><i class="bi bi-piggy-bank me-1"></i>
                                    {{ $s->fund->name }}</span>
                            @endif
                            <div class="mb-2">
                                <span class="badge bg-{{ $s->type == 'recurring' ? 'primary' : 'warning' }}">
                                    {{ $s->type == 'recurring' ? 'মাসিক (Recurring)' : 'এককালীন (One-time)' }}
                                </span>
                                @if($s->discount_percent > 0)<span class="badge bg-success fs-6">{{ $s->discount_percent }}%
                                ছাড়</span>@endif
                                @if($s->discount_amount > 0)<span
                                class="badge bg-info fs-6">৳{{ number_format($s->discount_amount) }} ছাড়</span>@endif
                            </div>
                            <p class="text-muted small mb-2">{{ $s->criteria ?? 'কোনো শর্ত নির্ধারিত হয়নি' }}</p>
                            <span
                                class="badge bg-{{ $s->status ? 'success' : 'secondary' }}">{{ $s->status ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}</span>
                            <span class="badge bg-primary cursor-pointer view-recipients" data-id="{{ $s->id }}"
                                data-name="{{ $s->name }}" style="cursor: pointer;">
                                <i class="bi bi-people"></i> {{ $s->students_count }} ছাত্র
                            </span>
                            <hr>
                            <div class="d-flex justify-content-between mt-3">
                                <div>
                                    <button class="btn btn-sm btn-outline-primary assign-btn" data-id="{{ $s->id }}"
                                        data-name="{{ $s->name }}" title="ছাত্রকে দিন">
                                        <i class="bi bi-person-plus"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-secondary edit-scholarship-btn" 
                                        data-id="{{ $s->id }}" data-data="{{ json_encode($s) }}" title="সম্পাদনা করুন">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                </div>
                                <form action="{{ route('admin.scholarships.destroy', $s->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" title="মুছুন"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5"><i class="bi bi-award fs-1"></i>
                    <p>কোনো বৃত্তি নেই</p>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Create Modal --}}
    <div class="modal fade" id="createScholarshipModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.scholarships.store') }}" method="POST">@csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">নতুন বৃত্তি</h5><button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3"><label class="form-label">বৃত্তির নাম <span
                                    class="text-danger">*</span></label><input type="text" name="name" class="form-control"
                                required placeholder="যেমন: মেধা বৃত্তি"></div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">বৃত্তির ধরণ <span class="text-danger">*</span></label>
                                <select name="type" class="form-select" required>
                                    <option value="recurring">মাসিক (Recurring)</option>
                                    <option value="one_time">এককালীন (One-time)</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">তহবিল (অপশনাল)</label>
                                <select name="fund_id" class="form-select">
                                    <option value="">তহবিল নির্বাচন করুন</option>
                                    @foreach($funds as $fund)
                                        <option value="{{ $fund->id }}">{{ $fund->name }}
                                            (৳{{ number_format($fund->current_balance) }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3"><label class="form-label">ছাড় (%)</label><input type="number"
                                    name="discount_percent" class="form-control" value="0" step="0.01"></div>
                            <div class="col-6 mb-3"><label class="form-label">ছাড় (৳)</label><input type="number"
                                    name="discount_amount" class="form-control" value="0"></div>
                        </div>
                        <div class="mb-3"><label class="form-label">শর্তাবলী</label><textarea name="criteria"
                                class="form-control" rows="2" placeholder="যেমন: GPA ৫.০০ পেতে হবে"></textarea></div>
                    </div>
                    <div class="modal-footer"><button type="submit" class="btn btn-primary">সেভ</button></div>
                </div>
            </form>
        </div>
    </div>

    {{-- Edit Modal --}}
    <div class="modal fade" id="editScholarshipModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="editScholarshipForm" method="POST">
                @csrf @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">বৃত্তি সম্পাদনা</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">বৃত্তির নাম <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="edit_name" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">বৃত্তির ধরণ</label>
                                <select name="type" id="edit_type" class="form-select" required>
                                    <option value="recurring">মাসিক (Recurring)</option>
                                    <option value="one_time">এককালীন (One-time)</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">তহবিল</label>
                                <select name="fund_id" id="edit_fund_id" class="form-select">
                                    <option value="">তহবিল নির্বাচন করুন</option>
                                    @foreach($funds as $fund)
                                        <option value="{{ $fund->id }}">{{ $fund->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3"><label class="form-label">ছাড় (%)</label><input type="number" name="discount_percent" id="edit_discount_percent" class="form-control" step="0.01"></div>
                            <div class="col-6 mb-3"><label class="form-label">ছাড় (৳)</label><input type="number" name="discount_amount" id="edit_discount_amount" class="form-control"></div>
                        </div>
                        <div class="mb-3"><label class="form-label">শর্তাবলী</label><textarea name="criteria" id="edit_criteria" class="form-control" rows="2"></textarea></div>
                        <div class="mb-3 form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="status" id="edit_status" value="1">
                            <label class="form-check-label" for="edit_status">অ্যাক্টিভ স্ট্যাটাস</label>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="submit" class="btn btn-primary">আপডেট করুন</button></div>
                </div>
            </form>
        </div>
    </div>

    {{-- Assign Modal --}}
    <div class="modal fade" id="assignScholarshipModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.scholarships.assign') }}" method="POST">@csrf
                <input type="hidden" name="scholarship_id" id="assign_scholarship_id">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">বৃত্তি প্রদান করুন: <span id="assign_scholarship_name"
                                class="fw-bold"></span></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">ছাত্র নির্বাচন করুন *</label>
                            <select name="student_id" class="form-select" id="studentSearch" required
                                style="width: 100%;"></select>
                        </div>
                        <div class="alert alert-info small">
                            <i class="bi bi-info-circle"></i> নির্বাচিত ছাত্রের আগের কোনো বৃত্তি থাকলে তা প্রতিস্থাপন করা
                            হবে।
                        </div>
                    </div>
                    <div class="modal-footer"><button type="submit" class="btn btn-primary">সাবমিট করুন</button></div>
                </div>
            </form>
        </div>
    </div>
    {{-- Recipients Modal --}}
    <div class="modal fade" id="recipientsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">বৃত্তিপ্রাপ্ত ছাত্রদের তালিকা: <span id="recipient_scholarship_name"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr>
                                    <th>রোল</th>
                                    <th>নাম</th>
                                    <th>ফোন</th>
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody id="recipientsTableBody">
                                <tr>
                                    <td colspan="4" class="text-center">লোড হচ্ছে...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            // Initialize Select2 inside Modal
            $('#studentSearch').select2({
                theme: 'bootstrap-5',
                dropdownParent: $('#assignScholarshipModal'),
                placeholder: 'ছাত্রের নাম বা রোল লিখুন...',
                minimumInputLength: 1,
                ajax: {
                    url: '{{ route("api.search-students") }}',
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return { q: params.term };
                    },
                    processResults: function (data) {
                        return {
                            results: $.map(data, function (item) {
                                return {
                                    text: item.name + ' (Roll: ' + item.roll_no + ')',
                                    id: item.id
                                }
                            })
                        };
                    },
                    cache: true
                }
            });

            // Handle Assign Button Click
            $('.assign-btn').click(function () {
                let id = $(this).data('id');
                let name = $(this).data('name');
                $('#assign_scholarship_id').val(id);
                $('#assign_scholarship_name').text(name);
                $('#assignScholarshipModal').modal('show');
            });

            // Handle View Recipients Click
            $('.view-recipients').click(function () {
                let id = $(this).data('id');
                let name = $(this).data('name');
                $('#recipient_scholarship_name').text(name);
                $('#recipientsModal').modal('show');
                $('#recipientsTableBody').html('<tr><td colspan="4" class="text-center">লোড হচ্ছে...</td></tr>');

                $.get('/admin/scholarships/' + id + '/recipients', function (data) {
                    let html = '';
                    if (data.length === 0) {
                        html = '<tr><td colspan="4" class="text-center text-muted">কোনো ছাত্র নেই</td></tr>';
                    } else {
                        data.forEach(function (student) {
                            html += `<tr>
                                                                    <td>${student.roll_no}</td>
                                                                    <td>${student.name}</td>
                                                                    <td>${student.phone || '-'}</td>
                                                                    <td class="text-center">
                                                                        <form action="/admin/scholarships/revoke/${student.id}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিত?')">
                                                                            @csrf
                                                                            <button class="btn btn-sm btn-danger px-2 py-0" title="বাতিল করুন"><i class="bi bi-x"></i></button>
                                                                        </form>
                                                                    </td>
                                                                </tr>`;
                        });
                    }
                    $('#recipientsTableBody').html(html);
                });
            });

            // Edit Scholarship
            $('.edit-scholarship-btn').click(function() {
                let data = $(this).data('data');
                $('#editScholarshipForm').attr('action', '/admin/scholarships/' + data.id);
                $('#edit_name').val(data.name);
                $('#edit_type').val(data.type);
                $('#edit_fund_id').val(data.fund_id);
                $('#edit_discount_percent').val(data.discount_percent);
                $('#edit_discount_amount').val(data.discount_amount);
                $('#edit_criteria').val(data.criteria);
                $('#edit_status').prop('checked', data.status == 1);
                $('#editScholarshipModal').modal('show');
            });
        });
    </script>
@endpush