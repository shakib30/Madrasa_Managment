@extends('layouts.admin')

@section('content')
    <div class="container-fluid p-0">
        <div class="row mb-4">
            <div class="col-12">
                <h3 class="fw-bold text-dark">পাসওয়ার্ড ম্যানেজমেন্ট</h3>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <!-- Tabs -->
                <ul class="nav nav-pills mb-4" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active px-4 py-2 fw-medium" id="student-tab" data-bs-toggle="tab"
                            data-bs-target="#student" type="button">
                            <i class="bi bi-person-badge me-2"></i>ছাত্র পাসওয়ার্ড
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link px-4 py-2 fw-medium" id="parent-tab" data-bs-toggle="tab"
                            data-bs-target="#parent" type="button">
                            <i class="bi bi-people me-2"></i>অভিভাবক পাসওয়ার্ড
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link px-4 py-2 fw-medium" id="staff-tab" data-bs-toggle="tab"
                            data-bs-target="#staff" type="button">
                            <i class="bi bi-person-badge me-2"></i>স্টাফ পাসওয়ার্ড
                        </button>
                    </li>
                </ul>

                <!-- Tab Content -->
                <div class="tab-content">
                    <!-- Student Tab -->
                    <div class="tab-pane fade show active" id="student" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-lg-5 border-end">
                                <h5 class="fw-bold mb-4 text-primary">ছাত্র নির্বাচন করুন</h5>

                                <!-- Search Box -->
                                <div class="mb-4">
                                    <label class="form-label fw-medium text-muted small text-uppercase">ছাত্র খুঁজুন</label>
                                    <select id="studentSearch" class="form-select form-select-lg" style="width: 100%;">
                                        <option value="">নাম, রোল বা রেজিঃ আইডি লিখুন...</option>
                                    </select>
                                    <div class="form-text text-muted mt-2"><i class="bi bi-info-circle me-1"></i>টাইপ করার
                                        সাথে সাথে ফলাফল দেখাবে</div>
                                </div>

                                <div class="p-4 bg-light rounded-3 border border-dashed text-center text-muted"
                                    id="emptyState">
                                    <i class="bi bi-search fs-1 mb-2 d-block opacity-50"></i>
                                    <p class="mb-0">পাসওয়ার্ড সেট বা রিসেট করতে প্রথমে একজন ছাত্র নির্বাচন করুন।</p>
                                </div>
                            </div>

                            <div class="col-lg-7 ps-lg-5">
                                <div id="passwordForm" style="display: none;">
                                    <div class="d-flex align-items-center justify-content-between mb-4">
                                        <h5 class="fw-bold mb-0 text-primary">পাসওয়ার্ড কনফিগারেশন</h5>
                                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill"
                                            id="statusBadge"></span>
                                    </div>

                                    <div class="card bg-white border shadow-sm mb-4">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-md bg-primary text-white rounded-circle me-3 d-flex align-items-center justify-content-center"
                                                    style="width: 48px; height: 48px; font-size: 1.2rem;">
                                                    <i class="bi bi-person"></i>
                                                </div>
                                                <div id="selectedStudentInfo"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <form id="setPasswordForm">
                                        <input type="hidden" id="studentId" name="student_id">

                                        <div class="mb-4">
                                            <label class="form-label fw-medium">নতুন পাসওয়ার্ড</label>
                                            <div class="input-group input-group-lg">
                                                <input type="password" id="password" name="password" class="form-control"
                                                    required minlength="6" placeholder="******">
                                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <button class="btn btn-primary" type="button" id="generateBtn">
                                                    <i class="bi bi-magic me-2"></i>Generate
                                                </button>
                                            </div>
                                            <div class="form-text mt-2">কমপক্ষে ৬ অক্ষর হতে হবে</div>
                                        </div>

                                        <div class="mb-4">
                                            <label class="form-label fw-medium">পাসওয়ার্ড নিশ্চিত করুন</label>
                                            <input type="password" id="password_confirmation" name="password_confirmation"
                                                class="form-control form-control-lg" required placeholder="******">
                                        </div>

                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary btn-lg px-4" id="setPasswordBtn">
                                                <i class="bi bi-check-circle me-2"></i>পাসওয়ার্ড সেট করুন
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary btn-lg px-4"
                                                id="copyPasswordBtn" style="display: none;">
                                                <i class="bi bi-clipboard me-2"></i>কপি
                                            </button>
                                        </div>
                                    </form>

                                    <div id="successMessage"
                                        class="alert alert-success border-0 shadow-sm mt-4 d-flex align-items-center"
                                        style="display: none;">
                                        <i class="bi bi-check-circle-fill fs-4 me-3 text-success"></i>
                                        <div>
                                            <h6 class="fw-bold mb-0">সফল!</h6>
                                            <div id="successText" class="small"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Parent Tab -->
                    <div class="tab-pane fade" id="parent" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-lg-5 border-end">
                                <h5 class="fw-bold mb-4 text-primary">অভিভাবক নির্বাচন করুন</h5>

                                <!-- Search Box -->
                                <div class="mb-4">
                                    <label class="form-label fw-medium text-muted small text-uppercase">অভিভাবক
                                        খুঁজুন</label>
                                    <select id="guardianSearch" class="form-select form-select-lg" style="width: 100%;">
                                        <option value="">নাম বা ফোন নম্বর লিখুন...</option>
                                    </select>
                                    <div class="form-text text-muted mt-2"><i class="bi bi-info-circle me-1"></i>টাইপ করার
                                        সাথে সাথে ফলাফল দেখাবে</div>
                                </div>

                                <div class="p-4 bg-light rounded-3 border border-dashed text-center text-muted"
                                    id="guardianEmptyState">
                                    <i class="bi bi-search fs-1 mb-2 d-block opacity-50"></i>
                                    <p class="mb-0">পাসওয়ার্ড সেট বা রিসেট করতে প্রথমে একজন অভিভাবক নির্বাচন করুন।</p>
                                </div>
                            </div>

                            <div class="col-lg-7 ps-lg-5">
                                <div id="guardianPasswordForm" style="display: none;">
                                    <div class="d-flex align-items-center justify-content-between mb-4">
                                        <h5 class="fw-bold mb-0 text-primary">পাসওয়ার্ড কনফিগারেশন</h5>
                                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill"
                                            id="guardianStatusBadge"></span>
                                    </div>

                                    <div class="card bg-white border shadow-sm mb-4">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-md bg-success text-white rounded-circle me-3 d-flex align-items-center justify-content-center"
                                                    style="width: 48px; height: 48px; font-size: 1.2rem;">
                                                    <i class="bi bi-person-check"></i>
                                                </div>
                                                <div id="selectedGuardianInfo"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <form id="setGuardianPasswordForm">
                                        <input type="hidden" id="guardianId" name="guardian_id">

                                        <div class="mb-4">
                                            <label class="form-label fw-medium">নতুন পাসওয়ার্ড</label>
                                            <div class="input-group input-group-lg">
                                                <input type="password" id="g_password" name="password" class="form-control"
                                                    required minlength="4" placeholder="******">
                                                <button class="btn btn-outline-secondary" type="button"
                                                    id="g_togglePassword">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                                <button class="btn btn-primary" type="button" id="g_generateBtn">
                                                    <i class="bi bi-magic me-2"></i>Generate
                                                </button>
                                            </div>
                                            <div class="form-text mt-2">কমপক্ষে ৪ অক্ষর হতে হবে</div>
                                        </div>

                                        <div class="mb-4">
                                            <label class="form-label fw-medium">পাসওয়ার্ড নিশ্চিত করুন</label>
                                            <input type="password" id="g_password_confirmation" name="password_confirmation"
                                                class="form-control form-control-lg" required placeholder="******">
                                        </div>

                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-primary btn-lg px-4"
                                                id="setGuardianPasswordBtn">
                                                <i class="bi bi-check-circle me-2"></i>পাসওয়ার্ড সেট করুন
                                            </button>
                                        </div>
                                    </form>

                                    <div id="g_successMessage"
                                        class="alert alert-success border-0 shadow-sm mt-4 d-flex align-items-center"
                                        style="display: none;">
                                        <i class="bi bi-check-circle-fill fs-4 me-3 text-success"></i>
                                        <div>
                                            <h6 class="fw-bold mb-0">সফল!</h6>
                                            <div id="g_successText" class="small"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Staff Tab -->
                    <div class="tab-pane fade" id="staff" role="tabpanel">
                        <div class="row g-4">
                            <div class="col-lg-5 border-end">
                                <h5 class="fw-bold mb-4 text-primary">স্টাফ নির্বাচন করুন</h5>
                                <div class="mb-4">
                                    <label class="form-label fw-medium text-muted small text-uppercase">স্টাফ খুঁজুন</label>
                                    <select id="staffSearch" class="form-select form-select-lg" style="width: 100%;">
                                        <option value="">নাম, ইমেইল বা পদবী লিখুন...</option>
                                    </select>
                                    <div class="form-text text-muted mt-2"><i class="bi bi-info-circle me-1"></i>টাইপ করার সাথে সাথে ফলাফল দেখাবে</div>
                                </div>
                                <div class="p-4 bg-light rounded-3 border border-dashed text-center text-muted" id="staffEmptyState">
                                    <i class="bi bi-search fs-1 mb-2 d-block opacity-50"></i>
                                    <p class="mb-0">পাসওয়ার্ড রিসেট করতে প্রথমে একজন স্টাফ নির্বাচন করুন।</p>
                                </div>
                            </div>

                            <div class="col-lg-7 ps-lg-5">
                                <div id="staffPasswordForm" style="display: none;">
                                    <div class="d-flex align-items-center justify-content-between mb-4">
                                        <h5 class="fw-bold mb-0 text-primary">পাসওয়ার্ড কনফিগারেশন</h5>
                                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill" id="staffStatusBadge"></span>
                                    </div>

                                    <div class="card bg-white border shadow-sm mb-4">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-warning text-dark rounded-circle me-3 d-flex align-items-center justify-content-center"
                                                    style="width: 48px; height: 48px; font-size: 1.2rem;">
                                                    <i class="bi bi-person-badge"></i>
                                                </div>
                                                <div id="selectedStaffInfo"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <form id="setStaffPasswordForm">
                                        <input type="hidden" id="staffId" name="staff_id">
                                        <div class="mb-4">
                                            <label class="form-label fw-medium">নতুন পাসওয়ার্ড</label>
                                            <div class="input-group input-group-lg">
                                                <input type="password" id="s_password" name="password" class="form-control" required minlength="6" placeholder="******">
                                                <button class="btn btn-outline-secondary" type="button" id="s_togglePassword"><i class="bi bi-eye"></i></button>
                                                <button class="btn btn-warning" type="button" id="s_generateBtn"><i class="bi bi-magic me-2"></i>Generate</button>
                                            </div>
                                            <div class="form-text mt-2">কমপক্ষে ৬ অক্ষর হতে হবে</div>
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label fw-medium">পাসওয়ার্ড নিশ্চিত করুন</label>
                                            <input type="password" id="s_password_confirmation" name="password_confirmation" class="form-control form-control-lg" required placeholder="******">
                                        </div>
                                        <div class="d-flex gap-2">
                                            <button type="submit" class="btn btn-warning btn-lg px-4 text-dark" id="setStaffPasswordBtn">
                                                <i class="bi bi-check-circle me-2"></i>পাসওয়ার্ড রিসেট করুন
                                            </button>
                                        </div>
                                    </form>

                                    <div id="s_successMessage" class="alert alert-success border-0 shadow-sm mt-4 d-flex align-items-center" style="display: none !important;">
                                        <i class="bi bi-check-circle-fill fs-4 me-3 text-success"></i>
                                        <div>
                                            <h6 class="fw-bold mb-0">সফল!</h6>
                                            <div id="s_successText" class="small"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            // Initialize Select2
            $('#studentSearch').select2({
                theme: 'bootstrap-5',
                placeholder: 'নাম, রোল বা রেজিঃ আইডি লিখুন...',
                allowClear: true,
                ajax: {
                    url: '{{ route("admin.password.student.search") }}',
                    type: 'POST',
                    dataType: 'json',
                    delay: 250,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function (params) {
                        return {
                            query: params.term // search term
                        };
                    },
                    processResults: function (data) {
                        return {
                            results: $.map(data, function (student) {
                                return {
                                    id: student.id,
                                    text: student.name + ' (' + student.roll_no + (student.registration_id ? ' - ' + student.registration_id : '') + ')',
                                    student: student // Pass full student object
                                };
                            })
                        };
                    },
                    cache: true
                },
                minimumInputLength: 1,
                templateResult: formatStudent,
                templateSelection: formatStudentSelection
            });

            function formatStudent(repo) {
                if (repo.loading) {
                    return repo.text;
                }

                var $container = $(
                    "<div class='d-flex justify-content-between align-items-center'>" +
                    "<div>" +
                    "<div class='fw-bold'>" + repo.text + "</div>" +
                    "<small class='text-muted'>" + (repo.student ? repo.student.class + ' - ' + repo.student.section : '') + "</small>" +
                    "</div>" +
                    "</div>"
                );

                if (repo.student) {
                    var badgeClass = repo.student.has_password ? 'bg-success' : 'bg-warning text-dark';
                    var badgeText = repo.student.has_password ? 'Set' : 'Not Set';
                    $container.append("<span class='badge " + badgeClass + " rounded-pill'>" + badgeText + "</span>");
                }

                return $container;
            }

            function formatStudentSelection(repo) {
                return repo.text || 'নাম, রোল বা রেজিঃ আইডি লিখুন...';
            }

            // Handle Selection
            $('#studentSearch').on('select2:select', function (e) {
                var data = e.params.data;
                var student = data.student;

                if (student) {
                    $('#studentId').val(student.id);

                    // Update Student Info Card
                    $('#selectedStudentInfo').html(`
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">${student.name}</h6>
                            <small class="text-muted">রেজিঃ আইডি: ${student.registration_id || 'N/A'} | রোল: ${student.roll_no} | Class: ${student.class} (${student.section})</small>
                        </div>
                    `);

                    // Update Status Badge
                    const statusText = student.has_password ? 'পাসওয়ার্ড সেট করা আছে' : 'পাসওয়ার্ড সেট করা নেই';
                    const statusClass = student.has_password ? 'bg-success text-success' : 'bg-warning text-warning';
                    $('#statusBadge').text(statusText).removeClass().addClass('badge px-3 py-2 rounded-pill bg-opacity-10 ' + statusClass);

                    // Update Button Text
                    $('#setPasswordBtn').html(student.has_password
                        ? '<i class="bi bi-arrow-repeat me-2"></i>পাসওয়ার্ড রিসেট করুন'
                        : '<i class="bi bi-check-circle me-2"></i>পাসওয়ার্ড সেট করুন'
                    );

                    $('#emptyState').hide();
                    $('#passwordForm').fadeIn();
                    $('#password').focus();
                }
            });

            // Handle Clear
            $('#studentSearch').on('select2:clear', function (e) {
                $('#passwordForm').hide();
                $('#emptyState').fadeIn();
                $('#setPasswordForm')[0].reset();
            });

            // Generate Random Password
            $('#generateBtn').on('click', function () {
                const password = generatePassword();
                $('#password').val(password);
                $('#password_confirmation').val(password);
                $('#password').attr('type', 'text');
                $('#togglePassword').find('i').removeClass('bi-eye').addClass('bi-eye-slash');
                $('#copyPasswordBtn').fadeIn();
            });

            // Toggle Password Visibility
            $('#togglePassword').on('click', function () {
                const $password = $('#password');
                const type = $password.attr('type') === 'password' ? 'text' : 'password';
                $password.attr('type', type);
                $(this).find('i').toggleClass('bi-eye bi-eye-slash');
            });

            // Generate Password Function
            function generatePassword() {
                const chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
                let password = '';
                for (let i = 0; i < 8; i++) {
                    password += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                return password;
            }

            // Copy Password
            $('#copyPasswordBtn').on('click', function () {
                const password = $('#password').val();
                navigator.clipboard.writeText(password).then(function () {
                    // Show tooltip or temporary success state on button
                    const originalText = $('#copyPasswordBtn').html();
                    $('#copyPasswordBtn').html('<i class="bi bi-check2 me-2"></i>কপি হয়েছে');
                    setTimeout(() => {
                        $('#copyPasswordBtn').html(originalText);
                    }, 2000);
                });
            });

            // Set Password Form Submit
            $('#setPasswordForm').on('submit', function (e) {
                e.preventDefault();

                const password = $('#password').val();
                const confirmation = $('#password_confirmation').val();

                if (password !== confirmation) {
                    alert('পাসওয়ার্ড এবং কনফার্মেশন মিলছে না!');
                    return;
                }

                const submitBtn = $('#setPasswordBtn');
                const originalBtnText = submitBtn.html();
                submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>অপেক্ষা করুন...');

                $.ajax({
                    url: '{{ route("admin.password.student.set") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        student_id: $('#studentId').val(),
                        password: password,
                        password_confirmation: confirmation
                    },
                    success: function (response) {
                        $('#successText').html(`<strong>${response.student.name}</strong> (${response.student.roll_no}) এর পাসওয়ার্ড সফলভাবে আপডেট করা হয়েছে।`);
                        $('#successMessage').slideDown();

                        // Reset form
                        setTimeout(function () {
                            $('#setPasswordForm')[0].reset();
                            $('#passwordForm').hide();
                            $('#emptyState').fadeIn();
                            $('#successMessage').hide();
                            $('#studentSearch').val(null).trigger('change'); // Clear Select2
                            submitBtn.prop('disabled', false).html(originalBtnText);
                        }, 3000);
                    },
                    error: function (xhr) {
                        submitBtn.prop('disabled', false).html(originalBtnText);
                        alert('Error: ' + (xhr.responseJSON?.message || 'Something went wrong'));
                    }
                });
            });
            // --- GUARDIAN SCRIPT ---
            $('#guardianSearch').select2({
                theme: 'bootstrap-5',
                placeholder: 'নাম বা ফোন নম্বর লিখুন...',
                allowClear: true,
                ajax: {
                    url: '{{ route("admin.password.guardian.search") }}',
                    type: 'POST',
                    dataType: 'json',
                    delay: 250,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: function (params) { return { query: params.term }; },
                    processResults: function (data) {
                        return {
                            results: $.map(data, function (g) {
                                return {
                                    id: g.id,
                                    text: g.name + ' (' + g.phone + ')',
                                    guardian: g
                                };
                            })
                        };
                    },
                    cache: true
                },
                minimumInputLength: 1
            });

            $('#guardianSearch').on('select2:select', function (e) {
                var g = e.params.data.guardian;
                if (g) {
                    $('#guardianId').val(g.id);
                    $('#selectedGuardianInfo').html(`
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">${g.name}</h6>
                            <small class="text-muted">${g.phone} | ${g.relation}</small>
                        </div>
                    `);

                    const statusText = g.has_password ? 'পাসওয়ার্ড সেট করা আছে' : 'পাসওয়ার্ড সেট করা নেই';
                    const statusClass = g.has_password ? 'bg-success text-success' : 'bg-warning text-warning';
                    $('#guardianStatusBadge').text(statusText).removeClass().addClass('badge px-3 py-2 rounded-pill bg-opacity-10 ' + statusClass);

                    $('#setGuardianPasswordBtn').html(g.has_password
                        ? '<i class="bi bi-arrow-repeat me-2"></i>পাসওয়ার্ড রিসেট করুন'
                        : '<i class="bi bi-check-circle me-2"></i>পাসওয়ার্ড সেট করুন'
                    );

                    $('#guardianEmptyState').hide();
                    $('#guardianPasswordForm').fadeIn();
                    $('#g_password').focus();
                }
            });

            $('#guardianSearch').on('select2:clear', function (e) {
                $('#guardianPasswordForm').hide();
                $('#guardianEmptyState').fadeIn();
                $('#setGuardianPasswordForm')[0].reset();
            });

            $('#g_generateBtn').on('click', function () {
                const password = generatePassword();
                $('#g_password').val(password);
                $('#g_password_confirmation').val(password);
                $('#g_password').attr('type', 'text');
            });

            $('#g_togglePassword').on('click', function () {
                const $password = $('#g_password');
                const type = $password.attr('type') === 'password' ? 'text' : 'password';
                $password.attr('type', type);
                $(this).find('i').toggleClass('bi-eye bi-eye-slash');
            });

            $('#setGuardianPasswordForm').on('submit', function (e) {
                e.preventDefault();
                const password = $('#g_password').val();
                const confirmation = $('#g_password_confirmation').val();

                if (password !== confirmation) {
                    alert('পাসওয়ার্ড এবং কনফার্মেশন মিলছে না!');
                    return;
                }

                const submitBtn = $('#setGuardianPasswordBtn');
                const originalBtnText = submitBtn.html();
                submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>অপেক্ষা করুন...');

                $.ajax({
                    url: '{{ route("admin.password.guardian.set") }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        guardian_id: $('#guardianId').val(),
                        password: password,
                        password_confirmation: confirmation
                    },
                    success: function (response) {
                        $('#g_successText').html(`<strong>${response.guardian.name}</strong> এর পাসওয়ার্ড সফলভাবে আপডেট করা হয়েছে।`);
                        $('#g_successMessage').slideDown();
                        setTimeout(function () {
                            $('#setGuardianPasswordForm')[0].reset();
                            $('#guardianPasswordForm').hide();
                            $('#guardianEmptyState').fadeIn();
                            $('#g_successMessage').hide();
                            $('#guardianSearch').val(null).trigger('change');
                            submitBtn.prop('disabled', false).html(originalBtnText);
                        }, 3000);
                    },
                    error: function (xhr) {
                        submitBtn.prop('disabled', false).html(originalBtnText);
                        alert('Error: ' + (xhr.responseJSON?.message || 'Something went wrong'));
                    }
                });
            });
            // --- STAFF SCRIPT ---
            $('#staffSearch').select2({
                theme: 'bootstrap-5',
                placeholder: 'নাম, ইমেইল বা পদবী লিখুন...',
                allowClear: true,
                ajax: {
                    url: '{{ route("admin.password.staff.search") }}',
                    type: 'POST',
                    dataType: 'json',
                    delay: 250,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    data: function (params) { return { query: params.term }; },
                    processResults: function (data) {
                        return {
                            results: $.map(data, function (s) {
                                return { id: s.id, text: s.name + (s.designation ? ' (' + s.designation + ')' : ''), staff: s };
                            })
                        };
                    },
                    cache: true
                },
                minimumInputLength: 1
            });

            $('#staffSearch').on('select2:select', function (e) {
                var s = e.params.data.staff;
                if (s) {
                    $('#staffId').val(s.id);
                    $('#selectedStaffInfo').html(`
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">${s.name}</h6>
                            <small class="text-muted">${s.designation || ''} | ${s.email}</small>
                        </div>
                    `);
                    const statusText = s.has_password ? 'পাসওয়ার্ড সেট আছে' : 'পাসওয়ার্ড নেই';
                    const statusClass = s.has_password ? 'bg-success text-success' : 'bg-warning text-warning';
                    $('#staffStatusBadge').text(statusText).removeClass().addClass('badge px-3 py-2 rounded-pill bg-opacity-10 ' + statusClass);
                    $('#staffEmptyState').hide();
                    $('#staffPasswordForm').fadeIn();
                    $('#s_password').focus();
                }
            });

            $('#staffSearch').on('select2:clear', function () {
                $('#staffPasswordForm').hide();
                $('#staffEmptyState').fadeIn();
                $('#setStaffPasswordForm')[0].reset();
            });

            $('#s_generateBtn').on('click', function () {
                const password = generatePassword();
                $('#s_password').val(password).attr('type', 'text');
                $('#s_password_confirmation').val(password);
            });

            $('#s_togglePassword').on('click', function () {
                const $p = $('#s_password');
                $p.attr('type', $p.attr('type') === 'password' ? 'text' : 'password');
                $(this).find('i').toggleClass('bi-eye bi-eye-slash');
            });

            $('#setStaffPasswordForm').on('submit', function (e) {
                e.preventDefault();
                const password = $('#s_password').val();
                const confirmation = $('#s_password_confirmation').val();
                if (password !== confirmation) { alert('পাসওয়ার্ড মিলছে না!'); return; }

                const btn = $('#setStaffPasswordBtn');
                const orig = btn.html();
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>অপেক্ষা করুন...');

                $.ajax({
                    url: '{{ route("admin.password.staff.set") }}',
                    method: 'POST',
                    data: { _token: '{{ csrf_token() }}', staff_id: $('#staffId').val(), password: password, password_confirmation: confirmation },
                    success: function (response) {
                        $('#s_successText').html(`<strong>${response.staff.name}</strong> এর পাসওয়ার্ড সফলভাবে রিসেট করা হয়েছে।`);
                        $('#s_successMessage').slideDown();
                        setTimeout(function () {
                            $('#setStaffPasswordForm')[0].reset();
                            $('#staffPasswordForm').hide();
                            $('#staffEmptyState').fadeIn();
                            $('#s_successMessage').hide();
                            $('#staffSearch').val(null).trigger('change');
                            btn.prop('disabled', false).html(orig);
                        }, 3000);
                    },
                    error: function (xhr) {
                        btn.prop('disabled', false).html(orig);
                        alert('Error: ' + (xhr.responseJSON?.message || 'Something went wrong'));
                    }
                });
            });
        });
    </script>
@endpush