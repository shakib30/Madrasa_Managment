@extends('layouts.admin')

@section('content')
    <h2>ছাত্রের তথ্য এডিট করুন</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- enctype="multipart/form-data" যোগ করা হয়েছে --}}
    <form action="{{ route('admin.students.update', $student->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            {{-- নাম ও রোল --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">নাম</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $student->name) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">রোল নম্বর</label>
                <input type="text" name="roll_no" class="form-control" value="{{ old('roll_no', $student->roll_no) }}"
                    required>
            </div>

            {{-- ছবি আপডেট (NEW) --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">ছাত্রের ছবি</label>
                <input type="file" name="photo" class="form-control" accept="image/*">
                @if($student->photo)
                    <div class="mt-2 text-center text-md-start">
                        <img src="{{ asset('storage/' . $student->photo) }}" alt="Student Photo" width="100"
                            class="img-thumbnail border-primary">
                        <div class="small text-muted mt-1">বর্তমান ছবি</div>
                    </div>
                @endif
            </div>

            {{-- স্ট্যাটাস (Edit Page Only) --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">স্ট্যাটাস</label>
                <select name="status" class="form-select" required>
                    <option value="1" {{ old('status', $student->status) == 1 ? 'selected' : '' }}>Active (চালু)</option>
                    <option value="0" {{ old('status', $student->status) == 0 ? 'selected' : '' }}>Inactive (বন্ধ/ভর্তি বাতিল)</option>
                    <option value="2" {{ old('status', $student->status) == 2 ? 'selected' : '' }}>Transferred (টিসি নিয়েছে)</option>
                </select>
            </div>

            {{-- সেশন --}}
            <div class="col-md-3 mb-3">
                <label class="form-label">সেশন <span class="text-danger">*</span></label>
                <input type="text" name="session_year" class="form-control" value="{{ old('session_year', $student->session_year) }}" required>
            </div>

            {{-- ভর্তির তারিখ --}}
            <div class="col-md-3 mb-3">
                <label class="form-label">ভর্তির তারিখ <span class="text-danger">*</span></label>
                <input type="date" name="admission_date" class="form-control" value="{{ old('admission_date', $student->admission_date) }}" required>
            </div>

            {{-- ক্যাটাগরি --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">ক্যাটাগরি <span class="text-danger">*</span></label>
                @php
                    $currentCategory = (string) old('category', $selectedCategoryId ?? $student->category);
                    $hasCurrentCategory = $categories->contains(fn($cat) => (string) $cat->id === $currentCategory);
                @endphp
                <select name="category" class="form-select" required>
                    <option value="">-- নির্বাচন করুন --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $currentCategory === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                    @if($currentCategory !== '' && !$hasCurrentCategory)
                        <option value="{{ $currentCategory }}" selected>{{ $currentCategory }}</option>
                    @endif
                </select>
            </div>

            {{-- ক্লাস --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">ক্লাস/জামাত <span class="text-danger">*</span></label>
                <select name="academic_class_id" id="class_id" class="form-select" required>
                    <option value="">-- ক্লাস নির্বাচন করুন --</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ old('academic_class_id', $student->academic_class_id) == $class->id ? 'selected' : '' }}>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- সেকশন (AJAX) --}}
            <div class="col-md-4 mb-3">
                <label class="form-label">সেকশন/শাখা <span class="text-danger">*</span></label>
                <select name="section_id" id="section_id" class="form-select" required>
                    <option value="">-- লোড হচ্ছে... --</option>
                </select>
            </div>

            @if(!empty($customFields))
                <div class="col-12 mt-4">
                    <h5 class="text-primary mb-3 border-bottom pb-2">বিস্তারিত তথ্য</h5>
                    <div class="row g-3 mb-4">
                        @foreach($customFields as $field)
                            @php
                                $dbCol = $field['db_column'] ?? null;
                                if ($dbCol === 'category') {
                                    continue;
                                }
                                $fieldName = $dbCol ? $dbCol : ('custom_' . \Illuminate\Support\Str::slug($field['label'], '_'));
                                $isRequired = !empty($field['required']) ? 'required' : '';
                                $star = !empty($field['required']) ? '<span class="text-danger">*</span>' : '';
                                $colSize = in_array($dbCol, ['address']) ? 'col-md-12' : (in_array($dbCol, ['father_name', 'mother_name']) ? 'col-md-6' : 'col-md-6');

                                // Determine current value: DB column or Custom Value
                                if ($dbCol) {
                                    $currentValue = old($fieldName, $student->{$dbCol} ?? '');
                                } else {
                                    $currentValue = old($fieldName, $student->custom_values[$field['label']] ?? '');
                                }
                            @endphp
                            <div class="{{ $colSize }} mb-3">
                                <label class="form-label">{{ $field['label'] }} {!! $star !!}</label>

                                @if($field['type'] == 'text')
                                    <input type="text" name="{{ $fieldName }}" class="form-control" value="{{ $currentValue }}" {{ $isRequired }}>

                                @elseif($field['type'] == 'number')
                                    <input type="number" name="{{ $fieldName }}" class="form-control" value="{{ $currentValue }}" {{ $isRequired }}>

                                @elseif($field['type'] == 'email')
                                    <input type="email" name="{{ $fieldName }}" class="form-control" value="{{ $currentValue }}" {{ $isRequired }}>

                                @elseif($field['type'] == 'date')
                                    <input type="date" name="{{ $fieldName }}" class="form-control" value="{{ $currentValue }}" {{ $isRequired }}>

                                @elseif($field['type'] == 'textarea')
                                    <textarea name="{{ $fieldName }}" class="form-control" rows="2" {{ $isRequired }}>{{ $currentValue }}</textarea>

                                @elseif($field['type'] == 'select')
                                    <select name="{{ $fieldName }}" class="form-select" {{ $isRequired }}>
                                        <option value="">-- Select --</option>
                                        @foreach(explode(',', $field['options'] ?? '') as $option)
                                            <option value="{{ trim($option) }}" {{ $currentValue == trim($option) ? 'selected' : '' }}>
                                                {{ trim($option) }}</option>
                                        @endforeach
                                    </select>

                                @elseif($field['type'] == 'checkbox')
                                    <div class="form-check mt-2">
                                        @php $checkboxValue = $field['options'] ?: 'Yes'; @endphp
                                        <input class="form-check-input" type="checkbox" name="{{ $fieldName }}" value="{{ $checkboxValue }}"
                                            id="{{ $fieldName }}" {{ $currentValue ? 'checked' : '' }} {{ $isRequired }}>
                                        <label class="form-check-label" for="{{ $fieldName }}">
                                            {{ $field['options'] ?: 'Yes' }}
                                        </label>
                                    </div>

                                @elseif($field['type'] == 'file')
                                    <input type="file" name="{{ $fieldName }}" class="form-control" accept=".jpg,.jpeg,.png,.pdf" {{ $isRequired }}>
                                    @if(!empty($currentValue))
                                        <div class="mt-2">
                                            <a href="{{ asset('storage/' . $currentValue) }}" target="_blank"
                                                class="btn btn-sm btn-outline-info">
                                                <i class="bi bi-file-earmark-arrow-down"></i> View File
                                            </a>
                                        </div>
                                    @endif
                                    <small class="text-muted">Format: JPG, PNG, PDF (Max: 2MB)</small>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Password Fields (Optional) --}}
            <div class="col-md-6 mb-3">
                <label class="form-label">পাসওয়ার্ড (পরিবর্তন করতে চাইলে দিন)</label>
                <input type="password" name="password" class="form-control" autocomplete="new-password">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">পাসওয়ার্ড নিশ্চিত করুন</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>
        </div>

        <div class="mt-3">
            <button type="submit" class="btn btn-primary">আপডেট করুন</button>
            <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">বাতিল</a>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            // Select2 init
            $('.select2').select2({
                theme: 'bootstrap-5',
                width: '100%'
            });

            // Function to fetch sections
            function fetchSections(classId, selectedSectionId = null) {
                var sectionDropdown = $('#section_id');
                if (!classId) {
                    sectionDropdown.html('<option value="">-- প্রথমে ক্লাস নির্বাচন করুন --</option>');
                    return;
                }

                $.ajax({
                    url: "{{ url('/api/get-sections/') }}/" + classId,
                    type: 'GET',
                    dataType: 'json',
                    beforeSend: function () {
                        sectionDropdown.html('<option value="">লোড হচ্ছে...</option>');
                    },
                    success: function (data) {
                        sectionDropdown.html('<option value="">-- সেকশন নির্বাচন করুন --</option>');
                        if (data && data.length > 0) {
                            $.each(data, function (key, value) {
                                let isSelected = selectedSectionId && value.id == selectedSectionId ? 'selected' : '';
                                sectionDropdown.append('<option value="' + value.id + '" ' + isSelected + '>' + value.name + '</option>');
                            });
                        } else {
                            sectionDropdown.html('<option value="">এই ক্লাসে কোনো সেকশন নেই</option>');
                        }
                    },
                    error: function () {
                        sectionDropdown.html('<option value="">সেকশন লোড করা যায়নি</option>');
                    }
                });
            }

            // 1. Get the student's current class and section IDs when the page loads
            var initialClassId = $('#class_id').val();
            var currentSectionId = "{{ old('section_id', $student->section_id) }}";

            // 2. If a class is already selected, fetch its sections immediately
            if (initialClassId) {
                fetchSections(initialClassId, currentSectionId);
            }

            // 3. Add an event listener for when the class dropdown is changed
            $('#class_id').on('change', function () {
                var classId = $(this).val();
                fetchSections(classId); // Fetch new sections, no section will be pre-selected
            });
        });
    </script>
@endpush
