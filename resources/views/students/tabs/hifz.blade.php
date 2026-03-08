<div class="tab-pane fade" id="hifz" role="tabpanel">
    <div class="d-flex justify-content-between align-items-center mb-3 mt-3">
        <h5 class="card-title"><i class="bi bi-book-half"></i> হিফজুল কুরআন অগ্রগতি</h5>
        <button type="button" class="btn btn-primary btn-sm shadow" data-bs-toggle="modal" data-bs-target="#addHifzModal">
            <i class="bi bi-plus-circle"></i> আজকের পাঠ যুক্ত করুন
        </button>
    </div>

    <div class="history-table-container">
        <table class="table table-hover table-bordered mb-0">
            <thead class="table-light">
                <tr>
                    <th>তারিখ</th>
                    <th>পারা নং</th>
                    <th>সবক</th>
                    <th>সবক পারা</th>
                    <th>আমুখতা</th>
                    <th>মন্তব্য</th>
                    <th width="80">অ্যাকশন</th>
                </tr>
            </thead>
            <tbody>
                @forelse($hifzRecords as $record)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($record->date)->format('d M, Y') }}</td>
                    <td class="text-center fw-bold">{{ $record->para_number }}</td>
                    <td>{{ $record->sabaq ?? '-' }}</td>
                    <td>{{ $record->sabaq_para ?? '-' }}</td>
                    <td>{{ $record->amukhuta ?? '-' }}</td>
                    <td><small class="text-muted">{{ $record->teacher_comment }}</small></td>
                    <td>
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-xs btn-outline-primary edit-hifz-btn"
                                data-bs-toggle="modal" data-bs-target="#editHifzModal"
                                data-id="{{ $record->id }}" data-date="{{ $record->date }}"
                                data-para="{{ $record->para_number }}" data-page="{{ $record->page_number }}"
                                data-sabaq="{{ $record->sabaq }}" data-sabaq-para="{{ $record->sabaq_para }}"
                                data-amukhuta="{{ $record->amukhuta }}" data-comment="{{ $record->teacher_comment }}">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <form action="{{ route('admin.hifz.destroy', $record->id) }}" method="POST" onsubmit="return confirm('ডিলিট করতে চান?')" style="display: inline-block;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-xs btn-outline-danger ms-1"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center p-4 text-muted">এখনো কোনো হিফজ রেকর্ড নেই।</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- ADD HIFZ MODAL --}}
<div class="modal fade" id="addHifzModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.hifz.store') }}" method="POST">
            @csrf
            <input type="hidden" name="student_id" value="{{ $student->id }}">
            <div class="modal-content">
                <div class="modal-header bg-light"><h5 class="modal-title">নতুন পাঠ যুক্ত করুন</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">তারিখ</label><input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required></div>
                    <div class="row">
                        <div class="col-6 mb-3"><label class="form-label">পারা</label><input type="number" name="para_number" class="form-control" min="1" max="30"></div>
                        <div class="col-6 mb-3"><label class="form-label">পৃষ্ঠা</label><input type="text" name="page_number" class="form-control"></div>
                    </div>
                    <div class="mb-3"><label class="form-label">সবক</label><input type="text" name="sabaq" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">সবক পারা</label><input type="text" name="sabaq_para" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">আমুখতা</label><input type="text" name="amukhuta" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">মন্তব্য</label><textarea name="teacher_comment" class="form-control" rows="2"></textarea></div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">সেভ করুন</button></div>
            </div>
        </form>
    </div>
</div>

{{-- EDIT HIFZ MODAL --}}
<div class="modal fade" id="editHifzModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editHifzForm" method="POST">
            @csrf @method('PUT')
            <div class="modal-content">
                <div class="modal-header bg-light"><h5 class="modal-title">পাঠ পরিবর্তন করুন</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">তারিখ</label><input type="date" name="date" id="edit_date" class="form-control" required></div>
                    <div class="row">
                        <div class="col-6 mb-3"><label class="form-label">পারা</label><input type="number" name="para_number" id="edit_para" class="form-control" min="1" max="30"></div>
                        <div class="col-6 mb-3"><label class="form-label">পৃষ্ঠা</label><input type="text" name="page_number" id="edit_page" class="form-control"></div>
                    </div>
                    <div class="mb-3"><label class="form-label">সবক</label><input type="text" name="sabaq" id="edit_sabaq" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">সবক পারা</label><input type="text" name="sabaq_para" id="edit_sabaq_para" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">আমুখতা</label><input type="text" name="amukhuta" id="edit_amukhuta" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">মন্তব্য</label><textarea name="teacher_comment" id="edit_comment" class="form-control" rows="2"></textarea></div>
                </div>
                <div class="modal-footer"><button type="submit" class="btn btn-primary">আপডেট করুন</button></div>
            </div>
        </form>
    </div>
</div>