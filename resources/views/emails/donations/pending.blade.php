<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Donation Request Received</title>
</head>

<body
    style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <h2 style="color: #2c3e50;">Assalamu Alaikum, {{ $donation->donor_name }}</h2>

    <p>Thank you for initiating a donation to our institution. We have successfully received your request.</p>

    <div style="background-color: #f8f9fa; padding: 15px; border-left: 4px solid #f39c12; margin: 20px 0;">
        <h3 style="margin-top: 0; color: #f39c12;">Donation Details</h3>
        <ul style="list-style-type: none; padding-left: 0;">
            <li><strong>Receipt No:</strong> {{ $donation->receipt_no }}</li>
            <li><strong>Category:</strong> {{ $donation->category }}</li>
            <li><strong>Amount:</strong> BDT {{ number_format($donation->amount, 2) }}</li>
            <li><strong>Payment Method:</strong> {{ ucfirst($donation->payment_method) ?: 'N/A' }}</li>
            <li><strong>Sender Number:</strong> {{ $donation->payment_number ?: 'N/A' }}</li>
            <li><strong>Transaction ID:</strong> {{ $donation->transaction_id ?: 'N/A' }}</li>
            <li><strong>Status:</strong> <span style="color: #f39c12; font-weight: bold;">Verifying Transaction</span>
            </li>
        </ul>
    </div>

    <p>Your transaction is currently under review by our administration. Once verified and approved, you will receive
        another email containing your official confirmation and the electronic receipt for your records.</p>

    <p>May Allah accept your contribution and richly reward you. Ameen.</p>

    <br>
    <p style="color: #7f8c8d; font-size: 14px;">
        Jazakumullahu Khairan,<br>
        <strong>{{ \App\Models\Setting::get('site_name', 'Madrasa Management') }}</strong>
    </p>
</body>

</html>