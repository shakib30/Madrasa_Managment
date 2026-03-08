<!DOCTYPE html>
<html lang="bn">

<head>
    @include('partials.public-head')
    <title>Donate Now - {{ $settings['site_name'] ?? 'Madrasa' }}</title>
</head>

<body style="background:var(--light); min-height:100vh;">
    @include('partials.public-navbar')

    <div class="page-header" style="padding:50px 0 40px;">
        <h1><i class="bi bi-heart-fill me-2"></i>Donate Now</h1>
        <p>Your donation supports the growth of this madrasa.</p>
    </div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card bg-white shadow-lg border-0 rounded-4">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <h4 class="fw-bold" style="color:var(--primary);">Online Donation Form</h4>
                            <p class="text-muted">Fill out the form below to submit your donation.</p>
                        </div>

                        @if(session('success'))
                            <div class="alert alert-success rounded-3 text-center">
                                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger rounded-3">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @php
                            $waEnabled = (($settings['donation_receipt_whatsapp_enabled'] ?? '1') !== '0');
                            $emailEnabled = (($settings['donation_receipt_email_enabled'] ?? '1') !== '0');
                            $smsEnabled = (($settings['donation_receipt_sms_enabled'] ?? '0') !== '0');
                            $defaultReceipt = $waEnabled ? 'whatsapp' : ($emailEnabled ? 'email' : ($smsEnabled ? 'sms' : ''));
                        @endphp

                        <form action="{{ route('donations.public.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Donor Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="donor_name" class="form-control form-control-lg" required
                                        value="{{ old('donor_name') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Phone Number <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="donor_phone" class="form-control form-control-lg" required
                                        value="{{ old('donor_phone') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Email / WhatsApp / Telegram <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="contact_info" class="form-control form-control-lg" required
                                        value="{{ old('contact_info') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Donation Category <span
                                            class="text-danger">*</span></label>
                                    <select name="category" class="form-select form-select-lg" required>
                                        <option value="">Select Category</option>
                                        @foreach(($fundSources ?? collect()) as $source)
                                            <option value="{{ $source->name }}" @selected(old('category') === $source->name)>
                                                {{ $source->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Amount <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text fw-bold">BDT</span>
                                        <input type="number" name="amount" class="form-control" required min="1"
                                            value="{{ old('amount') }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Payment Method <span
                                            class="text-danger">*</span></label>
                                    <select name="payment_method" id="publicPaymentMethod"
                                        class="form-select form-select-lg" required>
                                        <option value="">Select Method</option>
                                        @foreach(($paymentMethods ?? collect()) as $method)
                                            <option value="{{ strtolower($method->method_name) }}"
                                                @selected(old('payment_method') === strtolower($method->method_name))>
                                                {{ $method->method_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold" id="publicPaymentNumberLabel">Sender Number <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="payment_number" class="form-control form-control-lg"
                                        required value="{{ old('payment_number') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Transaction ID <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="transaction_id" class="form-control form-control-lg"
                                        required value="{{ old('transaction_id') }}">
                                </div>

                                <div class="col-12">
                                    <div class="card bg-light border-0 p-3 rounded-3 mt-2">
                                        <h6 class="fw-bold mb-2"><i class="bi bi-info-circle me-1"></i>Payment
                                            Instructions:</h6>
                                        <ul class="small mb-0 ps-3 text-muted">
                                            @foreach(($paymentMethods ?? collect()) as $method)
                                                <li>
                                                    {{ $method->method_name }}:
                                                    <strong>{{ $method->account_number }}</strong>
                                                    @if($method->account_type)
                                                        ({{ $method->account_type }})
                                                    @endif
                                                    @if($method->instruction)
                                                        <br><span
                                                            class="text-danger small ms-3">{{ $method->instruction }}</span>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>

                                <div class="col-12 mt-4">
                                    <label class="form-label fw-bold mb-2">Receipt Delivery</label>
                                    <div class="d-flex gap-3 p-3 border rounded-3 bg-light flex-wrap">
                                        @if($waEnabled)
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="receipt_via"
                                                    value="whatsapp" id="w_app" @checked(old('receipt_via', $defaultReceipt) === 'whatsapp')>
                                                <label class="form-check-label d-flex align-items-center" for="w_app">
                                                    <i class="bi bi-whatsapp text-success fs-5 me-2"></i> WhatsApp
                                                </label>
                                            </div>
                                        @endif
                                        @if($smsEnabled)
                                            <div class="form-check ms-0 ms-sm-4">
                                                <input class="form-check-input" type="radio" name="receipt_via" value="sms"
                                                    id="sms" @checked(old('receipt_via', $defaultReceipt) === 'sms')>
                                                <label class="form-check-label d-flex align-items-center" for="sms">
                                                    <i class="bi bi-chat-text text-info fs-5 me-2"></i> SMS
                                                </label>
                                            </div>
                                        @endif
                                        @if($emailEnabled)
                                            <div class="form-check ms-0 ms-sm-4">
                                                <input class="form-check-input" type="radio" name="receipt_via"
                                                    value="email" id="e_mail" @checked(old('receipt_via', $defaultReceipt) === 'email')>
                                                <label class="form-check-label d-flex align-items-center" for="e_mail">
                                                    <i class="bi bi-envelope text-danger fs-5 me-2"></i> Email
                                                </label>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-12 mt-4">
                                    <button type="submit"
                                        class="btn btn-primary w-100 fw-bold py-3 rounded-3 fs-5 shadow-sm">
                                        <i class="bi bi-heart-fill me-2"></i>Submit Donation
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const publicPaymentMethod = document.getElementById('publicPaymentMethod');
            const publicPaymentNumberLabel = document.getElementById('publicPaymentNumberLabel');

            if (publicPaymentMethod && publicPaymentNumberLabel) {
                publicPaymentMethod.addEventListener('change', function () {
                    const method = this.value.toLowerCase();
                    let labelText = 'Sender Number';
                    if (method.includes('bkash')) {
                        labelText = 'bKash Sender Number';
                    } else if (method.includes('nagad')) {
                        labelText = 'Nagad Sender Number';
                    } else if (method.includes('rocket')) {
                        labelText = 'Rocket Sender Number';
                    } else if (method.includes('bank')) {
                        labelText = 'Bank Account Number';
                    }
                    publicPaymentNumberLabel.innerHTML = labelText + ' <span class="text-danger">*</span>';
                });
            }
        });
    </script>
    @include('partials.public-footer')
</body>

</html>