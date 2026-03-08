@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="card shadow-lg border-0 mx-auto" style="max-width: 600px;">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">কিতাব ইস্যু করুন</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.library.issue.store') }}" method="POST">
                @csrf
                
                {{-- Student Select2 --}}
                <div class="mb-4">
                    <label class="form-label fw-bold">ছাত্র নির্বাচন করুন</label>
                    <select name="student_id" id="student_id" class="form-select" required></select>
                </div>

                {{-- Book Select2 --}}
                <div class="mb-4">
                    <label class="form-label fw-bold">কিতাব নির্বাচন করুন</label>
                    <select name="book_id" id="book_id" class="form-select" required>
                        <option value="">-- কিতাব খুঁজুন --</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}">
                                {{ $book->title }} (মজুদ: {{ $book->available_qty }}) - {{ $book->author }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">ইস্যু তারিখ</label>
                        <input type="date" name="issue_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">ফেরত তারিখ (সম্ভাব্য)</label>
                        <input type="date" name="return_date" class="form-control">
                    </div>
                </div>

                <div class="text-end mt-3">
                    <a href="{{ route('admin.library.index') }}" class="btn btn-secondary me-2">ফিরে যান</a>
                    <button type="submit" class="btn btn-success px-4">ইস্যু করুন</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Select2 Student
    $('#student_id').select2({
        theme: "bootstrap-5",
        placeholder: 'ছাত্র খুঁজুন...',
        ajax: {
            url: "{{ route('api.search-students') }}",
            dataType: 'json',
            delay: 250,
            data: function (params) { return { q: params.term }; },
            processResults: function (data) {
                return { results: $.map(data, function (item) {
                    return { id: item.id, text: item.name + ' (' + item.roll_no + ')' }
                })};
            },
        }
    });

    // Select2 Book
    $('#book_id').select2({
        theme: "bootstrap-5",
        placeholder: 'কিতাব খুঁজুন...',
    });
});
</script>
@endpush
