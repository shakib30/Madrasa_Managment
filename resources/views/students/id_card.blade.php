<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student ID Card - {{ $student->registration_id }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap');
        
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
            align-items: center;
            min-height: 100vh;
        }

        .id-card-container {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .card {
            width: 320px;
            height: 520px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            position: relative;
            border: 1px solid #e1e8ed;
            display: flex;
            flex-direction: column;
        }

        /* Front Styling */
        .card-front .header {
            background: linear-gradient(135deg, #003366, #00509e);
            min-height: 150px;
            padding: 20px 15px;
            color: #fff;
            text-align: center;
        }

        .card-front .logo-img {
            height: 50px;
            width: auto;
            margin-bottom: 8px;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
        }

        .card-front .inst-name {
            font-size: 15px;
            font-weight: 800;
            text-transform: uppercase;
            margin: 0;
            letter-spacing: 0.5px;
            line-height: 1.2;
        }

        .card-front .inst-sub {
            font-size: 9px;
            opacity: 0.9;
            margin-top: 5px;
            line-height: 1.3;
        }

        .card-front .photo-container {
            width: 145px;
            height: 165px;
            margin: -60px auto 10px;
            background: #fff;
            border-radius: 12px;
            padding: 4px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            z-index: 10;
            position: relative;
        }

        .card-front .student-photo {
            width: 100%;
            height: 100%;
            border-radius: 8px;
            object-fit: cover;
            display: block;
        }

        .card-front .student-id {
            color: #003366;
            font-size: 24px;
            font-weight: 900;
            margin-bottom: 2px;
            letter-spacing: 1px;
            text-align: center;
        }

        .card-front .student-name {
            font-size: 18px;
            font-weight: 700;
            color: #2c3e50;
            text-transform: uppercase;
            margin-bottom: 15px;
            padding: 0 15px;
            line-height: 1.2;
            text-align: center;
        }

        .card-front .info-grid {
            padding: 0 25px;
            margin: 0 auto;
            width: 85%;
            flex-grow: 1;
        }

        .card-front .info-row {
            display: table;
            width: 100%;
            margin-bottom: 8px;
            border-bottom: 1px solid #f1f4f8;
            padding-bottom: 4px;
        }

        .card-front .info-label {
            display: table-cell;
            font-size: 10px;
            font-weight: 700;
            color: #7f8c8d;
            text-transform: uppercase;
            width: 75px;
            vertical-align: middle;
        }

        .card-front .info-value {
            display: table-cell;
            font-size: 13px;
            font-weight: 700;
            color: #2c3e50;
            text-align: right;
            vertical-align: middle;
        }

        .card-front .blood-val {
            color: #e74c3c;
        }

        .card-front .footer-bar {
            background: #003366;
            color: #fff;
            padding: 12px 0;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 4px;
            font-size: 14px;
            text-align: center;
            width: 100%;
        }

        /* Back Styling */
        .card-back {
            display: flex;
            flex-direction: column;
        }

        .card-back .top-strip {
            background: #003366;
            color: #fff;
            padding: 12px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            text-align: center;
        }

        .card-back .content {
            padding: 30px 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .card-back .inst-logo-lg {
            width: 70px;
            height: auto;
            margin-bottom: 15px;
        }

        .card-back .inst-title-lg {
            font-size: 15px;
            font-weight: 800;
            color: #003366;
            margin-bottom: 25px;
            text-transform: uppercase;
            text-align: center;
        }

        .card-back .address-card {
            background: #f8fafc;
            border: 1px solid #e1e8ed;
            border-radius: 15px;
            padding: 15px;
            width: 100%;
            text-align: left;
            margin-bottom: 20px;
        }

        .card-back .contact-row {
            font-size: 11px;
            margin-bottom: 8px;
            color: #576574;
            display: flex;
        }

        .card-back .contact-row b {
            width: 65px;
            color: #2c3e50;
            flex-shrink: 0;
        }

        .card-back .signature-area {
            margin-top: auto;
            margin-bottom: 20px;
            text-align: center;
            width: 100%;
        }

        .card-back .sign-container {
            height: 60px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            margin-bottom: 5px;
        }

        .card-back .sign-img {
            max-height: 55px;
            max-width: 150px;
            width: auto;
        }

        .card-back .sign-line {
            width: 180px;
            height: 1px;
            background: #2c3e50;
            margin: 0 auto 5px;
        }

        .card-back .sign-label {
            font-size: 11px;
            font-weight: 700;
            color: #2c3e50;
            text-transform: uppercase;
        }

        .card-back .bottom-text {
            font-size: 9px;
            color: #95a5a6;
            padding-bottom: 15px;
            text-align: center;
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

        @media print {
            .print-btn { display: none; }
            body { background: none; padding: 0; }
            .id-card-container { gap: 60px; }
            .card { box-shadow: none; border: 1px solid #ccc; }
        }
    </style>
</head>
<body>
    <button class="print-btn" onclick="window.print()">PRINT ID CARD</button>

    <div class="id-card-container">
        <!-- Front Side -->
        <div class="card card-front">
            <div class="header">
                @if(!empty($settings['site_logo']))
                <img src="{{ asset('storage/' . $settings['site_logo']) }}" class="logo-img">
                @endif
                <h2 class="inst-name">{{ $settings['site_name_en'] ?? $settings['site_name'] ?? 'INSTITUTION NAME' }}</h2>
                <div class="inst-sub">{{ $settings['address'] ?? 'Institution Address' }}</div>
            </div>
            
            <div class="photo-container">
                @if($student->photo)
                <img src="{{ asset('storage/'.$student->photo) }}" class="student-photo">
                @else
                <img src="{{ asset('images/default-student.png') }}" class="student-photo">
                @endif
            </div>

            <div class="student-id">{{ $student->registration_id }}</div>
            <div class="student-name">{{ $student->name }}</div>

            <div class="info-grid">
                <div class="info-row">
                    <span class="info-label">Father</span>
                    <span class="info-value">{{ $student->father_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Mother</span>
                    <span class="info-value">{{ $student->mother_name }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Class</span>
                    <span class="info-value">{{ $student->academicClass->name ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Roll No</span>
                    <span class="info-value">{{ $student->roll_no }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Mobile</span>
                    <span class="info-value">{{ $student->phone }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Blood Group</span>
                    <span class="info-value blood-val">{{ $student->blood_group ?? 'N/A' }}</span>
                </div>
            </div>

            <div class="footer-bar">STUDENT</div>
        </div>

        <!-- Back Side -->
        <div class="card card-back">
            <div class="top-strip">If Found, Please Return To</div>
            <div class="content">
                @if(!empty($settings['site_logo']))
                <img src="{{ asset('storage/' . $settings['site_logo']) }}" class="inst-logo-lg">
                @endif
                <div class="inst-title-lg">{{ $settings['site_name_en'] ?? $settings['site_name'] ?? 'INSTITUTION NAME' }}</div>

                <div class="address-card">
                    <div class="contact-row"><b>Address</b> <span>{{ $settings['address'] ?? 'N/A' }}</span></div>
                    <div class="contact-row"><b>Email</b> <span>{{ $settings['email'] ?? 'N/A' }}</span></div>
                    <div class="contact-row"><b>Website</b> <span>{{ $settings['website'] ?? 'N/A' }}</span></div>
                    <div class="contact-row"><b>Phone</b> <span>{{ $settings['phone'] ?? 'N/A' }}</span></div>
                </div>

                <div class="signature-area">
                    <div class="sign-container">
                        @if(!empty($settings['principal_signature']))
                        <img src="{{ asset('storage/' . $settings['principal_signature']) }}" class="sign-img">
                        @endif
                    </div>
                    <div class="sign-line"></div>
                    <div class="sign-label">Principal's Signature</div>
                </div>

                <div class="bottom-text">Generated by Madrasa Management System</div>
            </div>
        </div>
    </div>
</body>
</html>