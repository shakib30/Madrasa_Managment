@extends('layouts.admin')
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><i class="bi bi-signpost-split text-primary"></i> রুট ও স্টপেজ ব্যবস্থাপনা</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRouteModal"><i
                    class="bi bi-plus-circle"></i> নতুন রুট</button>
        </div>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button"
        class="btn-close" data-bs-dismiss="alert"></button></div>@endif

        <div class="row g-3">
            @forelse($routes as $route)
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <h5 class="fw-bold"><i class="bi bi-signpost-split text-primary"></i> {{ $route->title }}</h5>
                                <div>
                                    @if($route->status)
                                        <span class="badge bg-success">সক্রিয়</span>
                                    @else
                                        <span class="badge bg-danger">নিষ্ক্রিয়</span>
                                    @endif
                                </div>
                            </div>
                            <div class="mb-2"><small class="text-muted"><i class="bi bi-pin-map"></i> 
                                {{ $route->start_point ?? 'N/A' }} - {{ $route->end_point ?? 'N/A' }}
                            </small></div>
                            <div class="mb-3">
                                <strong>বরাদ্দকৃত যানবাহন:</strong>
                                @forelse($route->vehicles as $v)
                                    <span class="badge bg-secondary">{{ $v->vehicle_number }}</span>
                                @empty
                                    <small class="text-muted">কোনো গাড়ি নেই</small>
                                @endforelse
                            </div>

                            <h6>স্টপেজসমূহ:</h6>
                            <ul class="list-group list-group-flush mb-3">
                                @foreach($route->stops as $stop)
                                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                        <div>
                                            <i class="bi bi-geo-alt text-danger"></i> {{ $stop->stop_name }}
                                            <div class="small text-muted">
                                                @if($stop->pickup_time) <i class="bi bi-clock"></i> পিকআপ: {{ date('h:i A', strtotime($stop->pickup_time)) }} @endif
                                                @if($stop->drop_time) | ড্রপ: {{ date('h:i A', strtotime($stop->drop_time)) }} @endif
                                            </div>
                                        </div>
                                        <span class="badge bg-primary rounded-pill">৳{{ number_format($stop->monthly_fee) }}/মাস</span>
                                    </li>
                                @endforeach
                            </ul>
                            
                            <hr>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editRouteModal{{ $route->id }}"><i class="bi bi-pencil"></i> এডিট</button>
                            <form action="{{ route('admin.transport-routes.destroy', $route->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('আপনি কি নিশ্চিত?')"><i class="bi bi-trash"></i> মুছুন</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Edit Route Modal -->
                <div class="modal fade" id="editRouteModal{{ $route->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <form action="{{ route('admin.transport-routes.update', $route->id) }}" method="POST">
                            @csrf @method('PUT')
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">রুট এডিট</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3"><label class="form-label">রুটের নাম *</label><input type="text" name="title" class="form-control" value="{{ $route->title }}" required></div>
                                    <div class="row">
                                        <div class="col-6 mb-3"><label class="form-label">শুরুর স্থান</label><input type="text" name="start_point" class="form-control" value="{{ $route->start_point }}"></div>
                                        <div class="col-6 mb-3"><label class="form-label">গন্তব্য স্থান</label><input type="text" name="end_point" class="form-control" value="{{ $route->end_point }}"></div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">বরাদ্দকৃত যানবাহন</label>
                                        <select name="vehicles[]" class="form-select" multiple>
                                            @foreach($vehicles as $v)
                                                <option value="{{ $v->id }}" {{ $route->vehicles->contains($v->id) ? 'selected' : '' }}>{{ $v->vehicle_number }} ({{ $v->vehicle_model }})</option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">Ctrl চেপে একাধিক গাড়ি নির্বাচন করতে পারেন।</small>
                                    </div>
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" name="status" value="1" {{ $route->status ? 'checked' : '' }} id="statusCheckEdit{{ $route->id }}">
                                        <label class="form-check-label" for="statusCheckEdit{{ $route->id }}">সক্রিয়</label>
                                    </div>

                                    <hr>
                                    <h6 class="fw-bold">স্টপেজসমূহ</h6>
                                    <div id="editStopsContainer{{ $route->id }}">
                                        @foreach($route->stops as $index => $stop)
                                            <div class="row g-2 align-items-end mb-2 stop-row">
                                                <input type="hidden" name="stops[{{ $index }}][id]" value="{{ $stop->id }}">
                                                <div class="col-md-3">
                                                    <label class="form-label small">স্টপের নাম *</label>
                                                    <input type="text" name="stops[{{ $index }}][stop_name]" class="form-control form-control-sm" value="{{ $stop->stop_name }}" required>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label small">পিকআপ সময়</label>
                                                    <input type="time" name="stops[{{ $index }}][pickup_time]" class="form-control form-control-sm" value="{{ $stop->pickup_time }}">
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label small">ড্রপ সময়</label>
                                                    <input type="time" name="stops[{{ $index }}][drop_time]" class="form-control form-control-sm" value="{{ $stop->drop_time }}">
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label small">মাসিক ফি (৳)*</label>
                                                    <input type="number" name="stops[{{ $index }}][monthly_fee]" class="form-control form-control-sm" value="{{ $stop->monthly_fee }}" required>
                                                </div>
                                                <div class="col-md-1 text-end">
                                                    <button type="button" class="btn btn-sm btn-danger remove-stop-btn"><i class="bi bi-trash"></i></button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-sm btn-secondary mt-2 add-edit-stop-btn" data-route-id="{{ $route->id }}"><i class="bi bi-plus"></i> আরেকটি স্টপেজ যোগ করুন</button>

                                </div>
                                <div class="modal-footer"><button type="submit" class="btn btn-primary">আপডেট</button></div>
                            </div>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5"><i class="bi bi-signpost-split fs-1"></i>
                    <p>কোনো রুট নেই</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Add Route Modal -->
    <div class="modal fade" id="addRouteModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form action="{{ route('admin.transport-routes.store') }}" method="POST">@csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">নতুন রুট</h5><button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3"><label class="form-label">রুটের নাম *</label><input type="text" name="title" class="form-control" required></div>
                        <div class="row">
                            <div class="col-6 mb-3"><label class="form-label">শুরুর স্থান</label><input type="text" name="start_point" class="form-control"></div>
                            <div class="col-6 mb-3"><label class="form-label">গন্তব্য স্থান</label><input type="text" name="end_point" class="form-control"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">বরাদ্দকৃত যানবাহন</label>
                            <select name="vehicles[]" class="form-select" multiple>
                                @foreach($vehicles as $v)
                                    <option value="{{ $v->id }}">{{ $v->vehicle_number }} ({{ $v->vehicle_model }})</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Ctrl চেপে একাধিক গাড়ি নির্বাচন করতে পারেন।</small>
                        </div>
                        <div class="mb-3 form-check d-none">
                            <input type="checkbox" class="form-check-input" name="status" value="1" checked>
                        </div>
                        
                        <hr>
                        <h6 class="fw-bold">স্টপেজসমূহ <span class="text-danger">*</span></h6>
                        <div id="addStopsContainer">
                            <div class="row g-2 align-items-end mb-2 stop-row">
                                <div class="col-md-3">
                                    <label class="form-label small">স্টপের নাম *</label>
                                    <input type="text" name="stops[0][stop_name]" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small">পিকআপ সময়</label>
                                    <input type="time" name="stops[0][pickup_time]" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small">ড্রপ সময়</label>
                                    <input type="time" name="stops[0][drop_time]" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small">মাসিক ফি (৳)*</label>
                                    <input type="number" name="stops[0][monthly_fee]" class="form-control form-control-sm" value="0" required>
                                </div>
                                <div class="col-md-1 text-end">
                                    <button type="button" class="btn btn-sm btn-danger remove-stop-btn" disabled><i class="bi bi-trash"></i></button>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-secondary mt-2" id="addStopBtn"><i class="bi bi-plus"></i> আরেকটি স্টপেজ যোগ করুন</button>

                    </div>
                    <div class="modal-footer"><button type="submit" class="btn btn-primary">সেভ</button></div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let stopIndex = 1;

        // Add stop handler for create form
        document.getElementById('addStopBtn').addEventListener('click', function() {
            const container = document.getElementById('addStopsContainer');
            const currentIndex = stopIndex++;
            const row = document.createElement('div');
            row.className = 'row g-2 align-items-end mb-2 stop-row';
            row.innerHTML = `
                <div class="col-md-3">
                    <input type="text" name="stops[${currentIndex}][stop_name]" class="form-control form-control-sm" required placeholder="স্টপের নাম">
                </div>
                <div class="col-md-3">
                    <input type="time" name="stops[${currentIndex}][pickup_time]" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <input type="time" name="stops[${currentIndex}][drop_time]" class="form-control form-control-sm">
                </div>
                <div class="col-md-2">
                    <input type="number" name="stops[${currentIndex}][monthly_fee]" class="form-control form-control-sm" value="0" required>
                </div>
                <div class="col-md-1 text-end">
                    <button type="button" class="btn btn-sm btn-danger remove-stop-btn"><i class="bi bi-trash"></i></button>
                </div>
            `;
            container.appendChild(row);
            attachRemoveEvent(row.querySelector('.remove-stop-btn'));
        });

        // Add stop handler for edit forms
        document.querySelectorAll('.add-edit-stop-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const routeId = this.dataset.routeId;
                const container = document.getElementById('editStopsContainer' + routeId);
                const currentIndex = new Date().getTime(); // Unique index
                const row = document.createElement('div');
                row.className = 'row g-2 align-items-end mb-2 stop-row';
                row.innerHTML = `
                    <div class="col-md-3">
                        <input type="text" name="stops[${currentIndex}][stop_name]" class="form-control form-control-sm" required placeholder="স্টপের নাম">
                    </div>
                    <div class="col-md-3">
                        <input type="time" name="stops[${currentIndex}][pickup_time]" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <input type="time" name="stops[${currentIndex}][drop_time]" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="stops[${currentIndex}][monthly_fee]" class="form-control form-control-sm" value="0" required>
                    </div>
                    <div class="col-md-1 text-end">
                        <button type="button" class="btn btn-sm btn-danger remove-stop-btn"><i class="bi bi-trash"></i></button>
                    </div>
                `;
                container.appendChild(row);
                attachRemoveEvent(row.querySelector('.remove-stop-btn'));
            });
        });

        // Attach event to existing remove buttons
        document.querySelectorAll('.remove-stop-btn').forEach(btn => {
            attachRemoveEvent(btn);
        });

        function attachRemoveEvent(btn) {
            btn.addEventListener('click', function() {
                if (btn.hasAttribute('disabled')) return;
                this.closest('.stop-row').remove();
            });
        }
    });
</script>
@endsection
