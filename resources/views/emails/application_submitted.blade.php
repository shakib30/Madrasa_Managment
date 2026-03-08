<!DOCTYPE html>
<html>

<head>
    <title>আবেদন জমা হয়েছে</title>
</head>

<body style="font-family: sans-serif;">
    <h2>আসসালামু আলাইকুম, {{ $admission->name }}</h2>
    <p>আপনার ভর্তির আবেদন সফলভাবে জমা হয়েছে।</p>
    <p><strong>ট্র্যাকিং নম্বর: {{ $admission->tracking_no }}</strong></p>
    <p>আপনি এই নম্বর দিয়ে আমাদের ওয়েবসাইট থেকে আবেদনের অবস্থা যাচাই করতে পারবেন।</p>
    <br>
    <p>ধন্যবাদ,</p>
    <p>{{ config('app.name') }}</p>
</body>

</html>