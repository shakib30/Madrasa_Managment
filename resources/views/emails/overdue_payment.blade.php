<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>বকেয়া বেতন নোটিশ</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 580px;
            margin: auto;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .header {
            background: #dc3545;
            color: white;
            padding: 24px 32px;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
        }

        .body {
            padding: 28px 32px;
            color: #333;
        }

        .body p {
            line-height: 1.7;
            margin-bottom: 12px;
        }

        .box {
            background: #fff3cd;
            border: 2px solid #ffc107;
            border-radius: 6px;
            padding: 16px 20px;
            margin: 20px 0;
        }

        .box .amount {
            font-size: 28px;
            font-weight: bold;
            color: #dc3545;
        }

        .btn {
            display: inline-block;
            background: #0d6efd;
            color: #fff;
            text-decoration: none;
            padding: 12px 28px;
            border-radius: 6px;
            font-weight: bold;
            margin-top: 16px;
        }

        .footer {
            background: #f8f9fa;
            padding: 16px 32px;
            font-size: 12px;
            color: #6c757d;
            border-top: 1px solid #dee2e6;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>⚠️ বকেয়া বেতন নোটিশ</h1>
        </div>
        <div class="body">
            <p>প্রিয় অভিভাবক,</p>
            <p>আপনার সন্তান <strong>{{ $student->name }}</strong>-এর <strong>{{ $invoice->month ?? '' }}
                    {{ $invoice->year ?? '' }}</strong> মাসের বেতন এখনো পরিশোধ হয়নি।</p>

            <div class="box">
                <div>বকেয়া মাস: <strong>{{ ($invoice->month ?? '') . ' ' . ($invoice->year ?? '') }}</strong></div>
                <div style="margin-top:8px;">বকেয়া পরিমাণ:</div>
                <div class="amount">৳{{ number_format($invoice->due_amount ?? $invoice->total_amount, 0) }}</div>
            </div>

            <p>অনুগ্রহ করে যত শীঘ্রই সম্ভব পেমেন্ট পরিশোধ করুন। আপনার সন্তানের পোর্টালে লগইন করে পেমেন্ট জমা দিতে
                পারবেন।</p>

            <p>যদি ইতিমধ্যে পরিশোধ করে থাকেন, তাহলে এই বার্তাটি উপেক্ষা করুন।</p>

            <p style="margin-top: 24px; color: #6c757d; font-size: 13px;">ধন্যবাদ<br>মাদ্রাসা কর্তৃপক্ষ</p>
        </div>
        <div class="footer">
            এই ইমেইলটি স্বয়ংক্রিয়ভাবে প্রেরণ করা হয়েছে। অনুগ্রহ করে এতে সরাসরি উত্তর দেবেন না।
        </div>
    </div>
</body>

</html>