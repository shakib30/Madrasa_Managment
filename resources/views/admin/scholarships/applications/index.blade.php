@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0 text-primary fw-bold"><i class="bi bi-file-earmark-text me-2"></i> বৃত্তির আবেদনসমূহ</h4>
                <p class="text-muted small mb-0">অপেক্ষমান আবেদনগুলো পর্যালোচনা করুন</p>
            </div>
            <a href="{{ route('admin.scholarships.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> ফিরে যান
            </a>
        </div>

        <!-- Statistics Dashboard -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">মোট আবেদন</h6>
                        <h2 class="mb-0">{{ $totalApplications }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-dark border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">অপেক্ষমান</h6>
                        <h2 class="mb-0">{{ $pendingApplications }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">অনুমোদিত</h6>
                        <h2 class="mb-0">{{ $approvedApplications }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-dark border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">মোট চাহিদা</h6>
                        <h2 class="mb-0">৳{{ number_format($totalRequestedAmount) }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Options -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-secondary"><i class="bi bi-funnel me-2"></i>ফিল্টার অপশন</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.scholarship-applications.index') }}" method="GET">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label small text-uppercase text-muted fw-bold">শিক্ষার্থী খুঁজুন</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="bi bi-search"></i></span>
                                <input type="text" name="search" class="form-control border-start-0 ps-0"
                                    placeholder="নাম বা রোল নম্বর..." value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-uppercase text-muted fw-bold">শ্রেণি (Class)</label>
                            <select name="class_id" class="form-select">
                                <option value="">সকল শ্রেণি</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>
                                        {{ $c->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small text-uppercase text-muted fw-bold">সেকশন</label>
                            <select name="section_id" class="form-select">
                                <option value="">সকল</option>
                                @foreach($sections as $s)
                                    <option value="{{ $s->id }}" {{ request('section_id') == $s->id ? 'selected' : '' }}>
                                        {{ $s->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small text-uppercase text-muted fw-bold">বৃত্তির ধরন</label>
                            <select name="scholarship_id" class="form-select">
                                <option value="">সকল</option>
                                @foreach($scholarships as $s)
                                    <option value="{{ $s->id }}" {{ request('scholarship_id') == $s->id ? 'selected' : '' }}>
                                        {{ $s->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small text-uppercase text-muted fw-bold">স্ট্যাটাস</label>
                            <select name="status" class="form-select">
                                <option value="">সকল</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>অপেক্ষমান
                                </option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>অনুমোদিত
                                </option>
                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>প্রত্যাখ্যাত
                                </option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label small text-uppercase text-muted fw-bold">পেইজ রো</label>
                            <select name="per_page" class="form-select">
                                @foreach([10, 20, 30, 50, 100, 500, 1000] as $limit)
                                    <option value="{{ $limit }}" {{ request('per_page', 10) == $limit ? 'selected' : '' }}>
                                        {{ $limit }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 text-end mt-4">
                            <a href="{{ route('admin.scholarship-applications.index') }}"
                                class="btn btn-light text-muted border me-2">
                                <i class="bi bi-arrow-counterclockwise me-1"></i> রিস সেট
                            </a>
                            <button type="submit" class="btn btn-primary px-4 fw-bold shadow-sm">
                                <i class="bi bi-funnel-fill me-1"></i> ফিল্টার প্রয়োগ করুন
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-muted">
                            <tr>
                                <th class="ps-4">শিক্ষার্থী</th>
                                <th>বৃত্তির ধরন</th>
                                <th>পরিমাণ (চাহিদা)</th>
                                <th>কারণ</th>
                                <th>স্ট্যাটাস</th>
                                <th>তারিখ</th>
                                <th class="text-end pe-4">অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($applications as $app)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary bg-opacity-10 text-primary rounded-circle me-2 d-flex align-items-center justify-content-center"
                                                style="width: 35px; height: 35px;">
                                                <span class="fw-bold">{{ substr($app->student->name ?? '?', 0, 1) }}</span>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold">{{ $app->student->name ?? 'অজানা' }}</h6>
                                                <div class="small text-muted">
                                                    Roll: {{ $app->student->roll_no ?? '-' }}
                                                    @if(isset($app->student->academicClass))
                                                        | Class: {{ $app->student->academicClass->name }}
                                                    @endif
                                                    @if(isset($app->student->section))
                                                        - {{ $app->student->section->name }}
                                                    @endif
                                                </div>
                                                @if(isset($app->student->guardian))
                                                    <div class="small mt-1 border-top pt-1">
                                                        <i class="bi bi-person text-secondary"></i>
                                                        {{ $app->student->guardian->name }} <br>
                                                        <a href="tel:{{ $app->student->guardian->phone }}"
                                                            class="text-decoration-none fw-bold text-success">
                                                            <i class="bi bi-telephone-fill"></i>
                                                            {{ $app->student->guardian->phone }}
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($app->scholarship)
                                            <span class="badge bg-light text-dark border">{{ $app->scholarship->name }}</span>
                                        @else
                                            <span class="badge bg-secondary">সাধারণ সাহায্য</span>
                                        @endif
                                    </td>
                                    <td class="fw-bold text-dark">
                                        {{ $app->amount_requested ? '৳' . number_format($app->amount_requested) : '-' }}
                                    </td>
                                    <td>
                                        <span class="d-inline-block text-truncate" style="max-width: 150px;"
                                            title="{{ $app->reason }}">
                                            {{ $app->reason }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($app->status == 'pending')
                                            <span class="badge bg-warning text-dark">অপেক্ষমান</span>
                                        @elseif($app->status == 'approved')
                                            <span class="badge bg-success">অনুমোদিত</span>
                                        @else
                                            <span class="badge bg-danger">প্রত্যাখ্যাত</span>
                                        @endif
                                    </td>
                                    <td class="text-muted small">{{ $app->created_at->format('d M, Y') }}</td>
                                    <td class="text-end pe-4">
                                        <button class="btn btn-sm btn-outline-primary" onclick="viewApplication({{ $app }})">
                                            <i class="bi bi-eye"></i> দেখুন
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        কোনো আবেদন পাওয়া যায়নি
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($applications->hasPages())
                    <div class="d-flex justify-content-between align-items-center p-3 border-top">
                        <div class="text-muted small">
                            দেখানো হচ্ছে <strong>{{ $applications->firstItem() ?? 0 }}</strong> থেকে
                            <strong>{{ $applications->lastItem() ?? 0 }}</strong> সর্বমোট
                            <strong>{{ $applications->total() }}</strong> টি অ্যাপ্লিকেশনের মধ্যে।
                        </div>
                        <div>
                            {{ $applications->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- View/Action Modal -->
        <div class="modal fade" id="applicationModal" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <form id="actionForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-content">
                        <div class="modal-header border-0">
                            <h5 class="modal-title fw-bold">আবেদনের বিস্তারিত</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <h6 class="text-muted small text-uppercase">শিক্ষার্থী তথ্য</h6>
                                    <p class="fw-bold mb-0" id="modal_student_name"></p>
                                    <small class="text-muted" id="modal_student_roll"></small>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted small text-uppercase">আবেদনের তারিখ</h6>
                                    <p class="fw-bold mb-0" id="modal_date"></p>
                                </div>
                                <div class="col-12">
                                    <h6 class="text-muted small text-uppercase">বৃত্তির ধরন</h6>
                                    <p class="fw-bold mb-0" id="modal_scholarship"></p>
                                </div>
                                <div class="col-12">
                                    <h6 class="text-muted small text-uppercase">আবেদনের কারণ</h6>
                                    <div class="p-3 bg-light rounded border" id="modal_reason"></div>
                                </div>

                                <!-- Documents Section -->
                                <div class="col-12" id="modal_documents_section" style="display: none;">
                                    <h6 class="text-muted small text-uppercase">সংযুক্ত কাগজপত্র</h6>
                                    <div class="d-flex flex-wrap gap-2" id="modal_documents_container">
                                        <!-- Documents will be loaded here -->
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <h6 class="text-muted small text-uppercase">চাহিদা (টাকা)</h6>
                                    <p class="fw-bold text-primary fs-5 mb-0" id="modal_amount"></p>
                                </div>
                            </div>

                            <hr class="my-4">

                            <h6 class="fw-bold text-primary mb-3">অ্যাডমিন অ্যাকশন</h6>
                            <div class="mb-3">
                                <label class="form-label">স্ট্যাটাস পরিবর্তন করুন</label>
                                <select name="status" class="form-select" required>
                                    <option value="pending">অপেক্ষমান (Pending)</option>
                                    <option value="approved">অনুমোদন করুন (Approve)</option>
                                    <option value="rejected">বাতিল করুন (Reject)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">মন্তব্য (অ্যাডমিন)</label>
                                <textarea name="admin_remark" class="form-control" rows="2"
                                    placeholder="কোনো মন্তব্য থাকলে লিখুন..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">বন্ধ করুন</button>
                            <button type="submit" class="btn btn-primary">আপডেট করুন</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function viewApplication(app) {
                document.getElementById('actionForm').action = `/admin/scholarship-applications/${app.id}`;

                // Populate Data
                document.getElementById('modal_student_name').innerText = app.student ? app.student.name : 'Unknown';
                document.getElementById('modal_student_roll').innerText = app.student ? 'Roll: ' + app.student.roll_no : '';

                // Guardian Info
                const guardianInfo = document.getElementById('modal_guardian_info');
                if (app.student && app.student.guardian) {
                    guardianInfo.innerHTML = `
                                        <div class="d-flex align-items-center mt-2 p-2 border rounded bg-light">
                                            <div class="me-3">
                                                <i class="bi bi-person-bounding-box fs-3 text-secondary"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">${app.student.guardian.name}</div>
                                                <a href="tel:${app.student.guardian.phone}" class="text-decoration-none fw-bold text-success small">
                                                    <i class="bi bi-telephone-fill me-1"></i> Call Guardian: ${app.student.guardian.phone}
                                                </a>
                                            </div>
                                        </div>
                                     `;
                } else {
                    guardianInfo.innerHTML = '<span class="text-muted small">অভিভাবকের তথ্য পাওয়া যায়নি</span>';
                }
                document.getElementById('modal_date').innerText = new Date(app.created_at).toLocaleDateString();
                document.getElementById('modal_scholarship').innerText = app.scholarship ? app.scholarship.name : 'General Aid';
                document.getElementById('modal_reason').innerText = app.reason;
                document.getElementById('modal_amount').innerText = app.amount_requested ? '৳' + app.amount_requested : 'উল্লেখ করা হয়নি';

                // Documents
                const docSection = document.getElementById('modal_documents_section');
                const docContainer = document.getElementById('modal_documents_container');
                docContainer.innerHTML = '';

                if (app.documents && app.documents.length > 0) {
                    docSection.style.display = 'block';
                    // Parse if string (just in case, though blade json_encode should handle it as object if casted)
                    // But passing json_encode($app) usually keeps properties as they are.
                    // If it comes as a string, parse it.
                    let docs = app.documents;
                    if (typeof docs === 'string') {
                        try {
                            docs = JSON.parse(docs);
                        } catch (e) { docs = []; }
                    }

                    docs.forEach(docPath => {
                        // Logic to handle path
                        // Stored: scholarship_docs/filename.jpg
                        // Expected URL: /storage/scholarship_docs/filename.jpg

                        let cleanPath = docPath.replace(/^public\//, '');
                        if (cleanPath.startsWith('/')) cleanPath = cleanPath.substring(1);

                        // If path already contains storage/, just ensure it starts with /
                        let url = '';
                        if (cleanPath.startsWith('storage/')) {
                            url = '/' + cleanPath;
                        } else {
                            url = `/storage/${cleanPath}`;
                        }

                        const isImage = docPath.match(/\.(jpeg|jpg|gif|png|webp)$/i) != null;

                        const link = document.createElement('a');
                        link.href = url;
                        link.target = '_blank';
                        link.className = 'text-decoration-none';

                        if (isImage) {
                            const img = document.createElement('img');
                            img.src = url;
                            img.className = 'img-thumbnail';
                            img.style.width = '80px';
                            img.style.height = '80px';
                            img.style.objectFit = 'cover';
                            link.appendChild(img);
                        } else {
                            const div = document.createElement('div');
                            div.className = 'border rounded d-flex align-items-center justify-content-center bg-light text-secondary';
                            div.style.width = '80px';
                            div.style.height = '80px';
                            div.innerHTML = '<i class="bi bi-file-earmark-text fs-3"></i>';
                            link.appendChild(div);
                        }

                        docContainer.appendChild(link);
                    });
                } else {
                    docSection.style.display = 'none';
                }

                // Select Status
                document.querySelector(`select[name="status"]`).value = app.status;
                document.querySelector(`textarea[name="admin_remark"]`).value = app.admin_remark || '';

                new bootstrap.Modal(document.getElementById('applicationModal')).show();
            }
        </script>
@endsection