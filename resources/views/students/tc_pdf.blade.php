<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Transfer Certificate</title>
    <style>
        body { font-family: sans-serif; padding: 40px; }
        .header { text-align: center; margin-bottom: 50px; }
        .title { font-size: 24px; font-weight: bold; text-decoration: underline; margin: 20px 0; }
        .content { font-size: 16px; line-height: 2; text-align: justify; }
        .footer { margin-top: 100px; width: 100%; }
        .signature { float: right; border-top: 1px solid #000; padding-top: 5px; width: 200px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>আপনার মাদ্রাসার নাম</h1>
        <p>ঠিকানা, ঢাকা, বাংলাদেশ</p>
        <div class="title">TRANSFER CERTIFICATE</div>
    </div>

    <div class="content">
        <p>
            This is to certify that <strong>{{ $student->name }}</strong>, 
            Son/Daughter of <strong>{{ $student->father_name }}</strong> and <strong>{{ $student->mother_name }}</strong>,
            Student ID: <strong>{{ $student->roll_no }}</strong> was a bonafide student of this institution.
        </p>
        <p>
            He/She was studying in Class <strong>{{ $student->academicClass->name }}</strong> during the session <strong>{{ $student->session_year }}</strong>.
        </p>
        <p>
            To the best of our knowledge, he/she bears a good moral character. We wish him/her every success in life.
        </p>
        <p>
            <strong>Date of Issue:</strong> {{ date('d F, Y') }}
        </p>
    </div>

    <div class="footer">
        <div class="signature">
            Principal's Signature
        </div>
    </div>
</body>
</html>