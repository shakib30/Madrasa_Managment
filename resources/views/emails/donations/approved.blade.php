<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Donation Approved</title>
</head>

<body
    style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <h2 style="color: #27ae60;">Assalamu Alaikum, {{ $donation->donor_name }}</h2>

    <p>Alhamdulillah! We are pleased to inform you that your donation transaction has been verified and successfully
        approved.</p>

    <div
        style="background-color: #fdfefe; padding: 15px; border: 1px dashed #27ae60; border-radius: 5px; margin: 20px 0;">
        <h3 style="margin-top: 0; color: #27ae60; text-align: center;">Transaction Approved</h3>
        <ul style="list-style-type: none; padding-left: 0;">
            <li><strong>Receipt No:</strong> {{ $donation->receipt_no }}</li>
            <li><strong>Category:</strong> {{ $donation->category }}</li>
            <li><strong>Amount Received:</strong> BDT {{ number_format($donation->amount, 2) }}</li>
            <li><strong>Payment Method:</strong> {{ ucfirst($donation->payment_method) ?: 'N/A' }}</li>
            <li><strong>Sender Number:</strong> {{ $donation->payment_number ?: 'N/A' }}</li>
            <li><strong>Transaction ID:</strong> {{ $donation->transaction_id ?: 'N/A' }}</li>
            <li><strong>Date:</strong> {{ \Carbon\Carbon::parse($donation->date)->format('d M, Y') }}</li>
        </ul>
    </div>

    <p>We have enclosed the official electronic receipt (PDF) with this email for your records.</p>

    <p>May Allah accept your noble contribution and grant you barakah in your wealth and family. Ameen.</p>

    <br>
    <p style="color: #7f8c8d; font-size: 14px;">
        Jazakumullahu Khairan,<br>
        <strong>{{ \App\Models\Setting::get('site_name', 'Madrasa Management') }}</strong>
    </p>
</body>

</html>