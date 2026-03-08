@extends('layouts.admin')
@section('content')
    <div class="container-fluid">
        <!-- Analytics Dashboard -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-white bg-success h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-white-50 small text-uppercase fw-bold">পুরস্কার (Rewards)</h6>
                                <h2 class="mb-0 fw-bold">{{ $counts['reward'] ?? 0 }}</h2>
                            </div>
                            <i class="bi bi-trophy fs-1 opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-white bg-warning h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-white-50 small text-uppercase fw-bold">সতর্কতা (Warnings)</h6>
                                <h2 class="mb-0 fw-bold">{{ $counts['warning'] ?? 0 }}</h2>
                            </div>
                            <i class="bi bi-exclamation-triangle fs-1 opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-white bg-danger h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-white-50 small text-uppercase fw-bold">শাস্তি (Punishments)</h6>
                                <h2 class="mb-0 fw-bold">{{ $counts['punishment'] ?? 0 }}</h2>
                            </div>
                            <i class="bi bi-x-circle fs-1 opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-white bg-info h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-white-50 small text-uppercase fw-bold">মোট রেকর্ড</h6>
                                <h2 class="mb-0 fw-bold">{{ $records->total() }}</h2>
                            </div>
                            <i class="bi bi-clipboard-data fs-1 opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <!-- Filter Section -->
            <div class="col-md-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-funnel"></i> ফিল্টার</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.discipline.index') }}" method="GET">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label small text-muted">তারিখ হতে</label>
                                    <input type="date" name="date_from" class="form-control form-control-sm"
                                        value="{{ request('date_from') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small text-muted">তারিখ পর্যন্ত</label>
                                    <input type="date" name="date_to" class="form-control form-control-sm"
                                        value="{{ request('date_to') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small text-muted">ধরন</label>
                                    <select name="type" class="form-select form-select-sm">
                                        <option value="">সব</option>
                                        <option value="reward" {{ request('type') == 'reward' ? 'selected' : '' }}>পুরস্কার
                                        </option>
                                        <option value="warning" {{ request('type') == 'warning' ? 'selected' : '' }}>সতর্কতা
                                        </option>
                                        <option value="punishment" {{ request('type') == 'punishment' ? 'selected' : '' }}>
                                            শাস্তি</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small text-muted">ক্লাস</label>
                                    <select name="class_id" class="form-select form-select-sm">
                                        <option value="">সব ক্লাস</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small text-muted">সেকশন</label>
                                    <select name="section_id" class="form-select form-select-sm">
                                        <option value="">সব সেকশন</option>
                                        @foreach($sections as $section)
                                            <option value="{{ $section->id }}" {{ request('section_id') == $section->id ? 'selected' : '' }}>{{ $section->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-12 text-end">
                                    <a href="{{ route('admin.discipline.index') }}"
                                        class="btn btn-sm btn-light border me-1">রিসেট</a>
                                    <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-search"></i>
                                        খুঁজুন</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Top Students -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold text-danger"><i class="bi bi-exclamation-circle"></i> সর্বোচ্চ নেতিবাচক
                            রেকর্ড</h6>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @forelse($topStudents as $student)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="fw-bold d-block">{{ $student->name }}</span>
                                        <small class="text-muted">Roll: {{ $student->roll_no }}</small>
                                    </div>
                                    <span class="badge bg-danger rounded-pill">{{ $student->total_issues }}</span>
                                </li>
                            @empty
                                <li class="list-group-item text-center text-muted">কোনো রেকর্ড নেই</li>
                            @endforelse
                        </ul>
                    </div>
                    <div class="card-footer bg-white border-0">
                        <canvas id="disciplineChart" style="max-height: 200px;"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0 fw-bold text-secondary">রেকর্ড তালিকা</h5>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRecordModal"><i
                    class="bi bi-plus-circle"></i> নতুন রেকর্ড</button>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0">{{ session('success') }}<button
        type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th>তারিখ</th>
                            <th>ছাত্র</th>
                            <th>ক্লাস</th>
                            <th>ধরন</th>
                            <th>শিরোনাম</th>
                            <th>পদক্ষেপ</th>
                            <th>অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($records as $r)
                            @php
                                $types = [
                                    'reward' => ['পুরস্কার', 'success', 'trophy'],
                                    'warning' => ['সতর্কতা', 'warning', 'exclamation-triangle'],
                                    'punishment' => ['শাস্তি', 'danger', 'x-circle'],
                                    'note' => ['নোট', 'info', 'journal-text']
                                ];
                                $currentType = $types[$r->type] ?? ['Unknown', 'secondary', 'question'];
                            @endphp
                            <tr>
                                <td class="text-nowrap">{{ $r->date->format('d M, Y') }}</td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold">{{ $r->student->name ?? 'N/A' }}</span>
                                        <span class="small text-muted">ID: {{ $r->student->student_id ?? '-' }}</span>
                                    </div>
                                </td>
                                <td><span
                                        class="badge bg-light text-dark border">{{ $r->student->academicClass->name ?? '-' }}</span>
                                </td>
                                <td><span class="badge bg-{{ $currentType[1] }}"><i class="bi bi-{{ $currentType[2] }}"></i>
                                        {{ $currentType[0] }}</span></td>
                                <td class="fw-bold text-dark">{{ $r->title }}</td>
                                <td>{{ $r->action_taken ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('admin.discipline.edit', $r->id) }}"
                                        class="btn btn-sm btn-light text-primary me-1"><i class="bi bi-pencil-square"></i></a>
                                    <form action="{{ route('admin.discipline.destroy', $r->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Are you sure?')">@csrf
                                        @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i
                                                class="bi bi-trash"></i></button></form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="bi bi-clipboard-x fs-1 opacity-25"></i>
                                    <p class="mt-2 text-muted">কোনো রেকর্ড পাওয়া যায়নি</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($records->hasPages())
            <div class="card-footer bg-white border-0 py-3">{{ $records->links() }}</div>@endif
        </div>
    </div>

    <div class="modal fade" id="addRecordModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.discipline.store') }}" method="POST">@csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">নতুন শৃঙ্খলা রেকর্ড</h5><button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">ছাত্র খুঁজুন *</label>
                            <select name="student_id" class="form-select" id="studentSearch" required
                                style="width: 100%;"></select>
                        </div>
                        <div class="form-check mb-3 bg-light p-2 rounded border">
                            <input class="form-check-input ms-1" type="checkbox" name="notify_guardian" value="1"
                                id="notifyGuardian" checked>
                            <label class="form-check-label ms-2 fw-medium" for="notifyGuardian">
                                <i class="bi bi-whatsapp text-success"></i> অভিভাবককে নোটিফিকেশন পাঠান
                            </label>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3"><label class="form-label">তারিখ *</label><input type="date" name="date"
                                    class="form-control" value="{{ date('Y-m-d') }}" required></div>
                            <div class="col-6 mb-3"><label class="form-label">ধরন *</label>
                                <select name="type" class="form-select" required>
                                    <option value="reward">🏆 পুরস্কার</option>
                                    <option value="warning">⚠️ সতর্কতা</option>
                                    <option value="punishment">❌ শাস্তি</option>
                                    <option value="note">📝 নোট</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3"><label class="form-label">শিরোনাম *</label><input type="text" name="title"
                                class="form-control" required placeholder="যেমন: ক্লাসে অনুপস্থিতি"></div>
                        <div class="mb-3"><label class="form-label">বিবরণ</label><textarea name="description"
                                class="form-control" rows="3" placeholder="বিস্তারিত লিখুন..."></textarea></div>
                        <div class="mb-3"><label class="form-label">গৃহীত পদক্ষেপ</label><input type="text"
                                name="action_taken" class="form-control" placeholder="যেমন: অভিভাবককে ফোন করা হয়েছে"></div>
                    </div>
                    <div class="modal-footer"><button type="submit" class="btn btn-primary px-4">সেভ করুন</button></div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#studentSearch').select2({
                theme: 'bootstrap-5',
                dropdownParent: $('#addRecordModal'),
                placeholder: 'ছাত্রের নাম বা রোল লিখুন...',
                minimumInputLength: 1,
                ajax: {
                    url: '{{ route("api.search-students") }}',
                    dataType: 'json',
                    delay: 250,
                    data: function (params) {
                        return {
                            q: params.term // search term
                        };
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