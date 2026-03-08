@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4"><i class="bi bi-sliders"></i> ফি প্যাকেজ সেটআপ (ক্যাটাগরি ভিত্তিক)</h3>

    <div class="card shadow-sm">
        <div class="card-header bg-light border-bottom-0">
            <form action="{{ route('admin.fee-setup.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-bold">ক্লাস নির্বাচন করুন</label>
                    <select name="class_id" class="form-select" onchange="this.form.submit()">
                        <option value="">-- ক্লাস --</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>

        <div class="card-body">
            @if(request('class_id'))
                <form action="{{ route('admin.fee-setup.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="academic_class_id" value="{{ request('class_id') }}">

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> আপনি <strong>{{ $classes->find(request('class_id'))->name }}</strong> এর জন্য ফি সেট করছেন। টাকার ঘরে 0 দিলে ফ্রি ধরা হবে, ফাঁকা রাখলে ওই ফি প্রযোজ্য হবে না।
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th width="20%">ফি-এর নাম (Head)</th>
                                    
                                    {{-- ডাইনামিক কলাম লুপ --}}
                                    @foreach($studentCategories as $cat)
                                        <th>{{ $cat->name }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($feeCategories as $feeHead)
                                <tr>
                                    <td class="fw-bold">{{ $feeHead->name }}</td>
                                    
                                    {{-- ডাইনামিক ইনপুট ফিল্ড লুপ --}}
                                    @foreach($studentCategories as $cat)
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text">৳</span>
                                            <input type="number" 
                                                name="fees[{{ $feeHead->id }}][{{ $cat->id }}]" 
                                                class="form-control"
                                                value="{{ $feeSetups->where('fee_category_id', $feeHead->id)
                                                                    ->where('student_category', $cat->id) // ID দিয়ে ম্যাচ করা
                                                                    ->where('academic_class_id', request('class_id'))
                                                                    ->first()->amount ?? '' }}"
                                                placeholder="0">
                                        </div>
                                    </td>
                                    @endforeach
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="text-end mt-3">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-save"></i> সেভ করুন
                        </button>
                    </div>
                </form>
            @else
                <div class="text-center py-5 text-muted">
                    <h4>প্রথমে একটি ক্লাস নির্বাচন করুন</h4>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection