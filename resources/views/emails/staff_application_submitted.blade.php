<!DOCTYPE html>
<html>

<head>
    <title>Application Submitted</title>
</head>

<body>
    <h1>আসসালামু আলাইকুম {{ $application->name }},</h1>
    <p>আপনার আবেদনটি সফলভাবে গৃহীত হয়েছে।</p>
    <p><strong>Tracking Number:</strong> {{ $application->tracking_no }}</p>
    <p>পরবর্তী নির্দেশনার জন্য অপেক্ষা করুন।</p>
    <br>
    <p>ধন্যবাদ,</p>
    <p>মাদরাসা কর্তৃপক্ষ</p>
</body>

</html>