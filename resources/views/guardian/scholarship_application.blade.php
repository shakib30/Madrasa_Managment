@extends('layouts.guardian')

@section('content')
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="fw-bold text-dark mb-1">বৃত্তির আবেদন ও ইতিহাস</h4>
                <p class="text-muted small mb-0">আপনার সন্তানের জন্য বৃত্তির আবেদন করুন এবং পূর্ববর্তী আবেদনের অবস্থা দেখুন</p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Column: Application History -->
            <div class="col-lg-12">
                <div class="card border-0 shadow-sm overflow-hidden h-100">
                    <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-clock-history text-primary me-2"></i> আবেদনের ইতিহাস</h6>
                        <span class="badge bg-light text-dark border">{{ $applications->count() }} টি আবেদন</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light text-muted small text-uppercase">
                                    <tr>
                                        <th class="ps-4 py-3">শিক্ষার্থী</th>
                                        <th class="py-3">বৃত্তির তথ্য</th>
                                        <th class="py-3">তারিখ</th>
                                        <th class="py-3 text-center">স্ট্যাটাস</th>
                                        <th class="py-3">মন্তব্য</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($applications as $app)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm bg-light rounded-circle text-primary d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                                        <i class="bi bi-person"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-bold text-dark">{{ $app->student->name }}</div>
                                                        <div class="text-muted small">রোল: {{ $app->student->roll_no }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if($app->scholarship)
                                                    <div class="fw-medium text-dark">{{ $app->scholarship->name }}</div>
                                                    @if($app->scholarship->discount_percent > 0)
                                                        <div class="small text-success">{{ $app->scholarship->discount_percent }}% ছাড়</div>
                                                    @endif
                                                @else
                                                    <div class="fw-medium text-dark">সাধারণ সহযোগিতা</div>
                                                    <div class="small text-muted">General Aid</div>
                                                @endif
                                                @if($app->amount_requested > 0)
                                                    <div class="small text-muted mt-1">চাহিদা: ৳{{ number_format($app->amount_requested) }}</div>
                                                @endif
                                            </td>
                                            <td class="text-muted small">
                                                <i class="bi bi-calendar-event me-1"></i> {{ $app->created_at->format('d M, Y') }}
                                            </td>
                                            <td class="text-center">
                                                @if($app->status == 'pending')
                                                    <span class="badge rounded-pill bg-warning text-dark border border-warning bg-opacity-25 px-3 py-2">
                                                        <i class="bi bi-hourglass-split me-1"></i> অপেক্ষমান
                                                    </span>
                                                @elseif($app->status == 'approved')
                                                    <span class="badge rounded-pill bg-success text-success border border-success bg-opacity-10 px-3 py-2">
                                                        <i class="bi bi-check-circle-fill me-1"></i> অনুমোদিত
                                                    </span>
                                                @else
                                                    <span class="badge rounded-pill bg-danger text-danger border border-danger bg-opacity-10 px-3 py-2">
                                                        <i class="bi bi-x-circle-fill me-1"></i> বাতিল
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($app->admin_remark)
                                                    <div class="d-flex align-items-start text-muted small">
                                                        <i class="bi bi-chat-quote-fill me-2 mt-1 text-secondary opacity-50"></i>
                                                        <span class="fst-italic">"{{ $app->admin_remark }}"</span>
                                                    </div>
                                                @else
                                                    <span class="text-muted small">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-5">
                                                <div class="py-4">
                                                    <div class="mb-3">
                                                        <i class="bi bi-inbox text-secondary opacity-25" style="font-size: 3rem;"></i>
                                                    </div>
                                                    <h6 class="text-muted fw-normal">কোনো পূর্ববর্তী আবেদন পাওয়া যায়নি</h6>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- New Application Form -->
            <div class="col-lg-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 border-bottom">
                        <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-pencil-square me-2"></i> নতুন আবেদন করুন</h5>
                    </div>
                    <div class="card-body p-4">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show border-0 border-start border-success border-5 shadow-sm" role="alert">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-check-circle-fill text-success fs-4 me-3"></i>
                                    <div>
                                        <h6 class="fw-bold mb-1">সফলভাবে জমা হয়েছে!</h6>
                                        <div class="small">{{ session('success') }}</div>
                                    </div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('guardian.scholarship.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-secondary small text-uppercase">শিক্ষার্থী নির্বাচন <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-person"></i></span>
                                        <select name="student_id" class="form-select border-start-0 ps-0" required>
                                            <option value="">তালিকায় থাকা শিক্ষার্থী...</option>
                                            @foreach($students as $student)
                                                <option value="{{ $student->id }}">{{ $student->name }} (Roll: {{ $student->roll_no }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-secondary small text-uppercase">বৃত্তির ধরন</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-award"></i></span>
                                        <select name="scholarship_id" class="form-select border-start-0 ps-0">
                                            <option value="">সাধারণ আর্থিক সহযোগিতা (General Aid)</option>
                                            @foreach($scholarships as $scholarship)
                                                <option value="{{ $scholarship->id }}">{{ $scholarship->name }} @if($scholarship->discount_percent > 0) ({{ $scholarship->discount_percent }}% ছাড়) @endif</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-semibold text-secondary small text-uppercase">আবেদনের কারণ ও বিস্তারিত <span class="text-danger">*</span></label>
                                    <textarea name="reason" class="form-control" rows="4" required placeholder="যথাযথ কারণ উল্লেখ করে বিস্তারিত লিখুন..."></textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-secondary small text-uppercase">প্রয়োজনীয় টাকার পরিমাণ (ঐচ্ছিক)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 fw-bold">৳</span>
                                        <input type="number" name="amount_requested" class="form-control border-start-0 ps-0" placeholder="0.00">
                                    </div>
                                    <div class="form-text small"><i class="bi bi-info-circle me-1"></i> নির্দিষ্ট পরিমাণ টাকার প্রয়োজন হলে উল্লেখ করুন।</div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-secondary small text-uppercase">সংযুক্ত কাগজপত্র (ঐচ্ছিক)</label>
                                    
                                    <div class="d-flex gap-2 mb-2">
                                        <input type="file" id="docInput" class="d-none" multiple onchange="handleFileSelect(this)">
                                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="document.getElementById('docInput').click()">
                                            <i class="bi bi-plus-circle me-1"></i> ফাইল যুক্ত করুন
                                        </button>
                                        <span class="text-muted small align-self-center fst-italic position-absolute start-0 mt-5 ms-3" id="fileCountInfo"></span>
                                    </div>
                                    
                                    <!-- Hidden input for actual form submission, will be updated by JS -->
                                    <input type="file" name="documents[]" id="finalDocInput" class="d-none" multiple>

                                    <div id="previewContainer" class="d-flex flex-wrap gap-2 mt-2">
                                        <!-- Previews will differ here -->
                                    </div>

                                    <div class="form-text small mt-2"><i class="bi bi-file-earmark-arrow-up me-1"></i> আয়ের সনদ বা প্রামাণ্য দলিল (PDF/Image)</div>
                                </div>

                                <script>
                                    const dt = new DataTransfer();
                                    
                                    function handleFileSelect(input) {
                                        for (let i = 0; i < input.files.length; i++) {
                                            const file = input.files[i];
                                            // Check if file already exists
                                            let exists = false;
                                            for(let j=0; j<dt.files.length; j++){
                                                if(dt.files[j].name === file.name && dt.files[j].size === file.size){
                                                    exists = true;
                                                    break;
                                                }
                                            }
                                            if(!exists){
                                                dt.items.add(file);
                                            }
                                        }
                                        input.value = ''; // Reset input to allow selecting same file again if needed
                                        updatePreviews();
                                    }

                                    function removeFile(index) {
                                        dt.items.remove(index);
                                        updatePreviews();
                                    }

                                    function updatePreviews() {
                                        const container = document.getElementById('previewContainer');
                                        const finalInput = document.getElementById('finalDocInput');
                                        
                                        container.innerHTML = '';
                                        finalInput.files = dt.files;

                                        for (let i = 0; i < dt.files.length; i++) {
                                            const file = dt.files[i];
                                            const isImage = file.type.startsWith('image/');
                                            
                                            const div = document.createElement('div');
                                            div.className = 'position-relative border rounded p-2 bg-light d-flex align-items-center gap-2';
                                            div.style.width = 'fit-content';
                                            div.style.maxWidth = '100%';

                                            let iconHtml = '<i class="bi bi-file-earmark-text text-secondary fs-4"></i>';
                                            if (isImage) {
                                                const url = URL.createObjectURL(file);
                                                iconHtml = `<img src="${url}" class="rounded" style="width: 30px; height: 30px; object-fit: cover;">`;
                                            }

                                            div.innerHTML = `
                                                ${iconHtml}
                                                <div class="overflow-hidden" style="max-width: 150px;">
                                                    <div class="text-truncate small fw-bold" title="${file.name}">${file.name}</div>
                                                    <div class="text-muted" style="font-size: 0.7rem;">${(file.size / 1024).toFixed(0)} KB</div>
                                                </div>
                                                <button type="button" class="btn btn-link text-danger p-0 ms-1" onclick="removeFile(${i})">
                                                    <i class="bi bi-x-circle-fill"></i>
                                                </button>
                                            `;
                                            container.appendChild(div);
                                        }
                                    }
                                </script>
                                
                                <div class="col-12 mt-4 text-end">
                                    <button type="submit" class="btn btn-primary px-5 py-2 fw-bold shadow-sm">
                                        <i class="bi bi-send-fill me-2"></i> আবেদন জমা দিন
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection