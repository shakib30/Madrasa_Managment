<!DOCTYPE html>
<html lang="bn">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>ভর্তি ফরম / Admission Form - {{ $student->roll_no }}</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Tiro+Bangla:ital@0;1&family=Hind+Siliguri:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Hind Siliguri', 'Segoe UI', sans-serif;
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            color: #111;
        }

        .no-print {
            text-align: center;
            margin-bottom: 20px;
        }

        .print-btn {
            padding: 10px 30px;
            background: #4361ee;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-family: inherit;
            font-size: 16px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .logo {
            max-height: 80px;
            margin-bottom: 10px;
        }

        .site-name {
            font-size: 24px;
            font-weight: 700;
            color: #1a5276;
            margin: 0;
            font-family: 'Tiro Bangla', serif;
        }

        .site-meta {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }

        .form-title {
            text-align: center;
            margin-top: 15px;
            color: #e74c3c;
            font-size: 20px;
            font-weight: bold;
        }

        .section-title {
            margin-top: 25px;
            margin-bottom: 15px;
            background: #f8f9fa;
            border-left: 4px solid #1a5276;
            padding: 8px 12px;
            font-weight: 700;
            font-size: 16px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        td {
            padding: 10px;
            vertical-align: top;
            border-bottom: 1px solid #eee;
            font-size: 15px;
        }

        .label {
            width: 35%;
            font-weight: 600;
            color: #555;
        }

        .value {
            color: #111;
        }

        .photo-box {
            position: absolute;
            top: 0;
            right: 0;
            width: 110px;
            height: 130px;
            border: 2px solid #1a5276;
            border-radius: 4px;
            text-align: center;
            overflow: hidden;
            background: #f8f9fa;
        }

        .photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .header-wrapper {
            position: relative;
        }

        .signature-wrap {
            width: 100%;
            border-collapse: collapse;
            margin-top: 60px;
            border: none;
        }

        .signature-wrap td {
            border: none;
            padding: 0;
        }

        .signature-col {
            width: 33.333%;
            text-align: center;
            vertical-align: bottom;
            padding: 0 10px;
        }

        .signature-img {
            max-height: 50px;
            margin-bottom: 5px;
        }

        .signature-line {
            border-top: 1px dashed #7f8c8d;
            padding-top: 8px;
            font-weight: 600;
            font-size: 14px;
            color: #34495e;
        }

        .footer-note {
            margin-top: 40px;
            text-align: center;
            color: #95a5a6;
            font-size: 13px;
            border-top: 1px solid #eee;
            padding-top: 15px;
        }

        @media print {
            @page {
                margin: 5mm;
            }

            body {
                margin: 0;
                padding: 0;
                background: #fff;
            }

            .page {
                box-shadow: none;
                margin: 0;
                padding: 0;
            }

            .no-print {
                display: none !important;
            }

            .header {
                padding-bottom: 8px;
                margin-bottom: 15px;
            }

            .logo {
                max-height: 60px;
                margin-bottom: 5px;
            }

            .site-name {
                font-size: 20px;
            }

            .site-meta {
                font-size: 12px;
            }

            .form-title {
                font-size: 18px;
                margin-top: 10px;
            }

            .photo-box {
                width: 100px;
                height: 120px;
            }

            .section-title {
                margin-top: 15px;
                margin-bottom: 10px;
                font-size: 14px;
                padding: 6px 10px;
            }

            td {
                padding: 6px 10px;
                font-size: 13px;
            }

            .label {
                width: 30%;
            }

            .signature-wrap {
                margin-top: 30px;
            }

            .signature-img {
                max-height: 40px;
                margin-bottom: 4px;
            }

            .signature-line {
                font-size: 12px;
                padding-top: 5px;
            }

            .footer-note {
                margin-top: 20px;
                padding-top: 10px;
                font-size: 11px;
            }
        }
    </style>
</head>

<body>
    <div class="no-print">
        <button class="print-btn" onclick="window.print()">🖨️ প্রিন্ট করুন</button>
    </div>

    @php
        $photoPath = $student->photo ?? null;
        if (!is_string($photoPath))
            $photoPath = null;

        $guardSign = $student->guardian_signature ?? null;
        if (!is_string($guardSign))
            $guardSign = null;

        $stuSign = $student->student_signature ?? null;
        if (!is_string($stuSign))
            $stuSign = null;

        $fatherName = $student->father_name ?? null;
        $motherName = $student->mother_name ?? null;

        $attachedDocs = [];
        if ($student->birth_certificate) {
            $attachedDocs['জন্ম নিবন্ধন (Birth Certificate)'] = $student->birth_certificate;
        }

        if (is_array($student->custom_values)) {
            foreach ($student->custom_values as $k => $v) {
                if (!is_string($v) || trim($v) === '')
                    continue;
                $kl = strtolower($k);

                $isSignature = str_contains($kl, 'signature') || str_contains($kl, 'স্বাক্ষর');
                $isPhoto = str_contains($kl, 'photo') || str_contains($kl, 'image') || str_contains($kl, 'ছবি');
                $isDoc = (str_contains(strtolower($v), '.jpg') || str_contains(strtolower($v), '.jpeg') || str_contains(strtolower($v), '.png') || str_contains(strtolower($v), '.pdf') || str_contains($v, 'student_docs/'));

                if ($isSignature) {
                    if (!$guardSign && (str_contains($kl, 'guardian') || str_contains($kl, 'অভিভাবক') || str_contains($kl, 'পিতা'))) {
                        $guardSign = $v;
                    } elseif (!$stuSign && (str_contains($kl, 'student') || str_contains($kl, 'শিক্ষার্থী') || str_contains($kl, 'ছাত্র'))) {
                        $stuSign = $v;
                    } elseif (!$guardSign) {
                        $guardSign = $v;
                    }
                } elseif ($isPhoto && empty($photoPath) && !$isDoc) {
                    $photoPath = $v;
                } elseif (empty($fatherName) && (str_contains($kl, 'father') || str_contains($kl, 'পিতা'))) {
                    $fatherName = $v;
                } elseif (empty($motherName) && (str_contains($kl, 'mother') || str_contains($kl, 'মাতা'))) {
                    $motherName = $v;
                } elseif ($isDoc && !$isSignature && !$isPhoto) {
                    $attachedDocs[$k] = $v;
                }
            }
        }
    @endphp

    <div class="page">
        <div class="header-wrapper">
            <div class="header">
                @if(!empty($settings['site_logo']))
                    <img src="{{ asset('storage/' . $settings['site_logo']) }}" class="logo" alt="Logo">
                @endif
                <div class="site-name">{{ $settings['site_name'] ?? 'মাদ্রাসা ম্যানেজমেন্ট সিস্টেম' }}</div>
                <div class="site-meta">{{ $settings['address'] ?? 'ঠিকানা' }}</div>
                <div class="site-meta">ফোন: {{ $settings['phone'] ?? '-' }}</div>
                <div class="form-title">ভর্তি ফরম (Admission Form)</div>
            </div>

            <div class="photo-box">
                @if($photoPath)
                    <img src="{{ asset('storage/' . $photoPath) }}" class="photo" alt="Student Photo">
                @else
                    <div style="line-height: 130px; color:#999;">ছবি নেই</div>
                @endif
            </div>
        </div>

        <div class="section-title">ব্যক্তিগত তথ্য (Personal Information)</div>
        <table>
            <tr>
                <td class="label">শিক্ষার্থীর নাম:</td>
                <td class="value"><strong style="font-size:16px;">{{ $student->name }}</strong></td>
            </tr>
            <tr>
                <td class="label">আইডি/রোল:</td>
                <td class="value"><strong style="color:#27ae60;">{{ $student->roll_no }}</strong></td>
            </tr>
            <tr>
                <td class="label">শ্রেণি / সেকশন:</td>
                <td class="value">{{ $student->academicClass->name ?? '' }} (Section:
                    {{ $student->section->name ?? '' }})
                </td>
            </tr>
            <tr>
                <td class="label">শিক্ষাবর্ষ:</td>
                <td class="value">{{ $student->session_year }}</td>
            </tr>
            <tr>
                <td class="label">ভর্তির তারিখ:</td>
                <td class="value">{{ \Carbon\Carbon::parse($student->admission_date)->format('d M, Y') }}</td>
            </tr>
            <tr>
                <td class="label">জন্ম তারিখ:</td>
                <td class="value">{{ $student->date_of_birth ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">রক্তের গ্রুপ:</td>
                <td class="value">{{ $student->blood_group ?? 'N/A' }}</td>
            </tr>
        </table>

        <div class="section-title">পারিবারিক তথ্য (Family Information)</div>
        <table>
            <tr>
                <td class="label">পিতার নাম:</td>
                <td class="value">{{ $fatherName ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">মাতার নাম:</td>
                <td class="value">{{ $motherName ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">অভিভাবকের নাম:</td>
                <td class="value">{{ $student->guardian->name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">মোবাইল নম্বর:</td>
                <td class="value">{{ $student->phone ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">বর্তমান ঠিকানা:</td>
                <td class="value">{{ $student->address ?? 'N/A' }}</td>
            </tr>
        </table>

        @if(!empty($student->custom_values) && is_array($student->custom_values))
            @php
                $hasOther = false;
                foreach ($student->custom_values as $label => $value) {
                    $labelText = mb_strtolower((string) $label);
                    $isSignatureLabel = str_contains($labelText, 'signature') || str_contains($labelText, 'স্বাক্ষর');
                    $isPhotoLabel = str_contains($labelText, 'photo') || str_contains($labelText, 'ছবি') || str_contains($labelText, 'image');
                    $isParentLabel = str_contains($labelText, 'father') || str_contains($labelText, 'পিতা') || str_contains($labelText, 'mother') || str_contains($labelText, 'মাতা');
                    if (!$isSignatureLabel && !$isPhotoLabel && !$isParentLabel) {
                        $hasOther = true;
                        break;
                    }
                }
            @endphp

            @if($hasOther)
                <div class="section-title">অন্যান্য তথ্য (Other Information)</div>
                <table>
                    @foreach($student->custom_values as $label => $value)
                        @php
                            $labelText = mb_strtolower((string) $label);
                            $isSignatureLabel = str_contains($labelText, 'signature') || str_contains($labelText, 'স্বাক্ষর');
                            $isPhotoLabel = str_contains($labelText, 'photo') || str_contains($labelText, 'ছবি') || str_contains($labelText, 'image');
                            $isParentLabel = str_contains($labelText, 'father') || str_contains($labelText, 'পিতা') || str_contains($labelText, 'mother') || str_contains($labelText, 'মাতা');
                            $isDocValue = (is_string($value) && (str_contains(strtolower($value), '.jpg') || str_contains(strtolower($value), '.jpeg') || str_contains(strtolower($value), '.png') || str_contains(strtolower($value), '.pdf') || str_contains($value, 'student_docs/')));
                        @endphp
                        @continue($isSignatureLabel || $isPhotoLabel || $isParentLabel || $isDocValue)
                        @php
                            if ($value === "1" || $value === 1) {
                                $customFieldsConfig = \App\Models\Setting::get('student_custom_fields') ?? [];
                                if (is_string($customFieldsConfig))
                                    $customFieldsConfig = json_decode($customFieldsConfig, true) ?? [];
                                $matchedField = collect($customFieldsConfig)->firstWhere('label', $label);
                                if ($matchedField && ($matchedField['type'] ?? '') === 'checkbox') {
                                    $value = $matchedField['options'] ?: 'Yes';
                                }
                            }
                        @endphp
                        <tr>
                            <td class="label">{{ $label }}:</td>
                            <td class="value">
                                {{ is_scalar($value) ? $value : '-' }}
                            </td>
                        </tr>
                    @endforeach
                </table>
            @endif
        @endif

        <table class="signature-wrap">
            <tr>
                <td class="signature-col">
                    @if($guardSign)
                        <img src="{{ asset('storage/' . $guardSign) }}" class="signature-img" alt="Guardian Signature">
                    @else
                        <div style="height:50px;"></div>
                    @endif
                    <div class="signature-line">অভিভাবকের স্বাক্ষর</div>
                </td>
                <td class="signature-col">
                    @if($stuSign)
                        <img src="{{ asset('storage/' . $stuSign) }}" class="signature-img" alt="Student Signature">
                    @else
                        <div style="height:50px;"></div>
                    @endif
                    <div class="signature-line">শিক্ষার্থীর স্বাক্ষর</div>
                </td>
                <td class="signature-col">
                    @if(!empty($settings['principal_signature']))
                        <img src="{{ asset('storage/' . $settings['principal_signature']) }}" class="signature-img"
                            alt="Principal Signature">
                    @else
                        <div style="height:50px;"></div>
                    @endif
                    <div class="signature-line">
                        {{ $settings['principal_designation'] ?? 'অধ্যক্ষ' }} এর স্বাক্ষর
                        @if(!empty($settings['principal_name']))
                            <div style="font-weight:400; font-size:13px; margin-top:2px;">{{ $settings['principal_name'] }}
                            </div>
                        @endif
                    </div>
                </td>
            </tr>
        </table>

        <div class="footer-note">Generated by Madrasa Management System | {{ now()->format('d M, Y h:i A') }}</div>
    </div>

    @if(count($attachedDocs) > 0)
        <!-- Append Documents on New Pages -->
        @foreach($attachedDocs as $docLabel => $docPath)
            <div class="page" style="page-break-before: always; padding-top: 20px;">
                <div class="header" style="border-bottom: 2px solid #ccc; padding-bottom: 10px;">
                    <div class="site-name" style="font-size: 18px; color: #555;">
                        {{ $settings['site_name'] ?? 'মাদ্রাসা ম্যানেজমেন্ট সিস্টেম' }}
                    </div>
                    <div class="form-title" style="margin-top: 5px; color:#333; font-size: 16px;">সংযুক্ত ডকুমেন্ট:
                        {{ $docLabel }}
                    </div>
                    <div class="site-meta" style="font-size: 12px;">শিক্ষার্থীর নাম: {{ $student->name }} | আইডি:
                        {{ $student->roll_no }}
                    </div>
                </div>

                <div style="text-align: center; margin-top: 20px;">
                    @if(Str::endsWith(strtolower($docPath), ['.pdf']))
                        <div style="padding: 50px; border: 2px dashed #ccc; background: #f9f9f9;">
                            <h3 style="color:#e74c3c; margin-bottom: 10px;">📄 PDF Document Attached</h3>
                            <p style="color:#666; margin-bottom: 15px;">A PDF document was uploaded for this field. Please view the
                                digital record to see its full contents.</p>
                            <a href="{{ asset('storage/' . $docPath) }}" target="_blank"
                                style="color:#3498db; text-decoration:none; word-break: break-all;">{{ asset('storage/' . $docPath) }}</a>
                        </div>
                    @else
                        <img src="{{ asset('storage/' . $docPath) }}"
                            style="max-width: 100%; max-height: 850px; border: 1px solid #ddd; padding: 5px;" alt="{{ $docLabel }}">
                    @endif
                </div>
            </div>
        @endforeach
    @endif

    <!-- Google Translate Script (Hidden) -->
    <div id="google_translate_element" style="display:none;"></div>
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'bn',
                includedLanguages: 'en,bn,ar',
                autoDisplay: false
            }, 'google_translate_element');
        }
    </script>
    <script type="text/javascript"
        src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

    <style>
        /* Hide google translate toolbars completely */
        .skiptranslate.goog-te-gadget {
            display: none !important;
        }

        .goog-te-banner-frame {
            display: none !important;
        }

        body {
            top: 0px !important;
        }

        #goog-gt-tt {
            display: none !important;
        }
    </style>
</body>

</html>