<!DOCTYPE html>
<html lang="bn">

<head>
    <title>অনলাইন ভর্তি আবেদন</title>
    @include('partials.public-head')
</head>

<body style="background:var(--light);">
    @include('partials.public-navbar')

    <div class="page-header" style="background:linear-gradient(135deg,#dc2626,#b91c1c);">
        <h1><i class="bi bi-pencil-square me-2"></i>অনলাইন ভর্তি আবেদন</h1>
        <p>নিচের ফর্মটি পূরণ করে আবেদন জমা দিন</p>
    </div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                @if(session('success'))
                    <div class="alert alert-success fs-5"><i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
                @endif

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('public.admission.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">ছাত্র/ছাত্রীর নাম *</label>
                                <input type="text" name="name" class="form-control form-control-lg rounded-3" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">মোবাইল নম্বর *</label>
                                    <input type="text" name="phone" class="form-control rounded-3" required
                                        placeholder="01XXXXXXXXX">
                                </div>
                                @if(($settings['admission_field_email'] ?? '1') == '1')
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">ইমেইল (ঐচ্ছিক)</label>
                                        <input type="email" name="email" class="form-control rounded-3"
                                            placeholder="example@mail.com">
                                    </div>
                                @endif
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">ভর্তি হতে চায় যে ক্লাসে *</label>
                                    <select name="desired_class" class="form-select rounded-3" required>
                                        <option value="">নির্বাচন করুন</option>
                                        @if(!empty($admissionClasses) && count($admissionClasses) > 0)
                                            @foreach($admissionClasses as $class)
                                                <option value="{{ $class }}">{{ $class }}</option>
                                            @endforeach
                                        @else
                                            {{-- Fallback if no classes set: show all or just text input? --}}
                                            {{-- User requirement: "admin j j class set kore rkahbe se gula show hobe" --}}
                                            {{-- So show nothing if nothing set. --}}
                                        @endif
                                    </select>
                                </div>
                                @if(($settings['admission_field_previous_school'] ?? '1') == '1')
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">আগের প্রতিষ্ঠান</label>
                                        <input type="text" name="previous_school" class="form-control rounded-3">
                                    </div>
                                @endif
                            </div>
                            <div class="row">
                                @if(($settings['admission_field_photo'] ?? '1') == '1')
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">ছবি</label>
                                        <input type="file" name="photo" class="form-control rounded-3" accept="image/*">
                                    </div>
                                @endif
                                @if(($settings['admission_field_birth_certificate'] ?? '1') == '1')
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-bold">জন্ম সনদ</label>
                                        <input type="file" name="birth_certificate" class="form-control rounded-3"
                                            accept="image/*,.pdf">
                                    </div>
                                @endif
                            </div>

                            @php
                                // Using 'student_custom_fields' - shared with offline form
                                $customFields = $settings['student_custom_fields'] ?? [];
                                if (is_string($customFields))
                                    $customFields = json_decode($customFields, true) ?? [];
                                // Fields already handled as static in this form — skip them in custom loop
                                $staticDbCols = ['name', 'phone', 'email', 'desired_class'];
                            @endphp

                            @if(count($customFields) > 0)
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <h5 class="fw-bold text-secondary border-bottom pb-2"><i
                                                class="bi bi-info-circle me-2"></i>অন্যান্য তথ্য</h5>
                                    </div>
                                    @foreach($customFields as $field)
                                        @php
                                            // Check for online visibility
                                            $showInOnline = isset($field['show_in_online']) ? $field['show_in_online'] : 1;
                                            if (!$showInOnline)
                                                continue;

                                            $dbCol = $field['db_column'] ?? null;
                                            // Skip fields already rendered as static above
                                            if ($dbCol && in_array($dbCol, $staticDbCols))
                                                continue;
                                            // Use db_column as input name if available, else custom_ prefix
                                            $fieldName = $dbCol ? $dbCol : ('custom_' . \Illuminate\Support\Str::slug($field['label'], '_'));
                                            $isRequired = ($field['required'] ?? 0) ? 'required' : '';
                                            $colSize = in_array($dbCol, ['address']) ? 'col-md-12' : 'col-md-6';
                                        @endphp
                                        <div class="{{ $colSize }} mb-3">
                                            @if(($field['type'] ?? '') != 'checkbox')
                                                <label class="form-label fw-bold">{{ $field['label'] }}
                                                    {{ ($field['required'] ?? 0) ? '*' : '' }}</label>
                                            @else
                                                <label class="form-label fw-bold d-block">{{ $field['label'] }}
                                                    {{ ($field['required'] ?? 0) ? '*' : '' }}</label>
                                            @endif

                                            @if(($field['type'] ?? '') == 'textarea')
                                                <textarea name="{{ $fieldName }}" class="form-control rounded-3" {{ $isRequired }}></textarea>

                                            @elseif(($field['type'] ?? '') == 'select')
                                                <select name="{{ $fieldName }}" class="form-select rounded-3" {{ $isRequired }}>
                                                    <option value="">নির্বাচন করুন</option>
                                                    @foreach(explode(',', $field['options'] ?? '') as $option)
                                                        <option value="{{ trim($option) }}">{{ trim($option) }}</option>
                                                    @endforeach
                                                </select>

                                            @elseif(($field['type'] ?? '') == 'file')
                                                <input type="file" name="{{ $fieldName }}" class="form-control rounded-3" {{ $isRequired }}>
                                                <small class="text-muted">Max: 2MB</small>

                                            @elseif(($field['type'] ?? '') == 'checkbox')
                                                <div class="form-check">
                                                    @php
                                                        $checkboxValue = $field['options'] ?: 'Yes';
                                                    @endphp
                                                    <input class="form-check-input" type="checkbox" name="{{ $fieldName }}"
                                                        value="{{ $checkboxValue }}" id="{{ $fieldName }}" {{ $isRequired }}>
                                                    <label class="form-check-label" for="{{ $fieldName }}">
                                                        {{ $checkboxValue }}
                                                    </label>
                                                </div>

                                            @else
                                                <input type="{{ $field['type'] ?? 'text' }}" name="{{ $fieldName }}"
                                                    class="form-control rounded-3" {{ $isRequired }}>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            @if(\App\Models\Setting::get('admission_fee_active'))
                                <div class="card bg-light border-warning mb-3">
                                    <div class="card-body">
                                        <h5 class="fw-bold text-primary border-bottom pb-2 mb-3"><i
                                                class="bi bi-credit-card me-2"></i>ভর্তি ফি ও পেমেন্ট তথ্য</h5>
                                        <p class="mb-2">ভর্তি ফর্ম জমা দেওয়ার জন্য
                                            <strong>{{ \App\Models\Setting::get('admission_fee_amount', 100) }}
                                                টাকা</strong> ফি প্রযোজ্য।
                                        </p>
                                        <p class="small text-muted mb-3">নিচের যেকোনো নাম্বারে সেন্ড মানি করে ট্রানজেকশন
                                            আইডি দিন।</p>

                                        @php
                                            $bkash = \App\Models\Setting::get('bkash_number');
                                            $nagad = \App\Models\Setting::get('nagad_number');
                                            $rocket = \App\Models\Setting::get('rocket_number');
                                        @endphp

                                        <div class="row text-center mb-3 justify-content-center">
                                            @foreach($paymentMethods as $method)
                                                <div class="col-md-4 col-6 mb-2">
                                                    <div class="p-2 border rounded bg-white h-100">
                                                        <small
                                                            class="d-block fw-bold text-primary">{{ $method->method_name }}</small>
                                                        <span class="d-block">{{ $method->account_number }}</span>
                                                        <small class="text-muted"
                                                            style="font-size:0.75rem">({{ $method->account_type }})</small>
                                                        @if($method->instruction)
                                                            <small class="d-block text-danger mt-1"
                                                                style="font-size:0.7rem">{{ $method->instruction }}</small>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">পেমেন্ট মেথড *</label>
                                                <select name="payment_method" class="form-select rounded-3" required>
                                                    <option value="">নির্বাচন করুন</option>
                                                    @foreach($paymentMethods as $method)
                                                        <option value="{{ strtolower($method->method_name) }}">
                                                            {{ $method->method_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">ট্রanজেকশন আইডি (TrxID) *</label>
                                                <input type="text" name="transaction_id" class="form-control rounded-3"
                                                    required placeholder="Ex: 9A72GD...">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <button type="submit" class="btn btn-danger btn-lg w-100 mt-3 rounded-3 fw-bold"><i
                                    class="bi bi-send me-2"></i>আবেদন জমা দিন</button>
                        </form>
                    </div>
                </div>
                <div class="text-center mt-4">
                    <a href="{{ route('public.admission.track') }}" class="btn btn-outline-primary rounded-pill px-4"><i
                            class="bi bi-search me-1"></i>আবেদন ট্র্যাক করুন</a>
                </div>
            </div>
        </div>
    </div>

    @include('partials.public-footer')
</body>

</html>