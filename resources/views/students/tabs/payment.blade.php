<div class="tab-pane fade show active" id="payment" role="tabpanel">
    <div class="d-flex justify-content-between mb-3">
        <h5 class="card-title">সকল ফি প্রদানের বিবরণ</h5>
        <a href="{{ route('admin.fee-collection.create') }}?student_id={{$student->id}}" class="btn btn-sm btn-success shadow">+ ফি জমা নিন</a>
    </div>
    
    <div class="history-table-container">
        <table class="table table-hover table-bordered mb-0">
            <thead class="table-light">
                <tr>
                    <th>ইনভয়েস</th>
                    <th>তারিখ</th>
                    <th>বিবরণ</th>
                    <th>মোট</th>
                    <th>জমা</th>
                    <th>বকেয়া</th>
                    <th>স্ট্যাটাস</th>
                    <th>অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                @forelse($student->invoices as $invoice)
                <tr class="filterable-row" data-year="{{ $invoice->year }}">
                    <td>{{ $invoice->invoice_number }}</td>
                    <td>{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d M, Y') }}</td>
                    <td>{{ $invoice->month }} {{ $invoice->year }}</td>
                    <td>{{ number_format($invoice->total_amount, 2) }}</td>
                    <td class="text-success">{{ number_format($invoice->paid_amount, 2) }}</td>
                    <td class="text-danger fw-bold">{{ number_format($invoice->due_amount, 2) }}</td>
                    <td>
                        @if($invoice->due_amount <= 0) <span class="badge bg-success">পরিশোধিত</span>
                        @elseif($invoice->paid_amount > 0) <span class="badge bg-warning text-dark">আংশিক</span>
                        @else <span class="badge bg-danger">বকেয়া</span> @endif
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            {{-- প্রিন্ট বাটন --}}
                            <a href="{{ route('admin.invoices.show', $invoice->id) }}" target="_blank" class="btn btn-xs btn-outline-dark" title="রশিদ">
                                <i class="bi bi-printer"></i>
                            </a>

                            {{-- এডিট বাটন --}}
                            <a href="{{ route('admin.invoices.edit', $invoice->id) }}" class="btn btn-xs btn-outline-primary" title="এডিট">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            {{-- ডিলিট বাটন --}}
                            <form action="{{ route('admin.invoices.destroy', $invoice->id) }}" method="POST" onsubmit="return confirm('সতর্কতা: আপনি কি নিশ্চিত এই পেমেন্ট রেকর্ডটি মুছে ফেলতে চান?')" style="display: inline-block;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-xs btn-outline-danger ms-1" title="ডিলিট">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted p-4">কোনো পেমেন্ট রেকর্ড নেই।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>