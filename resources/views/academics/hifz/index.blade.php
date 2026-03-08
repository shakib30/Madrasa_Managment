@extends('layouts.admin')

@section('content')
    <div class="container-fluid p-0">
        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h3 class="fw-bold text-dark">হিফজ ট্র্যাকিং</h3>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addNewLessonModal">
                    <i class="bi bi-plus-lg me-2"></i>নতুন পাঠ যুক্ত করুন
                </button>
            </div>
        </div>

        {{-- Advanced Filter Section --}}
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white border-0">
                <button class="btn btn-link text-decoration-none text-dark fw-semibold" type="button"
                    data-bs-toggle="collapse" data-bs-target="#filterSection">
                    <i class="bi bi-funnel me-2"></i>Advanced Filter
                </button>
            </div>
            <div class="collapse {{ request()->hasAny(['date_from', 'date_to', 'student_search', 'para_number']) ? 'show' : '' }}"
                id="filterSection">
                <div class="card-body">
                    <form action="{{ route('admin.hifz.index') }}" method="GET">
                        <div class="row g-3">
                            <div class="col-md-2">
                                <label class="form-label">তারিখ থেকে</label>
                                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">তারিখ পর্যন্ত</label>
                                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">ক্লাস</label>
                                <select name="class_id" id="filter_class_id" class="form-select">
                                    <option value="">সব ক্লাস</option>
                                    @foreach(\App\Models\AcademicClass::where('status', 1)->get() as $cls)
                                        <option value="{{ $cls->id }}" {{ request('class_id') == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">সেকশন</label>
                                <select name="section_id" id="filter_section_id" class="form-select">
                                    <option value="">সব সেকশন</option>
                                    @if(request('class_id'))
                                        @foreach(\App\Models\Section::where('academic_class_id', request('class_id'))->get() as $sec)
                                            <option value="{{ $sec->id }}" {{ request('section_id') == $sec->id ? 'selected' : '' }}>{{ $sec->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">ছাত্র সার্চ</label>
                                <input type="text" name="student_search" class="form-control"
                                    placeholder="নাম বা রোল" value="{{ request('student_search') }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">পারা নম্বর</label>
                                <select name="para_number" class="form-select">
                                    <option value="">সব পারা</option>
                                    @for($i = 1; $i <= 30; $i++)
                                        <option value="{{ $i }}" {{ request('para_number') == $i ? 'selected' : '' }}>পারা
                                            {{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">পেইজ রো</label>
                                <select name="per_page" class="form-select">
                                    @foreach([10, 20, 30, 50, 100, 500, 1000] as $limit)
                                        <option value="{{ $limit }}" {{ request('per_page', 20) == $limit ? 'selected' : '' }}>
                                            {{ $limit }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search me-1"></i>ফিল্টার করুন
                            </button>
                            <a href="{{ route('admin.hifz.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-clockwise me-1"></i>রিসেট
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th>তারিখ</th>
                                <th>ছাত্রের নাম</th>
                                <th>পারা</th>
                                <th>পৃষ্ঠা</th>
                                <th>সবক</th>
                                <th>মন্তব্য</th>
                                <th>অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($records as $record)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($record->date)->format('d M, Y') }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary bg-opacity-10 text-primary rounded-circle me-2 d-flex align-items-center justify-content-center"
                                                style="width: 35px; height: 35px;">
                                                {{ substr($record->student->name ?? 'U', 0, 1) }}
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $record->student->name ?? 'অজানা' }}</h6>
                                                <small class="text-muted">ID: {{ $record->student->student_id ?? '' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $record->para_number }}</td>
                                    <td>{{ $record->page_number }}</td>
                                    <td>{{ $record->sabaq }}</td>
                                    <td>{{ Str::limit($record->teacher_comment, 20) }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                                                data-bs-target="#editHifzModal{{ $record->id }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form action="{{ route('admin.hifz.destroy', $record->id) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('আপনি কি নিশ্চিত?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger"><i
                                                        class="bi bi-trash"></i></button>
                                            </form>
                                        </div>

                                        {{-- Edit Modal --}}
                                        <div class="modal fade" id="editHifzModal{{ $record->id }}" tabindex="-1"
                                            aria-hidden="true">
                                            <div class="modal-dialog">
                                                <form action="{{ route('admin.hifz.update', $record->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">রেকর্ড আপডেট করুন</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label class="form-label">তারিখ</label>
                                                                <input type="date" name="date" class="form-control"
                                                                    value="{{ $record->date }}" required>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6 mb-3">
                                                                    <label class="form-label">পারা</label>
                                                                    <input type="number" name="para_number" class="form-control"
                                                                        value="{{ $record->para_number }}">
                                                                </div>
                                                                <div class="col-md-6 mb-3">
                                                                    <label class="form-label">পৃষ্ঠা</label>
                                                                    <input type="number" name="page_number" class="form-control"
                                                                        value="{{ $record->page_number }}">
                                                                </div>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">সবক</label>
                                                                <input type="text" name="sabaq" class="form-control"
                                                                    value="{{ $record->sabaq }}">
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label">শিক্ষকের মন্তব্য</label>
                                                                <textarea name="teacher_comment" class="form-control"
                                                                    rows="2">{{ $record->teacher_comment }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">বন্ধ করুন</button>
                                                            <button type="submit" class="btn btn-primary">আপডেট করুন</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">কোনো রেকর্ড পাওয়া যায়নি।</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($records->hasPages())
                    <div class="border-top py-4 px-4 bg-light bg-opacity-50">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                            <div class="text-muted small">
                                দেখানো হচ্ছে <strong>{{ $records->firstItem() ?? 0 }}</strong> থেকে <strong>{{ $records->lastItem() ?? 0 }}</strong> সর্বমোট <strong>{{ $records->total() }}</strong> টি রেকর্ডের মধ্যে।
                            </div>
                            <div>
                                {{ $records->appends(request()->query())->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Add New Lesson Modal --}}
    <div class="modal fade" id="addNewLessonModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('admin.hifz.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title">নতুন পাঠ যুক্ত করুন</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">ক্লাস</label>
                                <select id="hifz_class_id" class="form-select">
                                    <option value="">-- নির্বাচন করুন --</option>
                                    @foreach(\App\Models\AcademicClass::where('status', 1)->get() as $cls)
                                        <option value="{{ $cls->id }}">{{ $cls->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">সেকশন (ঐচ্ছিক)</label>
                                <select id="hifz_section_id" class="form-select">
                                    <option value="">-- প্রথমে ক্লাস নির্বাচন করুন --</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ছাত্র সিলেক্ট করুন <span class="text-danger">*</span></label>
                            <select name="student_id" id="hifz_student_id" class="form-select" required>
                                <option value="">-- নাম বা রোল দিয়ে খুঁজুন --</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">তারিখ <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label">পারা</label>
                                <input type="number" name="para_number" class="form-control" min="1" max="30">
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label">পৃষ্ঠা</label>
                                <input type="text" name="page_number" class="form-control">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">সবক</label>
                            <input type="text" name="sabaq" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">সবক পারা</label>
                            <input type="text" name="sabaq_para" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">আমুখতা</label>
                            <input type="text" name="amukhuta" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">মন্তব্য</label>
                            <textarea name="teacher_comment" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বন্ধ করুন</button>
                        <button type="submit" class="btn btn-primary">সেভ করুন</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Dynamic section fetching
    $('#hifz_class_id').on('change', function() {
        var classId = $(this).val();
        var sectionDropdown = $('#hifz_section_id');
        
        if (classId) {
            sectionDropdown.html('<option value="">লোড হচ্ছে...</option>');
            $.ajax({
                url: "{{ url('/api/get-sections') }}/" + classId,
                type: 'GET',
                success: function(data) {
                    sectionDropdown.html('<option value="">-- সব সেকশন --</option>');
                    if (data && data.length > 0) {
                        $.each(data, function(key, value) {
                            sectionDropdown.append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                }
            });
        } else {
            sectionDropdown.html('<option value="">-- প্রথমে ক্লাস নির্বাচন করুন --</option>');
        }
    });

    // Advanced Filter Section Fetching
    $('#filter_class_id').on('change', function() {
        var classId = $(this).val();
        var sectionDropdown = $('#filter_section_id');
        
        if (classId) {
            sectionDropdown.html('<option value="">লোড হচ্ছে...</option>');
            $.ajax({
                url: "{{ url('/api/get-sections') }}/" + classId,
                type: 'GET',
                success: function(data) {
                    sectionDropdown.html('<option value="">সব সেকশন</option>');
                    if (data && data.length > 0) {
                        $.each(data, function(key, value) {
                            sectionDropdown.append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                }
            });
        } else {
            sectionDropdown.html('<option value="">সব সেকশন</option>');
        }
    });

    // Select2 for student search
    $('#hifz_student_id').select2({
        dropdownParent: $('#addNewLessonModal'),
        theme: "bootstrap-5",
        placeholder: 'নাম বা রোল দিয়ে ছাত্র খুঁজুন',
        ajax: {
            url: "{{ route('api.search-students') }}",
            dataType: 'json',
            delay: 250,
            data: function (params) { 
                return { 
                    q: params.term,
                    class_id: $('#hifz_class_id').val(),
                    section_id: $('#hifz_section_id').val()
                }; 
            },
            processResults: function (data) {
                return { results: $.map(data, function (item) {
                    return { id: item.id, text: item.name + ' (রোল: ' + item.roll_no + ')' }
                })};
            },
        }
    });
});
</script>
@endpush