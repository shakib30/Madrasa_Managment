<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Transcript - {{ $student->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        @media print {
            @page {
                size: A4;
                margin: 10mm;
            }

            body {
                background: white;
                padding: 0;
            }

            .marksheet-content {
                border: 2px solid #333 !important;
                box-shadow: none !important;
            }

            .no-print {
                display: none !important;
            }
        }

        body {
            font-family: 'Hind Siliguri', sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .marksheet-content {
            background: white;
            padding: 15mm;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border: 1px solid #ddd;
            position: relative;
            overflow: hidden;
        }

        /* Watermark */
        .marksheet-content::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            width: 500px;
            height: 500px;
            background-image: url('{{ \App\Models\Setting::get('site_logo') ? asset('storage/' . \App\Models\Setting::get('site_logo')) : "" }}');
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            opacity: 0.04;
            z-index: 0;
        }

        .header {
            display: flex;
            align-items: center;
            border-bottom: 2px solid #1a5c2f;
            padding-bottom: 15px;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        .logo-box {
            width: 90px;
            height: 90px;
            margin-right: 20px;
        }

        .logo-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .madrasa-info {
            flex-grow: 1;
            text-align: center;
        }

        .madrasa-name {
            font-size: 32px;
            font-weight: 700;
            color: #1a5c2f;
            line-height: 1.2;
            margin-bottom: 5px;
        }

        .madrasa-address {
            font-size: 15px;
            color: #555;
        }

        .transcript-title {
            text-align: center;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
        }

        .transcript-title h2 {
            display: inline-block;
            border-bottom: 2px solid #333;
            padding-bottom: 5px;
            font-size: 24px;
            color: #333;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
        }

        .student-info-table,
        .grading-scale-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .student-info-table td {
            padding: 5px 0;
        }

        .label {
            font-weight: 600;
            color: #555;
            width: 120px;
        }

        .grading-scale-table th,
        .grading-scale-table td {
            border: 1px solid #ddd;
            padding: 3px 8px;
            text-align: center;
            font-size: 12px;
        }

        .grading-scale-table th {
            background: #f8f9fa;
        }

        .marks-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            position: relative;
            z-index: 1;
        }

        .marks-table th,
        .marks-table td {
            border: 1px solid #333;
            padding: 10px;
            text-align: center;
        }

        .marks-table th {
            background: #1a5c2f;
            color: white;
            font-weight: 600;
        }

        .marks-table td:first-child {
            text-align: left;
            font-weight: 500;
        }

        .result-footer {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
            position: relative;
            z-index: 1;
        }

        .sig-box {
            text-align: center;
            width: 200px;
        }

        .sig-line {
            border-top: 1px solid #333;
            padding-top: 8px;
            font-weight: 600;
            font-size: 15px;
        }

        .sig-image {
            height: 60px;
            margin-bottom: 5px;
            max-width: 150px;
            object-fit: contain;
        }

        .final-summary {
            float: right;
            width: 300px;
            margin-bottom: 20px;
        }

        .final-summary table {
            width: 100%;
            border-collapse: collapse;
        }

        .final-summary td {
            padding: 8px;
            border: 1px solid #333;
        }

        .final-summary td:first-child {
            font-weight: 600;
            background: #f8f9fa;
        }

        .status-badge {
            font-weight: 700;
            padding: 2px 10px;
            border-radius: 4px;
        }

        .status-passed {
            color: #1a5c2f;
        }

        .status-failed {
            color: #d32f2f;
        }

        .btn-print {
            background: #1a5c2f;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            margin-bottom: 20px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .btn-print:hover {
            background: #134624;
            color: white;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="no-print text-end">
            <button onclick="window.print()" class="btn-print">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                    <path
                        d="M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2H5zm6 8H5a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1z" />
                    <path
                        d="M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2V7zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z" />
                </svg>
                মার্কশিট প্রিন্ট করুন
            </button>
        </div>

        <div class="marksheet-content">
            {{-- Header --}}
            <div class="header">
                <div class="logo-box">
                    @if(\App\Models\Setting::get('site_logo'))
                        <img src="{{ asset('storage/' . \App\Models\Setting::get('site_logo')) }}" alt="Logo">
                    @else
                        <div
                            style="width: 100%; height: 100%; background: #eee; border-radius: 5px; display: flex; align-items: center; justify-content: center; font-size: 10px;">
                            LOGO</div>
                    @endif
                </div>
                <div class="madrasa-info">
                    <div class="madrasa-name">
                        {{ \App\Models\Setting::get('site_name', 'মাদরাসা ম্যানেজমেন্ট সিস্টেম') }}</div>
                    <div class="madrasa-address">{{ \App\Models\Setting::get('address', 'ঢাকা, বাংলাদেশ') }}</div>
                    <div style="font-size: 14px; margin-top: 5px;">ফোন: {{ \App\Models\Setting::get('phone', 'N/A') }} |
                        ইমেইল: {{ \App\Models\Setting::get('email', 'N/A') }}</div>
                </div>
                <div style="width: 90px;"></div> {{-- Balance --}}
            </div>

            <div class="transcript-title">
                <h2>Academic Transcript</h2>
                <div style="font-weight: 500; font-size: 18px; margin-top: 5px;">{{ $exam->name }} -
                    {{ $exam->academic_year ?? date('Y') }}</div>
            </div>

            {{-- Info Section --}}
            <div class="info-grid">
                <div>
                    <table class="student-info-table">
                        <tr>
                            <td class="label">শিক্ষার্থীর নাম</td>
                            <td>: <span style="font-weight: 700; font-size: 16px;">{{ $student->name }}</span></td>
                        </tr>
                        <tr>
                            <td class="label">রেজি: নম্বর</td>
                            <td>: {{ $student->registration_id ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="label">শ্রেণী ও শাখা</td>
                            <td>: {{ $student->academicClass->name }} ({{ $student->section->name ?? 'N/A' }})</td>
                        </tr>
                        <tr>
                            <td class="label">রোল নম্বর</td>
                            <td>: <span style="font-weight: 600;">{{ $student->roll_no }}</span></td>
                        </tr>
                        <tr>
                            <td class="label">শিক্ষাবর্ষ</td>
                            <td>: {{ $student->session_year }}</td>
                        </tr>
                    </table>
                </div>
                <div>
                    <table class="grading-scale-table">
                        <thead>
                            <tr>
                                <th>Range</th>
                                <th>Grade</th>
                                <th>GPA</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($grades as $grade)
                                <tr>
                                    <td>{{ $grade->mark_from }}-{{ $grade->mark_to }}</td>
                                    <td>{{ $grade->grade_name }}</td>
                                    <td>{{ number_format($grade->grade_point, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Marks Table --}}
            <table class="marks-table">
                <thead>
                    <tr>
                        <th style="text-align: left;">Subject Name</th>
                        <th>Marks Obtained</th>
                        <th>Highest Mark</th>
                        <th>Grade</th>
                        <th>Grade Point</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($processedResults as $result)
                        <tr>
                            <td>{{ $result['subject_name'] }}</td>
                            <td>{{ $result['total_mark'] }}</td>
                            <td>--</td> {{-- Highest Mark feature can be added later --}}
                            <td>{{ $result['grade_name'] }}</td>
                            <td>{{ number_format($result['grade_point'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Summary --}}
            <div class="clearfix">
                <div class="final-summary">
                    <table>
                        <tr>
                            <td>Total Marks</td>
                            <td style="text-align: center;">{{ $finalResult['total_marks'] }}</td>
                        </tr>
                        <tr>
                            <td>GPA (Average)</td>
                            <td style="text-align: center; font-weight: 700;">{{ $finalResult['final_gpa'] }}</td>
                        </tr>
                        <tr>
                            <td>Final Grade</td>
                            <td style="text-align: center; font-weight: 700;">{{ $finalResult['final_grade'] }}</td>
                        </tr>
                        <tr>
                            <td>Result Status</td>
                            <td style="text-align: center;">
                                <span
                                    class="status-badge {{ $finalResult['status'] === 'Passed' ? 'status-passed' : 'status-failed' }}">
                                    {{ $finalResult['status'] }}
                                </span>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- Footer --}}
            <div class="result-footer">
                <div class="sig-box">
                    <div style="height: 60px;"></div>
                    <div class="sig-line">অভিভাবকের স্বাক্ষর</div>
                </div>
                <div class="sig-box">
                    <div style="height: 60px;"></div>
                    <div class="sig-line">শ্রেণী শিক্ষকের স্বাক্ষর</div>
                </div>
                <div class="sig-box">
                    @if(\App\Models\Setting::get('principal_signature'))
                        <img src="{{ asset('storage/' . \App\Models\Setting::get('principal_signature')) }}" class="sig-image"
                            alt="Principal Signature">
                    @else
                        <div style="height: 60px;"></div>
                    @endif
                    <div class="sig-line">প্রিন্সিপাল/মুহতামিম</div>
                </div>
            </div>
        </div>

        <div class="no-print" style="margin-top: 20px; text-align: center; font-size: 13px; color: #777;">
            সিস্টেম জেনারেটেড মার্কশিট, কোনো ধরনের ঘষামাজা গ্রহণযোগ্য নয়।
        </div>
    </div>

</body>

</html>