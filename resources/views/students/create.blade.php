@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="bi bi-person-plus-fill"></i> নতুন ছাত্র ভর্তি ফরম</h4>
                        <a href="{{ route('admin.students.index') }}" class="btn btn-light btn-sm"><i
                                class="bi bi-arrow-left"></i> ফিরে যান</a>
                    </div>

                    <div class="card-body p-4">
                        {{-- ভ্যালিডেশন এরর মেসেজ --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong><i class="bi bi-exclamation-triangle-fill"></i> কিছু তথ্য ভুল আছে:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- ফর্ম শুরু (enctype অবশ্যই থাকতে হবে ছবির জন্য) --}}
                        <form action="{{ route('admin.students.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <h5 class="text-primary mb-3 border-bottom pb-2">১. সাধারণ তথ্য</h5>
                            <div class="row g-3 mb-4">
                                {{-- নাম --}}
                                <div class="col-md-6">
                                    <label class="form-label required">ছাত্রের নাম <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                                        placeholder="পুরো নাম লিখুন" required>
                                </div>

                                {{-- রোল --}}
                                <div class="col-md-3">
                                    <label class="form-label">রোল নম্বর <span class="text-danger">*</span></label>
                                    <input type="text" name="roll_no" class="form-control" value="{{ old('roll_no') }}"
                                        required>
                                </div>

                                {{-- ছবি আপলোড --}}
                                <div class="col-md-3">
                                    <label class="form-label">ছবি (Passport Size)</label>
                                    <input type="file" name="photo" class="form-control" accept="image/*">
                                </div>

                                {{-- সেশন --}}
                                <div class="col-md-3">
                                    <label class="form-label">সেশন <span class="text-danger">*</span></label>
                                    <input type="text" name="session_year" class="form-control"
                                        value="{{ old('session_year', date('Y')) }}" required>
                                </div>

                                {{-- ভর্তির তারিখ (Moved here as it is critical) --}}
                                <div class="col-md-3">
                                    <label class="form-label">ভর্তির তারিখ <span class="text-danger">*</span></label>
                                    <input type="date" name="admission_date" class="form-control"
                                        value="{{ old('admission_date', date('Y-m-d')) }}" required>
                                </div>

                                {{-- ডাইনামিক ক্যাটাগরি (আবাসিক/অনাবাসিক ইত্যাদি) --}}
                                <div class="col-md-4">
                                    <label class="form-label">ক্যাটাগরি <span class="text-danger">*</span></label>
                                    <select name="category" class="form-select" required>
                                        <option value="">-- নির্বাচন করুন --</option>
                                        @foreach($categories as $cat)
                                            {{-- আমরা ক্যাটাগরির ID ভ্যালু হিসেবে নিচ্ছি --}}
                                            <option value="{{ $cat->id }}" {{ old('category') == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-text">সেটিংসে তৈরি করা ক্যাটাগরিগুলো এখানে আসবে।</div>
                                </div>

                                {{-- ক্লাস --}}
                                <div class="col-md-4">
                                    <label class="form-label">ক্লাস/জামাত <span class="text-danger">*</span></label>
                                    <select name="academic_class_id" id="class_id" class="form-select" required>
                                        <option value="">-- ক্লাস নির্বাচন করুন --</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->id }}" {{ old('academic_class_id') == $class->id ? 'selected' : '' }}>
                                                {{ $class->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- সেকশন (AJAX) --}}
                                <div class="col-md-4">
                                    <label class="form-label">সেকশন/শাখা <span class="text-danger">*</span></label>
                                    <select name="section_id" id="section_id" class="form-select" required>
                                        <option value="">-- আগে ক্লাস দিন --</option>
                                    </select>
                                </div>
                            </div>


                            <h5 class="text-primary mb-3 border-bottom pb-2">২. বিস্তারিত তথ্য (Detailed Information)</h5>
                            <div class="row g-3 mb-4">
                                {{-- Guardian Selection (Static) --}}
                                <div class="col-md-12 mb-3">
                                    <label class="form-label">রেজিস্টার্ড গার্ডিয়ান (যদি থাকে)</label>
                                    <select name="guardian_id" id="guardian_id" class="form-select select2">
                                        <option value="">-- নির্বাচন করুন (বা নতুন তথ্য দিন) --</option>
                                        @foreach($guardians as $guardian)
                                            <option value="{{ $guardian->id }}" {{ old('guardian_id') == $guardian->id ? 'selected' : '' }}>
                                                {{ $guardian->name }} ({{ $guardian->phone }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Dynamic Fields Loop (uses db_column as field name when available) --}}
                                @if(!empty($customFields))
                                    @foreach($customFields as $field)
                                        @php
                                            // Check for offline visibility
                                            $showInOffline = isset($field['show_in_offline']) ? $field['show_in_offline'] : 1;
                                            if (!$showInOffline) continue;

                                            // If the field has a db_column mapping, use it directly as the input name.
                                            // Otherwise, fall back to the custom_ prefix.
                                            $dbCol = $field['db_column'] ?? null;
                                            if ($dbCol === 'category') {
                                                continue;
                                            }
                                            $fieldName = $dbCol ? $dbCol : ('custom_' . \Illuminate\Support\Str::slug($field['label'], '_'));
                                            $isRequired = !empty($field['required']) ? 'required' : '';
                                            $star = !empty($field['required']) ? '<span class="text-danger">*</span>' : '';
                                            $colSize = in_array($dbCol, ['address']) ? 'col-md-12' : (in_array($dbCol, ['father_name','mother_name']) ? 'col-md-6' : 'col-md-4');
                                        @endphp
                                        <div class="{{ $colSize }}">
                                            <label class="form-label">{{ $field['label'] }} {!! $star !!}</label>
                                            
                                            @if($field['type'] == 'text')
                                                <input type="text" name="{{ $fieldName }}" class="form-control" value="{{ old($fieldName) }}" {{ $isRequired }}>
                                            
                                            @elseif($field['type'] == 'number')
                                                <input type="number" name="{{ $fieldName }}" class="form-control" value="{{ old($fieldName) }}" {{ $isRequired }}>
                                            
                                            @elseif($field['type'] == 'email')
                                                <input type="email" name="{{ $fieldName }}" class="form-control" value="{{ old($fieldName) }}" {{ $isRequired }}>
                                                
                                            @elseif($field['type'] == 'date')
                                                <input type="date" name="{{ $fieldName }}" class="form-control" value="{{ old($fieldName) }}" {{ $isRequired }}>
                                            
                                            @elseif($field['type'] == 'textarea')
                                                <textarea name="{{ $fieldName }}" class="form-control" rows="2" {{ $isRequired }}>{{ old($fieldName) }}</textarea>
                                            
                                            @elseif($field['type'] == 'select')
                                                <select name="{{ $fieldName }}" class="form-select" {{ $isRequired }}>
                                                    <option value="">-- Select --</option>
                                                    @foreach(explode(',', $field['options'] ?? '') as $option)
                                                        <option value="{{ trim($option) }}" {{ old($fieldName) == trim($option) ? 'selected' : '' }}>{{ trim($option) }}</option>
                                                    @endforeach
                                                </select>
                                            
                                            @elseif($field['type'] == 'checkbox')
                                                <div class="form-check mt-2">
                                                    @php $checkboxValue = $field['options'] ?: 'Yes'; @endphp
                                                    <input class="form-check-input" type="checkbox" name="{{ $fieldName }}" value="{{ $checkboxValue }}" id="{{ $fieldName }}" {{ old($fieldName) ? 'checked' : '' }} {{ $isRequired }}>
                                                    <label class="form-check-label" for="{{ $fieldName }}">
                                                        {{ $checkboxValue }}
                                                    </label>
                                                </div>

                                            @elseif($field['type'] == 'file')
                                                <input type="file" name="{{ $fieldName }}" class="form-control" accept=".jpg,.jpeg,.png,.pdf" {{ $isRequired }}>
                                                <small class="text-muted">Format: JPG, PNG, PDF (Max: 2MB)</small>
                                            @endif
                                        </div>
                                    @endforeach
                                @endif
                            </div>

                            {{-- পাসওয়ার্ড সেকশন --}}
                            <div class="row mt-2 mb-3 border rounded p-3 bg-light">
                                <div class="col-12 mb-2">
                                    <h6 class="text-secondary mb-0">
                                        <i class="bi bi-shield-lock"></i> পাসওয়ার্ড সেটিং
                                    </h6>
                                    <small class="text-muted">ডিফল্ট পাসওয়ার্ড: <strong>123456789</strong> — পরিবর্তন করতে চাইলে নিচে লিখুন।</small>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">পাসওয়ার্ড</label>
                                    <div class="input-group">
                                        <input type="text" name="password" id="password_field"
                                            class="form-control"
                                            value="{{ old('password', '123456789') }}"
                                            autocomplete="new-password">
                                        <button type="button" class="btn btn-outline-secondary" id="toggle_password"
                                            title="Show/Hide">
                                            <i class="bi bi-eye" id="toggle_icon"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label">পাসওয়ার্ড নিশ্চিত করুন</label>
                                    <input type="text" name="password_confirmation" id="password_confirm_field"
                                        class="form-control"
                                        value="{{ old('password_confirmation', '123456789') }}"
                                        autocomplete="new-password">
                                </div>
                            </div>

                            {{-- বাটন --}}
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('admin.students.index') }}" class="btn btn-secondary me-md-2">বাতিল
                                    করুন</a>
                                <button type="submit" class="btn btn-success px-5"><i class="bi bi-check-circle"></i> ভর্তি
                                    সম্পন্ন করুন</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            // Select2 init
            $('.select2').select2({
                theme: 'bootstrap-5',
                width: '100%'
            });

            // ক্লাস পরিবর্তন হলে সেকশন লোড হবে
            $('#class_id').on('change', function () {
                var classId = $(this).val();
                var sectionDropdown = $('#section_id');

                if (classId) {
                    $.ajax({
                        url: "{{ url('/api/get-sections/') }}/" + classId,
                        type: 'GET',
                        dataType: 'json',
                        beforeSend: function () {
                            sectionDropdown.html('<option value="">লোড হচ্ছে...</option>');
                        },
                        success: function (data) {
                            sectionDropdown.html('<option value="">-- সেকশন নির্বাচন করুন --</option>');
                            if (data.length > 0) {
                                $.each(data, function (key, value) {
                                    sectionDropdown.append('<option value="' + value.id + '">' + value.name + '</option>');
                                });
                            } else {
                                sectionDropdown.html('<option value="">কোনো সেকশন নেই</option>');
                            }
                        },
                        error: function () {
                            sectionDropdown.html('<option value="">সেকশন লোড ব্যর্থ হয়েছে</option>');
                        }
                    });
                } else {
                    sectionDropdown.html('<option value="">-- আগে ক্লাস দিন --</option>');
                }
            });

            // ভ্যালিডেশন এরর হলে পুরোনো ক্লাস সিলেক্ট থাকলে সেকশন আবার লোড করা
            var oldClassId = "{{ old('academic_class_id') }}";
            var oldSectionId = "{{ old('section_id') }}";

            if (oldClassId) {
                $('#class_id').trigger('change');
                // একটু দেরি করে ভ্যালু সেট করা যাতে অপশন লোড হতে সময় পায়
                setTimeout(function () {
                    $('#section_id').val(oldSectionId);
                }, 1000);
            }
        });
    </script>
@endpush
