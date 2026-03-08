@extends('layouts.admin')
@section('title', 'দৈনিক কার্যক্রম')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
            <div>
                <h4 class="mb-1 text-dark fw-bold ls-tight">দৈনিক কার্যক্রম</h4>
                <p class="text-muted small mb-0">শিক্ষার্থীদের দৈনন্দিন আমল ও আচরণের ডিজিটাল রেকর্ড</p>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-white border shadow-sm rounded-3" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                    <i class="bi bi-funnel me-1"></i> ফিল্টার
                </button>
                <button class="btn btn-primary shadow-sm rounded-3 px-4" data-bs-toggle="modal" data-bs-target="#addActivityModal">
                    <i class="bi bi-plus-lg me-1"></i> নতুন রেকর্ড
                </button>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 border-start border-success border-4 rounded-3 mb-4"
                role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
                    <div>
                        <h6 class="alert-heading fw-bold mb-0">সফল!</h6>
                        <small>{{ session('success') }}</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Filter Section (Collapsible) -->
        <div class="collapse show mb-4" id="filterCollapse">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-4 bg-white">
                    <form action="{{ route('admin.daily-activities.index') }}" method="GET">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-2">
                                <label class="form-label small text-uppercase text-secondary fw-bold ls-1">শ্রেণি</label>
                                <select name="class_id" id="filter_class_id" class="form-select form-select-sm border-gray-200 rounded-3">
                                    <option value="">সকল শ্রেণি</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                            {{ $class->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-uppercase text-secondary fw-bold ls-1">সেকশন</label>
                                <select name="section_id" id="filter_section_id" class="form-select form-select-sm border-gray-200 rounded-3">
                                    <option value="">সকল সেকশন</option>
                                    @if(isset($sections))
                                        @foreach($sections as $section)
                                            <option value="{{ $section->id }}" {{ request('section_id') == $section->id ? 'selected' : '' }}>
                                                {{ $section->name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-uppercase text-secondary fw-bold ls-1">তারিখ</label>
                                <input type="date" name="date" class="form-control form-control-sm border-gray-200 rounded-3"
                                    value="{{ request('date') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-uppercase text-secondary fw-bold ls-1">ধরন</label>
                                <select name="type" class="form-select form-select-sm border-gray-200 rounded-3">
                                    <option value="">সকল ধরন</option>
                                    <option value="tilawat" {{ request('type') == 'tilawat' ? 'selected' : '' }}>তিলাওয়াত
                                    </option>
                                    <option value="namaz" {{ request('type') == 'namaz' ? 'selected' : '' }}>নামাজ</option>
                                    <option value="adab" {{ request('type') == 'adab' ? 'selected' : '' }}>আদব/আচরণ</option>
                                    <option value="other" {{ request('type') == 'other' ? 'selected' : '' }}>অন্যান্য</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small text-uppercase text-secondary fw-bold ls-1">পেইজ রো</label>
                                <select name="per_page" class="form-select form-select-sm border-gray-200 rounded-3">
                                    @foreach([10, 20, 30, 50, 100, 500, 1000] as $limit)
                                        <option value="{{ $limit }}" {{ request('per_page', 10) == $limit ? 'selected' : '' }}>
                                            {{ $limit }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 text-end">
                                <div class="d-flex gap-2 justify-content-end">
                                    <a href="{{ route('admin.daily-activities.index') }}" class="btn btn-light btn-sm rounded-3 px-3">
                                        রিসেট
                                    </a>
                                    <button type="submit" class="btn btn-primary btn-sm rounded-3 px-3">
                                        খুঁজুন
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Data Table -->
        <!-- Data Table -->
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light border-bottom">
                            <tr>
                                <th class="ps-4 py-3 text-uppercase text-secondary small fw-bold ls-1">শিক্ষার্থী</th>
                                <th class="py-3 text-uppercase text-secondary small fw-bold ls-1">ক্লাস ইনফো</th>
                                <th class="py-3 text-uppercase text-secondary small fw-bold ls-1">কার্যক্রম</th>
                                <th class="py-3 text-uppercase text-secondary small fw-bold ls-1">বিস্তারিত</th>
                                <th class="py-3 text-uppercase text-secondary small fw-bold ls-1">মূল্যায়ন</th>
                                <th class="py-3 text-uppercase text-secondary small fw-bold ls-1">তারিখ</th>
                                <th class="text-end pe-4 py-3 text-uppercase text-secondary small fw-bold ls-1">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($activities as $a)
                                @php
                                    $types = [
                                        'tilawat' => ['icon' => 'book', 'label' => 'তিলাওয়াত', 'color' => 'success'],
                                        'namaz' => ['icon' => 'moon-stars', 'label' => 'নামাজ', 'color' => 'info'],
                                        'adab' => ['icon' => 'heart', 'label' => 'আদব', 'color' => 'warning'],
                                        'other' => ['icon' => 'asterisk', 'label' => 'অন্যান্য', 'color' => 'secondary']
                                    ];
                                    $ratings = [
                                        'excellent' => ['icon' => 'star-fill', 'label' => 'চমৎকার', 'color' => 'success'],
                                        'good' => ['icon' => 'hand-thumbs-up-fill', 'label' => 'ভালো', 'color' => 'primary'],
                                        'average' => ['icon' => 'circle-half', 'label' => 'মোটামুটি', 'color' => 'warning'],
                                        'poor' => ['icon' => 'exclamation-circle-fill', 'label' => 'দুর্বল', 'color' => 'danger']
                                    ];

                                    $type = $types[$a->type] ?? ['icon' => 'circle', 'label' => $a->type, 'color' => 'secondary'];
                                    $rating = $ratings[$a->rating] ?? ['icon' => 'circle', 'label' => $a->rating, 'color' => 'secondary'];
                                    
                                    // Generate a minimal avatar color based on student ID
                                    $colors = ['primary', 'success', 'danger', 'warning', 'info', 'dark'];
                                    $colorIndex = ($a->student->id ?? 0) % count($colors);
                                    $avatarColor = $colors[$colorIndex];
                                @endphp
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-initial rounded-circle bg-{{ $avatarColor }}-subtle text-{{ $avatarColor }} fw-bold d-flex align-items-center justify-content-center me-3 shadow-sm transition-hover">
                                                {{ substr($a->student->name ?? '?', 0, 1) }}
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold text-dark fs-6">{{ $a->student->name ?? 'অজানা' }}</h6>
                                                <small class="text-muted" style="font-size: 0.75rem;">
                                                    ID: <span class="fw-medium text-dark">{{ $a->student->student_id ?? '-' }}</span> | 
                                                    Roll: <span class="fw-medium text-dark">{{ $a->student->roll_no ?? '-' }}</span>
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold text-dark">{{ $a->student->academicClass->name ?? '-' }}</span>
                                            <small class="text-muted">{{ $a->student->section->name ?? '' }}</small>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <span class="badge bg-{{ $type['color'] }}-subtle text-{{ $type['color'] }} rounded-pill px-3 py-2 border border-{{ $type['color'] }}-subtle">
                                            <i class="bi bi-{{ $type['icon'] }} me-1"></i> {{ $type['label'] }}
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        <span class="d-inline-block text-truncate text-secondary" style="max-width: 180px;"
                                            title="{{ $a->detail ?? '' }}">
                                            {{ $a->detail ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="py-3">
                                        <div class="d-flex align-items-center gap-1">
                                            @for($i = 0; $i < 5; $i++)
                                                @if($a->rating == 'excellent' && $i < 5) <i class="bi bi-star-fill text-warning small"></i>
                                                @elseif($a->rating == 'good' && $i < 4) <i class="bi bi-star-fill text-warning small"></i>
                                                @elseif($a->rating == 'average' && $i < 3) <i class="bi bi-star-fill text-warning small"></i>
                                                @elseif($a->rating == 'poor' && $i < 2) <i class="bi bi-star-fill text-warning small"></i>
                                                @else <i class="bi bi-star text-muted small opacity-25"></i>
                                                @endif
                                            @endfor
                                            <span class="small ms-1 text-muted">({{ $rating['label'] }})</span>
                                        </div>
                                    </td>
                                    <td class="py-3">
                                        <span class="text-dark fw-medium">{{ $a->date->format('d M, Y') }}</span>
                                    </td>
                                    <td class="text-end pe-4 py-3">
                                        <form action="{{ route('admin.daily-activities.destroy', $a->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-icon btn-light text-danger btn-sm rounded-circle shadow-sm hover-danger"
                                                onclick="return confirm('আপনি কি নিশ্চিত যে এই রেকর্ডটি মুছে ফেলতে চান?')"
                                                title="মুছে ফেলুন" style="width: 32px; height: 32px;">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="empty-state py-5">
                                            <div class="mb-4">
                                                <div class="bg-light rounded-circle d-inline-flex p-5 shadow-inner">
                                                    <i class="bi bi-journal-x text-muted opacity-50 display-4"></i>
                                                </div>
                                            </div>
                                            <h4 class="text-dark fw-bold">কোনো তথ্য পাওয়া যায়নি</h4>
                                            <p class="text-muted mb-4">অনুগ্রহ করে ফিল্টার পরিবর্তন করুন অথবা নতুন রেকর্ড যোগ করুন।</p>
                                            <button class="btn btn-primary px-4 py-2 rounded-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#addActivityModal">
                                                <i class="bi bi-plus-lg me-1"></i> নতুন রেকর্ড যোগ করুন
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($activities->hasPages())
                <div class="card-footer bg-white border-0 py-4 px-4 border-top">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                        <div class="text-muted small">
                            দেখানো হচ্ছে <strong>{{ $activities->firstItem() ?? 0 }}</strong> থেকে <strong>{{ $activities->lastItem() ?? 0 }}</strong> সর্বমোট <strong>{{ $activities->total() }}</strong> টি রেকর্ডের মধ্যে।
                        </div>
                        <div>
                            {{ $activities->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Add Activity Modal - Premium Design -->
    <div class="modal fade" id="addActivityModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <div>
                        <h5 class="modal-title fw-bold text-dark fs-4">নতুন কার্যক্রম যোগ করুন</h5>
                        <p class="text-muted small mb-0">শিক্ষার্থীর দৈনন্দিন পারফরম্যান্স রেকর্ড করুন</p>
                    </div>
                    <button type="button" class="btn-close bg-light rounded-circle p-2" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 pt-3">
                    <form action="{{ route('admin.daily-activities.store') }}" method="POST">
                        @csrf
                        
                        <!-- Section 1: Student Info -->
                        <div class="bg-light rounded-3 p-3 mb-4">
                            <h6 class="text-uppercase text-secondary small fw-bold ls-1 mb-3">শিক্ষার্থী নির্বাচন</h6>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark">শ্রেণি <span class="text-danger">*</span></label>
                                    <select id="modal_class_id" class="form-select form-select-lg border-0 shadow-sm fs-6" required>
                                        <option value="">শ্রেণি নির্বাচন করুন...</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-dark">সেকশন <span class="text-danger">*</span></label>
                                    <select id="modal_section_id" class="form-select form-select-lg border-0 shadow-sm fs-6" required disabled>
                                        <option value="">প্রথমে শ্রেণি নির্বাচন করুন</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label small fw-bold text-dark">শিক্ষার্থী (Roll | Name) <span class="text-danger">*</span></label>
                                    <select name="student_id" id="modal_student_id" class="form-select form-select-lg border-0 shadow-sm fs-6" required disabled>
                                        <option value="">প্রথমে সেকশন নির্বাচন করুন</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Activity Details -->
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">তারিখ <span class="text-danger">*</span></label>
                                <input type="date" name="date" class="form-control hover-shadow" value="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">কার্যক্রমের ধরন <span class="text-danger">*</span></label>
                                <select name="type" class="form-select hover-shadow" required>
                                    <option value="tilawat">📖 তিলাওয়াত (Tilawat)</option>
                                    <option value="namaz">🌙 নামাজ (Salat)</option>
                                    <option value="adab">❤️ আদব/আচরণ (Manners)</option>
                                    <option value="other">✨ অন্যান্য (Other)</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">মূল্যায়ন <span class="text-danger">*</span></label>
                                <div class="d-flex gap-2">
                                    <input type="radio" class="btn-check" name="rating" id="rating_excellent" value="excellent" autocomplete="off">
                                    <label class="btn btn-outline-success flex-fill rounded-3" for="rating_excellent">চমৎকার</label>

                                    <input type="radio" class="btn-check" name="rating" id="rating_good" value="good" autocomplete="off" checked>
                                    <label class="btn btn-outline-primary flex-fill rounded-3" for="rating_good">ভালো</label>

                                    <input type="radio" class="btn-check" name="rating" id="rating_average" value="average" autocomplete="off">
                                    <label class="btn btn-outline-warning flex-fill rounded-3" for="rating_average">মোটামুটি</label>
                                    
                                    <input type="radio" class="btn-check" name="rating" id="rating_poor" value="poor" autocomplete="off">
                                    <label class="btn btn-outline-danger flex-fill rounded-3" for="rating_poor">দুর্বল</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">বিস্তারিত (ঐচ্ছিক)</label>
                                <input type="text" name="detail" class="form-control hover-shadow" placeholder="যেমন: সূরা ফাতিহা">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-dark">শিক্ষকের মন্তব্য (ঐচ্ছিক)</label>
                                <textarea name="teacher_comment" class="form-control hover-shadow" rows="2" placeholder="মন্তব্য লিখুন..."></textarea>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <button type="button" class="btn btn-light px-4 rounded-3" data-bs-dismiss="modal">বাতিল</button>
                            <button type="submit" class="btn btn-primary px-5 rounded-3 fw-bold shadow-sm">
                                সংরক্ষণ করুন
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        :root {
            --bs-border-color-translucent: rgba(0, 0, 0, 0.05);
        }
        
        body {
            background-color: #f8f9fa;
        }

        .ls-tight { letter-spacing: -0.5px; }
        .ls-1 { letter-spacing: 1px; }
        .fs-7 { font-size: 0.75rem; }
        
        .card { transition: all 0.2s ease-in-out; }
        .hover-shadow { transition: box-shadow 0.2s; }
        .hover-shadow:focus { box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1); border-color: #86b7fe; }
        
        .avatar-initial {
            width: 42px; 
            height: 42px; 
            font-size: 1.1rem;
            transition: transform 0.2s;
        }
        .transition-hover:hover { transform: scale(1.05); }

        .btn-white {
            background-color: #fff;
            border-color: #e2e8f0;
            color: #475569;
        }
        .btn-white:hover {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: #1e293b;
        }

        .hover-danger:hover {
            background-color: #fee2e2 !important;
            color: #dc2626 !important;
            transform: rotate(5deg);
        }

        .table-hover tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Select2 Customization to match theme */
        .select2-container--bootstrap-5 .select2-selection {
            border-color: #dee2e6;
            padding: 0.5rem 0.75rem;
            min-height: 48px; /* Match form-select-lg */
            border-radius: 0.5rem; /* rounded-3 */
        }
        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            line-height: 28px;
            color: #212529;
        }
    </style>


@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Select2 when modal is shown
        $('#addActivityModal').on('shown.bs.modal', function () {
            $('#modal_student_id').select2({
                dropdownParent: $('#addActivityModal'),
                width: '100%',
                theme: 'bootstrap-5',
                placeholder: "নাম বা রোল দিয়ে খুঁজুন...",
                allowClear: true,
                language: {
                    noResults: function() { return "কোনো ফলাফল পাওয়া যায়নি"; }
                }
            });
        });

        // Toggle Filter Arrow
        const filterCollapse = document.getElementById('filterCollapse');
        if(filterCollapse) {
            filterCollapse.addEventListener('shown.bs.collapse', function () {
                document.querySelector('[data-bs-target="#filterCollapse"] .bi-chevron-down').classList.remove('bi-chevron-down');
                document.querySelector('[data-bs-target="#filterCollapse"] i:last-child').classList.add('bi-chevron-up');
            });
            filterCollapse.addEventListener('hidden.bs.collapse', function () {
                document.querySelector('[data-bs-target="#filterCollapse"] .bi-chevron-up').classList.remove('bi-chevron-up');
                document.querySelector('[data-bs-target="#filterCollapse"] i:last-child').classList.add('bi-chevron-down');
            });
        }

        // Filter Logic (Dependent Dropdowns)
        const filterClass = document.getElementById('filter_class_id');
        const filterSection = document.getElementById('filter_section_id');

        if(filterClass && filterSection) {
            filterClass.addEventListener('change', function() {
                const classId = this.value;
                filterSection.innerHTML = '<option value="">লোডিং...</option>';
                filterSection.disabled = true;

                if (classId) {
                    fetch(`{{ route('api.get-sections', '') }}/${classId}`)
                        .then(response => response.json())
                        .then(data => {
                            filterSection.innerHTML = '<option value="">সকল সেকশন</option>';
                            data.forEach(section => {
                                filterSection.innerHTML += `<option value="${section.id}">${section.name}</option>`;
                            });
                            filterSection.disabled = false;
                        });
                } else {
                    filterSection.innerHTML = '<option value="">সকল সেকশন</option>';
                    filterSection.disabled = false;
                }
            });
        }

        // Modal Logic (Dependent Dropdowns)
        const modalClass = document.getElementById('modal_class_id');
        const modalSection = document.getElementById('modal_section_id');
        const modalStudent = document.getElementById('modal_student_id');

        if(modalClass) {
            modalClass.addEventListener('change', function() {
                const classId = this.value;
                modalSection.innerHTML = '<option value="">লোডিং...</option>';
                modalSection.disabled = true;
                
                // Reset Student Dropdown
                $(modalStudent).empty().append('<option value="">প্রথমে সেকশন নির্বাচন করুন</option>').trigger('change');
                modalStudent.disabled = true;

                if (classId) {
                    fetch(`{{ route('api.get-sections', '') }}/${classId}`)
                        .then(response => response.json())
                        .then(data => {
                            modalSection.innerHTML = '<option value="">সেকশন নির্বাচন করুন...</option>';
                            data.forEach(section => {
                                modalSection.innerHTML += `<option value="${section.id}">${section.name}</option>`;
                            });
                            modalSection.disabled = false;
                        });
                } else {
                    modalSection.innerHTML = '<option value="">প্রথমে শ্রেণি নির্বাচন করুন</option>';
                }
            });
        }

        if(modalSection) {
            modalSection.addEventListener('change', function() {
                const classId = modalClass.value;
                const sectionId = this.value;
                
                // Reset Student Dropdown
                $(modalStudent).empty().append('<option value="">লোডিং...</option>').trigger('change');
                modalStudent.disabled = true;

                if (classId && sectionId) {
                    fetch(`{{ route('api.get-students', ['class_id' => ':class_id', 'section_id' => ':section_id']) }}`
                        .replace(':class_id', classId)
                        .replace(':section_id', sectionId))
                        .then(response => response.json())
                        .then(data => {
                            $(modalStudent).empty().append('<option value="">শিক্ষার্থী নির্বাচন করুন...</option>');
                            
                            data.forEach(student => {
                                const option = new Option(`[${student.roll_no}] ${student.name}`, student.id, false, false);
                                $(modalStudent).append(option);
                            });
                            
                            $(modalStudent).trigger('change');
                            modalStudent.disabled = false;
                        });
                } else {
                    $(modalStudent).empty().append('<option value="">প্রথমে সেকশন নির্বাচন করুন</option>').trigger('change');
                }
            });
        }
    });
</script>
@endpush