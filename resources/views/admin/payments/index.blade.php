@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold mb-0"><i class="bi bi-credit-card-2-front me-2 text-primary"></i>পেমেন্ট রিকোয়েস্ট</h3>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary fs-6">মোট: {{ $payments->total() }}</span>
                {{-- Manual overdue check button --}}
                <button id="runOverdueBtn" class="btn btn-warning btn-sm fw-bold"
                    onclick="runOverdueCheck()" title="পূর্ববর্তী মাসের অপরিশোধিত ইনভয়েসের বেতনের নোটিফিকেশন পাঠান">
                    <i class="bi bi-bell-fill me-1"></i>বকেয়া চেক করুন
                </button>
            </div>
        </div>

        {{-- Result toast --}}
        <div id="overdueResult" class="alert d-none mb-3" role="alert"></div>

        {{-- Advanced Filter --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-bold py-3">
                <i class="bi bi-funnel me-2 text-primary"></i>ফিল্টার করুন
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.payments.index') }}" id="filterForm">
                    <div class="row g-3">
                        {{-- Status --}}
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">স্ট্যাটাস</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">সকল</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>অপেক্ষমান</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>অনুমোদিত</option>
                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>বাতিল</option>
                            </select>
                        </div>
                        {{-- Method --}}
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">পেমেন্ট মেথড</label>
                            <select name="method" class="form-select form-select-sm">
                                <option value="">সকল মেথড</option>
                                @foreach($methods as $m)
                                    <option value="{{ $m }}" {{ request('method') == $m ? 'selected' : '' }}>{{ $m }}</option>
                                @endforeach
                            </select>
                        </div>
                        {{-- Date From --}}
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">তারিখ থেকে</label>
                            <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
                        </div>
                        {{-- Date To --}}
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">তারিখ পর্যন্ত</label>
                            <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
                        </div>

                        {{-- Class --}}
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">ক্লাস</label>
                            <select name="class_id" id="filter_class" class="form-select form-select-sm">
                                <option value="">সকল ক্লাস</option>
                                @foreach($classes as $cls)
                                    <option value="{{ $cls->id }}" {{ request('class_id') == $cls->id ? 'selected' : '' }}>
                                        {{ $cls->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Section --}}
                        <div class="col-md-2">
                            <label class="form-label small fw-bold">সেকশন <small class="text-muted">(ঐচ্ছিক)</small></label>
                            <select name="section_id" id="filter_section" class="form-select form-select-sm">
                                <option value="">সকল সেকশন</option>
                                @foreach($sections as $sec)
                                    <option value="{{ $sec->id }}" {{ request('section_id') == $sec->id ? 'selected' : '' }}>
                                        {{ $sec->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Student Dropdown (dynamic) --}}
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">ছাত্র নির্বাচন</label>
                            <select name="student_id" id="filter_student" class="form-select form-select-sm">
                                <option value="">-- ক্লাস নির্বাচন করুন --</option>
                                {{-- populated by JS --}}
                            </select>
                        </div>

                        {{-- Text fallback search --}}
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">নাম/রোল টাইপ করুন</label>
                            <input type="text" name="student" class="form-control form-control-sm"
                                placeholder="নাম বা রোল টাইপ করুন" value="{{ request('student') }}">
                        </div>

                        <div class="col-md-2">
                            <label class="form-label small fw-bold">পেইজ</label>
                            <select name="per_page" class="form-select form-select-sm">
                                @foreach([10, 20, 30, 50, 100, 500, 1000] as $limit)
                                    <option value="{{ $limit }}" {{ request('per_page', 20) == $limit ? 'selected' : '' }}>{{ $limit }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-search me-1"></i>খুঁজুন</button>
                            <a href="{{ route('admin.payments.index') }}" class="btn btn-light btn-sm"><i class="bi bi-x-circle me-1"></i>রিসেট</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Payments Table --}}
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-uppercase small text-muted">
                            <tr>
                                <th class="ps-4 py-3">তারিখ</th>
                                <th>ছাত্র</th>
                                <th>ইনভয়েস</th>
                                <th class="text-end">পরিমাণ</th>
                                <th>মেথড</th>
                                <th>TrxID</th>
                                <th class="text-center">প্রুফ</th>
                                <th class="text-center">স্ট্যাটাস</th>
                                <th class="text-center pe-4">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $payment)
                                <tr>
                                    <td class="ps-4 small">{{ $payment->created_at->format('d M, Y h:i A') }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $payment->student?->name ?? '—' }}</div>
                                        <small class="text-muted">রোল: {{ $payment->student?->roll_no ?? '—' }}</small>
                                    </td>
                                    <td>
                                        @if($payment->invoice)
                                            <span class="badge bg-secondary">#{{ $payment->invoice->id }}</span>
                                            {{ $payment->invoice->title ?? '' }}
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="text-end fw-bold text-success">৳{{ number_format($payment->amount) }}</td>
                                    <td>{{ ucfirst($payment->payment_method) }}</td>
                                    <td><code class="small">{{ $payment->transaction_id }}</code></td>
                                    <td class="text-center">
                                        @if($payment->proof_image)
                                            <a href="{{ asset('storage/' . $payment->proof_image) }}" target="_blank"
                                                class="btn btn-sm btn-outline-info">
                                                <i class="bi bi-image"></i>
                                            </a>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($payment->status == 'pending')
                                            <span class="badge bg-warning text-dark">অপেক্ষমান</span>
                                        @elseif($payment->status == 'approved')
                                            <span class="badge bg-success">অনুমোদিত</span>
                                        @else
                                            <span class="badge bg-danger">বাতিল</span>
                                        @endif
                                    </td>
                                    <td class="text-center pe-4">
                                        @if($payment->status == 'pending')
                                            <button class="btn btn-sm btn-success" data-bs-toggle="modal"
                                                data-bs-target="#approveModal{{ $payment->id }}" title="অনুমোদন করুন">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                            <button class="btn btn-sm btn-danger ms-1" data-bs-toggle="modal"
                                                data-bs-target="#rejectModal{{ $payment->id }}" title="বাতিল করুন">
                                                <i class="bi bi-x-lg"></i>
                                            </button>

                                            {{-- Approve Modal --}}
                                            <div class="modal fade" id="approveModal{{ $payment->id }}" tabindex="-1">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content border-0 shadow">
                                                        <form action="{{ route('admin.payments.update', $payment->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="approved">
                                                            <div class="modal-header bg-success text-white">
                                                                <h5 class="modal-title"><i
                                                                        class="bi bi-check-circle me-2"></i>পেমেন্ট অনুমোদন</h5>
                                                                <button type="button" class="btn-close btn-close-white"
                                                                    data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p>আপনি কি নিশ্চিত এই পেমেন্টটি সঠিক?</p>
                                                                <dl class="row small">
                                                                    <dt class="col-sm-4">ছাত্র:</dt>
                                                                    <dd class="col-sm-8">{{ $payment->student?->name }}</dd>
                                                                    <dt class="col-sm-4">পরিমাণ:</dt>
                                                                    <dd class="col-sm-8 fw-bold text-success">
                                                                        ৳{{ number_format($payment->amount) }}</dd>
                                                                    <dt class="col-sm-4">মেথড:</dt>
                                                                    <dd class="col-sm-8">{{ $payment->payment_method }}</dd>
                                                                    <dt class="col-sm-4">TrxID:</dt>
                                                                    <dd class="col-sm-8"><code>{{ $payment->transaction_id }}</code>
                                                                    </dd>
                                                                </dl>
                                                                <div class="mb-0">
                                                                    <label class="form-label fw-bold">নোট (ঐচ্ছিক)</label>
                                                                    <textarea name="admin_note" class="form-control"
                                                                        rows="2"></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-light"
                                                                    data-bs-dismiss="modal">বাতিল</button>
                                                                <button type="submit" class="btn btn-success"><i
                                                                        class="bi bi-check-lg me-1"></i>হ্যাঁ, অনুমোদন করুন</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Reject Modal --}}
                                            <div class="modal fade" id="rejectModal{{ $payment->id }}" tabindex="-1">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content border-0 shadow">
                                                        <form action="{{ route('admin.payments.update', $payment->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="rejected">
                                                            <div class="modal-header bg-danger text-white">
                                                                <h5 class="modal-title"><i class="bi bi-x-circle me-2"></i>পেমেন্ট
                                                                    বাতিল</h5>
                                                                <button type="button" class="btn-close btn-close-white"
                                                                    data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="mb-0">
                                                                    <label class="form-label fw-bold">বাতিলের কারণ <span
                                                                            class="text-danger">*</span></label>
                                                                    <textarea name="admin_note" class="form-control" rows="3"
                                                                        required
                                                                        placeholder="কেন বাতিল করা হচ্ছে লিখুন..."></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-light"
                                                                    data-bs-dismiss="modal">না</button>
                                                                <button type="submit" class="btn btn-danger"><i
                                                                        class="bi bi-x-lg me-1"></i>বাতিল করুন</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif($payment->status == 'approved')
                                            <span class="text-success small"><i class="bi bi-check-circle-fill"></i> অনুমোদিত</span>
                                            <button class="btn btn-sm btn-outline-warning ms-1"
                                                data-bs-toggle="modal"
                                                data-bs-target="#revertModal{{ $payment->id }}"
                                                title="ভুল হলে পূর্বাবস্থায় ফিরিয়ে আনুন">
                                                <i class="bi bi-arrow-counterclockwise"></i>
                                            </button>
                                        @else
                                            <span class="text-danger small"><i class="bi bi-x-circle-fill"></i> বাতিল</span>
                                            <button class="btn btn-sm btn-outline-warning ms-1"
                                                data-bs-toggle="modal"
                                                data-bs-target="#revertModal{{ $payment->id }}"
                                                title="ভুল হলে পূর্বাবস্থায় ফিরিয়ে আনুন">
                                                <i class="bi bi-arrow-counterclockwise"></i>
                                            </button>
                                        @endif

                                        {{-- Revert Modal (for approved/rejected) --}}
                                        @if($payment->status != 'pending')
                                        <div class="modal fade" id="revertModal{{ $payment->id }}" tabindex="-1">
                                            <div class="modal-dialog modal-dialog-centered modal-sm">
                                                <div class="modal-content border-0 shadow">
                                                    <form action="{{ route('admin.payments.revert', $payment->id) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-header bg-warning text-dark">
                                                            <h5 class="modal-title"><i class="bi bi-arrow-counterclockwise me-2"></i>পূর্বাবস্থায় ফিরান</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body small">
                                                            <p>এই পেমেন্টটি আবার <strong>অপেক্ষমান</strong> অবস্থায় ফিরিয়ে আনতে চান?</p>
                                                            <dl class="row small mb-0">
                                                                <dt class="col-5">ছাত্র:</dt>
                                                                <dd class="col-7">{{ $payment->student?->name }}</dd>
                                                                <dt class="col-5">পরিমাণ:</dt>
                                                                <dd class="col-7 fw-bold">৳{{ number_format($payment->amount) }}</dd>
                                                                <dt class="col-5">বর্তমান অবস্থা:</dt>
                                                                <dd class="col-7">
                                                                    <span class="badge {{ $payment->status=='approved' ? 'bg-success' : 'bg-danger' }}">
                                                                        {{ $payment->status=='approved' ? 'অনুমোদিত' : 'বাতিল' }}
                                                                    </span>
                                                                </dd>
                                                            </dl>
                                                            @if($payment->status == 'approved')
                                                                <div class="alert alert-info mt-2 py-1 small mb-0">
                                                                    <i class="bi bi-info-circle me-1"></i>
                                                                    ইনভয়েস থেকে ৳{{ number_format($payment->amount) }} বাদ দেওয়া হবে।
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div class="modal-footer py-2">
                                                            <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">না</button>
                                                            <button type="submit" class="btn btn-sm btn-warning text-dark fw-bold">
                                                                <i class="bi bi-arrow-counterclockwise me-1"></i>হ্যাঁ, ফিরিয়ে আনুন
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox display-4 d-block mb-2"></i>
                                        কোনো পেমেন্ট রিকোয়েস্ট পাওয়া যায়নি।
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($payments->hasPages())
                    <div class="p-3 border-top">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                            <div class="text-muted small">
                                দেখানো হচ্ছে <strong>{{ $payments->firstItem() ?? 0 }}</strong> থেকে <strong>{{ $payments->lastItem() ?? 0 }}</strong> সর্বমোট <strong>{{ $payments->total() }}</strong> টি রেকর্ডের মধ্যে।
                            </div>
                            <div>
                                {{ $payments->appends(request()->query())->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const classSelect   = document.getElementById('filter_class');
    const sectionSelect = document.getElementById('filter_section');
    const studentSelect = document.getElementById('filter_student');
    const currentStudentId = '{{ request("student_id") }}';
    const currentClassId   = '{{ request("class_id") }}';
    const currentSectionId = '{{ request("section_id") }}';

    // On class change: reload sections & students
    classSelect.addEventListener('change', function() {
        const classId = this.value;
        sectionSelect.innerHTML = '<option value="">সকল সেকশন</option>';
        studentSelect.innerHTML = '<option value="">-- ক্লাস নির্বাচন করুন --</option>';
        if (!classId) return;
        // Load sections
        fetch(`/api/sections-by-class?class_id=${classId}`)
            .then(r => r.json())
            .then(sections => {
                sections.forEach(s => {
                    sectionSelect.innerHTML += `<option value="${s.id}">${s.name}</option>`;
                });
            });
        // Load students
        loadStudents(classId, '');
    });

    // On section change: filter students
    sectionSelect.addEventListener('change', function() {
        const classId   = classSelect.value;
        const sectionId = this.value;
        if (!classId) return;
        loadStudents(classId, sectionId);
    });

    function loadStudents(classId, sectionId) {
        let url = `/api/students-by-class?class_id=${classId}`;
        if (sectionId) url += `&section_id=${sectionId}`;
        fetch(url)
            .then(r => r.json())
            .then(students => {
                studentSelect.innerHTML = '<option value="">-- সকল ছাত্র --</option>';
                students.forEach(s => {
                    const sel = currentStudentId == s.id ? 'selected' : '';
                    studentSelect.innerHTML += `<option value="${s.id}" ${sel}>${s.roll_no} - ${s.name}</option>`;
                });
            });
    }

    // Pre-populate on page load if class already selected
    if (currentClassId) {
        loadStudents(currentClassId, currentSectionId);
    }

    // Manual overdue notification trigger
    function runOverdueCheck() {
        const btn = document.getElementById('runOverdueBtn');
        const resultBox = document.getElementById('overdueResult');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>চলছে...';

        fetch('{{ route("admin.payments.run-overdue-check") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            }
        })
        .then(r => r.json())
        .then(data => {
            resultBox.className = 'alert mb-3 ' + (data.success ? 'alert-success' : 'alert-danger');
            resultBox.innerHTML = '<i class="bi bi-' + (data.success ? 'check-circle-fill' : 'x-circle-fill') + ' me-2"></i>'
                + '<strong>' + data.message + '</strong>'
                + (data.output ? '<pre class="mt-2 mb-0 small">' + data.output + '</pre>' : '');
            resultBox.classList.remove('d-none');
        })
        .catch(() => {
            resultBox.className = 'alert alert-danger mb-3';
            resultBox.innerHTML = '<i class="bi bi-x-circle-fill me-2"></i>সার্ভার এরর। আবার চেষ্টা করুন।';
            resultBox.classList.remove('d-none');
        })
        .finally(() => {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-bell-fill me-1"></i>বকেয়া চেক করুন';
        });
    }
</script>
@endpush
