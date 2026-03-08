@extends('layouts.admin')
@section('title', 'আচরণ রেকর্ড (Discipline)')

@section('content')
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold"><i class="bi bi-person-fill-exclamation me-2 text-primary"></i>নতুন রেকর্ড যুক্ত করুন
            </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.teacher.discipline.store') }}" method="POST">
                @csrf
                <div class="row g-3">

                    {{-- Student Search --}}
                    <div class="col-md-6">
                        <label class="form-label">ছাত্র খুঁজুন <span class="text-danger">*</span></label>
                        <select name="student_id" id="studentSearch" class="form-select" required>
                            <option value="">নাম বা রোল দিয়ে খুঁজুন...</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">তারিখ <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">ধরন <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            <option value="reward">পুরস্কার (Reward)</option>
                            <option value="warning">সতর্কতা (Warning)</option>
                            <option value="punishment">শাস্তি (Punishment)</option>
                            <option value="note">নোট (Note)</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">শিরোনাম/কারণ <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control"
                            placeholder="যেমন: ক্লাসে অমনোযোগী / পরীক্ষায় ভালো ফল" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">অভিভাবককে জানান?</label>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="notifyGuardian"
                                name="notify_guardian">
                            <label class="form-check-label" for="notifyGuardian">হ্যাঁ, অভিভাবককে SMS/WhatsApp পাঠান</label>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">বিস্তারিত বিবরণ (অপশনাল)</label>
                        <textarea name="description" class="form-control" rows="3"
                            placeholder="ঘটনার বিস্তারিত বর্ণনা..."></textarea>
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> সংরক্ষণ
                            করুন</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Recent History --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">আপনার যুক্ত করা সাম্প্রতিক রেকর্ড</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>তারিখ</th>
                        <th>ছাত্র</th>
                        <th>ধরন</th>
                        <th>শিরোনাম</th>
                        <th>বিস্তারিত</th>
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
                                'note' => ['নোট', 'primary', 'journal-text']
                            ];
                            $t = $types[$r->type] ?? ['N/A', 'secondary', 'circle'];
                        @endphp
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($r->date)->format('d M, Y') }}</td>
                            <td>
                                <div class="fw-bold">{{ $r->student->name }}</div>
                                <small class="text-muted">Roll: {{ $r->student->roll_no }}</small>
                            </td>
                            <td>
                                <span class="badge bg-{{ $t[1] }} bg-opacity-10 text-{{ $t[1] }} border border-{{ $t[1] }}">
                                    <i class="bi bi-{{ $t[2] }} me-1"></i> {{ $t[0] }}
                                </span>
                            </td>
                            <td class="fw-bold">{{ $r->title }}</td>
                            <td class="text-muted small">{{ Str::limit($r->description, 30) }}</td>
                            <td>
                                <a href="{{ route('admin.teacher.discipline.edit', $r->id) }}"
                                    class="btn btn-sm btn-light text-primary"><i class="bi bi-pencil-square"></i></a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">আপনি এখনো কোনো রেকর্ড যুক্ত করেননি।</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white border-0">
            {{ $records->links() }}
        </div>
    </div>

    @push('scripts')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <link rel="stylesheet"
            href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

        <script>
            $(document).ready(function () {
                $('#studentSearch').select2({
                    theme: 'bootstrap-5',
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
                                    return { text: item.name + ' (' + item.roll_no + ')', id: item.id }
                                })
                            };
                        },
                        cache: true
                    },
                    placeholder: 'ছাত্র খুঁজুন...',
                    minimumInputLength: 1
                });
            });
        </script>
    @endpush
@endsection