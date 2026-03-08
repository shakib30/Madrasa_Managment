@extends('layouts.admin')

@section('content')

    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            .card {
                border: none !important;
                shadow: none !important;
            }

            .table th,
            .table td {
                border: 1px solid #000 !important;
            }
        }
    </style>

    <div class="container-fluid">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <h3><i class="bi bi-house-door-fill"></i> হোস্টেল ব্যবস্থাপনা</h3>
            <div>
                <a href="{{ route('admin.hostel.fix-data') }}" class="btn btn-warning text-dark me-2"
                    onclick="return confirm('এটি পুরনো ডাটা ফিক্স করবে। আপনি কি নিশ্চিত?')">
                    <i class="bi bi-tools"></i> ডাটা ফিক্স
                </a>
                <a href="{{ route('admin.hostel.setup') }}" class="btn btn-info text-white me-2">
                    <i class="bi bi-gear"></i> সেটআপ (বিল্ডিং/রুম)
                </a>
                <button onclick="window.print()" class="btn btn-outline-dark me-2">
                    <i class="bi bi-printer"></i> প্রিন্ট তালিকা
                </button>
                <a href="{{ route('admin.hostel.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> সিট বরাদ্দ দিন
                </a>
            </div>
        </div>

        {{-- Statistics --}}
        <div class="row mb-4 no-print">
            <div class="col-md-4">
                <div class="card bg-primary text-white text-center p-3">
                    <h3>{{ $totalCapacity }}</h3>
                    <small>মোট সিট সংখ্যা</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-danger text-white text-center p-3">
                    <h3>{{ $totalOccupied }}</h3>
                    <small>বরাদ্দকৃত (Occupied)</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white text-center p-3">
                    <h3>{{ $totalVacant }}</h3>
                    <small>খালি সিট (Vacant)</small>
                </div>
            </div>
        </div>

        {{-- Hostel Summary Section --}}
        <div class="card mb-4 shadow-sm no-print">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-list-ul"></i> হোস্টেল সারাংশ</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($hostels as $hostel)
                        <div class="col-md-6 mb-3">
                            <div class="border rounded p-3 h-100">
                                <h6 class="fw-bold text-primary border-bottom pb-2">{{ $hostel->name }}</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered text-center mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th>রুম</th>
                                                <th>মোট সিট</th>
                                                <th>বুকড</th>
                                                <th>খালি</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($hostel->rooms as $room)
                                                @php
                                                    $vacant = $room->capacity - $room->occupied_count;
                                                    $bgClass = $vacant == 0 ? 'bg-danger text-white' : ($vacant < $room->capacity ? 'bg-warning' : 'bg-success text-white');
                                                @endphp
                                                <tr>
                                                    <td>{{ $room->room_number }}</td>
                                                    <td>{{ $room->capacity }}</td>
                                                    <td>{{ $room->occupied_count }}</td>
                                                    <td class="{{ $bgClass }}">{{ $vacant }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="text-muted">কোনো রুম নেই</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Filter Section --}}
        <div class="card mb-4 shadow-sm bg-light no-print">
            <div class="card-body">

                <form action="{{ route('admin.hostel.index') }}" method="GET" class="row g-3 align-items-end">

                    {{-- Student Search --}}
                    <div class="col-md-4">
                        <label class="fw-bold small">ছাত্র খুঁজুন</label>
                        <select name="student_id" id="search_student" class="form-select">
                            {{-- Select2 লোড হবে --}}
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="fw-bold small">বিল্ডিং নির্বাচন করুন</label>
                        <select name="hostel_id" class="form-select">
                            <option value="">সকল বিল্ডিং</option>
                            @foreach($hostels as $h)
                                <option value="{{ $h->id }}" {{ request('hostel_id') == $h->id ? 'selected' : '' }}>
                                    {{ $h->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="fw-bold small">পেইজ রো</label>
                        <select name="per_page" class="form-select">
                            @foreach([10, 20, 30, 50, 100, 500, 1000] as $limit)
                                <option value="{{ $limit }}" {{ request('per_page', 20) == $limit ? 'selected' : '' }}>
                                    {{ $limit }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-dark w-100">
                            <i class="bi bi-search"></i> খুঁজুন
                        </button>
                        <a href="{{ route('admin.hostel.index') }}" class="btn btn-secondary w-100">
                            <i class="bi bi-arrow-counterclockwise"></i> রিসেট
                        </a>
                    </div>

                </form>

            </div>
        </div>

        @php
            $siteLogo = \App\Models\Setting::get('site_logo');
            $siteName = \App\Models\Setting::get('site_name_bn') ?: \App\Models\Setting::get('site_name', 'Madrasa Management System');
            $siteAddress = \App\Models\Setting::get('address', '');
            $sitePhone = \App\Models\Setting::get('phone', '');
        @endphp

        {{-- Print Header --}}
        <div class="d-none d-print-block text-center mb-4 pb-3 border-bottom border-dark">
            @if($siteLogo)
                <img src="{{ Storage::url($siteLogo) }}" style="max-height: 80px;" class="mb-2" alt="Logo">
            @endif
            <h2 class="mb-1">{{ $siteName }}</h2>
            @if($siteAddress)
            <div class="mb-1">{{ $siteAddress }}</div> @endif
            @if($sitePhone)
            <div class="mb-1">Phone: {{ $sitePhone }}</div> @endif
            <h4 class="mt-3 text-dark fw-bold">হোস্টেল সিট বরাদ্দ তালিকা</h4>
        </div>

        {{-- Member List --}}
        <div class="card shadow-sm">
            <div class="card-body p-0">

                <table class="table table-hover table-bordered mb-0 align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>বিল্ডিং ও রুম</th>
                            <th>ছাত্রের তথ্য</th>
                            <th>জয়েনিং তারিখ</th>
                            <th class="no-print">অবস্থা</th>
                            <th class="no-print">অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse($members as $member)
                            <tr>

                                {{-- Building + Room --}}
                                <td class="text-center">
                                    <strong
                                        class="text-primary">{{ $member->room->hostel->name ?? $member->building_name ?? 'N/A' }}</strong>
                                    <br>
                                    রুম: <span
                                        class="badge bg-dark">{{ $member->room->room_number ?? $member->room_number ?? 'N/A' }}</span>
                                    <br>
                                    সিট: <span class="badge bg-secondary">{{ $member->seat_number ?? '-' }}</span>
                                </td>

                                {{-- Student Info --}}
                                <td>
                                    {{ $member->student->name ?? 'N/A' }}
                                    <br><small>রোল: {{ $member->student->roll_no ?? '-' }}</small>
                                    <br><small>ক্লাস: {{ $member->student->academicClass->name ?? '-' }}</small>
                                </td>

                                {{-- Join Date --}}
                                <td class="text-center">
                                    {{ \Carbon\Carbon::parse($member->join_date)->format('d M, Y') }}
                                </td>

                                {{-- Active / Left --}}
                                <td class="text-center no-print">
                                    @if($member->is_active)
                                        <span class="badge bg-success">অ্যাক্টিভ</span>
                                    @else
                                        <span class="badge bg-secondary">বাতিল</span> <br>
                                        <small>{{ \Carbon\Carbon::parse($member->leave_date)->format('d M, Y') }}</small>
                                    @endif
                                </td>

                                {{-- Leave Button --}}
                                <td class="text-center no-print">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.hostel.edit', $member->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        @if($member->is_active)
                                            <form action="{{ route('admin.hostel.vacate', $member->id) }}" method="POST"
                                                onsubmit="return confirm('সিট বাতিল করবেন?')">
                                                @csrf
                                                <button class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-box-arrow-right"></i> সিট বাতিল
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>

                            </tr>
                        @empty

                            <tr>
                                <td colspan="5" class="text-center p-5 text-muted">
                                    কোনো তথ্য পাওয়া যায়নি।
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>

            </div>

            @if($members->hasPages())
                <div class="card-footer bg-white border-top-0 py-4 px-4 no-print">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                        <div class="text-muted small">
                            দেখানো হচ্ছে <strong>{{ $members->firstItem() ?? 0 }}</strong> থেকে
                            <strong>{{ $members->lastItem() ?? 0 }}</strong> সর্বমোট <strong>{{ $members->total() }}</strong> টি
                            রেকর্ডের মধ্যে।
                        </div>
                        <div>
                            {{ $members->withQueryString()->links('pagination::bootstrap-5') }}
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
            $('#search_student').select2({
                theme: "bootstrap-5",
                placeholder: 'ছাত্র খুঁজুন...',
                allowClear: true,
                ajax: {
                    url: "{{ route('api.search-students') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function (params) { return { q: params.term }; },
                    processResults: function (data) {
                        return {
                            results: $.map(data, function (item) {
                                return { id: item.id, text: item.name + ' (' + item.roll_no + ')' }
                            })
                        };
                    },
                }
            });
        });
    </script>
@endpush