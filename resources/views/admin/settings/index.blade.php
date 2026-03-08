@extends('layouts.admin')

@section('content')
    <style>
        .settings-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #fff;
            padding: 15px 40px;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-left: 250px;
            /* Adjust based on sidebar width */
        }

        @media (max-width: 768px) {
            .settings-footer {
                margin-left: 0;
                justify-content: center;
            }
        }

        .pb-settings {
            padding-bottom: 80px;
        }
    </style>

    <div class="container-fluid pb-settings">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0"><i class="bi bi-gear-fill text-primary"></i> সিস্টেম সেটিংস</h4>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-octagon"></i> {{ session('error') }}
                @if(session('backup_output'))
                    <hr>
                    <pre class="small mb-0 mt-2 bg-dark text-white p-2 rounded"
                        style="max-height: 200px; overflow: auto;"><code>{{ session('backup_output') }}</code></pre>
                @endif
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Tabs --}}
            <ul class="nav nav-tabs mb-0" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#general"><i class="bi bi-building"></i>
                        প্রতিষ্ঠান তথ্য</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#academic"><i class="bi bi-mortarboard"></i>
                        শিক্ষাবর্ষ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#admission"><i class="bi bi-person-plus-fill"></i>
                        অনলাইন ভর্তি</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#whatsapp"><i class="bi bi-whatsapp"></i>
                        WhatsApp/SMS</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#email"><i class="bi bi-envelope"></i> ইমেইল (SMTP)</a>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#admit-card" type="button"><i
                            class="bi bi-card-heading me-1"></i>অ্যাডমিট কার্ড</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#other" type="button"><i
                            class="bi bi-sliders me-1"></i>অন্যান্য</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#homepage" type="button"><i
                            class="bi bi-house-heart me-1"></i> হোমপেজ</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#backup" type="button"><i
                            class="bi bi-shield-lock me-1"></i> ব্যাকআপ ও নিরাপত্তা</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#staff-recruitment" type="button"><i
                            class="bi bi-briefcase me-1"></i> নিয়োগ</button>
                </li>

            </ul>

            <div class="tab-content border border-top-0 rounded-bottom p-4 bg-white shadow-sm">
                {{-- Tab 1: General --}}
                <div class="tab-pane fade show active" id="general">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">প্রতিষ্ঠানের নাম (বাংলা) <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="site_name" class="form-control"
                                value="{{ $settings['site_name'] ?? '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">প্রতিষ্ঠানের নাম (ইংরেজি)</label>
                            <input type="text" name="site_name_en" class="form-control"
                                value="{{ $settings['site_name_en'] ?? '' }}">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">ঠিকানা</label>
                            <textarea name="address" class="form-control"
                                rows="2">{{ $settings['address'] ?? '' }}</textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">ফোন নম্বর</label>
                            <input type="text" name="phone" class="form-control" value="{{ $settings['phone'] ?? '' }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">ইমেইল</label>
                            <input type="email" name="email" class="form-control" value="{{ $settings['email'] ?? '' }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">ওয়েবসাইট</label>
                            <input type="text" name="website" class="form-control" value="{{ $settings['website'] ?? '' }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">EIIN নম্বর</label>
                            <input type="text" name="eiin_no" class="form-control" value="{{ $settings['eiin_no'] ?? '' }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">প্রতিষ্ঠার সন</label>
                            <input type="text" name="established_year" class="form-control"
                                value="{{ $settings['established_year'] ?? '' }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">অধ্যক্ষের নাম</label>
                            <input type="text" name="principal_name" class="form-control"
                                value="{{ $settings['principal_name'] ?? '' }}">
                        </div>

                        {{-- File uploads --}}
                        <div class="col-md-4">
                            <label class="form-label fw-bold">লোগো</label>
                            <input type="file" name="site_logo" class="form-control" accept="image/*">
                            @if(!empty($settings['site_logo']))
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $settings['site_logo']) }}" alt="Logo" class="img-thumbnail"
                                        style="max-height: 60px;">
                                </div>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">ফেভিকন</label>
                            <input type="file" name="site_favicon" class="form-control" accept="image/*">
                            @if(!empty($settings['site_favicon']))
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $settings['site_favicon']) }}" alt="Favicon"
                                        class="img-thumbnail" style="max-height: 40px;">
                                </div>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">অধ্যক্ষের স্বাক্ষর</label>
                            <input type="file" name="principal_signature" class="form-control" accept="image/*">
                            @if(!empty($settings['principal_signature']))
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $settings['principal_signature']) }}" alt="Signature"
                                        class="img-thumbnail" style="max-height: 40px;">
                                </div>
                            @endif
                        </div>

                    </div>
                </div>

                {{-- Tab 2: Academic --}}
                <div class="tab-pane fade" id="academic">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">বর্তমান শিক্ষাবর্ষ/সেশন <span
                                    class="text-danger">*</span></label>
                            <select name="current_session" class="form-select">
                                @for($y = date('Y') - 2; $y <= date('Y') + 2; $y++)
                                    <option value="{{ $y }}" {{ ($settings['current_session'] ?? date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endfor
                            </select>
                            <small class="text-muted">এটি পরিবর্তন করলে নতুন সেশনে সকল ভর্তি ও ফি হিসাব হবে</small>
                        </div>

                        <div class="col-12 mt-4">
                            <hr>
                            <h6 class="fw-bold text-primary mb-3"><i class="bi bi-card-checklist"></i> ভর্তি ফি ও পেমেন্ট
                                সেটিংস</h6>
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="form-check form-switch ps-0">
                                        <label class="form-check-label fw-bold ms-5" for="admissionFeeSwitch">ভর্তি ফর্মের
                                            ফি চালু আছে?</label>
                                        <input class="form-check-input ms-0" type="checkbox" id="admissionFeeSwitch"
                                            name="admission_fee_active" value="1" {{ ($settings['admission_fee_active'] ?? 0) ? 'checked' : '' }} style="width: 3em; height: 1.5em;">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">ফি এর পরিমাণ (টাকা)</label>
                                    <input type="number" name="admission_fee_amount" class="form-control"
                                        value="{{ $settings['admission_fee_amount'] ?? '100' }}">
                                </div>
                            </div>

                            <h6 class="fw-bold text-primary mb-3"><i class="bi bi-card-checklist"></i> ভর্তি পরীক্ষার তথ্য
                                (অ্যাডমিট কার্ডের জন্য)</h6>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">পরীক্ষার তারিখ</label>
                            <input type="text" name="admission_exam_date" class="form-control"
                                value="{{ $settings['admission_exam_date'] ?? '' }}" placeholder="যেমন: ১৫ জানুয়ারি ২০২৫">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">পরীক্ষার সময়</label>
                            <input type="text" name="admission_exam_time" class="form-control"
                                value="{{ $settings['admission_exam_time'] ?? '' }}" placeholder="যেমন: সকাল ১০:০০ টা">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">পরীক্ষার স্থান</label>
                            <input type="text" name="admission_exam_venue" class="form-control"
                                value="{{ $settings['admission_exam_venue'] ?? '' }}" placeholder="যেমন: হল রুম - ১">
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light border-0 p-3 mt-4">
                                <h6 class="text-primary"><i class="bi bi-info-circle"></i> সেশন সম্পর্কে</h6>
                                <p class="mb-0 text-muted small">
                                    শিক্ষাবর্ষ পরিবর্তন করলে নতুন ছাত্র ভর্তি, ফি সেটআপ, এবং প্রমোশন সেই সেশন অনুযায়ী কাজ
                                    করবে।
                                    পুরনো সেশনের ডেটা সংরক্ষিত থাকবে।
                                </p>
                            </div>
                        </div>


                    </div>
                </div>

                {{-- Tab: Admission --}}
                <div class="tab-pane fade" id="admission">
                    <div class="row g-4">
                        <div class="col-12">
                            <h5 class="text-primary mb-3"><i class="bi bi-toggle-on"></i> ভর্তি কার্যক্রম নিয়ন্ত্রণ</h5>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">অনলাইন ভর্তি চালু আছে?</label>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="online_admission_status" value="1" {{ ($settings['online_admission_status'] ?? '1') == '1' ? 'checked' : '' }}
                                    style="width: 3em; height: 1.5em;">
                                <label class="form-check-label ms-2">চালু / বন্ধ করুন</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">বন্ধ থাকার মেসেজ</label>
                            <input type="text" name="online_admission_message" class="form-control"
                                value="{{ $settings['online_admission_message'] ?? 'বর্তমানে অনলাইন ভর্তি কার্যক্রম বন্ধ আছে।' }}"
                                placeholder="মেসেজ লিখুন...">
                        </div>

                        <div class="col-12 mt-4">
                            <hr>
                            <h5 class="text-primary mb-3"><i class="bi bi-list-check"></i> ভর্তির জন্য উন্মুক্ত ক্লাসসমূহ
                                (অনলাইন ভর্তি)</h5>
                            <p class="text-muted small">যে যে ক্লাসে ছাত্র ভর্তি করাতে চান, সেগুলো টিক দিন।</p>
                        </div>

                        <div class="col-12">
                            <div class="row g-3">
                                @php
                                    $selectedClasses = $settings['admission_classes'] ?? [];
                                    // if it's a json string, decode it, if array use it
                                    if (is_string($selectedClasses))
                                        $selectedClasses = json_decode($selectedClasses, true) ?? [];
                                @endphp
                                @if(isset($classes) && is_iterable($classes))
                                    @foreach($classes as $class)
                                        <div class="col-6 col-md-3">
                                            <div class="form-check border p-2 rounded">
                                                <input class="form-check-input ms-1" type="checkbox" name="admission_classes[]"
                                                    value="{{ $class->name }}" id="class_{{ $class->id }}" {{ in_array($class->name, $selectedClasses) ? 'checked' : '' }}>
                                                <label class="form-check-label ms-2 fw-bold" for="class_{{ $class->id }}">
                                                    {{ $class->name }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>

                        <div class="col-12 mt-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-light border-0">
                                    <h5 class="card-title text-primary mb-0"><i class="bi bi-ui-radios"></i> ছাত্র ও অনলাইন
                                        ভর্তি ফর্ম কাস্টম ফিল্ড</h5>
                                    <small class="text-muted">এখানে যুক্ত করা ফিল্ডগুলো <strong>অ্যাডমিন প্যানেলে ছাত্র
                                            ভর্তি</strong> এবং <strong>অনলাইন ভর্তি ফর্ম</strong> উভয় জায়গায়
                                        দেখাবে।</small>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle" id="studentCustomFieldsTable">
                                            <thead class="table-light">
                                                <tr>
                                                    <th width="25%">লেবেল (Label)</th>
                                                    <th width="20%">ধরণ (Type)</th>
                                                    <th width="25%">অপশন (Select এর জন্য)</th>
                                                    <th width="15%" class="text-center">কোথায় দেখাবে?</th>
                                                    <th width="10%" class="text-center">আবশ্যিক?</th>
                                                    <th width="5%" class="text-center">অ্যাকশন</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $studentCustomFields = $settings['student_custom_fields'] ?? [];
                                                    if (is_string($studentCustomFields))
                                                        $studentCustomFields = json_decode($studentCustomFields, true) ?? [];
                                                @endphp
                                                @foreach($studentCustomFields as $index => $field)
                                                    <tr>
                                                        <td>
                                                            <div class="input-group mb-2">
                                                                <span class="input-group-text bg-light border-end-0"><i
                                                                        class="bi bi-fonts"></i></span>
                                                                <input type="text"
                                                                    name="student_custom_fields[{{ $index }}][label]"
                                                                    class="form-control border-start-0 ps-0"
                                                                    value="{{ $field['label'] ?? '' }}" required
                                                                    placeholder="Ex: Previous School">
                                                            </div>
                                                            <select name="student_custom_fields[{{ $index }}][db_column]"
                                                                class="form-select form-select-sm text-muted">
                                                                <option value="">-- Custom Field (Save in JSON) --</option>
                                                                <option value="photo" {{ ($field['db_column'] ?? '') == 'photo' ? 'selected' : '' }} class="fw-bold">Student Photo (Core)
                                                                </option>
                                                                <option value="father_name" {{ ($field['db_column'] ?? '') == 'father_name' ? 'selected' : '' }}>Father's Name (Core)
                                                                </option>
                                                                <option value="mother_name" {{ ($field['db_column'] ?? '') == 'mother_name' ? 'selected' : '' }}>Mother's Name (Core)
                                                                </option>
                                                                <option value="phone" {{ ($field['db_column'] ?? '') == 'phone' ? 'selected' : '' }}>Phone Number (Core)</option>
                                                                <option value="address" {{ ($field['db_column'] ?? '') == 'address' ? 'selected' : '' }}>Address (Core)</option>
                                                                <option value="date_of_birth" {{ ($field['db_column'] ?? '') == 'date_of_birth' ? 'selected' : '' }}>Date of Birth
                                                                    (Core)</option>
                                                                <option value="gender" {{ ($field['db_column'] ?? '') == 'gender' ? 'selected' : '' }}>Gender (Core)</option>
                                                                <option value="religion" {{ ($field['db_column'] ?? '') == 'religion' ? 'selected' : '' }}>Religion (Core)
                                                                </option>
                                                                <option value="blood_group" {{ ($field['db_column'] ?? '') == 'blood_group' ? 'selected' : '' }}>Blood Group (Core)
                                                                </option>
                                                                <option value="emergency_contact" {{ ($field['db_column'] ?? '') == 'emergency_contact' ? 'selected' : '' }}>Emergency
                                                                    Contact (Core)</option>
                                                                <option value="previous_school" {{ ($field['db_column'] ?? '') == 'previous_school' ? 'selected' : '' }}>Previous School
                                                                    (Core)</option>
                                                                <option value="student_signature" {{ ($field['db_column'] ?? '') == 'student_signature' ? 'selected' : '' }}>Student
                                                                    Signature</option>
                                                                <option value="guardian_signature" {{ ($field['db_column'] ?? '') == 'guardian_signature' ? 'selected' : '' }}>Guardian
                                                                    Signature</option>
                                                                <option value="birth_certificate" {{ ($field['db_column'] ?? '') == 'birth_certificate' ? 'selected' : '' }}>Birth
                                                                    Certificate</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select name="student_custom_fields[{{ $index }}][type]"
                                                                class="form-select">
                                                                <option value="text" {{ ($field['type'] ?? '') == 'text' ? 'selected' : '' }}>Text</option>
                                                                <option value="number" {{ ($field['type'] ?? '') == 'number' ? 'selected' : '' }}>Number</option>
                                                                <option value="email" {{ ($field['type'] ?? '') == 'email' ? 'selected' : '' }}>Email</option>
                                                                <option value="textarea" {{ ($field['type'] ?? '') == 'textarea' ? 'selected' : '' }}>Textarea</option>
                                                                <option value="select" {{ ($field['type'] ?? '') == 'select' ? 'selected' : '' }}>Select Dropdown</option>
                                                                <option value="date" {{ ($field['type'] ?? '') == 'date' ? 'selected' : '' }}>Date</option>
                                                                <option value="checkbox" {{ ($field['type'] ?? '') == 'checkbox' ? 'selected' : '' }}>Checkbox (Terms)</option>
                                                                <option value="file" {{ ($field['type'] ?? '') == 'file' ? 'selected' : '' }}>File (Upload)</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text"
                                                                name="student_custom_fields[{{ $index }}][options]"
                                                                class="form-control" value="{{ $field['options'] ?? '' }}"
                                                                placeholder="Comma separated (Bus, Van, Walk)">
                                                        </td>
                                                        <td class="text-center">
                                                            <div
                                                                class="form-check form-check-inline text-start m-0 mb-1 d-block">
                                                                <input type="hidden"
                                                                    name="student_custom_fields[{{ $index }}][show_in_online]"
                                                                    value="0">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="student_custom_fields[{{ $index }}][show_in_online]"
                                                                    value="1" id="online_{{ $index }}" {{ !isset($field['show_in_online']) || $field['show_in_online'] ? 'checked' : '' }}>
                                                                <label class="form-check-label ms-1"
                                                                    for="online_{{ $index }}"><small>Online Form</small></label>
                                                            </div>
                                                            <div class="form-check form-check-inline text-start m-0 d-block">
                                                                <input type="hidden"
                                                                    name="student_custom_fields[{{ $index }}][show_in_offline]"
                                                                    value="0">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="student_custom_fields[{{ $index }}][show_in_offline]"
                                                                    value="1" id="offline_{{ $index }}" {{ !isset($field['show_in_offline']) || $field['show_in_offline'] ? 'checked' : '' }}>
                                                                <label class="form-check-label ms-1"
                                                                    for="offline_{{ $index }}"><small>Offline
                                                                        Form</small></label>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="form-check d-flex justify-content-center">
                                                                <input type="hidden"
                                                                    name="student_custom_fields[{{ $index }}][required]"
                                                                    value="0">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="student_custom_fields[{{ $index }}][required]"
                                                                    value="1" {{ ($field['required'] ?? 0) ? 'checked' : '' }}>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <button type="button" class="btn btn-danger btn-sm remove-row"><i
                                                                    class="bi bi-trash"></i></button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <button type="button" class="btn btn-outline-success btn-sm mt-2"
                                        id="addStudentCustomFieldBtn"><i class="bi bi-plus-lg"></i> নতুন ফিল্ড যোগ
                                        করুন</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tab 3: WhatsApp/SMS --}}
                <div class="tab-pane fade" id="whatsapp">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="card shadow-sm border-0 h-100">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0"><i class="bi bi-whatsapp"></i> WhatsApp API Settings</h6>
                                </div>
                                <div class="card-body">
                                    <div class="alert alert-info py-2 small">
                                        <i class="bi bi-info-circle"></i> Use <a href="https://fonnte.com"
                                            target="_blank">Fonnte</a> or <a href="https://ultramsg.com"
                                            target="_blank">UltraMsg</a> for WA APIs.
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">WhatsApp API URL</label>
                                        <input type="text" name="whatsapp_api_url" class="form-control"
                                            value="{{ $settings['whatsapp_api_url'] ?? '' }}"
                                            placeholder="https://api.fonnte.com/send">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">API Token/Key</label>
                                        <input type="text" name="whatsapp_api_token" class="form-control"
                                            value="{{ $settings['whatsapp_api_token'] ?? '' }}"
                                            placeholder="your-api-token">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card shadow-sm border-0 h-100">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0"><i class="bi bi-chat-text-fill"></i> SMS API Settings</h6>
                                </div>
                                <div class="card-body">
                                    <div class="form-check form-switch mb-3 text-end text-primary">
                                        <input class="form-check-input" type="checkbox" name="sms_is_active" value="1" {{ ($settings['sms_is_active'] ?? '0') == '1' ? 'checked' : '' }}
                                            style="width: 3em; height: 1.5em;" id="smsActiveCheck">
                                        <label class="form-check-label ms-2 mt-1 fw-bold" for="smsActiveCheck">SMS System
                                            Active Status</label>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">SMS API URL</label>
                                        <input type="text" name="sms_api_url" class="form-control"
                                            value="{{ $settings['sms_api_url'] ?? '' }}"
                                            placeholder="e.g. http://bulksmsbd.net/api/smsapi">
                                    </div>
                                    <div class="row g-2 mb-3">
                                        <div class="col-sm-6">
                                            <label class="form-label fw-bold">API Key</label>
                                            <input type="password" name="sms_api_key" class="form-control"
                                                value="{{ $settings['sms_api_key'] ?? '' }}" placeholder="API Key">
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="form-label fw-bold">Sender ID</label>
                                            <input type="text" name="sms_sender_id" class="form-control"
                                                value="{{ $settings['sms_sender_id'] ?? '' }}"
                                                placeholder="e.g. 88096... or MADRASA">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tab 4: Email SMTP --}}
                <div class="tab-pane fade" id="email">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">SMTP Host</label>
                            <input type="text" name="smtp_host" class="form-control"
                                value="{{ $settings['smtp_host'] ?? '' }}" placeholder="smtp.gmail.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">SMTP Port</label>
                            <input type="text" name="smtp_port" class="form-control"
                                value="{{ $settings['smtp_port'] ?? '587' }}" placeholder="587">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">SMTP Username</label>
                            <input type="text" name="smtp_username" class="form-control"
                                value="{{ $settings['smtp_username'] ?? '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">SMTP Password</label>
                            <input type="password" name="smtp_password" class="form-control"
                                value="{{ $settings['smtp_password'] ?? '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Encryption</label>
                            <select name="smtp_encryption" class="form-select">
                                <option value="tls" {{ ($settings['smtp_encryption'] ?? 'tls') == 'tls' ? 'selected' : '' }}>
                                    TLS (Port 587)</option>
                                <option value="ssl" {{ ($settings['smtp_encryption'] ?? '') == 'ssl' ? 'selected' : '' }}>SSL
                                    (Port 465)</option>
                                <option value="none" {{ ($settings['smtp_encryption'] ?? '') == 'none' ? 'selected' : '' }}>
                                    None</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Tab 5: Admit Card --}}
                <div class="tab-pane fade" id="admit-card">
                    <h5 class="mb-4 text-primary"><i class="bi bi-card-heading"></i> অ্যাডমিট কার্ড সেটিংস</h5>
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-bold">অ্যাডমিট কার্ডের শিরোনাম (Title)</label>
                            <input type="text" name="admit_card_title" class="form-control"
                                value="{{ $settings['admit_card_title'] ?? 'প্রবেশপত্র (Admit Card)' }}">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">নির্দেশাবলী (Instructions)</label>
                            <textarea name="admit_card_instructions" class="form-control" rows="5"
                                placeholder="প্রতি লাইনের জন্য নতুন লাইন ব্যবহার করুন">{{ $settings['admit_card_instructions'] ?? "১. পরীক্ষার হলে এই প্রবেশপত্রটি অবশ্যই সাথে আনতে হবে।\n২. পরীক্ষা শুরু হওয়ার অন্তত ৩০ মিনিট আগে কেন্দ্রে উপস্থিত হতে হবে।\n৩. মোবাইল ফোন বা কোনো ইলেকট্রনিক ডিভাইস বহন করা নিষিদ্ধ।" }}</textarea>
                            <small class="text-muted">প্রতিটি নির্দেশ নতুন লাইনে লিখুন।</small>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold">ফুটার টেক্সট (Footer Text)</label>
                            <input type="text" name="admit_card_footer" class="form-control"
                                value="{{ $settings['admit_card_footer'] ?? 'Generated by Madrasa Management System' }}">
                        </div>
                    </div>
                </div>

                {{-- Tab 6: Other --}}
                <div class="tab-pane fade" id="other">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">মুদ্রা চিহ্ন</label>
                            <input type="text" name="currency_symbol" class="form-control"
                                value="{{ $settings['currency_symbol'] ?? '৳' }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">টাইমজোন</label>
                            <select name="timezone" class="form-select">
                                <option value="Asia/Dhaka" {{ ($settings['timezone'] ?? '') == 'Asia/Dhaka' ? 'selected' : '' }}>Asia/Dhaka (বাংলাদেশ)</option>
                                <option value="Asia/Kolkata" {{ ($settings['timezone'] ?? '') == 'Asia/Kolkata' ? 'selected' : '' }}>Asia/Kolkata (ভারত)</option>
                                <option value="Asia/Riyadh" {{ ($settings['timezone'] ?? '') == 'Asia/Riyadh' ? 'selected' : '' }}>Asia/Riyadh (সৌদি)</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">ভাষা</label>
                            <select name="language" class="form-select">
                                <option value="bn" {{ ($settings['language'] ?? '') == 'bn' ? 'selected' : '' }}>বাংলা
                                </option>
                                <option value="en" {{ ($settings['language'] ?? '') == 'en' ? 'selected' : '' }}>English
                                </option>
                                <option value="ar" {{ ($settings['language'] ?? '') == 'ar' ? 'selected' : '' }}>العربية
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Tab 6: Homepage --}}
                <div class="tab-pane fade" id="homepage">
                    {{-- SEO --}}
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-search"></i> SEO সেটিংস</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">SEO টাইটেল</label>
                            <input type="text" name="seo_title" class="form-control"
                                value="{{ $settings['seo_title'] ?? '' }}" placeholder="পেজ টাইটেল">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">SEO কীওয়ার্ড</label>
                            <input type="text" name="seo_keywords" class="form-control"
                                value="{{ $settings['seo_keywords'] ?? '' }}" placeholder="মাদ্রাসা, ইসলামিক শিক্ষা">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">SEO বিবরণ (Meta Description)</label>
                            <textarea name="seo_description" class="form-control" rows="2"
                                placeholder="সাইটের সংক্ষিপ্ত বিবরণ">{{ $settings['seo_description'] ?? '' }}</textarea>
                        </div>
                    </div>

                    <hr>
                    {{-- Social Links --}}
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-share"></i> সোশ্যাল মিডিয়া লিংক</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-bold"><i class="bi bi-facebook text-primary"></i> Facebook</label>
                            <input type="url" name="social_facebook" class="form-control"
                                value="{{ $settings['social_facebook'] ?? '' }}" placeholder="https://facebook.com/...">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold"><i class="bi bi-youtube text-danger"></i> YouTube</label>
                            <input type="url" name="social_youtube" class="form-control"
                                value="{{ $settings['social_youtube'] ?? '' }}" placeholder="https://youtube.com/...">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold"><i class="bi bi-whatsapp text-success"></i> WhatsApp</label>
                            <input type="url" name="social_whatsapp" class="form-control"
                                value="{{ $settings['social_whatsapp'] ?? '' }}" placeholder="https://wa.me/...">
                        </div>
                    </div>

                    <hr>
                    {{-- Principal/Mohtamim --}}
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-person-circle"></i> মোহতামিম / অধ্যক্ষের বাণী</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">মোহতামিমের ছবি</label>
                            <input type="file" name="principal_photo" class="form-control" accept="image/*">
                            @if(!empty($settings['principal_photo']))
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $settings['principal_photo']) }}" alt="Photo"
                                        class="img-thumbnail" style="max-height: 80px;">
                                </div>
                            @endif
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">পদবি / উপাধি</label>
                            <input type="text" name="principal_title" class="form-control"
                                value="{{ $settings['principal_title'] ?? '' }}" placeholder="অধ্যক্ষ / প্রতিষ্ঠাতা">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">অধ্যক্ষের নাম</label>
                            <input type="text" name="principal_name" class="form-control"
                                value="{{ $settings['principal_name'] ?? '' }}" placeholder="মোহতামিম সাহেব" disabled>
                            <small class="text-muted">প্রতিষ্ঠান তথ্য ট্যাব থেকে পরিবর্তন করুন</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">মোহতামিমের বাণী</label>
                            <textarea name="principal_message" class="form-control" rows="4"
                                placeholder="আমাদের মাদ্রাসা সম্পর্কে মোহতামিমের বাণী লিখুন...">{{ $settings['principal_message'] ?? '' }}</textarea>
                        </div>
                    </div>

                    <hr>
                    {{-- Features --}}
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-stars"></i> কেন আমাদের মাদ্রাসা সেরা? (Features)
                    </h6>
                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle"></i> JSON ফরম্যাটে লিখুন। প্রতিটি আইটেম:
                        <code>["icon","শিরোনাম","বিবরণ","#রঙ"]</code><br>
                        আইকন: <a href="https://icons.getbootstrap.com/" target="_blank">Bootstrap Icons</a> থেকে নাম নিন
                        (যেমন: book-half, mortarboard-fill)
                    </div>
                    <textarea name="homepage_features" class="form-control font-monospace" rows="8"
                        placeholder='[["book-half","কুরআন শিক্ষা","বিবরণ","#dbeafe"]]'>{{ $settings['homepage_features'] ?? '' }}</textarea>

                    <hr class="my-4">
                    {{-- Departments --}}
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-diagram-3"></i> আমাদের বিভাগসমূহ (Departments)
                    </h6>
                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle"></i> JSON ফরম্যাটে:
                        <code>["icon","শিরোনাম","বিবরণ","gradient","bg-color"]</code>
                    </div>
                    <textarea name="homepage_departments" class="form-control font-monospace" rows="6"
                        placeholder='[["book","হিফযুল কুরআন","বিবরণ","linear-gradient(135deg,#065f46,#047857)","#ecfdf5"]]'>{{ $settings['homepage_departments'] ?? '' }}</textarea>

                    <hr class="my-4">
                    {{-- FAQ --}}
                    <h6 class="fw-bold text-primary mb-3"><i class="bi bi-question-circle"></i> সাধারণ প্রশ্নোত্তর (FAQ)
                    </h6>
                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle"></i> JSON ফরম্যাটে: <code>["প্রশ্ন","উত্তর"]</code>
                    </div>
                    <textarea name="homepage_faq" class="form-control font-monospace" rows="8"
                        placeholder='[["ভর্তির জন্য কি কি প্রয়োজন?","উত্তর এখানে..."]]'>{{ $settings['homepage_faq'] ?? '' }}</textarea>
                </div>

                {{-- Tab 7: Backup & Security --}}
                <div class="tab-pane fade" id="backup">
                    <h5 class="mb-4 text-primary"><i class="bi bi-shield-lock"></i> অটোমেটিক ব্যাকআপ ও নিরাপত্তা</h5>

                    <div class="alert alert-warning border-0 shadow-sm mb-4">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> <strong>গুরুত্বপূর্ণ:</strong> অটোমেটিক
                        ব্যাকআপের জন্য আপনার সার্ভার বা কম্পিউটার অবশ্যই চালু থাকতে হবে (নির্ধারিত সময়ে)।
                    </div>

                    <div class="row g-4">
                        {{-- Basic Settings --}}
                        <div class="col-md-4">
                            <label class="form-label fw-bold">অটোমেটিক ব্যাকআপ চালু আছে?</label>
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" name="backup_active" value="1" {{ ($settings['backup_active'] ?? '1') == '1' ? 'checked' : '' }}
                                    style="width: 3.5em; height: 1.75em;">
                                <label class="form-check-label ms-2 mt-1">চালু / বন্ধ করুন</label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">ব্যাকআপের সময়কাল (Frequency)</label>
                            <select name="backup_frequency" class="form-select shadow-sm">
                                <option value="daily" {{ ($settings['backup_frequency'] ?? 'daily') == 'daily' ? 'selected' : '' }}>প্রতিদিন (Daily)</option>
                                <option value="weekly" {{ ($settings['backup_frequency'] ?? '') == 'weekly' ? 'selected' : '' }}>প্রতি সপ্তাহ (Weekly)</option>
                                <option value="monthly" {{ ($settings['backup_frequency'] ?? '') == 'monthly' ? 'selected' : '' }}>প্রতি মাস (Monthly)</option>
                                <option value="6months" {{ ($settings['backup_frequency'] ?? '') == '6months' ? 'selected' : '' }}>৬ মাস অন্তর (Every 6 Months)</option>
                                <option value="yearly" {{ ($settings['backup_frequency'] ?? '') == 'yearly' ? 'selected' : '' }}>প্রতি বছর (Yearly)</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-bold">ব্যাকআপ কনটেন্ট (Backup Type)</label>
                            <select name="backup_type" class="form-select shadow-sm">
                                <option value="sql" {{ ($settings['backup_type'] ?? 'both') == 'sql' ? 'selected' : '' }}>
                                    শুধুমাত্র ডাটাবেস (SQL Map Only)</option>
                                <option value="files" {{ ($settings['backup_type'] ?? '') == 'files' ? 'selected' : '' }}>
                                    শুধুমাত্র ফাইল (Files Only)</option>
                                <option value="both" {{ ($settings['backup_type'] ?? 'both') == 'both' ? 'selected' : '' }}>
                                    ডাটাবেস + ফাইল (SQL + Files)</option>
                            </select>
                        </div>

                        {{-- Destinations --}}
                        <div class="col-12">
                            <hr class="my-4">
                            <h6 class="fw-bold mb-3 text-secondary"><i class="bi bi-geo-alt-fill"></i> ব্যাকআপ কোথায় পাঠাতে
                                চান? (Destinations)</h6>
                            @php
                                $destinations = json_decode($settings['backup_destinations'] ?? '["email"]', true) ?? ["email"];
                            @endphp
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="card h-100 border shadow-sm">
                                        <div class="card-body">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="backup_destinations[]"
                                                    value="email" id="dest_email" {{ in_array('email', $destinations) ? 'checked' : '' }}>
                                                <label class="form-check-label fw-bold ms-2" for="dest_email"><i
                                                        class="bi bi-envelope text-primary"></i> ইমেইল (Email)</label>
                                            </div>
                                            <div class="mt-3">
                                                <input type="email" name="backup_email" class="form-control form-control-sm"
                                                    value="{{ $settings['backup_email'] ?? ($settings['email'] ?? '') }}"
                                                    placeholder="backup@example.com">
                                                <small class="text-muted">ফাঁকা রাখলে প্রতিষ্ঠানের মূল ইমেইল ব্যবহার
                                                    হবে।</small>
                                            </div>
                                            <div class="alert alert-warning py-2 px-3 mt-3 mb-0 small border-0">
                                                <i class="bi bi-shield-lock-fill"></i> <strong>Gmail টিপস:</strong> আপনি যদি
                                                Gmail ব্যবহার করেন, তবে আপনার সাধারণ পাসওয়ার্ড কাজ করবে না। Google
                                                অ্যাকাউন্ট থেকে একটি <strong>App Password</strong> তৈরি করে এখানে দিন।
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card h-100 border shadow-sm">
                                        <div class="card-body">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="backup_destinations[]"
                                                    value="google_drive" id="dest_gd" {{ in_array('google_drive', $destinations) ? 'checked' : '' }}>
                                                <label class="form-check-label fw-bold ms-2" for="dest_gd"><i
                                                        class="bi bi-google text-success"></i> গুগল ড্রাইভ (Google
                                                    Drive)</label>
                                            </div>
                                            <div class="alert alert-info py-1 px-2 mt-2 mb-0 small border-0">
                                                <i class="bi bi-info-circle"></i> 15GB লিমিট। বড় ফাইলের জন্য S3 ব্যবহার
                                                করুন।
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card h-100 border shadow-sm">
                                        <div class="card-body">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="backup_destinations[]"
                                                    value="s3" id="dest_s3" {{ in_array('s3', $destinations) ? 'checked' : '' }}>
                                                <label class="form-check-label fw-bold ms-2" for="dest_s3"><i
                                                        class="bi bi-cloud text-info"></i> অবজেক্ট স্টোরেজ (S3/Cloudflare
                                                    R2)</label>
                                            </div>
                                            <small class="text-muted d-block mt-2">Amazon S3, Cloudflare R2, DigitalOcean
                                                Spaces সাপোর্ট করে।</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Cloud Credentials --}}
                        <div class="col-md-6 mt-4" id="google_drive_settings"
                            style="display: {{ in_array('google_drive', $destinations) ? 'block' : 'none' }}">
                            <div class="card bg-light border-0 shadow-sm">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-3"><i class="bi bi-google"></i> গুগল ড্রাইভ সেটিংস</h6>
                                    <div class="mb-2">
                                        <label class="small fw-bold">Client ID</label>
                                        <input type="text" name="backup_google_client_id"
                                            class="form-control form-control-sm"
                                            value="{{ $settings['backup_google_client_id'] ?? '' }}">
                                    </div>
                                    <div class="mb-2">
                                        <label class="small fw-bold">Client Secret</label>
                                        <input type="password" name="backup_google_client_secret"
                                            class="form-control form-control-sm"
                                            value="{{ $settings['backup_google_client_secret'] ?? '' }}">
                                    </div>
                                    <div class="mb-2">
                                        <label class="small fw-bold">Refresh Token</label>
                                        <input type="password" name="backup_google_refresh_token"
                                            class="form-control form-control-sm"
                                            value="{{ $settings['backup_google_refresh_token'] ?? '' }}">
                                    </div>
                                    <div>
                                        <label class="small fw-bold">Folder ID</label>
                                        <input type="text" name="backup_google_folder_id"
                                            class="form-control form-control-sm"
                                            value="{{ $settings['backup_google_folder_id'] ?? '' }}"
                                            placeholder="ফাঁকা রাখলে রুট ফোল্ডারে সেভ হবে">
                                    </div>
                                    <div class="alert alert-warning py-2 px-3 mt-3 mb-0 small border-0">
                                        <i class="bi bi-info-circle-fill"></i> <strong>GD টিপস:</strong> গুগল ড্রাইভ কানেক্ট
                                        করতে Client ID, Secret এবং Refresh Token অবশ্যই সঠিক হতে হবে। ক্রেডেনশিয়াল ফেইল করলে
                                        ব্যাকআপ যাবে না।
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mt-4" id="s3_settings"
                            style="display: {{ in_array('s3', $destinations) ? 'block' : 'none' }}">
                            <div class="card bg-light border-0 shadow-sm">
                                <div class="card-body">
                                    <h6 class="fw-bold mb-3"><i class="bi bi-cloud h6 mb-0"></i> অবজেক্ট স্টোরেজ সেটিংস (S3
                                        API)</h6>
                                    <div class="row g-2">
                                        <div class="col-6 mb-2">
                                            <label class="small fw-bold">Access Key</label>
                                            <input type="text" name="backup_s3_key" class="form-control form-control-sm"
                                                value="{{ $settings['backup_s3_key'] ?? '' }}">
                                        </div>
                                        <div class="col-6 mb-2">
                                            <label class="small fw-bold">Secret Key</label>
                                            <input type="password" name="backup_s3_secret"
                                                class="form-control form-control-sm"
                                                value="{{ $settings['backup_s3_secret'] ?? '' }}">
                                        </div>
                                        <div class="col-6 mb-2">
                                            <label class="small fw-bold">Bucket Name</label>
                                            <input type="text" name="backup_s3_bucket" class="form-control form-control-sm"
                                                value="{{ $settings['backup_s3_bucket'] ?? '' }}">
                                        </div>
                                        <div class="col-6 mb-2">
                                            <label class="small fw-bold">Region</label>
                                            <input type="text" name="backup_s3_region" class="form-control form-control-sm"
                                                value="{{ $settings['backup_s3_region'] ?? 'us-east-1' }}">
                                        </div>
                                        <div class="col-12">
                                            <label class="small fw-bold">Endpoint URL (Optional)</label>
                                            <input type="text" name="backup_s3_endpoint"
                                                class="form-control form-control-sm"
                                                value="{{ $settings['backup_s3_endpoint'] ?? '' }}"
                                                placeholder="Ex: https://r2.cloudflare.com/...">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Manual Operations --}}
                        <div class="col-12 mt-4">
                            <hr class="my-4">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="card border-primary bg-primary bg-opacity-10 h-100">
                                        <div class="card-body d-flex flex-column justify-content-between">
                                            <div>
                                                <h6 class="card-title fw-bold text-primary mb-1"><i
                                                        class="bi bi-download"></i> ম্যানুয়াল ব্যাকআপ ডাউনলোড</h6>
                                                <p class="card-text small text-muted">এক ক্লিকেই ডাটাবেস এবং ফাইল জিপ আকারে
                                                    ডাউনলোড করুন।</p>
                                            </div>
                                            <button type="button" class="btn btn-primary w-100 py-2 mt-3 fw-bold"
                                                onclick="location.href='{{ route('admin.settings.backup.download') }}'">
                                                <i class="bi bi-cloud-arrow-down-fill me-1"></i> এখনই ডাউনলোড করুন (Local
                                                Download)
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border-dark bg-dark bg-opacity-10 h-100">
                                        <div class="card-body d-flex flex-column justify-content-between">
                                            <div>
                                                <h6 class="card-title fw-bold text-dark mb-1"><i
                                                        class="bi bi-send-check"></i> ম্যানুয়াল অনলাইন ব্যাকআপ</h6>
                                                <p class="card-text small text-muted">আপনার ব্যাকআপ ফাইল ক্লাউড স্টোরেজ ও
                                                    ইমেইলে পাঠিয়ে দিন।</p>
                                            </div>
                                            <button type="button" class="btn btn-dark w-100 py-2 mt-3 fw-bold"
                                                onclick="location.href='{{ route('admin.settings.backup') }}'">
                                                <i class="bi bi-send-fill me-1"></i> ক্লাউডে ব্যাকআপ পাঠান (Sync Online)
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Import/Restore --}}
                        <div class="col-12 mt-4">
                            <div class="card border-danger bg-danger bg-opacity-5">
                                <div class="card-body">
                                    <h6 class="fw-bold text-danger mb-3"><i class="bi bi-arrow-counterclockwise"></i> ডাটা
                                        রিস্টোর / ইমপোর্ট (Import Backup)</h6>
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <p class="small text-muted mb-0">পূর্বের কোনো ব্যাকআপ ফাইল (SQL বা ZIP) থেকে
                                                তথ্য রিস্টোর করতে ফাইলটি সিলেক্ট করুন। <strong>সতর্কতা: বর্তমান তথ্য মুছে
                                                    যেতে পারে।</strong></p>
                                        </div>
                                        <div class="col-md-4 text-end">
                                            <button type="button" class="btn btn-outline-danger btn-sm"
                                                onclick="document.getElementById('import_file_input').click()">
                                                <i class="bi bi-file-earmark-arrow-up"></i> ফাইল সিলেক্ট করুন
                                            </button>
                                            <input type="file" id="import_file_input" class="d-none" accept=".sql,.zip">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Server Info --}}
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold text-secondary small"><i class="bi bi-info-circle"></i> সার্ভার তথ্য (Server
                                Requirements)</h6>
                            <div class="d-flex gap-3 mt-2">
                                <div
                                    class="badge bg-{{ class_exists('ZipArchive') ? 'success' : 'danger' }} rounded-pill p-2 px-3 fw-normal border">
                                    ZipArchive: {{ class_exists('ZipArchive') ? 'OK' : 'Missing' }}
                                </div>
                                <div
                                    class="badge bg-{{ function_exists('exec') ? 'success' : 'danger' }} rounded-pill p-2 px-3 fw-normal border">
                                    Exec/Mysqldump: {{ function_exists('exec') ? 'OK' : 'Restricted' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        // Toggle Cloud Settings visibility
                        const destGD = document.getElementById('dest_gd');
                        const destS3 = document.getElementById('dest_s3');
                        const gdSettings = document.getElementById('google_drive_settings');
                        const s3Settings = document.getElementById('s3_settings');

                        destGD.addEventListener('change', () => gdSettings.style.display = destGD.checked ? 'block' : 'none');
                        destS3.addEventListener('change', () => s3Settings.style.display = destS3.checked ? 'block' : 'none');
                    });
                </script>

                {{-- Tab 8: Staff Recruitment --}}
                <div class="tab-pane fade" id="staff-recruitment">
                    <div class="row g-4">
                        <div class="col-12">
                            <h5 class="text-primary mb-3"><i class="bi bi-toggle-on"></i> স্টাফ/শিক্ষক নিয়োগ কার্যক্রম</h5>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">নিয়োগ ফর্ম কোথায় দেখাবে?</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="online_staff_recruitment_status"
                                    value="1" id="online_recruitment_check" {{ ($settings['online_staff_recruitment_status'] ?? '1') == '1' ? 'checked' : '' }}>
                                <label class="form-check-label" for="online_recruitment_check"><i
                                        class="bi bi-globe text-primary"></i> <strong>অনলাইন</strong> — হোমপেজে নিয়োগ ফর্ম
                                    দেখাবে (public)</label>
                            </div>
                            <div class="form-check mt-1">
                                <input class="form-check-input" type="checkbox" name="offline_staff_recruitment_status"
                                    value="1" id="offline_recruitment_check" {{ ($settings['offline_staff_recruitment_status'] ?? '1') == '1' ? 'checked' : '' }}>
                                <label class="form-check-label" for="offline_recruitment_check"><i
                                        class="bi bi-building text-secondary"></i> <strong>অফলাইন</strong> — অ্যাডমিন
                                    প্যানেলে আবেদন এন্ট্রি দেখাবে</label>
                            </div>
                            <small class="text-muted">উভয় টিক দিলে উভয় জায়গায়; শুধু একটি টিক দিলে শুধু সেখানে
                                দেখাবে।</small>
                        </div>

                        <div class="col-12 mt-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-light border-0">
                                    <h5 class="card-title text-primary mb-0"><i class="bi bi-ui-radios"></i> নিয়োগ ফর্ম
                                        কাস্টম ফিল্ড</h5>
                                    <small class="text-muted">এখানে যুক্ত করা ফিল্ডগুলো <strong>অনলাইন আবেদন ফর্ম</strong>
                                        এবং <strong>অ্যাডমিন প্যানেলে অফলাইন রেজিস্ট্রেশন</strong> উভয় জায়গায়
                                        দেখাবে।</small>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table
                                            class="table table-bordered table-hover align-middle shadow-sm rounded overflow-hidden"
                                            id="staffCustomFieldsTable">
                                            <thead class="bg-primary text-white">
                                                <tr>
                                                    <th width="28%"><i class="bi bi-tag-fill"></i> লেবেল (Label)</th>
                                                    <th width="18%"><i class="bi bi-ui-checks"></i> ধরণ (Type)</th>
                                                    <th width="22%"><i class="bi bi-list-ul"></i> অপশন (Select এর জন্য)</th>
                                                    <th width="18%" class="text-center">কোথায় দেখাবে?</th>
                                                    <th width="8%" class="text-center">আবশ্যিক?</th>
                                                    <th width="6%" class="text-center">অ্যাকশন</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white">
                                                @php
                                                    $staffCustomFields = $settings['staff_custom_fields'] ?? [];
                                                    if (is_string($staffCustomFields))
                                                        $staffCustomFields = json_decode($staffCustomFields, true) ?? [];
                                                @endphp
                                                @foreach($staffCustomFields as $index => $field)
                                                    <tr>
                                                        <td>
                                                            <div class="input-group mb-2">
                                                                <span class="input-group-text bg-light border-end-0"><i
                                                                        class="bi bi-fonts"></i></span>
                                                                <input type="text"
                                                                    name="staff_custom_fields[{{ $index }}][label]"
                                                                    class="form-control border-start-0 ps-0"
                                                                    value="{{ $field['label'] ?? '' }}" required
                                                                    placeholder="Ex: Previous Employment">
                                                            </div>
                                                            <select name="staff_custom_fields[{{ $index }}][db_column]"
                                                                class="form-select form-select-sm text-muted">
                                                                <option value="">-- Custom Field (Save in JSON) --</option>
                                                                <option value="name" {{ ($field['db_column'] ?? '') == 'name' ? 'selected' : '' }} class="fw-bold">Name (Core)</option>
                                                                <option value="phone" {{ ($field['db_column'] ?? '') == 'phone' ? 'selected' : '' }} class="fw-bold">Phone (Core)</option>
                                                                <option value="email" {{ ($field['db_column'] ?? '') == 'email' ? 'selected' : '' }}>Email (Core)</option>
                                                                <option value="designation" {{ ($field['db_column'] ?? '') == 'designation' ? 'selected' : '' }}>Designation (Core)
                                                                </option>
                                                                <option value="photo" {{ ($field['db_column'] ?? '') == 'photo' ? 'selected' : '' }}>Photo (Core)</option>
                                                                <option value="resume" {{ ($field['db_column'] ?? '') == 'resume' ? 'selected' : '' }}>Resume (Core)</option>
                                                                <option value="nid" {{ ($field['db_column'] ?? '') == 'nid' ? 'selected' : '' }}>NID / National ID</option>
                                                                <option value="address" {{ ($field['db_column'] ?? '') == 'address' ? 'selected' : '' }}>Address</option>
                                                                <option value="gender" {{ ($field['db_column'] ?? '') == 'gender' ? 'selected' : '' }}>Gender</option>
                                                                <option value="blood_group" {{ ($field['db_column'] ?? '') == 'blood_group' ? 'selected' : '' }}>Blood Group</option>
                                                                <option value="father_name" {{ ($field['db_column'] ?? '') == 'father_name' ? 'selected' : '' }}>Father Name</option>
                                                                <option value="mother_name" {{ ($field['db_column'] ?? '') == 'mother_name' ? 'selected' : '' }}>Mother Name</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <select name="staff_custom_fields[{{ $index }}][type]"
                                                                class="form-select bg-light">
                                                                <option value="text" {{ ($field['type'] ?? '') == 'text' ? 'selected' : '' }}>Text</option>
                                                                <option value="number" {{ ($field['type'] ?? '') == 'number' ? 'selected' : '' }}>Number</option>
                                                                <option value="email" {{ ($field['type'] ?? '') == 'email' ? 'selected' : '' }}>Email</option>
                                                                <option value="textarea" {{ ($field['type'] ?? '') == 'textarea' ? 'selected' : '' }}>Textarea</option>
                                                                <option value="select" {{ ($field['type'] ?? '') == 'select' ? 'selected' : '' }}>Select Dropdown</option>
                                                                <option value="date" {{ ($field['type'] ?? '') == 'date' ? 'selected' : '' }}>Date</option>
                                                                <option value="checkbox" {{ ($field['type'] ?? '') == 'checkbox' ? 'selected' : '' }}>Checkbox</option>
                                                                <option value="file" {{ ($field['type'] ?? '') == 'file' ? 'selected' : '' }}>File (Upload)</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="text" name="staff_custom_fields[{{ $index }}][options]"
                                                                class="form-control" value="{{ $field['options'] ?? '' }}"
                                                                placeholder="Yes, No (Separated by comma)">
                                                        </td>
                                                        <td class="text-center">
                                                            <div
                                                                class="form-check form-check-inline text-start m-0 mb-1 d-block">
                                                                <input type="hidden"
                                                                    name="staff_custom_fields[{{ $index }}][show_in_online]"
                                                                    value="0">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="staff_custom_fields[{{ $index }}][show_in_online]"
                                                                    value="1" id="staff_online_{{ $index }}" {{ !isset($field['show_in_online']) || $field['show_in_online'] ? 'checked' : '' }}>
                                                                <label class="form-check-label ms-1"
                                                                    for="staff_online_{{ $index }}"><small><i
                                                                            class="bi bi-globe text-primary"></i>
                                                                        Online</small></label>
                                                            </div>
                                                            <div class="form-check form-check-inline text-start m-0 d-block">
                                                                <input type="hidden"
                                                                    name="staff_custom_fields[{{ $index }}][show_in_offline]"
                                                                    value="0">
                                                                <input class="form-check-input" type="checkbox"
                                                                    name="staff_custom_fields[{{ $index }}][show_in_offline]"
                                                                    value="1" id="staff_offline_{{ $index }}" {{ !isset($field['show_in_offline']) || $field['show_in_offline'] ? 'checked' : '' }}>
                                                                <label class="form-check-label ms-1"
                                                                    for="staff_offline_{{ $index }}"><small><i
                                                                            class="bi bi-building text-secondary"></i>
                                                                        Offline/Admin</small></label>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="form-check form-switch d-flex justify-content-center">
                                                                <input type="hidden"
                                                                    name="staff_custom_fields[{{ $index }}][required]"
                                                                    value="0">
                                                                <input class="form-check-input"
                                                                    style="width: 2.5em; height: 1.25em;" type="checkbox"
                                                                    name="staff_custom_fields[{{ $index }}][required]" value="1"
                                                                    {{ ($field['required'] ?? 0) ? 'checked' : '' }}>
                                                            </div>
                                                        </td>
                                                        <td class="text-center">
                                                            <button type="button"
                                                                class="btn btn-outline-danger btn-sm rounded-circle shadow-sm remove-row"><i
                                                                    class="bi bi-trash-fill"></i></button>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="d-grid gap-2 col-md-4 mx-auto mt-3">
                                        <button type="button" class="btn btn-success shadow-sm" id="addStaffCustomFieldBtn">
                                            <i class="bi bi-plus-circle-fill"></i> নতুন ফিল্ড যোগ করুন
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Sticky Footer for Save Button -->
            <div class="settings-footer">
                <span class="text-muted me-3 small d-none d-md-inline">সকল পরিবর্তন সংরক্ষণ করতে বাটনে ক্লিক করুন ></span>
                <button type="submit" class="btn btn-primary px-5 shadow">
                    <i class="bi bi-check2-circle"></i> সেটিংস সেভ করুন
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Get the highest existing index to avoid collisions


            // --- Student Custom Fields Logic ---
            let studentFieldIndex = 0;
            const existingStudentInputs = document.querySelectorAll('input[name^="student_custom_fields"]');
            existingStudentInputs.forEach(input => {
                const match = input.name.match(/student_custom_fields\[(\d+)\]/);
                if (match && match[1]) {
                    const idx = parseInt(match[1]);
                    if (idx >= studentFieldIndex) studentFieldIndex = idx + 1;
                }
            });

            document.getElementById('addStudentCustomFieldBtn').addEventListener('click', function () {
                const tbody = document.querySelector('#studentCustomFieldsTable tbody');
                const tr = document.createElement('tr');
                tr.innerHTML = `
                                <td>
                                    <div class="input-group mb-2">
                                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-fonts"></i></span>
                                        <input type="text" name="student_custom_fields[${studentFieldIndex}][label]" class="form-control border-start-0 ps-0" required placeholder="Ex: Previous School">
                                    </div>
                                    <select name="student_custom_fields[${studentFieldIndex}][db_column]" class="form-select form-select-sm text-muted mt-1">
                                        <option value="">-- Custom Field (Save in JSON) --</option>
                                        <option value="photo" class="fw-bold">Student Photo (Core)</option>
                                        <option value="father_name">Father's Name (Core)</option>
                                        <option value="mother_name">Mother's Name (Core)</option>
                                        <option value="phone">Phone Number (Core)</option>
                                        <option value="address">Address (Core)</option>
                                        <option value="date_of_birth">Date of Birth (Core)</option>
                                        <option value="gender">Gender (Core)</option>
                                        <option value="religion">Religion (Core)</option>
                                        <option value="blood_group">Blood Group (Core)</option>
                                        <option value="emergency_contact">Emergency Contact (Core)</option>
                                        <option value="previous_school">Previous School (Core)</option>
                                        <option value="student_signature">Student Signature</option>
                                        <option value="guardian_signature">Guardian Signature</option>
                                        <option value="birth_certificate">Birth Certificate</option>
                                    </select>
                                </td>
                                <td>
                                    <select name="student_custom_fields[${studentFieldIndex}][type]" class="form-select">
                                        <option value="text">Text</option>
                                        <option value="number">Number</option>
                                        <option value="email">Email</option>
                                        <option value="textarea">Textarea</option>
                                        <option value="select">Select Dropdown</option>
                                        <option value="date">Date</option>
                                        <option value="checkbox">Checkbox (Terms)</option>
                                        <option value="file">File (Upload)</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="student_custom_fields[${studentFieldIndex}][options]" class="form-control" placeholder="Comma separated">
                                </td>
                                <td class="text-center">
                                    <div class="form-check form-check-inline text-start m-0 mb-1 d-block">
                                        <input type="hidden" name="student_custom_fields[${studentFieldIndex}][show_in_online]" value="0">
                                        <input class="form-check-input" type="checkbox" name="student_custom_fields[${studentFieldIndex}][show_in_online]" value="1" id="online_${studentFieldIndex}" checked>
                                        <label class="form-check-label ms-1" for="online_${studentFieldIndex}"><small>Online Form</small></label>
                                    </div>
                                    <div class="form-check form-check-inline text-start m-0 d-block">
                                        <input type="hidden" name="student_custom_fields[${studentFieldIndex}][show_in_offline]" value="0">
                                        <input class="form-check-input" type="checkbox" name="student_custom_fields[${studentFieldIndex}][show_in_offline]" value="1" id="offline_${studentFieldIndex}" checked>
                                        <label class="form-check-label ms-1" for="offline_${studentFieldIndex}"><small>Offline Form</small></label>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="form-check d-flex justify-content-center">
                                        <input type="hidden" name="student_custom_fields[${studentFieldIndex}][required]" value="0">
                                        <input class="form-check-input" type="checkbox" name="student_custom_fields[${studentFieldIndex}][required]" value="1">
                                    </div>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-danger btn-sm remove-row"><i class="bi bi-trash"></i></button>
                                </td>
                            `;
                tbody.appendChild(tr);
                studentFieldIndex++;
            });

            document.querySelector('#studentCustomFieldsTable').addEventListener('click', function (e) {
                if (e.target.closest('.remove-row')) {
                    e.target.closest('tr').remove();
                }
            });

            // --- Staff Custom Fields Logic ---
            let staffFieldIndex = 1000; // Start high to avoid collision
            const existingStaffInputs = document.querySelectorAll('input[name^="staff_custom_fields"]');
            existingStaffInputs.forEach(input => {
                const match = input.name.match(/staff_custom_fields\[(\d+)\]/);
                if (match && match[1]) {
                    const idx = parseInt(match[1]);
                    if (idx >= staffFieldIndex) staffFieldIndex = idx + 1;
                }
            });

            document.getElementById('addStaffCustomFieldBtn').addEventListener('click', function () {
                const tbody = document.querySelector('#staffCustomFieldsTable tbody');
                const tr = document.createElement('tr');
                tr.innerHTML = `
                                <td>
                                    <div class="input-group mb-2">
                                        <span class="input-group-text bg-light border-end-0"><i class="bi bi-fonts"></i></span>
                                        <input type="text" name="staff_custom_fields[${staffFieldIndex}][label]" class="form-control border-start-0 ps-0" required placeholder="Ex: Previous Employment">
                                    </div>
                                    <select name="staff_custom_fields[${staffFieldIndex}][db_column]" class="form-select form-select-sm text-muted">
                                        <option value="">-- Custom Field (Save in JSON) --</option>
                                        <option value="name" class="fw-bold">Name (Core)</option>
                                        <option value="phone" class="fw-bold">Phone (Core)</option>
                                        <option value="email">Email (Core)</option>
                                        <option value="designation">Designation (Core)</option>
                                        <option value="photo">Photo (Core)</option>
                                        <option value="resume">Resume (Core)</option>
                                        <option value="nid">NID / National ID</option>
                                        <option value="address">Address</option>
                                        <option value="gender">Gender</option>
                                        <option value="blood_group">Blood Group</option>
                                        <option value="father_name">Father Name</option>
                                        <option value="mother_name">Mother Name</option>
                                    </select>
                                </td>
                                <td>
                                    <select name="staff_custom_fields[${staffFieldIndex}][type]" class="form-select bg-light">
                                        <option value="text">Text</option>
                                        <option value="number">Number</option>
                                        <option value="email">Email</option>
                                        <option value="textarea">Textarea</option>
                                        <option value="select">Select Dropdown</option>
                                        <option value="date">Date</option>
                                        <option value="checkbox">Checkbox</option>
                                        <option value="file">File (Upload)</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="staff_custom_fields[${staffFieldIndex}][options]" class="form-control" placeholder="Yes, No (Separated by comma)">
                                </td>
                                <td class="text-center">
                                    <div class="form-check form-check-inline text-start m-0 mb-1 d-block">
                                        <input type="hidden" name="staff_custom_fields[${staffFieldIndex}][show_in_online]" value="0">
                                        <input class="form-check-input" type="checkbox" name="staff_custom_fields[${staffFieldIndex}][show_in_online]" value="1" id="staff_online_${staffFieldIndex}" checked>
                                        <label class="form-check-label ms-1" for="staff_online_${staffFieldIndex}"><small><i class="bi bi-globe text-primary"></i> Online</small></label>
                                    </div>
                                    <div class="form-check form-check-inline text-start m-0 d-block">
                                        <input type="hidden" name="staff_custom_fields[${staffFieldIndex}][show_in_offline]" value="0">
                                        <input class="form-check-input" type="checkbox" name="staff_custom_fields[${staffFieldIndex}][show_in_offline]" value="1" id="staff_offline_${staffFieldIndex}" checked>
                                        <label class="form-check-label ms-1" for="staff_offline_${staffFieldIndex}"><small><i class="bi bi-building text-secondary"></i> Offline/Admin</small></label>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <div class="form-check form-switch d-flex justify-content-center">
                                        <input type="hidden" name="staff_custom_fields[${staffFieldIndex}][required]" value="0">
                                        <input class="form-check-input" style="width: 2.5em; height: 1.25em;" type="checkbox" name="staff_custom_fields[${staffFieldIndex}][required]" value="1">
                                    </div>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-outline-danger btn-sm rounded-circle shadow-sm remove-row"><i class="bi bi-trash-fill"></i></button>
                                </td>
                            `;
                tbody.appendChild(tr);
                staffFieldIndex++;
            });

            document.querySelector('#staffCustomFieldsTable').addEventListener('click', function (e) {
                if (e.target.closest('.remove-row')) {
                    e.target.closest('tr').remove();
                }
            });

        });
    </script>
@endsection