<!DOCTYPE html>
<html lang="bn">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>প্রবেশপত্র - {{ $admission->tracking_no }}</title>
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

        .card-title {
            text-align: center;
            margin-top: 15px;
            color: #e74c3c;
            font-size: 20px;
            font-weight: bold;
        }

        .main-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .row {
            margin-bottom: 10px;
            line-height: 1.6;
            font-size: 15px;
        }

        .label {
            font-weight: 600;
            color: #555;
            display: inline-block;
            min-width: 140px;
        }

        .value-strong {
            font-weight: 700;
            color: #27ae60;
            font-size: 16px;
        }

        .photo-box {
            width: 130px;
            height: 150px;
            border: 2px solid #1a5276;
            border-radius: 4px;
            margin: 0 auto;
            text-align: center;
            color: #999;
            overflow: hidden;
            background: #f8f9fa;
        }

        .photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .main-table {
            width: 100%;
            border-collapse: collapse;
        }

        .left {
            width: 72%;
            vertical-align: top;
            padding-right: 10px;
        }

        .right {
            width: 28%;
            vertical-align: top;
            text-align: center;
        }

        .row {
            margin-bottom: 5px;
            line-height: 1.45;
        }

        .label {
            font-weight: 700;
            display: inline-block;
            min-width: 104px;
        }

        .value-strong {
            font-weight: 700;
            color: #0f172a;
        }

        .photo-box {
            width: 116px;
            height: 134px;
            border: 1px solid #374151;
            margin: 0 auto;
            text-align: center;
            line-height: 134px;
            color: #6b7280;
            font-size: 10px;
            overflow: hidden;
        }

        .photo {
            width: 116px;
            height: 134px;
            object-fit: cover;
        }

        .exam-box {
            margin-top: 25px;
            border: 1px solid #e0e0e0;
            background: #f9fbfd;
            padding: 15px;
            border-radius: 6px;
        }

        .exam-title {
            font-weight: 700;
            margin-bottom: 10px;
            color: #1a5276;
            font-size: 16px;
            border-bottom: 1px solid #d5dbdb;
            padding-bottom: 5px;
        }

        .sign-row {
            width: 100%;
            border-collapse: collapse;
            margin-top: 50px;
        }

        .sign-col {
            width: 33.333%;
            text-align: center;
            vertical-align: bottom;
            padding: 0 10px;
        }

        .sign-img {
            max-height: 50px;
            margin-bottom: 5px;
        }

        .sign-line {
            border-top: 1px dashed #7f8c8d;
            padding-top: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #34495e;
        }

        .instructions {
            margin-top: 40px;
            background: #fff3cd;
            border: 1px solid #ffeeba;
            color: #856404;
            padding: 15px;
            border-radius: 6px;
            font-size: 13px;
            line-height: 1.6;
        }

        .footer-note {
            margin-top: 20px;
            text-align: center;
            font-size: 11px;
            color: #95a5a6;
            border-top: 1px solid #eee;
            padding-top: 8px;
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

            .no-print {
                display: none !important;
            }

            .page {
                border: none;
                padding: 0;
                margin: 0;
            }

            .header {
                padding-bottom: 8px;
                margin-bottom: 12px;
            }

            .logo {
                max-height: 50px;
                margin-bottom: 5px;
            }

            .site-name {
                font-size: 20px;
            }

            .site-meta {
                font-size: 12px;
            }

            .card-title {
                margin-top: 8px;
                font-size: 16px;
            }

            .main-table {
                margin-top: 10px;
            }

            .row {
                margin-bottom: 6px;
                font-size: 12px;
                line-height: 1.4;
            }

            .label {
                min-width: 110px;
            }

            .value-strong {
                font-size: 13px;
            }

            .exam-box {
                margin-top: 10px;
                padding: 8px;
            }

            .exam-title {
                font-size: 13px;
                margin-bottom: 6px;
            }

            .photo-box {
                width: 100px;
                height: 120px;
            }

            .sign-row {
                margin-top: 25px;
            }

            .sign-col {
                padding: 0 5px;
            }

            .sign-img {
                max-height: 35px;
                margin-bottom: 3px;
            }

            .sign-line {
                font-size: 11px;
                padding-top: 4px;
            }

            .instructions {
                margin-top: 20px;
                padding: 8px;
                font-size: 11px;
                line-height: 1.4;
            }

            .footer-note {
                margin-top: 10px;
                padding-top: 6px;
            }
        }
    </style>
</head>

<body>
    <div class="no-print">
        <button class="print-btn" onclick="window.print()">🖨️ প্রিন্ট করুন</button>
    </div>

    @php
        $photoPath = $admission->photo ?? null;
        if (!is_string($photoPath))
            $photoPath = null;

        $guardSign = $admission->guardian_signature ?? null;
        if (!is_string($guardSign))
            $guardSign = null;

        $stuSign = $admission->student_signature ?? null;
        if (!is_string($stuSign))
            $stuSign = null;

        $fatherName = $admission->father_name ?? null;
        $motherName = $admission->mother_name ?? null;

        if (is_array($admission->custom_values)) {
            foreach ($admission->custom_values as $k => $v) {
                if (!is_string($v) || trim($v) === '')
                    continue;
                $kl = strtolower($k);

                $isSignature = str_contains($kl, 'signature') || str_contains($kl, 'স্বাক্ষর');
                $isPhoto = str_contains($kl, 'photo') || str_contains($kl, 'ছবি') || str_contains($kl, 'image');

                if ($isSignature) {
                    if (!$guardSign && (str_contains($kl, 'guardian') || str_contains($kl, 'অভিভাবক') || str_contains($kl, 'পিতা'))) {
                        $guardSign = $v;
                    } elseif (!$stuSign && (str_contains($kl, 'student') || str_contains($kl, 'শিক্ষার্থী') || str_contains($kl, 'ছাত্র'))) {
                        $stuSign = $v;
                    } elseif (!$guardSign) {
                        $guardSign = $v;
                    }
                } elseif ($isPhoto && empty($photoPath)) {
                    $photoPath = $v;
                } elseif (empty($fatherName) && (str_contains($kl, 'father') || str_contains($kl, 'পিতা'))) {
                    $fatherName = $v;
                } elseif (empty($motherName) && (str_contains($kl, 'mother') || str_contains($kl, 'মাতা'))) {
                    $motherName = $v;
                }
            }
        }
    @endphp

    <div class="page">
        <div class="header">
            @if(!empty($settings['site_logo']))
                <img src="{{ asset('storage/' . $settings['site_logo']) }}" class="logo" alt="Logo">
            @endif
            <div class="site-name">{{ $settings['site_name'] ?? 'মাদ্রাসা ম্যানেজমেন্ট সিস্টেম' }}</div>
            <div class="site-meta">{{ $settings['address'] ?? 'ঠিকানা' }}</div>
            <div class="site-meta">ফোন: {{ $settings['phone'] ?? '-' }}</div>
            <div class="card-title">{{ $settings['admit_card_title'] ?? 'প্রবেশপত্র (Admit Card)' }}</div>
        </div>

        <table class="main-table">
            <tr>
                <td class="left">
                    <div class="row"><span class="label">শিক্ষার্থীর নাম:</span> {{ $admission->name }}</div>
                    <div class="row"><span class="label">পিতার নাম:</span> {{ $fatherName ?? '-' }}</div>
                    <div class="row"><span class="label">মাতার নাম:</span> {{ $motherName ?? '-' }}</div>
                    <div class="row"><span class="label">ভর্তির শ্রেণি:</span> {{ $admission->desired_class ?? '-' }}
                    </div>
                    <div class="row"><span class="label">ট্র্যাকিং নম্বর:</span> <span
                            class="value-strong">{{ $admission->tracking_no }}</span></div>
                    <div class="row"><span class="label">পরীক্ষার রোল:</span> <span
                            class="value-strong">{{ $admission->exam_roll ?? 'N/A' }}</span></div>

                    <div class="exam-box">
                        <div class="exam-title">পরীক্ষার তথ্য</div>
                        <div class="row"><span class="label">তারিখ:</span>
                            {{ $settings['admission_exam_date'] ?? 'ঘোষণা করা হবে' }}</div>
                        <div class="row"><span class="label">সময়:</span> {{ $settings['admission_exam_time'] ?? '-' }}
                        </div>
                        <div class="row"><span class="label">কেন্দ্র:</span>
                            {{ $settings['admission_exam_venue'] ?? 'মাদ্রাসা ক্যাম্পাস' }}</div>
                    </div>
                </td>
                <td class="right" style="width: 28%; vertical-align: top; text-align: center;">
                    <div class="photo-box">
                        @if($photoPath)
                            <img src="{{ asset('storage/' . $photoPath) }}" class="photo" alt="Student Photo">
                        @else
                            <div style="line-height: 150px;">ছবি নেই</div>
                        @endif
                    </div>
                    <div style="margin-top:8px; font-size:13px; color:#7f8c8d; font-weight:600;">শিক্ষার্থীর ছবি</div>
                </td>
            </tr>
        </table>

        <table class="sign-row">
            <tr>
                <td class="sign-col">
                    @if($guardSign)
                        <img src="{{ asset('storage/' . $guardSign) }}" class="sign-img" alt="Signature">
                    @else
                        <div style="height:50px;"></div>
                    @endif
                    <div class="sign-line">অভিভাবকের স্বাক্ষর</div>
                </td>
                <td class="sign-col">
                    @if($stuSign)
                        <img src="{{ asset('storage/' . $stuSign) }}" class="sign-img" alt="Signature">
                    @else
                        <div style="height:50px;"></div>
                    @endif
                    <div class="sign-line">শিক্ষার্থীর স্বাক্ষর</div>
                </td>
                <td class="sign-col">
                    @if(!empty($settings['principal_signature']))
                        <img src="{{ asset('storage/' . $settings['principal_signature']) }}" class="sign-img"
                            alt="Signature">
                    @else
                        <div style="height:50px;"></div>
                    @endif
                    <div class="sign-line">
                        {{ $settings['principal_designation'] ?? 'অধ্যক্ষ' }} এর স্বাক্ষর
                        @if(!empty($settings['principal_name']))
                            <div style="font-weight:400; font-size:12px; margin-top:2px;">{{ $settings['principal_name'] }}
                            </div>
                        @endif
                    </div>
                </td>
            </tr>
        </table>

        <div class="instructions">
            <strong>নির্দেশনা:</strong><br>
            @php
                $instructionText = (string) ($settings['admit_card_instructions'] ?? "১) প্রবেশপত্রটি পরীক্ষা কেন্দ্রে অবশ্যই সাথে আনতে হবে।\n২) পরীক্ষা শুরুর অন্তত ৩০ মিনিট আগে কেন্দ্রে উপস্থিত হতে হবে।\n৩) মোবাইল/ইলেকট্রনিক ডিভাইস বহন করা নিষিদ্ধ।");
            @endphp
            <div style="white-space: pre-wrap; margin-top:6px;">{{ $instructionText }}</div>
        </div>

        <div class="footer-note">{{ $settings['admit_card_footer'] ?? 'Generated by Madrasa Management System' }}</div>
    </div>
</body>

</html>