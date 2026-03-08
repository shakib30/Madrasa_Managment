@extends('layouts.admin')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>ছাত্রদের তালিকা</h2>
        @can('student-create')
            <a href="{{ route('admin.students.create') }}" class="btn btn-primary">নতুন ছাত্র যোগ করুন</a>
        @endcan
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-header">
            <i class="bi bi-funnel-fill"></i> সার্চ ফিল্টার
        </div>
        <div class="card-body">
            <form action="{{ route('admin.students.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-sm-12 col-md-6 col-lg-4">
                    <label for="search_term" class="form-label">নাম/রোল</label>
                    <input type="text" name="search_term" id="search_term" class="form-control"
                        placeholder="নাম বা রোল দিয়ে খুঁজুন" value="{{ request('search_term', request('roll_no')) }}">
                </div>
                <div class="col-sm-6 col-md-4 col-lg-2">
                    <label for="class_id_filter" class="form-label">ক্লাস</label>
                    <select name="academic_class_id" id="class_id_filter" class="form-select">
                        <option value="">সব ক্লাস</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ request('academic_class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-md-4 col-lg-2">
                    <label for="section_id_filter" class="form-label">সেকশন</label>
                    <select name="section_id" id="section_id_filter" class="form-select">
                        <option value="">-- ক্লাস নির্বাচন করুন --</option>
                    </select>
                </div>
                <div class="col-sm-6 col-md-4 col-lg-2">
                    <label for="session_year" class="form-label">শিক্ষাবর্ষ</label>
                    <input type="text" name="session_year" id="session_year" class="form-control"
                        placeholder="e.g., 2024-2025" value="{{ request('session_year') }}">
                </div>
                <div class="col-sm-6 col-md-4 col-lg-2">
                    <label for="category_filter" class="form-label">ক্যাটাগরি</label>
                    <select name="category" id="category_filter" class="form-select">
                        <option value="">সব ক্যাটাগরি</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                {{-- Per Page --}}
                <div class="col-sm-6 col-md-4 col-lg-2">
                    <label class="form-label">পেইজ</label>
                    <select name="per_page" class="form-select">
                        @foreach([10, 20, 30, 50, 100, 500, 1000] as $limit)
                            <option value="{{ $limit }}" {{ request('per_page', 20) == $limit ? 'selected' : '' }}>{{ $limit }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <div class="d-flex flex-wrap gap-2 justify-content-start justify-content-md-end">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-search"></i> খুঁজুন
                        </button>
                        <a href="{{ route('admin.students.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="bi bi-arrow-clockwise"></i> রিসেট
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Sl. No.</th>
                    <th>নাম</th>
                    <th>রেজিস্ট্রেশন আইডি</th>
                    <th>রোল</th>
                    <th>শ্রেণি</th>
                    <th>শাখা</th>
                    <th>ক্যাটাগরি</th>
                    <th>শিক্ষাবর্ষ</th>
                    <th>অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    <tr>
                        <td>{{ $students->firstItem() + $loop->index }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->registration_id }}</td>
                        <td>{{ $student->roll_no }}</td>
                        <td>{{ $student->academicClass->name ?? 'N/A' }}</td>
                        <td>{{ $student->section->name ?? 'N/A' }}</td>
                        <td>
                            @php
                                $categoryName = $student->category;
                                if (is_numeric($student->category)) {
                                    $catObj = $categories->where('id', $student->category)->first();
                                    $categoryName = $catObj ? $catObj->name : 'N/A';
                                }

                                if ($categoryName == 'non_residential') {
                                    $categoryName = 'অনাবাসিক';
                                }
                                if ($categoryName == 'residential') {
                                    $categoryName = 'আবাসিক';
                                }
                            @endphp
                            <span class="badge bg-info text-dark">{{ $categoryName }}</span>
                        </td>
                        <td>{{ $student->session_year }}</td>
                        <td class="text-center" style="min-width: 220px;">
                            <div class="btn-group" role="group" aria-label="Student Actions">
                                <a href="{{ route('admin.students.show', $student->id) }}" class="btn btn-sm btn-success"
                                    title="প্রোফাইল">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.students.id-card', $student->id) }}"
                                    class="btn btn-sm btn-info text-white" target="_blank" title="আইডি কার্ড">
                                    <i class="bi bi-person-badge"></i>
                                </a>

                                @can('student-edit')
                                    <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-sm btn-primary"
                                        title="এডিট">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                @endcan

                                @can('student-delete')
                                    <button type="button" class="btn btn-sm btn-danger"
                                        onclick="if(confirm('আপনি কি এই ছাত্রের তথ্য ডিলিট করতে নিশ্চিত?')) { document.getElementById('delete-form-{{ $student->id }}').submit(); }">
                                        <i class="bi bi-trash" title="ডিলিট"></i>
                                    </button>
                                @endcan
                            </div>

                            <form id="delete-form-{{ $student->id }}"
                                action="{{ route('admin.students.destroy', $student->id) }}" method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">কোনো ছাত্র খুঁজে পাওয়া যায়নি।</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($students->hasPages())
            <div class="mt-4 border-top pt-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                    <div class="text-muted small">
                        দেখানো হচ্ছে <strong>{{ $students->firstItem() ?? 0 }}</strong> থেকে
                        <strong>{{ $students->lastItem() ?? 0 }}</strong> সর্বমোট <strong>{{ $students->total() }}</strong> টি
                        রেকর্ডের মধ্যে।
                    </div>
                    <div>
                        {{ $students->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        @endif
    </div>

    @push('scripts')
        <script>
            $(document).ready(function () {
                function fetchSectionsForFilter(classId, selectedSectionId = null) {
                    var sectionDropdown = $('#section_id_filter');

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
                            sectionDropdown.html('<option value="">সব সেকশন</option>');

                            if (data && data.length > 0) {
                                $.each(data, function (key, value) {
                                    let isSelected = selectedSectionId && value.id == selectedSectionId ? 'selected' : '';
                                    sectionDropdown.append('<option value="' + value.id + '" ' + isSelected + '>' + value.name + '</option>');
                                });
                            }
                        },
                        error: function () {
                            sectionDropdown.html('<option value="">সেকশন লোড করা যায়নি</option>');
                        }
                    });
                }

                var initialClassId = $('#class_id_filter').val();
                var searchSectionId = "{{ request('section_id') }}";

                if (initialClassId) {
                    fetchSectionsForFilter(initialClassId, searchSectionId);
                } else {
                    $('#section_id_filter').html('<option value="">-- প্রথমে ক্লাস নির্বাচন করুন --</option>');
                }

                $('#class_id_filter').on('change', function () {
                    var classId = $(this).val();
                    fetchSectionsForFilter(classId);
                });
            });
        </script>
    @endpush
@endsection