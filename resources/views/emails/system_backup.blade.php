<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>সিস্টেম ব্যাকআপ</title>
    <style>
        body {
            font-family: 'SolaimanLipi', Arial, sans-serif;
            background: #f4f7f6;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .wrapper {
            width: 100%;
            table-layout: fixed;
            background-color: #f4f7f6;
            padding-bottom: 40px;
        }

        .main {
            background-color: #ffffff;
            margin: 0 auto;
            width: 100%;
            max-width: 600px;
            border-spacing: 0;
            font-family: sans-serif;
            color: #4a4a4a;
            border-radius: 8px;
            overflow: hidden;
            margin-top: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        .header {
            background-color: #0d6efd;
            padding: 30px;
            text-align: center;
            color: white;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
        }

        .content {
            padding: 40px 30px;
            line-height: 1.6;
        }

        .content h2 {
            color: #0d6efd;
            margin-top: 0;
        }

        .details {
            background-color: #f8f9fa;
            border-left: 4px solid #0d6efd;
            padding: 20px;
            margin: 20px 0;
            border-radius: 0 4px 4px 0;
        }

        .footer {
            text-align: center;
            padding: 20px;
            font-size: 12px;
            color: #888;
        }

        .btn {
            display: inline-block;
            padding: 12px 24px;
            background-color: #0d6efd;
            color: white !important;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <table class="main">
            <tr>
                <td class="header">
                    <h1>সিস্টেম ব্যাকআপ সম্পন্ন</h1>
                </td>
            </tr>
            <tr>
                <td class="content">
                    <h2>{{ $settings['site_name'] ?? 'মাদ্রাসা ম্যানেজমেন্ট' }}</h2>
                    <p>আসসালামু আলাইকুম,</p>
                    <p>আপনার সিস্টেমের একটি নতুন ব্যাকআপ সফলভাবে সম্পন্ন হয়েছে এবং এই ইমেইলের সাথে সংযুক্ত করা হয়েছে।
                    </p>

                    <div class="details">
                        <strong>ব্যাকআপের তথ্য:</strong><br>
                        ফাইলের নাম: {{ $fileName }}<br>
                        তারিখ ও সময়: {{ now()->format('d M, Y - h:i A') }}<br>
                        টাইপ:
                        {{ $settings['backup_type'] == 'sql' ? 'শুধুমাত্র ডাটাবেস' : ($settings['backup_type'] == 'files' ? 'শুধুমাত্র ফাইল' : 'ডাটাবেস এবং ফাইল') }}
                    </div>

                    <p>ভবিষ্যতে কোনো প্রয়োজনে এই ব্যাকআপ ফাইলটি সুরক্ষিত রাখুন।</p>
                    <p>ধন্যবাদান্তে,<br><strong>সিস্টেম অ্যাডমিনিস্ট্রেটর</strong></p>
                </td>
            </tr>
            <tr>
                <td class="footer">
                    &copy; {{ date('Y') }} {{ $settings['site_name'] }} | সকল স্বত্ব সংরক্ষিত।
                </td>
            </tr>
        </table>
    </div>
</body>

</html>