@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3>স্টাফ এবং শিক্ষক তালিকা</h3>
                <div class="d-flex align-items-center gap-2">
                    <form action="{{ route('admin.staff.index') }}" method="GET" class="d-flex align-items-center gap-2">
                        <div class="input-group input-group-sm">
                            <input type="text" name="search" class="form-control"
                                placeholder="Search name/phone/designation" value="{{ request('search') }}">
                            <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i></button>
                        </div>
                        <label class="small fw-bold text-nowrap mb-0">পেইজ:</label>
                        <select name="per_page" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach([10, 20, 30, 50, 100, 500, 1000] as $limit)
                                <option value="{{ $limit }}" {{ request('per_page', 20) == $limit ? 'selected' : '' }}>
                                    {{ $limit }}
                                </option>
                            @endforeach
                        </select>
                        @if(request('search'))
                            <a href="{{ route('admin.staff.index') }}" class="btn btn-sm btn-outline-secondary"><i
                                    class="bi bi-x-lg"></i></a>
                        @endif
                    </form>
                    <a href="{{ route('admin.staff.create') }}" class="btn btn-primary">নতুন স্টাফ যোগ করুন</a>
                </div>
            </div>
            <div class="card-body">
                @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div> @endif
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>নাম</th>
                                <th>পদবি</th>
                                <th>ভূমিকা (Role)</th>
                                <th>ফোন</th>
                                <th>যোগদানের তারিখ</th>
                                <th>স্ট্যাটাস</th>
                                <th>অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($staffMembers as $staff)
                                <tr>
                                    <td>{{ $staff->user->name }}</td>
                                    <td>{{ $staff->designation }}</td>
                                    <td>{{ $staff->user->role }}</td>
                                    <td>{{ $staff->phone }}</td>
                                    <td>{{ \Carbon\Carbon::parse($staff->join_date)->format('d M, Y') }}</td>
                                    <td>{!! $staff->status ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' !!}
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.staff.show', $staff->id) }}"
                                                class="btn btn-sm btn-info">দেখুন</a>
                                            <a href="{{ route('admin.staff.edit', $staff->id) }}"
                                                class="btn btn-sm btn-primary">এডিট</a>
                                            <button type="button" class="btn btn-sm btn-success promote-btn"
                                                data-bs-toggle="modal" data-bs-target="#promoteModal" data-id="{{ $staff->id }}"
                                                data-name="{{ $staff->user->name }}"
                                                data-designation="{{ $staff->designation }}"
                                                data-salary="{{ $staff->basic_salary }}">
                                                <i class="bi bi-graph-up-arrow"></i>
                                            </button>
                                            <form action="{{ route('admin.staff.destroy', $staff->id) }}" method="POST"
                                                onsubmit="return confirm('Are you sure?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    style="border-top-left-radius: 0; border-bottom-left-radius: 0;">ডিলিট</button>
                                            </form>
                                        </div>
                                        {{-- PROMOTION MODAL --}}
                                        <div class="modal fade" id="promoteModal" tabindex="-1">
                                            <div class="modal-dialog">
                                                <form action="{{ route('admin.staff.promote') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="staff_id" id="promote_staff_id">

                                                    <div class="modal-content">
                                                        <div class="modal-header bg-success text-white">
                                                            <h5 class="modal-title">স্টাফ প্রমোশন / ইনক্রিমেন্ট</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="alert alert-light border">
                                                                <strong>নাম:</strong> <span id="p_name"></span><br>
                                                                <strong>বর্তমান পদবী:</strong> <span
                                                                    id="p_old_desig"></span><br>
                                                                <strong>বর্তমান বেতন:</strong> <span id="p_old_salary"></span>
                                                                টাকা
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">নতুন পদবী (New Designation)</label>
                                                                <input type="text" name="new_designation" id="new_desig"
                                                                    class="form-control" required>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">নতুন মূল বেতন (New Salary)</label>
                                                                <input type="number" name="new_salary" id="new_salary"
                                                                    class="form-control fw-bold" step="0.01" required>
                                                            </div>

                                                            <div class="mb-3">
                                                                <label class="form-label">কার্যকর তারিখ</label>
                                                                <input type="date" name="promotion_date" class="form-control"
                                                                    value="{{ date('Y-m-d') }}" required>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">বন্ধ করুন</button>
                                                            <button type="submit" class="btn btn-success">আপডেট করুন</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No staff members found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($staffMembers->hasPages())
                    <div class="mt-4 border-top pt-3">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                            <div class="text-muted small">
                                দেখানো হচ্ছে <strong>{{ $staffMembers->firstItem() ?? 0 }}</strong> থেকে
                                <strong>{{ $staffMembers->lastItem() ?? 0 }}</strong> সর্বমোট
                                <strong>{{ $staffMembers->total() }}</strong> টি রেকর্ডের মধ্যে।
                            </div>
                            <div>
                                {{ $staffMembers->appends(request()->query())->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection



@push('scripts')
    <script>
        $(document).ready(function () {
            $('.promote-btn').on('click', function () {
                var id = $(this).data('id');
                var name = $(this).data('name');
                var desig = $(this).data('designation');
                var salary = $(this).data('salary');

                $('#promote_staff_id').val(id);
                $('#p_name').text(name);
                $('#p_old_desig').text(desig);
                $('#p_old_salary').text(salary);

                // ইনপুটে অটোমেটিক বর্তমান ভ্যালু বসানো (সুবিধার জন্য)
                $('#new_desig').val(desig);
                $('#new_salary').val(salary);
            });
        });
    </script>
@endpush