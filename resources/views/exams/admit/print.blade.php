<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <title>Admit Card - {{ $exam->name }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        @media print {
            @page {
                size: A4;
                margin: 0;
            }

            body {
                background: white;
                margin: 0;
                padding: 0;
            }

            .admit-card-container {
                display: block;
            }

            .admit-card {
                border: 2px solid #333 !important;
                box-shadow: none !important;
                margin: 0 auto 5mm auto !important;
            }

            .no-print {
                display: none !important;
            }
        }

        body {
            font-family: 'Hind Siliguri', sans-serif;
            background: #f4f7f6;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        .admit-card {
            width: 190mm;
            min-height: 120mm;
            background: white;
            margin: 0 auto 30px auto;
            padding: 15mm;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
            page-break-after: always;
        }

        /* Watermark */
        .admit-card::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            width: 400px;
            height: 400px;
            background-image: url('{{ \App\Models\Setting::get('site_logo') ? asset('storage/' . \App\Models\Setting::get('site_logo')) : "" }}');
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            opacity: 0.03;
            z-index: 0;
        }

        .header {
            display: flex;
            align-items: center;
            border-bottom: 2px double #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        .logo-container {
            width: 80px;
            height: 80px;
            margin-right: 20px;
        }

        .logo-container img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .madrasa-info {
            flex-grow: 1;
            text-align: center;
        }

        .madrasa-name {
            font-size: 28px;
            font-weight: 700;
            color: #1a5c2f;
            margin-bottom: 4px;
            line-height: 1.2;
        }

        .madrasa-address {
            font-size: 14px;
            color: #555;
            margin-bottom: 2px;
        }

        .madrasa-phone {
            font-size: 14px;
            font-weight: 500;
            color: #333;
        }

        .admit-title-box {
            text-align: center;
            margin-top: -10px;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        .admit-title {
            background: #1a5c2f;
            color: white;
            display: inline-block;
            padding: 5px 30px;
            border-radius: 20px;
            font-size: 18px;
            font-weight: 600;
            letter-spacing: 1px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
        }

        .student-section {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        .student-details {
            flex-grow: 1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #eee;
        }

        .detail-item {
            font-size: 15px;
            line-height: 1.6;
        }

        .detail-label {
            font-weight: 600;
            color: #555;
            display: inline-block;
            width: 70px;
        }

        .student-photo {
            width: 100px;
            height: 120px;
            border: 2px solid #eee;
            background: #fff;
            padding: 3px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
        }

        .student-photo img {
            max-width: 100%;
            max-height: 100%;
            object-fit: cover;
        }

        .routine-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
            position: relative;
            z-index: 1;
            margin-top: 10px;
        }

        .routine-table th {
            background: #f0f4f2;
            color: #333;
            font-weight: 600;
            text-transform: uppercase;
            padding: 10px;
            border: 1px solid #ccc;
        }

        .routine-table td {
            padding: 8px 10px;
            border: 1px solid #ccc;
            text-align: center;
        }

        .footer {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            position: relative;
            z-index: 1;
        }

        .sig-box {
            text-align: center;
            width: 160px;
        }

        .sig-image {
            height: 50px;
            margin-bottom: 5px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        .sig-line {
            border-top: 1px solid #1a5c2f;
            padding-top: 5px;
            font-weight: 600;
            color: #1a5c2f;
            font-size: 14px;
        }

        .instructions {
            margin-top: 20px;
            font-size: 11px;
            color: #777;
            border-top: 1px dashed #ccc;
            padding-top: 10px;
        }

        .no-print-btn {
            background: #1a5c2f;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 auto;
        }

        .no-print-btn:hover {
            background: #134624;
        }
    </style>
</head>

<body>

    <div class="no-print" style="margin-bottom: 30px; text-align: center;">
        <button onclick="window.print()" class="no-print-btn">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                <path
                    d="M5 1a2 2 0 0 0-2 2v1h10V3a2 2 0 0 0-2-2H5zm6 8H5a1 1 0 0 0-1 1v3a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-3a1 1 0 0 0-1-1z" />
                <path
                    d="M0 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-1v-2a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v2H2a2 2 0 0 1-2-2V7zm2.5 1a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z" />
            </svg>
            প্রবেশপত্র প্রিন্ট করুন
        </button>
    </div>

    @foreach($students as $student)
        <div class="admit-card">
            {{-- Header --}}
            <div class="header">
                <div class="logo-container">
                    @if(\App\Models\Setting::get('site_logo'))
                        <img src="{{ asset('storage/' . \App\Models\Setting::get('site_logo')) }}" alt="Logo">
                    @else
                        <div
                            style="width: 100%; height: 100%; background: #eee; border-radius: 5px; display: flex; align-items: center; justify-content: center; font-size: 10px;">
                            LOGO</div>
                    @endif
                </div>
                <div class="madrasa-info">
                    <div class="madrasa-name">{{ \App\Models\Setting::get('site_name', 'মাদরাসা ম্যানেজমেন্ট সিস্টেম') }}
                    </div>
                    <div class="madrasa-address">{{ \App\Models\Setting::get('address', 'ঢাকা, বাংলাদেশ') }}</div>
                    <div class="madrasa-phone">ফোন: {{ \App\Models\Setting::get('phone', 'N/A') }}</div>
                </div>
                <div style="width: 80px;"></div> {{-- Spacer for balance --}}
            </div>

            <div class="admit-title-box">
                <div class="admit-title">প্রবেশপত্র - {{ $exam->name }}</div>
            </div>

            {{-- Student Section --}}
            <div class="student-section">
                <div class="student-details">
                    <div class="detail-item">
                        <span class="detail-label">নাম:</span>
                        <span style="font-weight: 500;">{{ $student->name }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">রেজি: নং:</span>
                        <span>{{ $student->registration_id ?? 'N/A' }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">ক্লাস:</span>
                        <span>{{ $class->name }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">রোল নং:</span>
                        <span style="font-weight: 600;">{{ $student->roll_no }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">সেশন:</span>
                        <span>{{ $student->session_year }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">বিভাগ:</span>
                        <span>{{ $student->group ?? 'সাধারণ' }}</span>
                    </div>
                </div>
                <div class="student-photo">
                    @if($student->photo)
                        <img src="{{ asset('storage/' . $student->photo) }}" alt="Student Photo">
                    @else
                        <div style="color: #ccc; font-size: 12px; text-align: center;">PHOTO</div>
                    @endif
                </div>
            </div>

            {{-- Routine Table --}}
            <table class="routine-table">
                <thead>
                    <tr>
                        <th>তারিখ</th>
                        <th>বিষয়</th>
                        <th>সময়</th>
                        <th>রুম</th>
                        <th>সাক্ষর</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($routines as $routine)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($routine->date)->isoFormat('DD MMM, YYYY') }}</td>
                            <td style="text-align: left; font-weight: 500;">{{ $routine->subject->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($routine->start_time)->format('h:i A') }} -
                                {{ \Carbon\Carbon::parse($routine->end_time)->format('h:i A') }}</td>
                            <td>{{ $routine->room_number }}</td>
                            <td></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="color: #999;">রুটিন পাওয়া যায়নি</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Instructions --}}
            <div class="instructions">
                <strong>নির্দেশনা:</strong> পরীক্ষা শুরুর ৩০ মিনিট আগে কেন্দ্রে উপস্থিত হতে হবে। ক্যালকুলেটর বা মোবাইল ফোন
                নিষিদ্ধ। প্রবেশপত্র ছাড়া পরীক্ষায় অংশগ্রহণ করা যাবে না।
            </div>

            {{-- Footer --}}
            <div class="footer">
                <div class="sig-box">
                    <div style="height: 50px;"></div>
                    <div class="sig-line">গার্ডিয়ানের স্বাক্ষর</div>
                </div>
                <div class="sig-box">
                    @if(\App\Models\Setting::get('principal_signature'))
                        <img src="{{ asset('storage/' . \App\Models\Setting::get('principal_signature')) }}" class="sig-image"
                            alt="Principal Signature">
                    @else
                        <div style="height: 50px;"></div>
                    @endif
                    <div class="sig-line">প্রিন্সিপাল/মুহতামিম</div>
                </div>
            </div>
        </div>
    @endforeach

</body>

</html>