@extends('layouts.admin')
@section('title', 'আচরণ রেকর্ড এডিট')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">আচরণ রেকর্ড আপডেট করুন</h5>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('admin.discipline.update', $discipline->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="alert alert-info d-flex align-items-center mb-4">
                                <i class="bi bi-info-circle-fill fs-4 me-3"></i>
                                <div>
                                    <strong>ছাত্র:</strong> {{ $discipline->student->name }} (Roll:
                                    {{ $discipline->student->roll_no }})<br>
                                    <span class="small text-muted">রেকর্ডটি এডিট করা হচ্ছে। ছাত্র পরিবর্তন করা যাবে
                                        না।</span>
                                </div>
                            </div>

                            <input type="hidden" name="student_id" value="{{ $discipline->student_id }}">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">তারিখ <span class="text-danger">*</span></label>
                                    <input type="date" name="date" class="form-control"
                                        value="{{ $discipline->date->format('Y-m-d') }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">ধরন <span class="text-danger">*</span></label>
                                    <select name="type" class="form-select" required>
                                        <option value="reward" {{ $discipline->type == 'reward' ? 'selected' : '' }}>পুরস্কার
                                            (Reward)</option>
                                        <option value="warning" {{ $discipline->type == 'warning' ? 'selected' : '' }}>সতর্কতা
                                            (Warning)</option>
                                        <option value="punishment" {{ $discipline->type == 'punishment' ? 'selected' : '' }}>
                                            শাস্তি (Punishment)</option>
                                        <option value="note" {{ $discipline->type == 'note' ? 'selected' : '' }}>নোট (Note)
                                        </option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">শিরোনাম/কারণ <span class="text-danger">*</span></label>
                                    <input type="text" name="title" class="form-control" value="{{ $discipline->title }}"
                                        required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">বিস্তারিত বিবরণ</label>
                                    <textarea name="description" class="form-control"
                                        rows="4">{{ $discipline->description }}</textarea>
                                </div>

                                <div class="col-12 text-end mt-4">
                                    <a href="{{ route('admin.discipline.index') }}" class="btn btn-secondary me-2">ফিরে
                                        যান</a>
                                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> আপডেট
                                        করুন</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection