@extends('layouts.public_site')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow border-0">
                    <div class="card-header bg-primary text-white text-center py-3">
                        <h4 class="mb-0"><i class="bi bi-person-badge-fill"></i> স্টাফ/শিক্ষক নিয়োগ আবেদন</h4>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-end mb-3">
                            <a href="{{ route('public.staff_recruitment.track') }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-search me-1"></i> ইতিমধ্যে আবেদন করেছেন? ট্র্যাক করুন
                            </a>
                        </div>

                        @if(session('success'))
                            <div class="alert alert-success text-center">
                                <i class="bi bi-check-circle-fill display-4"></i><br>
                                {{ session('success') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif


                        <form action="{{ route('public.staff_recruitment.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="row g-3">
                                @if(!empty($customFields) && count($customFields) > 0)
                                    @foreach($customFields as $index => $field)
                                        @php
                                            $label = $field['label'];
                                            // ALWAYS use custom_field_{index} as the input name to prevent collisions
                                            // The controller will map this back to db_column if possible, or save to custom_values
                                            $fieldName = 'custom_field_' . $index;

                                            $type = $field['type'] ?? 'text';
                                            $required = !empty($field['required']);
                                            $options = isset($field['options']) ? array_map('trim', explode(',', $field['options'])) : [];
                                        @endphp

                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">
                                                {{ $label }}
                                                @if($required) <span class="text-danger">*</span> @endif
                                            </label>

                                            @if($type == 'textarea')
                                                <textarea name="{{ $fieldName }}" class="form-control" rows="2" {{ $required ? 'required' : '' }}>{{ old($fieldName) }}</textarea>

                                            @elseif($type == 'select')
                                                <select name="{{ $fieldName }}" class="form-select" {{ $required ? 'required' : '' }}>
                                                    <option value="">বাছাই করুন</option>
                                                    @foreach($options as $opt)
                                                        <option value="{{ $opt }}" {{ old($fieldName) == $opt ? 'selected' : '' }}>{{ $opt }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                            @elseif($type == 'file')
                                                <input type="file" name="{{ $fieldName }}" class="form-control" {{ $required ? 'required' : '' }}>
                                                @if($fieldName == 'photo' || $fieldName == 'resume')
                                                    <small class="text-muted">Max: 2MB
                                                        {{ $fieldName == 'resume' ? '(PDF/DOC)' : '' }}</small>
                                                @endif

                                            @elseif($type == 'checkbox')
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="{{ $fieldName }}" value="Yes"
                                                        {{ old($fieldName) == 'Yes' ? 'checked' : '' }} {{ $required ? 'required' : '' }}>
                                                    <label class="form-check-label">{{ $label }}</label>
                                                </div>

                                            @else
                                                <input type="{{ $type }}" name="{{ $fieldName }}" class="form-control"
                                                    value="{{ old($fieldName) }}" {{ $required ? 'required' : '' }} {{ $fieldName == 'designation' ? 'placeholder="Ex: Assistant Teacher"' : '' }}>
                                            @endif
                                        </div>
                                    @endforeach
                                @else
                                    <div class="col-12 text-center text-muted">
                                        <p>কোনো ফিল্ড কনফিগার করা হয়নি। দয়া করে এডমিন প্যানেলে যোগাযোগ করুন।</p>
                                    </div>
                                @endif
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-send-fill"></i> আবেদন
                                    জমা দিন</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection