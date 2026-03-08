<!DOCTYPE html>
<html lang="en">

@php
    $siteLogo = \App\Models\Setting::get('site_logo');
    $principalSignature = \App\Models\Setting::get('principal_signature');

    function getBase64Image($file)
    {
        if (!$file)
            return null;
        $paths = [
            public_path($file),
            storage_path('app/public/' . $file),
            public_path('uploads/' . basename($file))
        ];
        if (str_starts_with($file, 'storage/')) {
            $paths[] = public_path($file);
        }
        foreach ($paths as $path) {
            if (file_exists($path) && is_file($path)) {
                $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                $type = 'image/jpeg';
                if ($ext === 'png')
                    $type = 'image/png';
                elseif ($ext === 'svg')
                    $type = 'image/svg+xml';
                elseif ($ext === 'webp')
                    $type = 'image/webp';
                elseif ($ext === 'gif')
                    $type = 'image/gif';
                else
                    $type = @mime_content_type($path) ?: 'image/jpeg';

                $data = file_get_contents($path);
                return 'data:' . $type . ';base64,' . base64_encode($data);
            }
        }
        return null;
    }

    $logoBase64 = getBase64Image($siteLogo);
    $sigBase64 = getBase64Image($principalSignature);
@endphp

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Donation Receipt - {{ $donation->receipt_no }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 20px 30px;
            color: #333;
            font-size: 14px;
        }

        .header-section {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 3px solid #27ae60;
            padding-bottom: 20px;
        }

        .logo {
            max-height: 70px;
            margin-bottom: 8px;
        }

        .site-name {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .site-meta {
            font-size: 13px;
            color: #7f8c8d;
            line-height: 1.5;
        }

        .receipt-title {
            font-size: 22px;
            font-weight: bold;
            color: #e74c3c;
            margin-top: 15px;
            text-transform: uppercase;
        }

        .meta-table {
            width: 100%;
            margin-bottom: 20px;
            font-size: 13px;
            color: #555;
            font-weight: bold;
        }

        .meta-table td.left {
            text-align: left;
        }

        .meta-table td.left span {
            color: #2980b9;
            font-weight: normal;
        }

        .meta-table td.right {
            text-align: right;
            font-weight: normal;
        }

        .meta-table td.right strong {
            font-weight: bold;
        }

        table.info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            border: 1px solid #ecf0f1;
        }

        table.info-table td {
            padding: 12px 15px;
            border: 1px solid #ecf0f1;
            font-size: 14px;
        }

        table.info-table td.label {
            width: 35%;
            font-weight: bold;
            background-color: #fbfcfc;
            color: #34495e;
        }

        table.info-table td.value {
            color: #2c3e50;
        }

        .amount-box {
            text-align: center;
            background: #fdfefe;
            padding: 25px;
            border: 2px dashed #27ae60;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .amount-text {
            font-size: 16px;
            color: #7f8c8d;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        .amount-value {
            font-size: 36px;
            font-weight: bold;
            color: #27ae60;
        }

        .note-box {
            background: #fff8e1;
            border-left: 4px solid #f1c40f;
            padding: 15px;
            font-size: 14px;
            color: #7f8a33;
            margin-bottom: 50px;
            line-height: 1.5;
        }

        table.signature-table {
            width: 100%;
            margin-top: 40px;
        }

        table.signature-table td {
            width: 50%;
            text-align: center;
            vertical-align: bottom;
        }

        .signature-img {
            max-height: 60px;
            margin-bottom: 5px;
            display: inline-block;
        }

        .signature-line {
            display: inline-block;
            border-top: 1px dashed #7f8c8d;
            padding-top: 8px;
            font-weight: bold;
            font-size: 13px;
            color: #34495e;
            width: 200px;
        }

        .principal-name {
            font-weight: normal;
            font-size: 12px;
            margin-top: 4px;
            color: #7f8c8d;
        }

        .footer-note {
            margin-top: 60px;
            text-align: center;
            color: #95a5a6;
            font-size: 11px;
            border-top: 1px solid #ecf0f1;
            padding-top: 15px;
        }
    </style>
</head>

<body>
    <div class="header-section">
        @if($logoBase64)
            <img src="{{ $logoBase64 }}" class="logo" alt="Logo">
        @endif
        <div class="site-name">
            {{ \App\Models\Setting::get('site_name_en') ?: \App\Models\Setting::get('site_name', 'Madrasa Management System') }}
        </div>
        <div class="site-meta">{{ \App\Models\Setting::get('address', '') }}</div>
        <div class="site-meta">Phone: {{ \App\Models\Setting::get('phone', '') }}</div>

        <div class="receipt-title">Donation Receipt</div>
    </div>

    <table class="meta-table">
        <tr>
            <td class="left">Receipt No: <span>{{ $donation->receipt_no }}</span></td>
            <td class="right"><strong>Date:</strong> {{ $donation->date->format('d M, Y') }}</td>
        </tr>
    </table>

    <table class="info-table">
        <tr>
            <td class="label">Donor Name</td>
            <td class="value"><strong>{{ $donation->donor_name }}</strong></td>
        </tr>
        <tr>
            <td class="label">Phone</td>
            <td class="value">{{ $donation->donor_phone ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">Address</td>
            <td class="value">{{ $donation->donor_address ?? 'N/A' }}</td>
        </tr>
        <tr>
            <td class="label">Payment Info</td>
            <td class="value">
                {{ ucfirst($donation->payment_method) ?: 'Cash' }}
                @if($donation->payment_number) | A/C: {{ $donation->payment_number }} @endif
                @if($donation->transaction_id) | Txn: {{ $donation->transaction_id }} @endif
            </td>
        </tr>
        <tr>
            <td class="label">Category</td>
            <td class="value" style="color:#8e44ad; font-weight:bold;">
                @php
                    $labels = [
                        'zakat' => 'Zakat',
                        'sadaqah' => 'Sadaqah',
                        'lillah' => 'Lillah',
                        'fitra' => 'Fitra',
                        'other' => 'Other'
                    ];
                @endphp
                {{ $labels[strtolower($donation->category)] ?? ucfirst($donation->category) }}
            </td>
        </tr>
    </table>

    <div class="amount-box">
        <div class="amount-text">Donation Amount</div>
        <div class="amount-value">BDT {{ number_format($donation->amount, 2) }}</div>
    </div>

    @if($donation->note)
        <div class="note-box">
            <strong>Note:</strong> {{ $donation->note }}
        </div>
    @endif

    <table class="signature-table">
        <tr>
            <td>
                <div style="height:60px;"></div>
                <div class="signature-line">Authorized Signature</div>
            </td>
            <td>
                @if($sigBase64)
                    <img src="{{ $sigBase64 }}" class="signature-img" alt="Principal Signature"><br>
                @else
                    <div style="height:60px;"></div>
                @endif
                <div class="signature-line">
                    {{ \App\Models\Setting::get('principal_designation', 'Principal') }} Signature
                    @if($principalName = \App\Models\Setting::get('principal_name'))
                        <div class="principal-name">{{ $principalName }}</div>
                    @endif
                </div>
            </td>
        </tr>
    </table>

    <div class="footer-note">
        Printed at: {{ now()->format('d M, Y h:i A') }} &bull; This receipt is auto-generated by the system and doesn't
        require any physical stamp.
    </div>
</body>

</html>