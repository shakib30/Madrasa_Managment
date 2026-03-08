@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0 text-primary"><i class="bi bi-person-lines-fill"></i> আবেদন বিবরণ</h4>
            <a href="{{ route('admin.recruitment.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> ফিরে যান
            </a>
        </div>

        <div class="row g-4">
            {{-- Profile Card --}}
            <div class="col-md-4">
                <div class="card shadow border-0 text-center p-4 h-100">
                    <div class="mb-3">
                        @if($application->photo)
                            <img src="{{ asset('storage/' . $application->photo) }}" class="img-thumbnail rounded-circle"
                                style="width: 150px; height: 150px; object-fit: cover;" alt="Photo">
                        @else
                            <div class="avatar-placeholder rounded-circle bg-light text-secondary d-flex align-items-center justify-content-center mx-auto"
                                style="width: 150px; height: 150px; font-size: 3rem;">
                                <i class="bi bi-person"></i>
                            </div>
                        @endif
                    </div>
                    <h5 class="fw-bold mb-1">{{ $application->name }}</h5>
                    <p class="text-muted mb-3">{{ $application->designation }}</p>

                    <div class="d-grid gap-2">
                        @if($application->resume)
                            <a href="{{ asset('storage/' . $application->resume) }}" target="_blank"
                                class="btn btn-outline-primary">
                                <i class="bi bi-file-earmark-text"></i> সিভি (Resume) দেখুন
                            </a>
                        @endif
                        <a href="tel:{{ $application->phone }}" class="btn btn-outline-success">
                            <i class="bi bi-telephone"></i> কল করুন
                        </a>
                    </div>

                    <hr>

                    <h6 class="fw-bold text-start mb-3">স্ট্যাটাস আপডেট করুন</h6>
                    <h6 class="fw-bold text-start mb-3">স্ট্যাটাস আপডেট করুন</h6>

                    @if(strtolower($application->status) == 'pending')
                        <div class="d-grid gap-2">
                            {{-- Approval Button with Modal Trigger --}}
                            <button type="button" class="btn btn-success w-100 mb-2" data-bs-toggle="modal"
                                data-bs-target="#approveModal">
                                <i class="bi bi-check-circle"></i> অনুমোদন করুন (Approve)
                            </button>

                            {{-- Approve Modal --}}
                            <div class="modal fade" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="{{ route('admin.recruitment.approve', $application->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="approveModalLabel">আবেদন অনুমোদন করুন</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                <p class="text-muted small mb-3">
                                                    অনুমোদন করলে এই আবেদনকারীর জন্য একটি <strong>User</strong> এবং
                                                    <strong>Staff</strong> অ্যাকাউন্ট তৈরি হবে।
                                                </p>

                                                {{-- Roles --}}
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">ভূমিকা (Roles) <span
                                                            class="text-danger">*</span></label>
                                                    <div class="border rounded p-2">
                                                        @foreach($roles as $role)
                                                            <div class="form-check form-check-inline">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="roles[]" id="role_{{ $role->id }}"
                                                                    value="{{ $role->name }}" 
                                                                    {{ $role->name == 'Teacher' ? 'checked' : '' }}>
                                                                <label class="form-check-label"
                                                                    for="role_{{ $role->id }}">
                                                                    @if($role->name == 'Admin') অ্যাডমিন (Admin)
                                                                    @elseif($role->name == 'Teacher') শিক্ষক (Teacher)
                                                                    @elseif($role->name == 'Accountant') হিসাবরক্ষক (Accountant)
                                                                    @else {{ ucfirst($role->name) }} @endif
                                                                </label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <small class="text-success d-block mt-1">একাধিক রোল সিলেক্ট করা যাবে</small>
                                                </div>

                                                {{-- Account Info --}}
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">লগইন তথ্য (Login Info)</label>
                                                    <div class="row g-2">
                                                        <div class="col-md-6">
                                                            <label class="small text-muted">ইমেইল (User ID)</label>
                                                            <input type="email" class="form-control bg-light" name="email"
                                                                value="{{ $application->email ?? $application->tracking_no . '@madrasa.com' }}" 
                                                                readonly required>
                                                            <small class="text-muted" style="font-size: 10px;">আবেদন থেকে সংগৃহীত</small>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="small text-muted">পাসওয়ার্ড (Password)</label>
                                                            <input type="text" class="form-control" name="password"
                                                                placeholder="Default: 12345678" value="">
                                                            <small class="text-muted" style="font-size: 11px;">ফাঁকা রাখলে 12345678 সেট হবে</small>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- Salary --}}
                                                <div class="mb-3">
                                                    <label for="salary" class="form-label fw-bold">মূল বেতন (Salary) <span
                                                            class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">৳</span>
                                                        <input type="number" class="form-control" name="salary" id="salary"
                                                            required min="0" placeholder="Example: 10000">
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">বন্ধ করুন</button>
                                                <button type="submit" class="btn btn-success">নিশ্চিত করুন</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <form action="{{ route('admin.recruitment.reject', $application->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger w-100"
                                    onclick="return confirm('আপনি কি নিশ্চিত যে আপনি এই আবেদনটি বাতিল করতে চান?')">
                                    <i class="bi bi-x-circle"></i> বাতিল করুন (Reject)
                                </button>
                            </form>
                        </div>
                    @else
                        <div
                            class="alert alert-{{ strtolower($application->status) == 'approved' ? 'success' : 'danger' }} text-center">
                            বর্তমান স্ট্যাটাস: <strong>{{ ucfirst($application->status) }}</strong>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Details Card --}}
            <div class="col-md-8">
                <div class="card shadow border-0 h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title mb-0">বিস্তারিত তথ্য</h5>
                    </div>
                    <div class="card-body">
                        <h6 class="fw-bold mb-3 text-primary border-bottom pb-2">ব্যক্তিগত তথ্য</h6>
                        <table class="table table-bordered table-striped table-hover">
                            <tbody>
                                <tr>
                                    <th width="35%" class="bg-light">Tracking No</th>
                                    <td class="fw-bold text-primary">{{ $application->tracking_no }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light">আবেদনকারীর নাম (English)</th>
                                    <td>{{ $application->name }}</td>
                                </tr>
                                @if($application->father_name)
                                <tr>
                                    <th class="bg-light">পিতা/স্বামীর নাম</th>
                                    <td>{{ $application->father_name }}</td>
                                </tr>
                                @endif
                                @if($application->mother_name)
                                <tr>
                                    <th class="bg-light">মাতার নাম</th>
                                    <td>{{ $application->mother_name }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <th class="bg-light">মোবাইল নম্বর</th>
                                    <td><a href="tel:{{ $application->phone }}" class="text-decoration-none">{{ $application->phone }}</a></td>
                                </tr>
                                <tr>
                                    <th class="bg-light">ইমেইল</th>
                                    <td>{{ $application->email ?? 'N/A' }}</td>
                                </tr>
                                @if($application->address)
                                <tr>
                                    <th class="bg-light">বর্তমান ঠিকানা</th>
                                    <td>{{ $application->address }}</td>
                                </tr>
                                @endif

                                {{-- Try to find Permanent Address in custom values specifically to show next to Present Address --}}
                                @php
                                    $permKeys = array_filter(array_keys($application->custom_values ?? []), function($k) {
                                        return str_contains(strtolower($k), 'permanent') || str_contains($k, 'স্থায়ী');
                                    });
                                @endphp
                                @foreach($permKeys as $pkey)
                                    @if(is_string($application->custom_values[$pkey]))
                                        <tr>
                                            <th class="bg-light">{{ $pkey }}</th>
                                            <td>{{ $application->custom_values[$pkey] }}</td>
                                        </tr>
                                    @endif
                                @endforeach

                                @if($application->gender)
                                <tr>
                                    <th class="bg-light">লিঙ্গ (Gender)</th>
                                    <td>{{ $application->gender }}</td>
                                </tr>
                                @endif
                                @if($application->blood_group)
                                <tr>
                                    <th class="bg-light">রক্তের গ্রুপ (Blood Group)</th>
                                    <td>{{ $application->blood_group }}</td>
                                </tr>
                                @endif
                                {{-- NID if it's NOT a file (just a number) --}}
                                @if($application->nid && !preg_match('/\.(jpg|jpeg|png|gif|webp|pdf|doc|docx)$/i', $application->nid))
                                <tr>
                                    <th class="bg-light">জাতীয় পরিচয়পত্র (NID) নম্বর</th>
                                    <td>{{ $application->nid }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <th class="bg-light">আবেদনের তারিখ</th>
                                    <td>{{ $application->created_at->format('d M, Y h:i A') }}</td>
                                </tr>

                                {{-- Custom Text Fields Loop --}}
                                @if(!empty($application->custom_values) && is_array($application->custom_values))
                                    @foreach($application->custom_values as $label => $value)
                                        @php
                                            // Skip if we already showed it as "Permanent Address" above
                                            if(in_array($label, $permKeys)) continue;

                                            $isString = is_string($value);
                                            // Check if it looks like a file extension
                                            $isFile = $isString && preg_match('/\.(jpg|jpeg|png|gif|webp|pdf|doc|docx)$/i', $value);
                                        @endphp
                                        
                                        @if(!$isFile)
                                            <tr>
                                                <th class="bg-light">{{ $label }}</th>
                                                <td>{{ is_array($value) ? implode(', ', $value) : $value }}</td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @endif
                            </tbody>
                        </table>

                        {{-- Attachments Gallery Section --}}
                        <div class="mt-5">
                            <h6 class="fw-bold mb-3 text-primary border-bottom pb-2">
                                <i class="bi bi-images"></i> সংযুক্ত নথিপত্র ও ছবি (Attachments)
                            </h6>
                            
                            <div class="row g-3">
                                {{-- NID (If File) --}}
                                @if($application->nid && preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $application->nid))
                                    <div class="col-6 col-md-4 col-lg-3">
                                        <div class="card h-100 border shadow-sm">
                                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center overflow-hidden" style="height: 150px;">
                                                <a href="{{ asset('storage/' . $application->nid) }}" target="_blank">
                                                    <img src="{{ asset('storage/' . $application->nid) }}" class="img-fluid" style="max-height: 100%; width: auto;" alt="NID">
                                                </a>
                                            </div>
                                            <div class="card-footer bg-white text-center">
                                                <small class="d-block fw-bold mb-2">জাতীয় পরিচয়পত্র (NID)</small>
                                                <a href="{{ asset('storage/' . $application->nid) }}" target="_blank" class="btn btn-sm btn-outline-secondary w-100">
                                                    <i class="bi bi-zoom-in"></i> বড় করে দেখুন
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @elseif($application->nid && preg_match('/\.(pdf|doc|docx)$/i', $application->nid))
                                     <div class="col-6 col-md-4 col-lg-3">
                                        <div class="card h-100 border shadow-sm">
                                            <div class="card-body text-center d-flex flex-column justify-content-center align-items-center bg-light">
                                                <i class="bi bi-file-earmark-text text-primary display-4 mb-2"></i>
                                                <h6 class="card-title small fw-bold text-truncate w-100">জাতীয় পরিচয়পত্র (NID)</h6>
                                            </div>
                                            <div class="card-footer bg-white border-top-0 text-center">
                                                <a href="{{ asset('storage/' . $application->nid) }}" target="_blank" class="btn btn-sm btn-outline-primary w-100">
                                                    <i class="bi bi-eye"></i> ফাইল দেখুন
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                {{-- Custom Files --}}
                                @if(!empty($application->custom_values) && is_array($application->custom_values))
                                    @foreach($application->custom_values as $label => $value)
                                        @php
                                            if(!is_string($value)) continue;
                                            $ext = strtolower(pathinfo($value, PATHINFO_EXTENSION));
                                            $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                            $isFile = in_array($ext, ['pdf', 'doc', 'docx']);
                                        @endphp

                                        @if($isImage)
                                            <div class="col-6 col-md-4 col-lg-3">
                                                <div class="card h-100 border shadow-sm">
                                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center overflow-hidden" style="height: 150px;">
                                                        <a href="{{ asset('storage/' . $value) }}" target="_blank">
                                                            <img src="{{ asset('storage/' . $value) }}" class="img-fluid" style="max-height: 100%; width: auto;" alt="{{ $label }}">
                                                        </a>
                                                    </div>
                                                    <div class="card-footer bg-white text-center">
                                                        <small class="d-block fw-bold mb-2">{{ $label }}</small>
                                                        <a href="{{ asset('storage/' . $value) }}" target="_blank" class="btn btn-sm btn-outline-secondary w-100">
                                                            <i class="bi bi-zoom-in"></i> বড় করে দেখুন
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif($isFile)
                                            <div class="col-6 col-md-4 col-lg-3">
                                                <div class="card h-100 border shadow-sm">
                                                    <div class="card-body text-center d-flex flex-column justify-content-center align-items-center bg-light">
                                                        @if($ext == 'pdf')
                                                            <i class="bi bi-file-earmark-pdf text-danger display-4 mb-2"></i>
                                                        @elseif(in_array($ext, ['doc', 'docx']))
                                                            <i class="bi bi-file-earmark-word text-primary display-4 mb-2"></i>
                                                        @else
                                                            <i class="bi bi-file-earmark text-secondary display-4 mb-2"></i>
                                                        @endif
                                                        <h6 class="card-title small fw-bold text-truncate w-100">{{ $label }}</h6>
                                                    </div>
                                                    <div class="card-footer bg-white border-top-0 text-center">
                                                        <a href="{{ asset('storage/' . $value) }}" target="_blank" class="btn btn-sm btn-outline-primary w-100">
                                                            <i class="bi bi-eye"></i> ফাইল দেখুন
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                @endif
                            </div>
                            
                            {{-- Check if no attachments found to show a message --}}
                            @php
                                $hasAttachments = ($application->nid && preg_match('/\.(jpg|jpeg|png|gif|webp|pdf|doc|docx)$/i', $application->nid));
                                
                                if(!$hasAttachments && !empty($application->custom_values)) {
                                     foreach($application->custom_values as $v) {
                                         if(is_string($v) && preg_match('/\.(jpg|jpeg|png|gif|webp|pdf|doc|docx)$/i', $v)) {
                                             $hasAttachments = true; 
                                             break;
                                         }
                                     }
                                }
                            @endphp

                            @if(!$hasAttachments)
                                <div class="alert alert-secondary mt-3">
                                    <i class="bi bi-info-circle"></i> কোনো অতিরিক্ত সংযুক্ত ফাইল নেই।
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection