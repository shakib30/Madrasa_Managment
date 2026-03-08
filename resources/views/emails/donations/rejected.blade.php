<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Update on Your Donation Request</title>
</head>

<body
    style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <h2 style="color: #e74c3c;">Assalamu Alaikum, {{ $donation->donor_name }}</h2>

    <p>We are writing to inform you regarding the recent donation request you submitted to our institution.</p>

    <div style="background-color: #fdfefe; padding: 15px; border-left: 4px solid #e74c3c; margin: 20px 0;">
        <h3 style="margin-top: 0; color: #e74c3c;">Verification Unsuccessful</h3>
        <ul style="list-style-type: none; padding-left: 0;">
            <li><strong>Receipt No Reference:</strong> {{ $donation->receipt_no }}</li>
            <li><strong>Declared Amount:</strong> BDT {{ number_format($donation->amount, 2) }}</li>
            <li><strong>Payment Method:</strong> {{ ucfirst($donation->payment_method) ?: 'N/A' }}</li>
            <li><strong>Sender Number:</strong> {{ $donation->payment_number ?: 'N/A' }}</li>
            <li><strong>Transaction ID:</strong> {{ $donation->transaction_id ?: 'N/A' }}</li>
        </ul>
        <p style="color: #555;">
            Unfortunately, our administration could not verify the transaction associated with this request.
            @if($donation->rejection_note)
                <br><br><strong>Note from Administration:</strong><br>
                <em style="color: #333;">{{ $donation->rejection_note }}</em>
            @endif
            <br><br>Therefore, the donation request has been declined.
        </p>
    </div>

    <p>If you believe this was an error, or if your transaction was delayed by the bank/payment gateway, please reach
        out to our administration office with proof of transaction.</p>

    <br>
    <p style="color: #7f8c8d; font-size: 14px;">
        Wassalam,<br>
        <strong>{{ \App\Models\Setting::get('site_name', 'Madrasa Management') }}</strong>
    </p>
</body>

</html>