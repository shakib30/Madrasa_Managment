<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>একাডেমিক ট্রান্সক্রিপ্ট - {{ $student->name }} | {{ $settings['site_name'] ?? config('app.name') }}</title>
    @include('partials.public-head')
    <style>
        @media print {
            @page {
                size: A4;
                margin: 10mm;
            }

            body {
                background: white !important;
                padding: 0 !important;
            }

            .main-nav,
            .top-bar,
            footer,
            .page-header,
            .d-print-none {
                display: none !important;
            }

            .marksheet-card {
                box-shadow: none !important;
                border: 2px solid #333 !important;
                margin: 0 !important;
            }
        }

        body {
            background-color: #f8fafc;
        }

        .marksheet-card {
            background: white;
            border-radius: 1rem;
            position: relative;
            overflow: hidden;
            border: 1px solid #e2e8f0;
        }

        /* Watermark */
        .marksheet-card::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            width: 400px;
            height: 400px;
            background-image: url('{{ !empty($settings['site_logo']) ? asset('storage/' . $settings['site_logo']) : "" }}');
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            opacity: 0.05;
            z-index: 0;
            pointer-events: none;
        }

        .transcript-header {
            display: flex;
            align-items: center;
            border-bottom: 3px solid var(--primary);
            padding-bottom: 1.5rem;
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
        }

        .logo-box {
            width: 100px;
            height: 100px;
            margin-right: 1.5rem;
        }

        .logo-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .institution-info {
            flex-grow: 1;
            text-align: center;
        }

        .institution-name {
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary);
            line-height: 1.2;
            margin-bottom: 0.25rem;
        }

        .institution-details {
            font-size: 1rem;
            color: #64748b;
        }

        .transcript-title-box {
            text-align: center;
            margin-bottom: 2.5rem;
            position: relative;
            z-index: 1;
        }

        .transcript-title-box h2 {
            display: inline-block;
            border-bottom: 2px solid #1e293b;
            padding-bottom: 0.5rem;
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            text-transform: uppercase;
        }

        .info-section {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 2rem;
            margin-bottom: 2.5rem;
            position: relative;
            z-index: 1;
        }

        .student-table,
        .grading-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        .student-table td {
            padding: 0.4rem 0;
        }

        .label-cell {
            font-weight: 600;
            color: #64748b;
            width: 130px;
        }

        .grading-table th,
        .grading-table td {
            border: 1px solid #e2e8f0;
            padding: 0.25rem 0.5rem;
            text-align: center;
            font-size: 0.75rem;
        }

        .grading-table th {
            background: #f1f5f9;
            font-weight: 700;
        }

        .marks-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2.5rem;
            position: relative;
            z-index: 1;
        }

        .marks-table th,
        .marks-table td {
            border: 1px solid #1e293b;
            padding: 0.75rem;
            text-align: center;
        }

        .marks-table th {
            background: var(--primary);
            color: white;
            font-weight: 700;
        }

        .marks-table td:first-child {
            text-align: left;
            font-weight: 600;
        }

        .summary-box {
            float: right;
            width: 280px;
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #1e293b;
        }

        .summary-table td {
            padding: 0.6rem;
            border: 1px solid #1e293b;
        }

        .summary-table td:first-child {
            font-weight: 700;
            background: #f8fafc;
        }

        .transcript-footer {
            display: flex;
            justify-content: space-between;
            margin-top: 4rem;
            position: relative;
            z-index: 1;
        }

        .signature-block {
            text-align: center;
            width: 180px;
        }

        .signature-line {
            border-top: 1px solid #1e293b;
            padding-top: 0.5rem;
            font-weight: 700;
            font-size: 0.9rem;
            color: #1e293b;
        }

        .principal-sig {
            height: 50px;
            margin-bottom: 0.5rem;
            max-width: 140px;
            object-fit: contain;
        }

        .btn-action {
            padding: 0.75rem 2rem;
            font-weight: 700;
            border-radius: 50px;
            transition: 0.3s;
        }
    </style>
</head>

<body>
    @include('partials.public-navbar')

    <div class="page-header d-print-none" style="padding:40px 0 30px;">
        <h1><i class="bi bi-file-earmark-text me-2"></i>প্রফেশনাল একাডেমিক ট্রান্সক্রিপ্ট</h1>
    </div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">

                <div class="marksheet-card shadow-lg p-4 p-md-5">
                    {{-- Header Section --}}
                    <div class="transcript-header">
                        <div class="logo-box">
                            @if(!empty($settings['site_logo']))
                                <img src="{{ asset('storage/' . $settings['site_logo']) }}" alt="Logo">
                            @else
                                <div
                                    style="width: 100%; height: 100%; background: #f1f5f9; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 12px; color: #94a3b8; font-weight: bold;">
                                    LOGO</div>
                            @endif
                        </div>
                        <div class="institution-info">
                            <div class="institution-name">{{ $settings['site_name'] ?? config('app.name') }}</div>
                            <div class="institution-details">
                                {{ $settings['address'] ?? '' }}<br>
                                ফোন: {{ $settings['phone'] ?? 'N/A' }} | ইমেইল: {{ $settings['email'] ?? 'N/A' }}
                            </div>
                        </div>
                        <div style="width: 100px;"></div> {{-- Balance --}}
                    </div>

                    <div class="transcript-title-box">
                        <h2>Academic Transcript</h2>
                        <div class="mt-1 fw-bold text-muted">{{ $exam->name }} - {{ $exam->academic_year ?? date('Y') }}
                        </div>
                    </div>

                    {{-- Student & Grading Info --}}
                    <div class="info-section">
                        <div>
                            <table class="student-table">
                                <tr>
                                    <td class="label-cell">শিক্ষার্থীর নাম</td>
                                    <td>: <span class="fw-bold fs-5">{{ $student->name }}</span></td>
                                </tr>
                                <tr>
                                    <td class="label-cell">আইডি নম্বর</td>
                                    <td>: {{ $student->student_id ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="label-cell">শ্রেণী ও শাখা</td>
                                    <td>: {{ $student->academicClass->name }} ({{ $student->section->name ?? 'N/A' }})
                                    </td>
                                </tr>
                                <tr>
                                    <td class="label-cell">রোল নম্বর</td>
                                    <td>: <span class="fw-bold">{{ $student->roll_no }}</span></td>
                                </tr>
                                <tr>
                                    <td class="label-cell">শিক্ষাবর্ষ</td>
                                    <td>: {{ $student->session_year ?? 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div>
                            <table class="grading-table">
                                <thead>
                                    <tr>
                                        <th>নম্বর</th>
                                        <th>গ্রেড</th>
                                        <th>জিপিএ</th>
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
                    <div class="table-responsive">
                        <table class="marks-table">
                            <thead>
                                <tr>
                                    <th style="text-align: left;">Subject Name</th>
                                    <th>Total Marks</th>
                                    <th>Obtained</th>
                                    <th>Grade</th>
                                    <th>GPA</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($processedResults as $result)
                                    <tr>
                                        <td>{{ $result['subject_name'] }}</td>
                                        <td>100</td> {{-- Assuming 100 as base --}}
                                        <td class="fw-bold">{{ $result['total_mark'] }}</td>
                                        <td class="fw-bold">{{ $result['grade_name'] }}</td>
                                        <td>{{ number_format($result['grade_point'], 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Summary Box --}}
                    <div class="clearfix">
                        <div class="summary-box">
                            <table class="summary-table">
                                <tr>
                                    <td>Total Obtained</td>
                                    <td class="text-center fw-bold">{{ $finalResult['total_marks'] }}</td>
                                </tr>
                                <tr>
                                    <td>Average GPA</td>
                                    <td class="text-center fw-bold fs-5">{{ $finalResult['final_gpa'] }}</td>
                                </tr>
                                <tr>
                                    <td>Final Grade</td>
                                    <td class="text-center fw-bold fs-5">{{ $finalResult['final_grade'] }}</td>
                                </tr>
                                <tr>
                                    <td>Result Status</td>
                                    <td class="text-center">
                                        <span
                                            class="fw-bold {{ $finalResult['status'] === 'Passed' ? 'text-success' : 'text-danger' }}">
                                            {{ $finalResult['status'] }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    {{-- Footer Signatures --}}
                    <div class="transcript-footer">
                        <div class="signature-block">
                            <div style="height: 50px;"></div>
                            <div class="signature-line">অভিভাবকের স্বাক্ষর</div>
                        </div>
                        <div class="signature-block">
                            <div style="height: 50px;"></div>
                            <div class="signature-line">শ্রেণী শিক্ষকের স্বাক্ষর</div>
                        </div>
                        <div class="signature-block">
                            @if(!empty($settings['principal_signature']))
                                <img src="{{ asset('storage/' . $settings['principal_signature']) }}" class="principal-sig"
                                    alt="Principal Sig">
                            @else
                                <div style="height: 50px;"></div>
                            @endif
                            <div class="signature-line">মুহতামিম/প্রিন্সিপাল</div>
                        </div>
                    </div>

                    <div class="text-center mt-5 text-muted small d-print-none"
                        style="border-top: 1px dashed #e2e8f0; padding-top: 1rem;">
                        এটি অনলাইনে সংগৃহীত তথ্য। মূল মার্কশীটের জন্য প্রতিষ্ঠানের সাথে যোগাযোগ করুন।
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="text-center mt-4 d-print-none">
                    <button onclick="window.print()" class="btn btn-dark btn-action me-2 shadow-sm">
                        <i class="bi bi-printer me-2"></i>প্রিন্ট বা পিডিএফ করুন
                    </button>
                    <a href="{{ route('results.search') }}" class="btn btn-outline-primary btn-action shadow-sm">
                        <i class="bi bi-arrow-left me-2"></i>অন্য ফলাফল খুঁজুন
                    </a>
                </div>

            </div>
        </div>
    </div>

    @include('partials.public-footer')
</body>

</html>