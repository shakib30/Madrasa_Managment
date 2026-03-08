@extends('layouts.admin')
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><i class="bi bi-mortarboard text-primary"></i> অনলাইন ভর্তি আবেদন</h4>
            <div>
                <span class="badge bg-warning fs-6">অপেক্ষমান: {{ $stats['pending'] }}</span>
                <span class="badge bg-success fs-6">অনুমোদিত: {{ $stats['approved'] }}</span>
                <span class="badge bg-danger fs-6">প্রত্যাখ্যাত: {{ $stats['rejected'] }}</span>
            </div>
        </div>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button"
        class="btn-close" data-bs-dismiss="alert"></button></div>@endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button"
        class="btn-close" data-bs-dismiss="alert"></button></div>@endif

        {{-- Filter Section --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body bg-light rounded">
                <form action="{{ route('admin.online-admissions.index') }}" method="GET" class="row g-3">
                    {{-- Class Filter --}}
                    <div class="col-md-2">
                        <select name="class" class="form-select">
                            <option value="">সকল ক্লাস</option>
                            @foreach($classes as $cls)
                                <option value="{{ $cls }}" {{ request('class') == $cls ? 'selected' : '' }}>{{ $cls }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Status Filter --}}
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">সকল স্ট্যাটাস</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>অপেক্ষমান (Pending)
                            </option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>অনুমোদিত
                                (Approved)</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>প্রত্যাখ্যাত
                                (Rejected)</option>
                            <option value="admitted" {{ request('status') == 'admitted' ? 'selected' : '' }}>ভর্তিকৃত
                                (Admitted)</option>
                        </select>
                    </div>

                    {{-- Payment Status Filter --}}
                    <div class="col-md-2">
                        <select name="payment_status" class="form-select">
                            <option value="">পেমেন্ট স্ট্যাটাস</option>
                            <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>পরিশোধিত (Paid)
                            </option>
                            <option value="unpaid" {{ request('payment_status') == 'unpaid' ? 'selected' : '' }}>অপরিশোধিত
                                (Unpaid)</option>
                        </select>
                    </div>

                    {{-- Date Range --}}
                    <div class="col-md-2">
                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}"
                            placeholder="From Date" title="শুরুর তারিখ">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}"
                            placeholder="To Date" title="শেষের তারিখ">
                    </div>

                    {{-- Search & Submit --}}
                    <div class="col-md-2">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Search..."
                                value="{{ request('search') }}">
                            <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
                            <a href="{{ route('admin.online-admissions.index') }}" class="btn btn-secondary"
                                title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom bg-light">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="bulk_select_all">
                        <label class="form-check-label" for="bulk_select_all">ফিল্টার রেজাল্ট থেকে সব সিলেক্ট</label>
                    </div>
                    <button type="button" class="btn btn-warning btn-sm" id="bulk_notify_btn" data-bs-toggle="modal"
                        data-bs-target="#bulkNotifyModal" disabled>
                        <i class="bi bi-bell"></i> বাল্ক নোটিফিকেশন পাঠান
                    </button>
                </div>
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 45px;">
                                <input type="checkbox" id="bulk_select_header" class="form-check-input">
                            </th>
                            <th>ট্র্যাকিং</th>
                            <th>নাম</th>
                            <th>পিতা</th>
                            <th>ফোন</th>
                            <th>পেমেন্ট</th>
                            <th>ক্লাস</th>
                            <th>স্ট্যাটাস</th>
                            <th>তারিখ</th>
                            <th>অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($admissions as $a)
                            <tr>
                                <td>
                                    @if($a->status != 'rejected')
                                        <input type="checkbox" class="form-check-input bulk-item" value="{{ $a->id }}">
                                    @endif
                                </td>
                                <td><code>{{ $a->tracking_no }}</code></td>
                                <td>{{ $a->name }}</td>
                                <td>{{ $a->father_name }}</td>
                                <td>{{ $a->phone }}</td>
                                <td>
                                    @if($a->payment_method)
                                        <span class="badge bg-info text-dark">{{ ucfirst($a->payment_method) }}</span>
                                        <div class="small text-muted" style="font-size: 0.8em;">Trx: {{ $a->transaction_id }}</div>
                                        <div class="small text-muted" style="font-size: 0.8em;">{{ $a->payment_amount }} TK</div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $a->desired_class }}</td>
                                <td>
                                    @if($a->is_admitted)<span class="badge bg-primary">ভর্তিকৃত</span>
                                    @elseif($a->status == 'pending')<span class="badge bg-warning">অপেক্ষমান</span>
                                    @elseif($a->status == 'approved')<span class="badge bg-success">অনুমোদিত</span>
                                    @else<span class="badge bg-danger">প্রত্যাখ্যাত</span>@endif
                                </td>
                                <td>{{ $a->created_at->format('d M, Y') }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        {{-- View Details Button --}}
                                        <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#detailsModal{{ $a->id }}" title="বিস্তারিত দেখুন">
                                            <i class="bi bi-eye"></i>
                                        </button>

                                        {{-- Exam Result Button --}}
                                        <button type="button" class="btn btn-outline-info btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#examModal{{ $a->id }}" title="ভর্তি পরীক্ষার ফলাফল">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>

                                        {{-- Confirm Admission Button --}}
                                        @if($a->status == 'approved' && !$a->is_admitted)
                                            <button type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#confirmModal{{ $a->id }}" title="ভর্তি নিশ্চিত করুন">
                                                <i class="bi bi-person-check-fill"></i>
                                            </button>
                                        @endif

                                        <form action="{{ route('admin.online-admissions.update-status', $a->id) }}"
                                            method="POST" class="d-inline">@csrf @method('PUT')
                                            <input type="hidden" name="status" value="rejected">
                                            <button class="btn btn-outline-danger btn-sm" title="প্রত্যাখ্যান"
                                                onclick="return confirm('আপনি কি নিশ্চিত?')"><i class="bi bi-x"></i></button>
                                        </form>
                                        <form action="{{ route('admin.online-admissions.destroy', $a->id) }}" method="POST"
                                            class="d-inline">@csrf @method('DELETE')
                                            <button class="btn btn-outline-secondary btn-sm"
                                                onclick="return confirm('স্থায়ীভাবে ডিলিট করতে চান?')"><i
                                                    class="bi bi-trash"></i></button>
                                        </form>
                                        @if($a->status != 'rejected')
                                            <button type="button" class="btn btn-outline-warning btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#notifyModal{{ $a->id }}" title="মেসেজ পাঠান">
                                                <i class="bi bi-bell"></i>
                                            </button>
                                        @endif
                                    </div>

                                    <!-- Details Modal -->
                                    <div class="modal fade" id="detailsModal{{ $a->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">আবেদনের বিস্তারিত: {{ $a->name }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <p class="mb-1"><strong>ট্র্যাকিং নম্বর:</strong> {{ $a->tracking_no }}</p>
                                                            @if($a->father_name) <p class="mb-1"><strong>পিতার নাম:</strong> {{ $a->father_name }}</p> @endif
                                                            @if($a->mother_name) <p class="mb-1"><strong>মাতার নাম:</strong> {{ $a->mother_name }}</p> @endif
                                                            @if($a->dob) <p class="mb-1"><strong>জন্ম তারিখ:</strong> {{ $a->dob->format('d M, Y') }}</p> @endif
                                                            <p class="mb-1"><strong>মোবাইল:</strong> {{ $a->phone }}</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            @if($a->email) <p class="mb-1"><strong>ইমেইল:</strong> {{ $a->email }}</p> @endif
                                                            @if($a->address) <p class="mb-1"><strong>ঠিকানা:</strong> {{ $a->address }}</p> @endif
                                                            @if($a->previous_school) <p class="mb-1"><strong>পূর্ববর্তী স্কুল:</strong> {{ $a->previous_school }}</p> @endif
                                                            <p class="mb-1"><strong>আবেদনের তারিখ:</strong> {{ $a->created_at->format('d M, Y h:i A') }}</p>
                                                        </div>
                                                    </div>
                                                    <hr>
                                                    <h6 class="fw-bold text-primary">অন্যান্য তথ্য (Custom Fields)</h6>
                                                    <div class="row">
                                                        @if(!empty($a->custom_values) && is_array($a->custom_values))
                                                            @foreach($a->custom_values as $label => $value)
                                                                <div class="col-md-6 mb-2">
                                                                    <strong>{{ $label }}:</strong>
                                                                    <span class="text-muted d-block mt-1">
                                                                        @if(is_string($value) && \Illuminate\Support\Str::contains(strtolower($value), ['.jpg', '.jpeg', '.png', '.gif', '.webp']))
                                                                            <a href="{{ Storage::url($value) }}" target="_blank">
                                                                                <img src="{{ Storage::url($value) }}" class="img-thumbnail" style="height: 60px; object-fit: contain;" alt="{{ $label }}">
                                                                            </a>
                                                                        @elseif(is_string($value) && \Illuminate\Support\Str::contains($value, ['admissions/docs/', 'students/']))
                                                                            <a href="{{ Storage::url($value) }}" target="_blank" class="btn btn-sm btn-outline-info py-0"><i class="bi bi-file-earmark"></i> ফাইল দেখুন</a>
                                                                        @else
                                                                            {{ is_array($value) ? implode(', ', $value) : $value }}
                                                                        @endif
                                                                    </span>
                                                                </div>
                                                            @endforeach
                                                        @else
                                                            <p class="text-muted small">কোনো অতিরিক্ত তথ্য নেই।</p>
                                                        @endif
                                                    </div>

                                                    @if($a->photo || $a->birth_certificate)
                                                        <hr>
                                                        <div class="row">
                                                            @if($a->photo)
                                                                <div class="col-md-6 text-center">
                                                                    <h6>ছবি</h6>
                                                                    <img src="{{ Storage::url($a->photo) }}" class="img-thumbnail"
                                                                        style="max-height: 150px;">
                                                                </div>
                                                            @endif
                                                            @if($a->birth_certificate)
                                                                <div class="col-md-6 text-center">
                                                                    <h6>জন্ম সনদ</h6>
                                                                    <a href="{{ Storage::url($a->birth_certificate) }}" target="_blank"
                                                                        class="btn btn-sm btn-outline-primary"><i
                                                                            class="bi bi-file-earmark-pdf"></i> দেখুন</a>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="modal-footer">
                                                    <a href="{{ route('public.admission.track', ['tracking_no' => $a->tracking_no]) }}"
                                                        target="_blank" class="btn btn-info text-white"><i
                                                            class="bi bi-printer"></i> অ্যাডমিট কার্ড/রশিদ</a>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বন্ধ
                                                        করুন</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Notify Modal -->
                                    <div class="modal fade" id="notifyModal{{ $a->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('admin.online-admissions.notify', $a->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">নোটিফিকেশন পাঠান</h5>
                                                        <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">মেসেজ (WhatsApp/Email)</label>
                                                            <textarea name="message" class="form-control" rows="4"
                                                                required>আপনার অ্যাডমিট কার্ড প্রস্তুত। ট্র্যাকিং নম্বর: {{ $a->tracking_no }}। আমাদের ওয়েবসাইট থেকে ডাউনলোড করুন।</textarea>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label d-block">মাধ্যম সিলেক্ট করুন:</label>
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="channels[]" value="email" checked {{ $a->email ? '' : 'disabled' }}>
                                                                <label class="form-check-label">Email
                                                                    {{ $a->email ? '' : '(N/A)' }}</label>
                                                            </div>
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="channels[]" value="whatsapp" checked>
                                                                <label class="form-check-label">WhatsApp/SMS</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary"><i
                                                                class="bi bi-send me-1"></i>পাঠান</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                    <!-- Exam Modal -->
                                    <div class="modal fade" id="examModal{{ $a->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('admin.online-admissions.update-exam', $a->id) }}"
                                                method="POST">
                                                @csrf @method('PUT')
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">ভর্তি পরীক্ষার ফলাফল</h5>
                                                        <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label">পরীক্ষার রোল</label>
                                                            <input type="text" name="exam_roll" class="form-control"
                                                                value="{{ $a->exam_roll }}">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">প্রাপ্ত নম্বর</label>
                                                            <input type="number" name="exam_marks" class="form-control"
                                                                value="{{ $a->exam_marks }}">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">ফলাফল স্ট্যাটাস</label>
                                                            <select name="exam_status" class="form-select">
                                                                <option value="pending" {{ $a->exam_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                                <option value="passed" {{ $a->exam_status == 'passed' ? 'selected' : '' }}>Pass (উত্তীর্ণ)</option>
                                                                <option value="failed" {{ $a->exam_status == 'failed' ? 'selected' : '' }}>Fail (অনুত্তীর্ণ)</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">অ্যাডমিন নোট</label>
                                                            <textarea name="admin_note" class="form-control"
                                                                rows="2">{{ $a->admin_note }}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="submit" class="btn btn-primary">সংরক্ষণ করুন</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>

                                    <!-- Confirm Admission Modal -->
                                    <div class="modal fade" id="confirmModal{{ $a->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('admin.online-admissions.confirm', $a->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">ভর্তি নিশ্চিতকরণ</h5>
                                                        <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p class="text-danger small">সতর্কতা: এটি একটি নতুন ইউজার এবং ছাত্র প্রোফাইল তৈরি করবে।</p>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">সেশন</label>
                                                            <input type="text" name="session_year" class="form-control"
                                                                value="{{ date('Y') }}" required>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label">ভর্তির ক্লাস</label>
                                                            <select name="academic_class_id" class="form-select class-select" required data-target="#section_{{ $a->id }}">
                                                                <option value="">ক্লাস সিলেক্ট করুন</option>
                                                                @foreach($academicClasses as $cls)
                                                                    <option value="{{ $cls->id }}" 
                                                                        data-sections="{{ json_encode($cls->sections) }}"
                                                                        {{ trim($cls->name) == trim($a->desired_class) ? 'selected' : '' }}>
                                                                        {{ $cls->name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label">সেকশন/শাখা <span class="text-danger">*</span></label>
                                                            <select name="section_id" id="section_{{ $a->id }}" class="form-select" required>
                                                                <option value="">আগে ক্লাস সিলেক্ট করুন</option>
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label">ক্যাটাগরি</label>
                                                            <select name="category" class="form-select" required>
                                                                <option value="">ক্যাটাগরি সিলেক্ট করুন</option>
                                                                @foreach($categories as $category)
                                                                    <option value="{{ $category->name }}">{{ $category->name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label">ক্লাস রোল (Roll No)</label>
                                                            <div class="input-group">
                                                                <div class="input-group-text">
                                                                    <input class="form-check-input mt-0 auto-roll-check" type="checkbox" name="auto_roll" value="1" id="auto_roll_{{ $a->id }}" checked>
                                                                    <label class="ms-1 small mb-0" for="auto_roll_{{ $a->id }}">Auto</label>
                                                                </div>
                                                                <input type="text" name="roll_no" id="roll_{{ $a->id }}" class="form-control" placeholder="Automatic" readonly>
                                                            </div>
                                                            <small class="text-muted">অটোমেটিক জেনারেট অপশন চালু আছে। ম্যানুয়াল দিতে চাইলে টিক উঠিয়ে দিন।</small>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label">পাসওয়ার্ড সেট করুন</label>
                                                            <input type="text" name="password" class="form-control"
                                                                placeholder="খালি রাখলে ডিফল্ট: 123456789">
                                                            <small class="text-muted">শিক্ষার্থী পোর্টালে লগইনের জন্য পাসওয়ার্ড। খালি রাখলে স্বয়ংক্রিয়ভাবে <strong>123456789</strong> সেট হবে।</small>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বন্ধ করুন</button>
                                                        <button type="submit" class="btn btn-success">ভর্তি কনফার্ম করুন</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">কোনো আবেদন নেই</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($admissions->hasPages())
            <div class="card-footer">{{ $admissions->links() }}</div>@endif
        </div>

        <div class="modal fade" id="bulkNotifyModal" tabindex="-1">
            <div class="modal-dialog">
                <form action="{{ route('admin.online-admissions.notify-bulk') }}" method="POST" id="bulkNotifyForm">
                    @csrf
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">বাল্ক নোটিফিকেশন পাঠান</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p class="small text-muted mb-2">নির্বাচিত আবেদন: <strong id="bulk_selected_count">0</strong> টি</p>
                            <div id="bulk_selected_ids"></div>

                            <div class="mb-3">
                                <label class="form-label">মেসেজ (WhatsApp/Email)</label>
                                <textarea name="message" class="form-control" rows="4" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label d-block">মাধ্যম সিলেক্ট করুন:</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="channels[]" value="email" checked>
                                    <label class="form-check-label">Email</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="channels[]" value="whatsapp" checked>
                                    <label class="form-check-label">WhatsApp/SMS</label>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-send me-1"></i>পাঠান</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle Class Selection Change
        const popuplateSections = function(select) {
            const targetId = select.getAttribute('data-target');
            const targetSelect = document.querySelector(targetId);
            const selectedOption = select.options[select.selectedIndex];
            
            // Clear current options
            targetSelect.innerHTML = '<option value="">সেকশন সিলেক্ট করুন</option>';

            if(selectedOption.value) {
                const sections = JSON.parse(selectedOption.getAttribute('data-sections'));
                sections.forEach(section => {
                    const option = document.createElement('option');
                    option.value = section.id;
                    option.textContent = section.name;
                    targetSelect.appendChild(option);

                    // Auto select 'A' if exists
                    if(section.name === 'A') {
                        option.selected = true;
                    }
                });
            }
        };

        const classSelects = document.querySelectorAll('.class-select');
        classSelects.forEach(select => {
            select.addEventListener('change', function() {
                popuplateSections(this);
            });
            // Trigger on load if value exists
            if(select.value) popuplateSections(select);
        });


        // Handle Auto Roll Toggle
        const autoRollChecks = document.querySelectorAll('.auto-roll-check');
        autoRollChecks.forEach(check => {
            check.addEventListener('change', function() {
                const modal = this.closest('.modal-body');
                const rollInput = modal.querySelector('input[name="roll_no"]');
                
                if(this.checked) {
                    rollInput.setAttribute('readonly', true);
                    rollInput.value = '';
                    rollInput.placeholder = 'Automatic';
                } else {
                    rollInput.removeAttribute('readonly');
                    rollInput.placeholder = 'Enter Roll No';
                    rollInput.focus();
                }
            });
        });

        // Bulk Notification Selection
        const bulkItems = document.querySelectorAll('.bulk-item');
        const bulkSelectAll = document.getElementById('bulk_select_all');
        const bulkSelectHeader = document.getElementById('bulk_select_header');
        const bulkNotifyBtn = document.getElementById('bulk_notify_btn');
        const bulkSelectedCount = document.getElementById('bulk_selected_count');
        const bulkSelectedIds = document.getElementById('bulk_selected_ids');
        const bulkModal = document.getElementById('bulkNotifyModal');

        const updateBulkState = () => {
            const checkedItems = document.querySelectorAll('.bulk-item:checked');
            const totalItems = bulkItems.length;
            const checkedCount = checkedItems.length;

            if (bulkNotifyBtn) bulkNotifyBtn.disabled = checkedCount === 0;
            if (bulkSelectedCount) bulkSelectedCount.textContent = checkedCount;
            if (bulkSelectAll) bulkSelectAll.checked = totalItems > 0 && checkedCount === totalItems;
            if (bulkSelectHeader) bulkSelectHeader.checked = totalItems > 0 && checkedCount === totalItems;
        };

        const toggleAllBulkItems = (checked) => {
            bulkItems.forEach(item => {
                item.checked = checked;
            });
            updateBulkState();
        };

        if (bulkSelectAll) {
            bulkSelectAll.addEventListener('change', function() {
                toggleAllBulkItems(this.checked);
            });
        }

        if (bulkSelectHeader) {
            bulkSelectHeader.addEventListener('change', function() {
                toggleAllBulkItems(this.checked);
            });
        }

        bulkItems.forEach(item => {
            item.addEventListener('change', updateBulkState);
        });

        if (bulkModal) {
            bulkModal.addEventListener('show.bs.modal', function() {
                if (!bulkSelectedIds)
                    return;

                bulkSelectedIds.innerHTML = '';
                const checkedItems = document.querySelectorAll('.bulk-item:checked');

                checkedItems.forEach(item => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = item.value;
                    bulkSelectedIds.appendChild(input);
                });
                updateBulkState();
            });
        }

        updateBulkState();
    });
</script>
@endpush
