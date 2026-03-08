<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Checkout | {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .gateway-card {
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s;
        }

        .gateway-card:hover,
        .gateway-card.selected {
            border-color: #e91e63;
            background-color: #fff0f5;
        }

        .gateway-logo {
            height: 50px;
            object-fit: contain;
        }
    </style>
</head>

<body class="d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-header bg-primary text-white text-center py-3 rounded-top-4">
                        <h5 class="mb-0 fw-bold">Secure Payment</h5>
                        <small>Invoice #{{ $invoice->invoice_no }}</small>
                    </div>
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <h2 class="text-primary fw-bold">৳ {{ number_format($invoice->amount, 2) }}</h2>
                            <p class="text-muted">{{ $invoice->title }}</p>
                        </div>

                        <form action="{{ route('payment.process', $invoice->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="gateway" id="selectedGateway" required>

                            <label class="form-label fw-bold small text-muted">Select Payment Method</label>
                            <div class="row g-2 mb-4 justify-content-center">
                                @forelse($paymentMethods as $method)
                                    <div class="col-4 mb-2">
                                        <div class="card gateway-card p-2 text-center h-100"
                                            onclick="selectGateway('{{ strtolower($method->method_name) }}', '{{ $method->account_number }}', '{{ $method->account_type }}', '{{ $method->instruction }}')">
                                            <div class="fw-bold text-primary">{{ $method->method_name }}</div>
                                            <div class="small text-muted" style="font-size:0.7em">
                                                {{ $method->account_type }}
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center text-muted">
                                        <small>No online payment methods available. Please contact office.</small>
                                    </div>
                                @endforelse
                            </div>

                            <div id="paymentInfo" class="alert alert-info d-none">
                                <small class="d-block fw-bold">Send Money to:</small>
                                <strong id="displayNumber" class="fs-5"></strong>
                                <small id="displayType" class="d-block text-muted"></small>
                                <small id="displayInstruction" class="d-block text-danger mt-1"></small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Your Wallet Number</label>
                                <input type="text" name="phone" class="form-control" placeholder="01XXXXXXXXX" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Transaction ID / PIN</label>
                                <input type="password" name="transaction_id" class="form-control"
                                    placeholder="Enter PIN/TrxID to simulate" required>
                                <div class="form-text text-danger">* This is a simulation. Enter any random text.</div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Pay Now</button>
                            <a href="{{ url()->previous() }}"
                                class="btn btn-link text-muted w-100 mt-2 text-decoration-none">Cancel Payment</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function selectGateway(gateway, number, type, instruction) {
            document.getElementById('selectedGateway').value = gateway;
            document.querySelectorAll('.gateway-card').forEach(c => c.classList.remove('selected'));
            event.currentTarget.classList.add('selected');

            // Show Info
            document.getElementById('paymentInfo').classList.remove('d-none');
            document.getElementById('displayNumber').innerText = number;
            document.getElementById('displayType').innerText = '(' + type + ')';
            document.getElementById('displayInstruction').innerText = instruction ? instruction : '';
        }
    </script>
</body>

</html>