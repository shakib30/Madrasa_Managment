<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Staff Application - {{ $application->tracking_no }}</title>
    <style>
        @font-face {
            font-family: 'SolaimanLipi';
            font-style: normal;
            font-weight: normal;
            src: url({{ public_path('fonts/SolaimanLipi_22-02-2012.ttf') }}) format('truetype');
        }
        @font-face {
            font-family: 'SolaimanLipi';
            font-style: normal;
            font-weight: bold;
            src: url({{ public_path('fonts/SolaimanLipi_Bold_10-03-12.ttf') }}) format('truetype');
        }
        body {
            font-family: 'SolaimanLipi', sans-serif;
            font-size: 13px;
            color: #333;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }
        .container {
            padding: 30px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #003366;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }
        .logo {
            max-height: 80px;
            margin-bottom: 10px;
        }
        .inst-name {
            font-size: 24px;
            font-weight: bold;
            color: #003366;
            margin: 0;
            text-transform: uppercase;
        }
        .inst-sub {
            font-size: 12px;
            color: #666;
            margin: 5px 0 0;
        }
        .doc-title {
            background-color: #f8f9fa;
            text-align: center;
            padding: 10px;
            border: 1px solid #dee2e6;
            margin-bottom: 25px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .main-content {
            clear: both;
        }
        .photo-area {
            float: right;
            width: 130px;
            margin-bottom: 20px;
        }
        .photo-box {
            width: 120px;
            height: 140px;
            border: 1px solid #ddd;
            padding: 2px;
            background: #fff;
        }
        .photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .info-section {
            width: 100%;
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 15px;
            font-weight: bold;
            color: #003366;
            border-bottom: 1px solid #003366;
            padding-bottom: 5px;
            margin-bottom: 15px;
            margin-top: 20px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 8px 5px;
            vertical-align: top;
            border-bottom: 1px solid #f0f0f0;
        }
        .label {
            font-weight: bold;
            color: #555;
            width: 180px;
        }
        .colon {
            width: 15px;
            color: #777;
        }
        .value {
            color: #000;
        }
        .footer {
            margin-top: 50px;
            font-size: 11px;
            color: #777;
            text-align: center;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            @if(!empty($settings['site_logo']))
                <img src="{{ public_path('storage/' . $settings['site_logo']) }}" class="logo">
            @endif
            <h1 class="inst-name">{{ $settings['site_name_bn'] ?? $settings['site_name'] ?? 'Madrasa Management System' }}</h1>
            <p class="inst-sub">
                {{ $settings['address'] ?? '' }}<br>
                Phone: {{ $settings['phone'] ?? '' }} | Email: {{ $settings['email'] ?? '' }}
            </p>
        </div>

        <div class="doc-title">Employment Application (নিয়োগ আবেদনপত্র)</div>

        <div class="main-content clearfix">
            <div class="photo-area">
                <div class="photo-box">
                    @if($application->photo)
                        <img src="{{ public_path('storage/' . $application->photo) }}" alt="Photo">
                    @else
                        <div style="text-align:center; padding-top:50px; color:#ccc;">NO PHOTO</div>
                    @endif
                </div>
            </div>

            <div class="info-section">
                <div class="section-title">Job Information</div>
                <table class="info-table">
                    <tr>
                        <td class="label">Tracking Number</td>
                        <td class="colon">:</td>
                        <td class="value"><strong>{{ $application->tracking_no }}</strong></td>
                    </tr>
                    <tr>
                        <td class="label">Applied Designation</td>
                        <td class="colon">:</td>
                        <td class="value">{{ $application->designation }}</td>
                    </tr>
                    <tr>
                        <td class="label">Application Date</td>
                        <td class="colon">:</td>
                        <td class="value">{{ $application->created_at->format('d F, Y h:i A') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Current Status</td>
                        <td class="colon">:</td>
                        <td class="value">{{ ucfirst($application->status) }}</td>
                    </tr>
                </table>

                <div class="section-title">Personal Information</div>
                <table class="info-table">
                    <tr>
                        <td class="label">Full Name</td>
                        <td class="colon">:</td>
                        <td class="value">{{ $application->name }}</td>
                    </tr>
                    <tr>
                        <td class="label">Father's Name</td>
                        <td class="colon">:</td>
                        <td class="value">{{ $application->father_name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Mother's Name</td>
                        <td class="colon">:</td>
                        <td class="value">{{ $application->mother_name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Phone / Mobile</td>
                        <td class="colon">:</td>
                        <td class="value">{{ $application->phone }}</td>
                    </tr>
                    <tr>
                        <td class="label">Email Address</td>
                        <td class="colon">:</td>
                        <td class="value">{{ $application->email ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Gender</td>
                        <td class="colon">:</td>
                        <td class="value">{{ ucfirst($application->gender ?? 'N/A') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Blood Group</td>
                        <td class="colon">:</td>
                        <td class="value">{{ $application->blood_group ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="label">National ID (NID)</td>
                        <td class="colon">:</td>
                        <td class="value">{{ $application->nid ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Current Address</td>
                        <td class="colon">:</td>
                        <td class="value">{{ $application->address ?? 'N/A' }}</td>
                    </tr>
                </table>

                @if(!empty($application->custom_values) && is_array($application->custom_values))
                    <div class="section-title">Additional Details & Qualifications</div>
                    <table class="info-table">
                        @foreach($application->custom_values as $label => $value)
                            <tr>
                                <td class="label">{{ $label }}</td>
                                <td class="colon">:</td>
                                <td class="value">
                                    @if(is_string($value) && (str_ends_with(strtolower($value), '.jpg') || str_ends_with(strtolower($value), '.png') || str_ends_with(strtolower($value), '.jpeg') || str_ends_with(strtolower($value), '.pdf')))
                                        <span style="color: #003366;">[Attachment Provided]</span>
                                    @else
                                        {{ $value }}
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </table>
                @endif
            </div>
        </div>

        <div class="footer">
            This is a system-generated application form. | Generated on: {{ date('d M, Y h:i A') }}<br>
            &copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'Madrasa Management System' }}. All Rights Reserved.
        </div>
    </div>
</body>
</html>