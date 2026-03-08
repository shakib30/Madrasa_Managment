@extends('layouts.admin') {{-- Use the admin layout --}}

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between mb-3 no-print"> {{-- Added no-print class --}}
            <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> ইনভয়েস
                তালিকায় ফিরে যান</a>
            <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> প্রিন্ট করুন</button>
        </div>

        <div class="card shadow-sm border-0" id="invoice-printable-area">
            <div class="card-body p-4 p-md-5 invoice-body">
                {{-- Professional Header --}}
                <div class="row align-items-center mb-4 border-bottom pb-3 header-section">
                    <div class="col-sm-7 d-flex align-items-center gap-3">
                        @if(!empty($settings['site_logo']))
                            <img src="{{ asset('storage/' . $settings['site_logo']) }}" alt="Logo"
                                class="invoice-logo">
                        @else
                            <div class="bg-primary text-white p-2 rounded logo-placeholder">
                                {{ substr($settings['site_name'] ?? 'M', 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <h2 class="fw-bold mb-0 text-primary site-name">{{ $settings['site_name'] ?? 'মাদ্রাসা ম্যানেজমেন্ট' }}
                            </h2>
                            <p class="text-muted small mb-0 contact-info">
                                {{ $settings['address'] ?? 'আপনার মাদ্রাসার ঠিকানা' }}<br>
                                ইমেইল: {{ $settings['email'] ?? 'info@school.com' }} |
                                ফোন: {{ $settings['phone'] ?? '01XXXXXXXXX' }}
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-5 text-sm-end mt-2 mt-sm-0">
                        <h1 class="h2 fw-bold text-uppercase text-secondary mb-0">ইনভয়েস</h1>
                        <div class="text-muted small">
                            <strong>নং:</strong> <span class="text-dark">{{ $invoice->invoice_number }}</span><br>
                            <strong>তারিখ:</strong> <span
                                class="text-dark">{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d-m-Y') }}</span><br>
                            <strong>মাস:</strong> <span class="text-dark">{{ $invoice->month }},
                                {{ $invoice->year }}</span>
                        </div>
                    </div>
                </div>

                {{-- Student Details --}}
                <div class="row mb-4 student-section">
                    <div class="col-12">
                        <div class="bg-light p-2 px-3 rounded border-start border-4 border-primary">
                            <h6 class="fw-bold mb-2"><i class="bi bi-person-fill"></i> ছাত্রের বিবরণ (Student Details)</h6>
                            <div class="row small">
                                <div class="col-4">
                                    <span class="text-muted text-uppercase" style="font-size: 0.7rem;">নাম (Name)</span><br>
                                    <span class="fw-bold">{{ $invoice->student->name }}</span>
                                </div>
                                <div class="col-4">
                                    <span class="text-muted text-uppercase" style="font-size: 0.7rem;">রোল (Roll No)</span><br>
                                    <span class="fw-bold">{{ $invoice->student->roll_no }}</span>
                                </div>
                                <div class="col-4">
                                    <span class="text-muted text-uppercase" style="font-size: 0.7rem;">শ্রেণি (Class)</span><br>
                                    <span class="fw-bold">{{ $invoice->student->academicClass->name ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Invoice Items Table --}}
                <div class="table-responsive mb-4 table-section">
                    <table class="table table-sm table-hover align-middle border">
                        <thead class="bg-light">
                            <tr class="text-uppercase x-small fw-bold">
                                <th class="text-center py-2" style="width: 50px;">#</th>
                                <th class="py-2">ফির ধরন (Fee Category)</th>
                                <th class="text-end py-2 px-3" style="width: 150px;">টাকা (Amount)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoice->items as $key => $item)
                                <tr>
                                    <td class="text-center py-2">{{ $key + 1 }}</td>
                                    <td class="py-2">{{ $item->feeCategory->name ?? 'Scholarship Adjustment' }}</td>
                                    <td class="text-end py-2 px-3 fw-bold">{{ number_format($item->amount, 2) }} ৳</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-top-2 border-primary">
                            <tr>
                                <td colspan="2" class="text-end py-2 fw-bold bg-light">সর্বমোট (Total)</td>
                                <td class="text-end py-2 px-3 fw-bold bg-light">
                                    {{ number_format($invoice->total_amount, 2) }} ৳</td>
                            </tr>
                            <tr>
                                <td colspan="2" class="text-end py-1 text-success fw-bold small">পরিশোধিত (Paid)</td>
                                <td class="text-end py-1 px-3 text-success fw-bold small">
                                    {{ number_format($invoice->paid_amount, 2) }} ৳</td>
                            </tr>
                            @if($invoice->due_amount > 0)
                                <tr>
                                    <td colspan="2" class="text-end py-1 text-danger fw-bold small">বকেয়া (Due)</td>
                                    <td class="text-end py-1 px-3 text-danger fw-bold small">
                                        {{ number_format($invoice->due_amount, 2) }} ৳</td>
                                </tr>
                            @else
                                <tr>
                                    <td colspan="2" class="text-end py-1 text-success fw-bold small"><i
                                            class="bi bi-check-circle-fill"></i> FULL PAID</td>
                                    <td class="text-end py-1 px-3 text-success fw-bold small">0.00 ৳</td>
                                </tr>
                            @endif
                        </tfoot>
                    </table>
                </div>

                {{-- Signature Section --}}
                <div class="row mt-4 pt-3 signature-section">
                    <div class="col-6 text-center">
                        <div class="signature-box" style="border-top: 1px solid #333; width: 140px; margin: 0 auto; padding-top: 5px;">
                            <p class="fw-bold mb-0 small">গ্রাহকের স্বাক্ষর</p>
                            <p class="text-muted" style="font-size: 0.7rem;">(Receiver Signature)</p>
                        </div>
                    </div>
                    <div class="col-6 text-center">
                        <div class="signature-box" style="width: 180px; margin: 0 auto;">
                            @if(!empty($settings['principal_signature']))
                                <img src="{{ asset('storage/' . $settings['principal_signature']) }}" alt="Signature"
                                    style="max-height: 40px; margin-bottom: 2px;">
                            @endif
                            <div style="border-top: 1px solid #333; padding-top: 5px;">
                                <p class="fw-bold mb-0 small">অধ্যক্ষ / পরিচালক</p>
                                <p class="text-muted" style="font-size: 0.7rem;">(Principal / Director)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4 no-print pt-3 border-top">
                    <p class="text-muted small mb-0">এটি একটি কম্পিউটার জেনারেটেড ইনভয়েস। ধন্যবাদ!</p>
                </div>
            </div>
        </div>
    </div>

    <style>
        .x-small { font-size: 0.75rem; }
        .invoice-logo { max-height: 60px; width: auto; }
        .logo-placeholder { width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 1.5rem; }

        @media print {
            @page {
                size: A4;
                margin: 1cm;
            }
            body * {
                visibility: hidden;
                background-color: #fff !important;
            }
            #invoice-printable-area, #invoice-printable-area * {
                visibility: visible;
            }
            #invoice-printable-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                border: none !important;
                box-shadow: none !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .invoice-body {
                padding: 0 !important;
            }
            .no-print {
                display: none !important;
            }
            .card {
                border: none !important;
            }
            .bg-light {
                background-color: #f8f9fa !important;
                -webkit-print-color-adjust: exact;
            }
            .text-primary { color: #0d6efd !important; }
            .text-success { color: #198754 !important; }
            .text-danger { color: #dc3545 !important; }
            .border-primary { border-color: #0d6efd !important; }

            /* Compact Print */
            .header-section { margin-bottom: 1.5rem !important; }
            .student-section { margin-bottom: 1.5rem !important; }
            .table-section { margin-bottom: 1.5rem !important; }
            .signature-section { margin-top: 2rem !important; }
            .site-name { font-size: 1.5rem !important; }
            .contact-info { font-size: 0.75rem !important; }
        }
    </style>
@endsection