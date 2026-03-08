<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Certificate - {{ $student->name }}</title>
    <style>
        /* A4 Landscape Size Print Setup */
        @page {
            size: A4 landscape;
            margin: 15mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Georgia', serif;
            /* Classic, formal serif font for certificates */
            margin: 0;
            padding: 0;
            background: #fff;
            color: #222;
        }

        /* Border & Layout wrapper for certificate */
        .cert-wrapper {
            position: relative;
            padding: 40px;
            /* Outer border */
            border: 15px solid #1a3c5a;
            /* Inner gold/yellow decorative border */
            outline: 4px solid #d4af37;
            outline-offset: -25px;
            min-height: 98%;
            margin: auto;
            max-width: 1100px;
            /* Wider for landscape */
            background-color: white;
            text-align: center;
        }

        /* Watermark Logo */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0.05;
            pointer-events: none;
            z-index: 0;
            width: 500px;
        }

        /* Content Context */
        .content-container {
            position: relative;
            z-index: 1;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Header Area */
        .header {
            margin-bottom: 20px;
        }

        .inst-logo {
            height: 90px;
            margin-bottom: 10px;
        }

        .inst-name {
            color: #1a3c5a;
            font-size: 38px;
            margin: 0;
            font-weight: bold;
            font-family: 'Arial Black', Impact, sans-serif;
            letter-spacing: 2px;
        }

        .inst-address {
            font-size: 16px;
            color: #555;
            margin: 5px 0 0 0;
        }

        .inst-contact {
            font-size: 14px;
            color: #777;
            margin-top: 5px;
        }

        /* Certificate Title */
        .cert-title-box {
            display: inline-block;
            color: #1a3c5a;
            font-size: 32px;
            font-weight: bold;
            margin: 25px 0;
            padding-bottom: 5px;
            text-transform: uppercase;
            border-bottom: 3px solid #d4af37;
            font-family: 'Times New Roman', serif;
            letter-spacing: 3px;
        }

        /* Certificate Body */
        .cert-body {
            line-height: 2.2;
            font-size: 20px;
            text-align: justify;
            margin: 0 40px;
            font-style: italic;
            /* Classic calligraphy feel */
        }

        .cert-body strong {
            font-style: normal;
            font-size: 22px;
            border-bottom: 1px dotted #555;
            padding: 0 10px;
            color: #1a3c5a;
        }

        .ref-date-area {
            display: flex;
            justify-content: space-between;
            margin: 0 40px 10px 40px;
            font-size: 14px;
            color: #555;
            font-family: Arial, sans-serif;
            font-weight: bold;
        }

        /* Footer Signatures */
        .signature-area {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin: 60px 40px 20px 40px;
            text-align: center;
        }

        .sig-block {
            width: 250px;
        }

        .sig-line {
            border-top: 2px solid #222;
            padding-top: 8px;
            font-size: 16px;
            font-weight: bold;
            color: #1a3c5a;
            font-family: Arial, sans-serif;
        }

        .seal-block {
            width: 150px;
            height: 150px;
            border: 3px dashed #d4af37;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #d4af37;
            font-family: Arial, sans-serif;
            font-size: 16px;
            font-weight: bold;
            opacity: 0.6;
            margin: 0 auto;
        }

        .no-print {
            text-align: center;
            margin-bottom: 20px;
            padding-top: 20px;
        }

        @media print {
            body {
                background: white;
                margin: 0;
                padding: 0;
            }

            .cert-wrapper {
                border: 15px solid #1a3c5a;
                margin: 0;
                padding: 30px;
                box-shadow: none;
                max-width: 100%;
                height: 100vh;
            }

            .no-print {
                display: none;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                color-adjust: exact !important;
            }
        }
    </style>
</head>

<body>
    <div class="no-print">
        <button onclick="window.print()"
            style="padding:10px 30px;background:#1a3c5a;color:white;border:none;border-radius:5px;cursor:pointer;font-size:16px;">
            🖨️ Print Certificate
        </button>
        <button onclick="window.close()"
            style="padding:10px 30px;background:#e74c3c;color:white;border:none;border-radius:5px;cursor:pointer;font-size:16px; margin-left:10px;">
            Close
        </button>
    </div>

    @php $logo = $settings['site_logo'] ?? ''; @endphp

    <div class="cert-wrapper">
        <!-- Watermark -->
        @if($logo)
            <img src="{{ asset('storage/' . $logo) }}" class="watermark" alt="Watermark">
        @endif

        <div class="content-container">
            <div>
                <!-- Header -->
                <div class="header">
                    @if($logo)
                        <img src="{{ asset('storage/' . $logo) }}" class="inst-logo" alt="Logo">
                    @endif
                    <h1 class="inst-name">{{ $settings['site_name'] ?? 'Madrasa Management System' }}</h1>
                    <p class="inst-address">{{ $settings['address'] ?? 'Institution Address' }}</p>
                    <p class="inst-contact">Tel: {{ $settings['phone'] ?? 'N/A' }} | Email:
                        {{ $settings['email'] ?? 'N/A' }}</p>
                    @if(isset($settings['eiin_no']) && $settings['eiin_no'])
                        <p class="inst-contact"><strong>EIIN: {{ $settings['eiin_no'] }}</strong></p>
                    @endif
                </div>

                <div class="ref-date-area">
                    <span>Reference No:
                        {{ strtoupper(substr($request->type, 0, 3)) }}-{{ date('Y') }}-{{ $student->registration_id }}</span>
                    <span>Date of Issue: {{ \Carbon\Carbon::now()->format('d F, Y') }}</span>
                </div>

                <!-- Title -->
                @if($request->type == 'character')
                    <div class="cert-title-box">Character Certificate</div>
                @elseif($request->type == 'transfer')
                    <div class="cert-title-box">Transfer Certificate</div>
                @elseif($request->type == 'experience')
                    <div class="cert-title-box">Experience Certificate</div>
                @else
                    <div class="cert-title-box">Certificate of Appreciation</div>
                @endif

                <!-- Body Text -->
                <div class="cert-body">
                    @if($request->type == 'character')
                        This is to certify that <strong>{{ $student->name }}</strong>,
                        son/daughter of <strong>{{ $student->father_name ?? '&mdash;' }}</strong>
                        and <strong>{{ $student->mother_name ?? '&mdash;' }}</strong>,
                        Registration ID <strong>{{ $student->registration_id }}</strong>,
                        Class <strong>{{ $student->academicClass->name ?? '&mdash;' }}</strong>,
                        Roll No <strong>{{ $student->roll_no }}</strong>,
                        is a bona fide student of this institution. <br><br>
                        To the best of my knowledge, he/she bears a good moral character. He/she has not taken part in any
                        activity subversive of the state or of discipline. We wish him/her all success in life.

                    @elseif($request->type == 'transfer')
                        This is to inform that <strong>{{ $student->name }}</strong>,
                        son/daughter of <strong>{{ $student->father_name ?? '&mdash;' }}</strong>,
                        bearing Registration ID <strong>{{ $student->registration_id }}</strong>,
                        Roll No <strong>{{ $student->roll_no }}</strong> of Class
                        <strong>{{ $student->academicClass->name ?? '&mdash;' }}</strong>,
                        has been granted a transfer from our institution. <br><br>
                        All dues towards the institution have been cleared up to date. His/her conduct and behavior during
                        the tenure of study here were found satisfactory. We wish him/her a bright future ahead.

                    @elseif($request->type == 'appreciation')
                        This Certificate of Appreciation is proudly presented to <strong>{{ $student->name }}</strong>,
                        Registration ID <strong>{{ $student->registration_id }}</strong> of Class
                        <strong>{{ $student->academicClass->name ?? '&mdash;' }}</strong>,
                        in profound recognition of his/her outstanding academic achievements and excellent institutional
                        participation. <br><br>
                        His/her dedication and hard work serve as an inspiration to others. We commend his/her continuous
                        efforts.
                    @endif
                </div>
            </div>

            <!-- Signatures -->
            <div class="signature-area">
                <div class="sig-block">
                    <div class="sig-line">Class Teacher / Guide</div>
                </div>

                <div class="seal-block">
                    Institutional Seal
                </div>

                <div class="sig-block">
                    @if(isset($settings['principal_signature']) && $settings['principal_signature'])
                        <img src="{{ asset('storage/' . $settings['principal_signature']) }}" height="60"
                            style="margin-bottom: -15px;">
                    @else
                        <div style="height: 45px;"></div>
                    @endif
                    <div class="sig-line">{{ $settings['principal_name'] ?? 'Principal / Superintendent' }}<br>Head of
                        Institution</div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>