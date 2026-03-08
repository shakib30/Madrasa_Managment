<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Preview - {{ $application->tracking_no }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
    <style>
        @font-face {
            font-family: 'SolaimanLipi';
            font-style: normal;
            font-weight: normal;
            src: url({{ asset('fonts/SolaimanLipi_22-02-2012.ttf') }}) format('truetype');
        }

        @font-face {
            font-family: 'SolaimanLipi';
            font-style: normal;
            font-weight: bold;
            src: url({{ asset('fonts/SolaimanLipi_Bold_10-03-12.ttf') }}) format('truetype');
        }

        body {
            font-family: 'Roboto', 'SolaimanLipi', sans-serif;
            background: #f4f7f6;
            margin: 0;
            padding: 40px 20px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
        }

        .paper {
            width: 800px;
            background: #fff;
            padding: 50px;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #003366;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .logo {
            max-height: 80px;
            margin-bottom: 10px;
        }

        .inst-name {
            font-size: 28px;
            font-weight: 900;
            color: #003366;
            margin: 0;
            text-transform: uppercase;
        }

        .inst-sub {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }

        .doc-title {
            background: #f8f9fa;
            text-align: center;
            padding: 12px;
            border: 1px solid #dee2e6;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 30px;
            color: #2c3e50;
        }

        .photo-area {
            float: right;
            border: 1px solid #ddd;
            padding: 4px;
            background: #fff;
            margin-bottom: 20px;
        }

        .photo-box {
            width: 140px;
            height: 160px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            color: #003366;
            border-bottom: 1px solid #e1e8ed;
            padding-bottom: 8px;
            margin: 30px 0 15px;
            clear: left;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 10px 5px;
            vertical-align: top;
            border-bottom: 1px solid #f8fafc;
        }

        .label {
            font-weight: 700;
            color: #7f8c8d;
            width: 200px;
        }

        .value {
            color: #2c3e50;
            font-weight: 500;
        }

        .print-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #003366;
            color: #fff;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            transition: transform 0.2s;
            z-index: 1000;
        }

        .print-btn:hover { transform: scale(1.05); }

        .footer {
            margin-top: 60px;
            text-align: center;
            font-size: 12px;
            color: #95a5a6;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }

        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }

        @media print {
            body { background: none; padding: 0; }
            .paper { box-shadow: none; width: 100%; padding: 0; border: none; }
            .print-btn { display: none; }
        }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">PRINT APPLICATION</button>

    <div class="paper">
        <div class="header">
            @if(!empty($settings['site_logo']))
                <img src="{{ asset('storage/' . $settings['site_logo']) }}" class="logo">
            @endif
            <h1 class="inst-name">{{ $settings['site_name_bn'] ?? $settings['site_name'] ?? 'INSTITUTION NAME' }}</h1>
            <div class="inst-sub">
                {{ $settings['address'] ?? '' }}<br>
                Phone: {{ $settings['phone'] ?? '' }} | Email: {{ $settings['email'] ?? '' }}
            </div>
        </div>

        <div class="doc-title">Employment Application (নিয়োগ আবেদনপত্র)</div>

        <div class="clearfix">
            <div class="photo-area">
                <div class="photo-box">
                    @if($application->photo)
                        <img src="{{ asset('storage/' . $application->photo) }}" alt="Photo">
                    @else
                        <div style="color:#ccc; font-size:12px;">NO PHOTO</div>
                    @endif
                </div>
            </div>

            <div style="float: left;">
                <table class="info-table" style="width: 500px;">
                    <tr>
                        <td class="label">Tracking Number</td>
                        <td class="value"><strong>{{ $application->tracking_no }}</strong></td>
                    </tr>
                    <tr>
                        <td class="label">Designation</td>
                        <td class="value">{{ $application->designation }}</td>
                    </tr>
                    <tr>
                        <td class="label">Application Date</td>
                        <td class="value">{{ $application->created_at->format('d F, Y h:i A') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="section-title">Personal Information</div>
        <table class="info-table">
            <tr>
                <td class="label">Full Name</td>
                <td class="value">{{ $application->name }}</td>
            </tr>
            <tr>
                <td class="label">Father's Name</td>
                <td class="value">{{ $application->father_name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Mother's Name</td>
                <td class="value">{{ $application->mother_name ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Phone / Mobile</td>
                <td class="value">{{ $application->phone }}</td>
            </tr>
            <tr>
                <td class="label">Email Address</td>
                <td class="value">{{ $application->email ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Gender</td>
                <td class="value">{{ ucfirst($application->gender ?? 'N/A') }}</td>
            </tr>
            <tr>
                <td class="label">Blood Group</td>
                <td class="value">{{ $application->blood_group ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">National ID (NID)</td>
                <td class="value">{{ $application->nid ?? 'N/A' }}</td>
            </tr>
            <tr>
                <td class="label">Current Address</td>
                <td class="value">{{ $application->address ?? 'N/A' }}</td>
            </tr>
        </table>

        @if(!empty($application->custom_values) && is_array($application->custom_values))
            <div class="section-title">Additional Details & Qualifications</div>
            <table class="info-table">
                @foreach($application->custom_values as $label => $value)
                    <tr>
                        <td class="label">{{ $label }}</td>
                        <td class="value">
                            @if(is_string($value) && (str_ends_with(strtolower($value), '.jpg') || str_ends_with(strtolower($value), '.png') || str_ends_with(strtolower($value), '.jpeg') || str_ends_with(strtolower($value), '.pdf')))
                                <span style="color: #003366; font-weight: bold;">[Attachment Provided]</span>
                            @else
                                {{ $value }}
                            @endif
                        </td>
                    </tr>
                @endforeach
            </table>
        @endif

        <div class="footer">
            This is a system-generated application form. | Generated on: {{ date('d M, Y h:i A') }}<br>
            &copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'Madrasa Management System' }}. All Rights Reserved.
        </div>
    </div>
</body>
</html>
