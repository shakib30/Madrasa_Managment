<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Student Admission Form</title>
    <style>
        body {
            font-family: 'bangla', sans-serif;
            font-size: 14px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo {
            max-height: 80px;
            margin-bottom: 10px;
        }

        .title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .subtitle {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .form-title {
            font-size: 20px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 20px;
        }

        .photo-box {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 100px;
            height: 120px;
            border: 1px solid #000;
            text-align: center;
            line-height: 120px;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            background: #eee;
            padding: 5px;
            margin-top: 15px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        td {
            padding: 5px;
            vertical-align: top;
        }

        .label {
            font-weight: bold;
            width: 30%;
        }

        .value {
            border-bottom: 1px dotted #000;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
        }

        .signature-box {
            display: inline-block;
            width: 40%;
            margin-top: 40px;
        }

        .signature-line {
            border-top: 1px solid #000;
            width: 80%;
            margin: 10px auto 0;
        }

        .signature-img {
            max-height: 50px;
        }
    </style>
</head>

<body>

    <div class="header">
        @if(!empty($settings['site_logo']))
            <img src="{{ public_path('storage/' . $settings['site_logo']) }}" class="logo">
        @endif
        <div class="title">{{ $settings['site_name'] ?? 'Madrasa Name' }}</div>
        <div class="subtitle">{{ $settings['address'] ?? 'Address' }}</div>
        <div class="form-title">ভর্তি ফরম / Admission Form</div>
    </div>

    @if(!empty($student->photo))
        <div class="photo-box">
            <img src="{{ public_path('storage/' . $student->photo) }}"
                style="width: 100%; height: 100%; object-fit: cover;">
        </div>
    @else
        <div class="photo-box">Photo</div>
    @endif

    <div class="section-title">ব্যক্তিগত তথ্য (Personal Information)</div>
    <table>
        <tr>
            <td class="label">রোল নম্বর (Roll No):</td>
            <td class="value"><strong>{{ $student->roll_no }}</strong></td>
        </tr>
        <tr>
            <td class="label">নাম (Name):</td>
            <td class="value">{{ $student->name }}</td>
        </tr>
        <tr>
            <td class="label">শ্রেণি (Class):</td>
            <td class="value">{{ $student->academicClass->name ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">সেকশন (Section):</td>
            <td class="value">{{ $student->section->name ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">সেশন (Session):</td>
            <td class="value">{{ $student->session_year }}</td>
        </tr>
        <tr>
            <td class="label">ভর্তির তারিখ (Admission Date):</td>
            <td class="value">{{ \Carbon\Carbon::parse($student->admission_date)->format('d M, Y') }}</td>
        </tr>
    </table>

    <div class="section-title">পারিবারিক তথ্য (Family Information)</div>
    <table>
        <tr>
            <td class="label">পিতার নাম (Father's Name):</td>
            <td class="value">{{ $student->father_name }}</td>
        </tr>
        <tr>
            <td class="label">মাতার নাম (Mother's Name):</td>
            <td class="value">{{ $student->mother_name }}</td>
        </tr>
        <tr>
            <td class="label">মোবাইল (Mobile):</td>
            <td class="value">{{ $student->phone }}</td>
        </tr>
        <tr>
            <td class="label">ঠিকানা (Address):</td>
            <td class="value">{{ $student->address ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">জরুরী যোগাযোগ (Emergency):</td>
            <td class="value">{{ $student->emergency_contact ?? 'N/A' }}</td>
        </tr>
    </table>

    @if(!empty($student->custom_values) && is_array($student->custom_values))
        <div class="section-title">অন্যান্য তথ্য (Other Information)</div>
        <table>
            @foreach($student->custom_values as $label => $value)
                <tr>
                    <td class="label">{{ $label }}:</td>
                    <td class="value">
                        @if(Str::contains($value, ['admissions/docs/', 'students/']))
                            [File Attached]
                        @else
                            {{ $value }}
                        @endif
                    </td>
                </tr>
            @endforeach
        </table>
    @endif

    <div class="footer">
        <div class="signature-box">
            <br><br><br>
            <div class="signature-line"></div>
            অভিভাবকের স্বাক্ষর
        </div>
        <div class="signature-box">
            @if(!empty($settings['principal_signature']))
                <img src="{{ public_path('storage/' . $settings['principal_signature']) }}" class="signature-img">
            @else
                <br><br><br>
            @endif
            <div class="signature-line"></div>
            অধ্যক্ষের স্বাক্ষর
        </div>
    </div>

</body>

</html>