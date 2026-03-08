{{-- FILE: resources/views/fees/invoices/index.blade.php --}}

@extends('layouts.admin')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3>ইনভয়েসের তালিকা</h3>
        </div>
        <div class="card-body">
            {{-- Search/Filter Form --}}
            <form method="GET" action="{{ route('admin.invoices.index') }}" class="row g-3 mb-4 align-items-end">
                <div class="col-md-4">
                    <label for="student_id_search" class="form-label">ছাত্র খুঁজুন (নাম/রোল)</label>
                    <select name="student_id" id="student_id_search" class="form-select">
                        <option value="">সব ছাত্র</option>
                        @if(request('student_id') && $selectedStudent = App\Models\Student::find(request('student_id')))
                            <option value="{{ $selectedStudent->id }}" selected>
                                {{ $selectedStudent->name }} (রোল: {{ $selectedStudent->roll_no }})
                            </option>
                        @endif
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">স্ট্যাটাস</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">সব স্ট্যাটাস</option>
                        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                        <option value="partially_paid" {{ request('status') == 'partially_paid' ? 'selected' : '' }}>Partially
                            Paid</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="per_page" class="form-label">পেইজ</label>
                    <select name="per_page" id="per_page" class="form-select">
                        @foreach([10, 20, 30, 50, 100, 500, 1000] as $limit)
                            <option value="{{ $limit }}" {{ request('per_page', 20) == $limit ? 'selected' : '' }}>{{ $limit }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="d-grid gap-2">
                        <div class="d-flex gap-1">
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i>
                                ফিল্টার</button>
                            <a href="{{ route('admin.invoices.index') }}" class="btn btn-outline-secondary w-100"><i
                                    class="bi bi-arrow-clockwise"></i> রিসেট</a>
                        </div>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ইনভয়েস নং</th>
                            <th>ছাত্রের নাম</th>
                            <th>তারিখ</th>
                            <th>মোট টাকা</th>
                            <th>প্রদত্ত টাকা</th>
                            <th>বকেয়া</th>
                            <th>স্ট্যাটাস</th>
                            <th>অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoices as $invoice)
                            <tr>
                                <td>{{ $invoice->invoice_number }}</td>
                                <td>{{ $invoice->student->name ?? 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y') }}</td>
                                <td>{{ number_format($invoice->total_amount, 2) }}</td>
                                <td>{{ number_format($invoice->paid_amount, 2) }}</td>
                                <td>{{ number_format($invoice->due_amount, 2) }}</td>
                                <td>
                                    @if($invoice->status == 'paid')
                                        <span class="badge bg-success">Paid</span>
                                    @elseif($invoice->status == 'partially_paid')
                                        <span class="badge bg-warning text-dark">Partially Paid</span>
                                    @else
                                        <span class="badge bg-danger">Unpaid</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.invoices.show', $invoice->id) }}" class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i> দেখুন
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No invoices found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($invoices->hasPages())
                <div class="mt-4 border-top pt-3">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                        <div class="text-muted small">
                            দেখানো হচ্ছে <strong>{{ $invoices->firstItem() ?? 0 }}</strong> থেকে
                            <strong>{{ $invoices->lastItem() ?? 0 }}</strong> সর্বমোট <strong>{{ $invoices->total() }}</strong>
                            টি রেকর্ডের মধ্যে।
                        </div>
                        <div>
                            {{ $invoices->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            // Check if the select2 function exists
            if ($.fn.select2) {
                $('#student_id_search').select2({
                    theme: "bootstrap-5",
                    placeholder: 'নাম বা রোল দিয়ে ছাত্র খুঁজুন',
                    ajax: {
                        url: "{{ route('api.search-students') }}",
                        dataType: 'json',
                        delay: 250,
                        data: function (params) {
                            return {
                                q: params.term
                            };
                        },
                        processResults: function (data) {
                            return {
                                results: $.map(data, function (item) {
                                    return {
                                        id: item.id,
                                        text: `${item.name} (রোল: ${item.roll_no})`
                                    }
                                })
                            };
                        },
                        cache: true
                    },
                    dropdownParent: $('#student_id_search').parent()
                });
            } else {
                console.error("Select2 is not loaded correctly.");
            }
        });
    </script>
@endpush