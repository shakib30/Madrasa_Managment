@extends('layouts.admin')
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><i class="bi bi-people text-primary"></i> গার্ডিয়ান / অভিভাবক ব্যবস্থাপনা</h4>
            <div class="d-flex gap-2">
                <form action="{{ route('admin.guardians.index') }}" method="GET" class="d-flex">
                    <input type="text" name="search" class="form-control me-2" placeholder="নাম বা ফোন খুঁজুন..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-outline-primary"><i class="bi bi-search"></i></button>
                </form>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addGuardianModal"><i
                    class="bi bi-plus-circle"></i> নতুন গার্ডিয়ান</button>
            </div>
        </div>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button"
        class="btn-close" data-bs-dismiss="alert"></button></div>@endif

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>নাম</th>
                            <th>ফোন</th>
                            <th>সম্পর্ক</th>
                            <th>সন্তান</th>
                            <th>অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($guardians as $g)
                            <tr>
                                <td>{{ $g->name }}</td>
                                <td>{{ $g->phone }}</td>
                                <td>@php $rel = ['father' => 'পিতা', 'mother' => 'মাতা', 'guardian' => 'অভিভাবক']; @endphp
                                    {{ $rel[$g->relation] ?? $g->relation }}</td>
                                <td><span class="badge bg-info">{{ $g->students_count }}</span></td>
                                <td>
                                    <a href="{{ route('admin.guardians.edit', $g->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                    <a href="{{ route('admin.guardians.show', $g->id) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                                    <form action="{{ route('admin.guardians.destroy', $g->id) }}" method="POST"
                                        class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('নিশ্চিত?')"><i
                                                class="bi bi-trash"></i></button></form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">কোনো গার্ডিয়ান নেই</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($guardians->hasPages())
            <div class="card-footer">{{ $guardians->links() }}</div>@endif
        </div>
    </div>

    <!-- New Guardian Modal -->
    <div class="modal fade" id="addGuardianModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.guardians.store') }}" method="POST">@csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">নতুন গার্ডিয়ান</h5><button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Student Selection for Auto-fill -->
                        <div class="mb-3 p-3 bg-light rounded border">
                            <label class="form-label text-primary fw-bold">ছাত্র নির্বাচন করুন (তথ্য অটো-ফিলের জন্য)</label>
                            <select id="student_select" class="form-select select2-ajax" style="width: 100%;">
                                <option value="">-- প্রথমে ছাত্র খুঁজুন --</option>
                            </select>
                            <small class="text-muted">পিতা/মাতার নাম ও ফোন অটোমেটিক চলে আসবে।</small>
                        </div>

                        <div class="mb-3"><label class="form-label">নাম *</label><input type="text" name="name" id="guardian_name"
                                class="form-control" required></div>
                        <div class="row">
                            <div class="col-6 mb-3"><label class="form-label">ফোন *</label><input type="text" name="phone" id="guardian_phone"
                                    class="form-control" required></div>
                            <div class="col-6 mb-3"><label class="form-label">সম্পর্ক</label>
                                <select name="relation" id="guardian_relation" class="form-select">
                                    <option value="father">পিতা</option>
                                    <option value="mother">মাতা</option>
                                    <option value="guardian">অভিভাবক</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3"><label class="form-label">পাসওয়ার্ড * (পোর্টাল লগইন)</label><input type="text"
                                name="password" class="form-control" required value="{{ rand(100000, 999999) }}"><small
                                class="text-muted">এই পাসওয়ার্ড অভিভাবককে জানাতে হবে</small></div>
                        <div class="mb-3"><label class="form-label">ইমেইল</label><input type="email" name="email"
                                class="form-control"></div>
                        <div class="mb-3"><label class="form-label">ঠিকানা</label><input type="text" name="address" id="guardian_address"
                                class="form-control"></div>
                        <!-- Hidden Student ID -->
                        <input type="hidden" name="linked_student_id" id="linked_student_id">
                    </div>
                    <div class="modal-footer"><button type="submit" class="btn btn-primary">সেভ</button></div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize Select2 for Student Search
        $('#student_select').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#addGuardianModal'), // Important for modal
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
                                text: item.name + ' (' + item.roll_no + ')',
                                id: item.id
                            }
                        })
                    };
                },
                cache: true
            },
            placeholder: 'ছাত্রের নাম বা রোল লিখুন...',
            minimumInputLength: 1
        });

        // Store fetched student data
        let fetchedStudentData = null;

        // On Student Select
        $('#student_select').on('select2:select', function (e) {
            var data = e.params.data;
            var studentId = data.id;
            $('#linked_student_id').val(studentId); // Set hidden input

            // Fetch detail info
            $.ajax({
                url: '/api/get-student-details/' + studentId,
                type: 'GET',
                success: function(response) {
                    fetchedStudentData = response;
                    autoFillGuardianData();
                }
            });
        });

        // On Relation Change
        $('#guardian_relation').on('change', function() {
            autoFillGuardianData();
        });

        function autoFillGuardianData() {
            if (!fetchedStudentData) return;

            var relation = $('#guardian_relation').val();
            var nameField = $('#guardian_name');
            var phoneField = $('#guardian_phone');
            var addressField = $('#guardian_address');

            // Always fill address if empty or overwrite? Let's overwrite for convenience
            if(fetchedStudentData.address) {
                addressField.val(fetchedStudentData.address);
            }

            if (relation === 'father') {
                if(fetchedStudentData.father_name) nameField.val(fetchedStudentData.father_name);
                if(fetchedStudentData.phone) phoneField.val(fetchedStudentData.phone);
            } else if (relation === 'mother') {
                if(fetchedStudentData.mother_name) nameField.val(fetchedStudentData.mother_name);
                // Mother might not have phone in student table, usually shared or 'phone' is father's. 
                // We keep the main phone for now.
                if(fetchedStudentData.phone) phoneField.val(fetchedStudentData.phone);
            } else {
                // Guardian - Maybe user wants to keep blank or keep existing
            }
        }
    });
</script>
@endpush