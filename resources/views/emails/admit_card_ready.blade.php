<!DOCTYPE html>
<html>

<head>
    <title>অ্যাডমিট কার্ড প্রস্তুত</title>
</head>

<body style="font-family: sans-serif;">
    <h2>আসসালামু আলাইকুম, {{ $admission->name }}</h2>
    <p>{{ $message }}</p>
    <p>আপনার অ্যাডমিট কার্ড প্রস্তুত হয়েছে। নিচের লিংকে ক্লিক করে ডাউনলোড করুন:</p>
    <p>
        <a href="{{ route('public.admission.track') }}"
            style="background: #0d6efd; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
            অ্যাডমিট কার্ড ডাউনলোড করুন
        </a>
    </p>
    <p>অথবা ট্র্যাকিং নম্বর ব্যবহার করুন: <strong>{{ $admission->tracking_no }}</strong></p>
    <br>
    <p>ধন্যবাদ,</p>
    <p>{{ config('app.name') }}</p>
</body>

</html>