@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-calendar-week"></i> নতুন রুটিন যোগ করুন</h3>
        <a href="{{ route('admin.routine.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> ফিরে যান
        </a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.routine.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">ক্লাস *</label>
                                <select name="academic_class_id" class="form-select" required>
                                    <option value="">নির্বাচন করুন</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}">{{ $class->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">দিন *</label>
                                <select name="day" class="form-select" required>
                                    <option value="">নির্বাচন করুন</option>
                                    <option value="Monday">সোমবার</option>
                                    <option value="Tuesday">মঙ্গলবার</option>
                                    <option value="Wednesday">বুধবার</option>
                                    <option value="Thursday">বৃহস্পতিবার</option>
                                    <option value="Friday">শুক্রবার</option>
                                    <option value="Saturday">শনিবার</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">পিরিয়ড নং *</label>
                                <input type="number" name="period" class="form-control" min="1" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">শুরুর সময় *</label>
                                <input type="time" name="start_time" class="form-control" required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">শেষের সময় *</label>
                                <input type="time" name="end_time" class="form-control" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">বিষয় *</label>
                                <select name="subject_id" class="form-select" required>
                                    <option value="">নির্বাচন করুন</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">শিক্ষক *</label>
                                <select name="teacher_id" class="form-select" required>
                                    <option value="">নির্বাচন করুন</option>
                                    @foreach($teachers as $teacher)
                                        <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">রুম</label>
                                <input type="text" name="room" class="form-control" placeholder="যেমন: Room 101">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">একাডেমিক বছর *</label>
                                <input type="text" name="academic_year" class="form-control" value="{{ date('Y') }}" required>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-save"></i> সেভ করুন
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
