<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Successful</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="d-flex align-items-center justify-content-center min-vh-100 bg-light">
    <div class="card shadow-lg border-0 rounded-4 text-center p-5" style="max-width: 400px; width: 100%;">
        <div class="mb-4">
            <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center"
                style="width: 80px; height: 80px;">
                <i class="bi bi-check-lg fs-1"></i>
            </div>
        </div>
        <h3 class="fw-bold text-success mb-2">Payment Successful!</h3>
        <p class="text-muted mb-4">Thank you for your payment.</p>

        <div class="bg-light p-3 rounded mb-4 text-start">
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Amount</span>
                <span class="fw-bold">৳ {{ number_format($log->amount, 2) }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Transaction ID</span>
                <span class="fw-bold text-break">{{ $log->transaction_id }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-muted">Method</span>
                <span class="fw-bold text-uppercase">{{ $log->gateway }}</span>
            </div>
        </div>

        <a href="{{ route('public.home') }}" class="btn btn-primary w-100">Back to Home</a>
    </div>
</body>

</html>