<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation Receipt - {{ $donation->receipt_no }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Jost', sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f8f9fa;
            color: #333;
        }

        .receipt-container {
            max-width: 650px;
            margin: 0 auto;
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border-top: 5px solid #27ae60;
        }

        .no-print {
            text-align: center;
            margin-bottom: 25px;
        }

        .print-btn {
            padding: 10px 25px;
            background: #4361ee;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 15px;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(67, 97, 238, 0.3);
        }

        .header-table {
            width: 100%;
            margin-bottom: 25px;
            border-bottom: 2px solid #ecf0f1;
            padding-bottom: 20px;
            text-align: center;
        }

        .logo {
            max-height: 70px;
            margin-bottom: 10px;
        }

        .site-name {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .site-meta {
            font-size: 13px;
            color: #7f8c8d;
            line-height: 1.5;
        }

        .receipt-title {
            font-size: 20px;
            font-weight: bold;
            color: #e74c3c;
            margin-top: 15px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .meta-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 25px;
            color: #555;
            font-weight: 500;
        }

        .meta-row span strong {
            color: #2c3e50;
        }

        table.info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        table.info-table td {
            padding: 12px 15px;
            border: 1px solid #ecf0f1;
            font-size: 14px;
        }

        table.info-table td.label {
            width: 35%;
            font-weight: 600;
            background-color: #fbfcfc;
            color: #34495e;
        }

        table.info-table td.value {
            color: #2c3e50;
        }

        .amount-box {
            text-align: center;
            background: #fdfefe;
            padding: 20px;
            border: 1px dashed #27ae60;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .amount-text {
            font-size: 15px;
            color: #7f8c8d;
            margin-bottom: 8px;
            font-weight: 500;
            text-transform: uppercase;
        }

        .amount-value {
            font-size: 32px;
            font-weight: 700;
            color: #27ae60;
        }

        .note-box {
            background: #fff8e1;
            border-left: 3px solid #f1c40f;
            padding: 12px 15px;
            font-size: 13px;
            color: #7f8a33;
            line-height: 1.5;
        }

        .signature-wrap {
            margin-top: 50px;
            width: 100%;
            display: table;
        }

        .signature-col {
            display: table-cell;
            width: 50%;
            text-align: center;
            vertical-align: bottom;
        }

        .signature-img {
            max-height: 50px;
            margin-bottom: 5px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        .signature-line {
            display: inline-block;
            border-top: 1px dashed #7f8c8d;
            padding-top: 8px;
            font-weight: 600;
            font-size: 14px;
            color: #34495e;
            width: 180px;
            text-align: center;
        }

        .footer-note {
            margin-top: 40px;
            text-align: center;
            color: #95a5a6;
            font-size: 12px;
            border-top: 1px solid #ecf0f1;
            padding-top: 15px;
        }

        @media print {
            body {
                background: none;
                padding: 0;
            }

            .receipt-container {
                box-shadow: none;
                border-top: none;
                padding: 0;
                margin: 0;
                max-width: 100%;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    <div class="no-print">
        <button class="print-btn" onclick="window.print()">🖨️ Print Receipt</button>
    </div>

    @php
        $siteLogo = \App\Models\Setting::get('site_logo');
        $principalSignature = \App\Models\Setting::get('principal_signature');
    @endphp

    <div class="receipt-container">
        <div class="header-table">
            @if($siteLogo)
                <img src="{{ Storage::url($siteLogo) }}" class="logo" alt="Logo">
            @endif
            <div class="site-name">
                {{ \App\Models\Setting::get('site_name_en') ?: \App\Models\Setting::get('site_name', 'Madrasa Management System') }}
            </div>
            <div class="site-meta">{{ \App\Models\Setting::get('address', '') }}</div>
            <div class="site-meta">Phone: {{ \App\Models\Setting::get('phone', '') }}</div>

            <div class="receipt-title">Donation Receipt</div>
        </div>

        <div class="meta-row">
            <span><strong>Receipt No:</strong> <span style="color:#2980b9;">{{ $donation->receipt_no }}</span></span>
            <span><strong>Date:</strong> {{ $donation->date->format('d M, Y') }}</span>
        </div>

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
                <td class="value" style="color:#8e44ad; font-weight:600;">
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
            <div class="amount-text">Received Amount</div>
            <div class="amount-value">BDT {{ number_format($donation->amount, 2) }}</div>
        </div>

        @if($donation->note)
            <div class="note-box">
                <strong>Note:</strong> {{ $donation->note }}
            </div>
        @endif

        <div class="signature-wrap">
            <div class="signature-col">
                <div style="height:50px;"></div>
                <div class="signature-line">Donor Signature</div>
            </div>
            <div class="signature-col">
                @if($principalSignature)
                    <img src="{{ Storage::url($principalSignature) }}" class="signature-img" alt="Principal Signature">
                @else
                    <div style="height:50px;"></div>
                @endif
                <div class="signature-line">
                    {{ \App\Models\Setting::get('principal_designation', 'Authorized') }} Signature
                    @if($principalName = \App\Models\Setting::get('principal_name'))
                        <div style="font-weight:400; font-size:13px; margin-top:3px; color:#7f8c8d;">{{ $principalName }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="footer-note">
            Generated Time: {{ now()->format('d M, Y h:i A') }} • This receipt is auto-generated by the system.
        </div>
    </div>
</body>

</html>