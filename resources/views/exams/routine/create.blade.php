@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="card shadow-sm border-0 mx-auto" style="max-width: 800px;">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">পরীক্ষার রুটিন তৈরি করুন</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.exam.routine.store') }}" method="POST">
                @csrf
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">পরীক্ষা নির্বাচন করুন</label>
                        <select name="exam_id" class="form-select" required>
                            <option value="">-- নির্বাচন করুন --</option>
                            @foreach($exams as $exam)
                                <option value="{{ $exam->id }}">{{ $exam->name }} ({{ $exam->academic_year }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">ক্লাস</label>
                        <select name="academic_class_id" class="form-select" required>
                            <option value="">-- নির্বাচন করুন --</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label class="form-label">বিষয়</label>
                        <select name="subject_id" class="form-select" required>
                            <option value="">-- নির্বাচন করুন --</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">তারিখ</label>
                        <input type="date" name="date" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">রুম নম্বর</label>
                        <input type="text" name="room_number" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">শুরুর সময়</label>
                        <input type="time" name="start_time" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">শেষ সময়</label>
                        <input type="time" name="end_time" class="form-control" required>
                    </div>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-success px-4">সেভ করুন</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
