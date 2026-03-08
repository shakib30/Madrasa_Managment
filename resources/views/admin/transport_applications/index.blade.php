@extends('layouts.admin')
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><i class="bi bi-file-earmark-person text-primary"></i> পরিবহন আবেদনসমূহ</h4>
        </div>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form action="{{ route('admin.transport-applications.index') }}" method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">শ্রেণী</label>
                        <select name="class_id" id="class_id" class="form-select">
                            <option value="">সকল শ্রেণী</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                    {{ $class->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">শাখা</label>
                        <select name="section_id" id="section_id" class="form-select">
                            <option value="">সকল শাখা</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">স্ট্যাটাস</label>
                        <select name="status" class="form-select">
                            <option value="">সকল স্ট্যাটাস</option>
                            <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>অপেক্ষমান</option>
                            <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>অনুমোদিত</option>
                            <option value="Rejected" {{ request('status') == 'Rejected' ? 'selected' : '' }}>বাতিল</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">সার্চ</label>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="নাম, রোল বা আইডি">
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i></button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>আইডি</th>
                                <th>শিক্ষার্থী</th>
                                <th>শ্রেণী/শাখা</th>
                                <th>রুট ও স্টপেজ</th>
                                <th>মাসিক ফি</th>
                                <th>বরাদ্দকৃত গাড়ি</th>
                                <th>স্ট্যাটাস</th>
                                <th>অ্যাকশন</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($applications as $app)
                                <tr>
                                    <td>{{ $app->id }}</td>
                                    <td>
                                        <strong>{{ $app->student->name ?? 'N/A' }}</strong><br>
                                        <small class="text-muted">রোল: {{ $app->student->roll_no ?? 'N/A' }}</small>
                                    </td>
                                    <td>
                                        {{ $app->student->academicClass->name ?? 'N/A' }}<br>
                                        <small class="text-muted">{{ $app->student->section->name ?? 'N/A' }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $app->route->title ?? 'N/A' }}</span><br>
                                        <small class="text-muted"><i class="bi bi-geo-alt"></i>
                                            {{ $app->stop->stop_name ?? 'N/A' }}</small>
                                    </td>
                                    <td>৳{{ number_format($app->stop->monthly_fee ?? 0) }}</td>
                                    <td>
                                        @if($app->vehicle)
                                            <span class="badge bg-info text-dark">{{ $app->vehicle->vehicle_number }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($app->status == 'Pending')
                                            <span class="badge bg-warning text-dark">অপেক্ষমান</span>
                                        @elseif($app->status == 'Approved')
                                            <span class="badge bg-success">অনুমোদিত</span>
                                        @else
                                            <span class="badge bg-danger">বাতিল</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($app->status != 'Approved')
                                            <button class="btn btn-sm btn-success" data-bs-toggle="modal"
                                                data-bs-target="#approveModal{{ $app->id }}" title="অনুমোদন করুন">
                                                <i class="bi bi-check-circle"></i>
                                            </button>
                                        @endif
                                        @if($app->status != 'Rejected')
                                            <form action="{{ route('admin.transport-applications.update-status', $app->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="status" value="Rejected">
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('আপনি কি এই আবেদন বাতিল করতে চান?')" title="বাতিল করুন">
                                                    <i class="bi bi-x-circle"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>

                                <!-- Approve Modal -->
                                <div class="modal fade" id="approveModal{{ $app->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <form action="{{ route('admin.transport-applications.update-status', $app->id) }}"
                                            method="POST">
                                            @csrf @method('PUT')
                                            <input type="hidden" name="status" value="Approved">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">আবেদন অনুমোদন</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p><strong>শিক্ষার্থী:</strong> {{ $app->student->name ?? 'N/A' }}</p>
                                                    <p><strong>রুট:</strong> {{ $app->route->title ?? 'N/A' }}</p>
                                                    <p><strong>স্টপেজ:</strong> {{ $app->stop->stop_name ?? 'N/A' }}</p>

                                                    <div class="mb-3">
                                                        <label class="form-label">গাড়ি নির্বাচন করুন <span
                                                                class="text-danger">*</span></label>
                                                        <select name="vehicle_id" class="form-select" required>
                                                            <option value="">নির্বাচন করুন</option>
                                                            @if($app->route && $app->route->vehicles)
                                                                @foreach($app->route->vehicles as $vehicle)
                                                                    <option value="{{ $vehicle->id }}">{{ $vehicle->vehicle_number }}
                                                                        ({{ $vehicle->vehicle_model }}) - আসন:
                                                                        {{ $vehicle->seat_capacity }}
                                                                    </option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                        @if($app->route && $app->route->vehicles->count() == 0)
                                                            <div class="text-danger small mt-1">এই রুটে কোনো গাড়ি বরাদ্দ নেই।
                                                                প্রথমে রুটে গাড়ি বরাদ্দ করুন।</div>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-success" {{ ($app->route && $app->route->vehicles->count() == 0) ? 'disabled' : '' }}><i
                                                            class="bi bi-check-circle"></i> অনুমোদন করুন</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                                        কোনো আবেদন পাওয়া যায়নি
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $applications->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const classSelect = document.getElementById('class_id');
            const sectionSelect = document.getElementById('section_id');

            async function loadSections(classId, selectedSection = null) {
                sectionSelect.innerHTML = '<option value="">সকল শাখা</option>';
                if (!classId) return;

                try {
                    const response = await fetch(`/api/get-sections/${classId}`);
                    if (response.ok) {
                        const sections = await response.json();
                        sections.forEach(section => {
                            const option = document.createElement('option');
                            option.value = section.id;
                            option.textContent = section.name;
                            if (selectedSection && selectedSection == section.id) {
                                option.selected = true;
                            }
                            sectionSelect.appendChild(option);
                        });
                    }
                } catch (error) {
                    console.error('Error loading sections:', error);
                }
            }

            classSelect.addEventListener('change', (e) => loadSections(e.target.value));

            // Load initially if class is selected
            const initialClassId = "{{ request('class_id') }}";
            const initialSectionId = "{{ request('section_id') }}";
            if (initialClassId) {
                loadSections(initialClassId, initialSectionId);
            }
        });
    </script>
@endpush