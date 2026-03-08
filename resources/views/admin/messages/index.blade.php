@extends('layouts.admin')

@section('title', 'মেসেজিং')

@section('content')
    <div class="container-fluid p-0">
        <div class="row mb-4">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold text-dark">মেসেজিং</h2>
                    <p class="text-muted">শিক্ষক, শিক্ষার্থী ও অভিভাবকদের সাথে যোগাযোগ করুন।</p>
                </div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newMessageModal">
                    <i class="bi bi-pencil-square"></i> নতুন বার্তা
                </button>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">সাম্প্রতিক কথোপকথন</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @forelse($messages as $key => $conversation)
                                @php
                                    $lastMessage = $conversation->first(); // Ordered by desc in controller
                                    $partner = $lastMessage->sender_id == Auth::id() && $lastMessage->sender_type == get_class(Auth::user())
                                        ? $lastMessage->receiver
                                        : $lastMessage->sender;

                                    // Determine type string for route
                                    $typeStr = 'user';
                                    if ($partner instanceof \App\Models\Student)
                                        $typeStr = 'student';
                                    elseif ($partner instanceof \App\Models\Guardian)
                                        $typeStr = 'guardian';

                                    // Null check before reading property ID
                                    if (!$partner)
                                        continue;

                                    $unreadCount = $conversation->where('sender_id', $partner->id)
                                        ->where('sender_type', get_class($partner))
                                        ->whereNull('read_at')
                                        ->count();
                                @endphp
                                <a href="{{ route('admin.messages.show', ['type' => $typeStr, 'id' => $partner->id]) }}"
                                    class="list-group-item list-group-item-action p-3 d-flex align-items-center {{ $unreadCount > 0 ? 'bg-light fw-bold' : '' }}">
                                    <!-- Avatar -->
                                    <div class="me-3">
                                        <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center fw-bold"
                                            style="width: 50px; height: 50px; font-size: 1.2rem;">
                                            {{ mb_substr($partner->name ?? 'U', 0, 1) }}
                                        </div>
                                    </div>

                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <h6 class="mb-0 text-dark">{{ $partner->name ?? 'Unknown' }}
                                                <span class="badge bg-secondary rounded-pill" style="font-size: 0.65rem;">
                                                    {{ $typeStr == 'user' ? 'Staff' : ucfirst($typeStr) }}
                                                </span>
                                            </h6>
                                            <small class="text-muted">{{ $lastMessage->created_at->diffForHumans() }}</small>
                                        </div>
                                        <p class="mb-0 text-muted small text-truncate" style="max-width: 500px;">
                                            {{ $lastMessage->sender_id == Auth::id() ? 'You: ' : '' }}{{ $lastMessage->message }}
                                        </p>
                                    </div>

                                    @if($unreadCount > 0)
                                        <span class="badge bg-danger rounded-pill ms-3">{{ $unreadCount }}</span>
                                    @endif
                                </a>
                            @empty
                                <div class="text-center py-5 text-muted">
                                    <i class="bi bi-chat-left-text display-4 d-block mb-3"></i>
                                    <p>কোনো কথোপকথন নেই। 'নতুন বার্তা' বাটনে ক্লিক করে শুরু করুন।</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="newMessageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">নতুন বার্তা পাঠান</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.messages.store') }}" method="POST" id="sendMessageForm">
                    @csrf
                    <!-- Hidden field to hold the dynamically resolved receiver_id -->
                    <input type="hidden" name="receiver_id" id="hidden_receiver_id" required>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">প্রাপকের ধরন</label>
                            <select name="recipient_type" id="recipientType" class="form-select"
                                onchange="toggleRecipientType()" required>
                                <option value="user">স্টাফ/শিক্ষক (Staff)</option>
                                <option value="student">শিক্ষার্থী (Student)</option>
                                <option value="guardian">অভিভাবক (Guardian)</option>
                            </select>
                        </div>

                        <!-- Staff List -->
                        <div id="staffListWrapper" class="recipient-wrapper">
                            <div class="mb-3">
                                <label class="form-label">স্টাফ নির্বাচন করুন</label>
                                <select id="staffList" class="form-select select2" style="width: 100%;">
                                    <option value="">একজন স্টাফ নির্বাচন করুন...</option>
                                    @foreach($staffs as $staff)
                                        <option value="{{ $staff->user->id }}">{{ $staff->user->name }}
                                            ({{ $staff->designation ?? 'Staff' }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Student / Guardian Search Area -->
                        <div id="studentSearchWrapper" class="recipient-wrapper d-none">
                            <div class="alert alert-info py-2" id="guardianNotice" style="display:none;">
                                <small><i class="bi bi-info-circle"></i> আপনি অভিভাবক নির্বাচন করেছেন। দয়া করে নিচের ফিল্টার
                                    দিয়ে শিক্ষার্থী খুঁজুন, বার্তাটি তার অভিভাবকের কাছে যাবে।</small>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">ক্লাস (Class)</label>
                                    <select id="filter_class_id" class="form-select">
                                        <option value="">সব ক্লাস</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">সেকশন (Section)</label>
                                    <select id="filter_section_id" class="form-select">
                                        <option value="">সব সেকশন</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" id="studentSearchLabel">শিক্ষার্থী নির্বাচন করুন</label>
                                <select id="studentSearch" class="form-select select2" style="width: 100%;">
                                    <option value="">প্রথমে ক্লাস ও সেকশন নির্বাচন করে খুঁজুন...</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">বার্তা</label>
                            <textarea name="message" class="form-control" rows="4" placeholder="আপনার বার্তা লিখুন..."
                                required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বন্ধ করুন</button>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> পাঠান</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Initialize basic Select2
            $('#staffList').select2({
                dropdownParent: $('#newMessageModal'),
                theme: 'bootstrap-5',
                width: '100%'
            });

            // Initialize student search Select2
            $('#studentSearch').select2({
                dropdownParent: $('#newMessageModal'),
                theme: 'bootstrap-5',
                width: '100%',
                ajax: {
                    url: "{{ route('api.search-students') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term,
                            class_id: $('#filter_class_id').val(),
                            section_id: $('#filter_section_id').val()
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: $.map(data, function(item) {
                                return {
                                    id: item.id, // Student ID
                                    text: item.name + ' (Roll: ' + item.roll_no + ')',
                                    guardian_id: item.guardian_id // Need this when type is Guardian
                                }
                            })
                        };
                    },
                    cache: true
                },
                minimumInputLength: 0
            });

            // Fetch sections when class changes
            $('#filter_class_id').on('change', function() {
                var classId = $(this).val();
                var sectionDropdown = $('#filter_section_id');
                
                if (classId) {
                    sectionDropdown.html('<option value="">লোড হচ্ছে...</option>');
                    $.ajax({
                        url: "{{ url('/api/get-sections') }}/" + classId,
                        type: 'GET',
                        success: function(data) {
                            sectionDropdown.html('<option value="">সব সেকশন</option>');
                            if (data && data.length > 0) {
                                $.each(data, function(key, value) {
                                    sectionDropdown.append('<option value="' + value.id + '">' + value.name + '</option>');
                                });
                            }
                        }
                    });
                } else {
                    sectionDropdown.html('<option value="">সব সেকশন</option>');
                }
                // Clear student search when filter changes
                $('#studentSearch').val(null).trigger('change');
            });

            // Handle filter changes generally
            $('#filter_section_id').on('change', function() {
                $('#studentSearch').val(null).trigger('change');
            });

            // Handle final form submission logic
            $('#sendMessageForm').on('submit', function(e) {
                const type = $('#recipientType').val();
                
                if (type === 'user') {
                    const staffId = $('#staffList').val();
                    if (!staffId) {
                        e.preventDefault();
                        alert('দয়াকরে একজন স্টাফ নির্বাচন করুন।');
                        return;
                    }
                    $('#hidden_receiver_id').val(staffId);
                } else {
                    // It's either student or guardian, meaning we rely on studentSearch
                    const selectedData = $('#studentSearch').select2('data');
                    if (!selectedData || selectedData.length === 0 || !selectedData[0].id) {
                        e.preventDefault();
                        alert('দয়াকরে একজন শিক্ষার্থী নির্বাচন করুন।');
                        return;
                    }
                    
                    const studentData = selectedData[0];
                    if (type === 'student') {
                        $('#hidden_receiver_id').val(studentData.id);
                    } else if (type === 'guardian') {
                        if (!studentData.guardian_id) {
                            e.preventDefault();
                            alert('এই শিক্ষার্থীর কোনো অভিভাবক সংযুক্ত নেই।');
                            return;
                        }
                        $('#hidden_receiver_id').val(studentData.guardian_id);
                    }
                }
            });
        });

        function toggleRecipientType() {
            const type = document.getElementById('recipientType').value;
            const staffWrapper = document.getElementById('staffListWrapper');
            const studentSearchWrapper = document.getElementById('studentSearchWrapper');
            const guardianNotice = document.getElementById('guardianNotice');
            
            // Hide all Wrappers
            staffWrapper.classList.add('d-none');
            studentSearchWrapper.classList.add('d-none');
            guardianNotice.style.display = 'none';
            
            // Clear selections when switching
            $('#staffList').val(null).trigger('change');
            $('#studentSearch').val(null).trigger('change');
            $('#hidden_receiver_id').val('');

            if (type === 'user') {
                staffWrapper.classList.remove('d-none');
            } else if (type === 'student') {
                studentSearchWrapper.classList.remove('d-none');
                document.getElementById('studentSearchLabel').innerText = 'শিক্ষার্থী নির্বাচন করুন';
            } else if (type === 'guardian') {
                studentSearchWrapper.classList.remove('d-none');
                guardianNotice.style.display = 'block';
                document.getElementById('studentSearchLabel').innerText = 'শিক্ষার্থী নির্বাচন করুন (বার্তা যাবে তার অভিভাবকের কাছে)';
            }
        }
    </script>
@endsection