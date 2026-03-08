@extends('layouts.admin')
@section('content')
    <div class="container-fluid">
        <h4 class="mb-4"><i class="bi bi-card-text text-primary"></i> প্রগ্রেস রিপোর্ট কার্ড</h4>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <form action="{{ route('admin.report-card.generate') }}" method="POST" target="_blank">@csrf
                            <div class="mb-3"><label class="form-label fw-bold">ছাত্র রেজিস্ট্রেশন আইডি *</label><input
                                    type="text" name="registration_id" class="form-control" required
                                    placeholder="ছাত্রের রেজিস্ট্রেশন আইডি নম্বর"></div>
                            <div class="mb-3"><label class="form-label fw-bold">পরীক্ষা *</label>
                                <select name="exam_id" class="form-select" required>
                                    @foreach(\App\Models\Exam::latest()->get() as $exam)
                                        <option value="{{ $exam->id }}">{{ $exam->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-printer"></i> রিপোর্ট কার্ড
                                তৈরি করুন</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-light border-0">
                    <div class="card-body">
                        <h5 class="text-primary"><i class="bi bi-info-circle"></i> তথ্য</h5>
                        <ul class="mb-0">
                            <li>ছাত্রের রেজিস্ট্রেশন আইডি এবং পরীক্ষা নির্বাচন করুন</li>
                            <li>স্বয়ংক্রিয়ভাবে সকল বিষয়ের নম্বর দেখাবে</li>
                            <li>হাজিরার তথ্যও অন্তর্ভুক্ত হবে</li>
                            <li>প্রিন্টযোগ্য ফরম্যাটে দেখাবে</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection