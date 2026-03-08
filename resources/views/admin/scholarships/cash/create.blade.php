@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0 text-primary fw-bold"><i class="bi bi-cash-coin me-2"></i> নগদ বৃত্তি প্রদান (Cash
                    Disbursement)</h4>
                <p class="text-muted small mb-0">সরাসরি তহবিল থেকে ছাত্রকে নগদ অর্থ প্রদান করুন</p>
            </div>
            <a href="{{ route('admin.scholarship-funds.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> ফিরে যান
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        @if(session('error'))
                            <div class="alert alert-danger mb-4">{{ session('error') }}</div>
                        @endif
                        @if(session('success'))
                            <div class="alert alert-success mb-4">{{ session('success') }}</div>
                        @endif

                        <form action="{{ route('scholarships.cash.store') }}" method="POST">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label fw-bold text-secondary">তহবিল নির্বাচন করুন <span
                                        class="text-danger">*</span></label>
                                <select name="scholarship_fund_id" class="form-select form-select-lg" required>
                                    <option value="">তহবিল বাছুন...</option>
                                    @foreach($funds as $fund)
                                        <option value="{{ $fund->id }}">
                                            {{ $fund->name }} (ব্যালেন্স: ৳{{ number_format($fund->current_balance) }})
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text">যে তহবিল থেকে টাকা দেওয়া হবে।</div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-secondary">শিক্ষার্থী নির্বাচন করুন <span
                                        class="text-danger">*</span></label>
                                <select name="student_id" id="studentSearch" class="form-select form-select-lg"
                                    required></select>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary">টাকার পরিমাণ <span
                                            class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light fw-bold">৳</span>
                                        <input type="number" name="amount" class="form-control form-control-lg"
                                            placeholder="500" required min="1">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-secondary">প্রদানের কারণ <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="reason" class="form-control form-control-lg"
                                        placeholder="যেমন: বই ক্রয়, চিকিৎসা সহায়তা..." required>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg fw-bold"
                                    onclick="return confirm('আপনি কি নিশ্চিত যে আপনি এই ট্রানজেকশনটি সম্পন্ন করতে চান? এটি তহবিল থেকে টাকা কেটে নেবে।')">
                                    <i class="bi bi-check-circle-fill me-2"></i> নিশ্চিত করুন ও প্রদান করুন
                                </button>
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
            $('#studentSearch').select2({
                theme: 'bootstrap-5',
                placeholder: 'ছাত্রের নাম বা রোল লিখুন...',
                minimumInputLength: 1,
                ajax: {
                    url: '{{ route("api.search-students") }}',
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return { q: params.term };
                    },
                    processResults: function (data) {
                        return {
                            results: $.map(data, function (item) {
                                return {
                                    text: item.name + ' (Roll: ' + item.roll_no + ')',
                                    id: item.id
                                }
                            })
                        };
                    },
                    cache: true
                }
            });
        });
    </script>
@endpush