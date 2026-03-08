@extends('layouts.admin')

@section('content')

    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            .card {
                border: none !important;
                shadow: none !important;
            }

            /* Salary Slip Print Style */
            .salary-slip {
                display: block !important;
                page-break-after: always;
            }
        }

        .salary-slip {
            display: none;
        }

        /* Normal view te hide thakbe */
    </style>

    <div class="container-fluid no-print">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3><i class="bi bi-person-lines-fill"></i> শিক্ষক-কর্মচারী বেতন (Payroll)</h3>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#paySalaryModal">
                <i class="bi bi-cash"></i> বেতন প্রদান করুন
            </button>
        </div>

        {{-- Filter Section --}}
        <div class="card mb-4 border-0 shadow-sm bg-light">
            <div class="card-body">
                <form action="{{ route('admin.finance.salary.index') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label fw-bold">মাস</label>
                            <select name="month" class="form-select">
                                <option value="">সব মাস</option>
                                @foreach(['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] as $m)
                                    <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>{{ $m }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold">বছর</label>
                            <select name="year" class="form-select">
                                <option value="">সব বছর</option>
                                @foreach(range(date('Y'), 2020) as $y)
                                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-dark w-100"><i class="bi bi-filter"></i> ফিল্টার</button>
                        </div>
                        {{-- Total Summary --}}
                        <div class="col-md-3 text-end">
                            <div class="p-2 bg-white rounded border">
                                <small class="text-muted">মোট প্রদত্ত বেতন</small>
                                <h4 class="mb-0 text-primary">{{ number_format($salaries->sum('amount'), 2) }}</h4>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Salary List Table --}}
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover table-bordered mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>তারিখ</th>
                            <th>নাম ও পদবী</th>
                            <th>বেতনের মাস</th>
                            <th>বিবরণ</th>
                            <th class="text-end">টাকা</th>
                            <th class="text-center">স্লিপ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($salaries as $salary)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($salary->payment_date)->format('d M, Y') }}</td>
                                <td>
                                    <span class="fw-bold">{{ $salary->staff->user->name ?? 'N/A' }}</span>
                                    <br><small class="text-muted">{{ $salary->staff->designation ?? '' }}</small>
                                </td>
                                <td><span class="badge bg-info text-dark">{{ $salary->month }}, {{ $salary->year }}</span></td>
                                <td><small>{{ $salary->note ?? '-' }}</small></td>
                                <td class="text-end fw-bold">{{ number_format($salary->amount, 2) }}</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-secondary"
                                        onclick="printSlip({{ $salary->id }})">
                                        <i class="bi bi-receipt"></i> প্রিন্ট
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center p-5 text-muted">কোনো বেতনের তথ্য পাওয়া যায়নি।</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                {{ $salaries->withQueryString()->links() }}
            </div>
        </div>
    </div>

    {{-- PAY SALARY MODAL --}}
    <div class="modal fade no-print" id="paySalaryModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.finance.salary.store') }}" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">বেতন প্রদান করুন</h5><button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>স্টাফ নির্বাচন করুন</label>
                            <select name="staff_id" id="staff_select" class="form-select" required>
                                <option value="">-- নির্বাচন করুন --</option>
                                @foreach($staffs as $staff)
                                    {{-- ডাটা এট্রিবিউটে বেসিক স্যালারি এবং ব্যাংকিং তথ্য রাখা হচ্ছে --}}
                                    <option value="{{ $staff->id }}" data-salary="{{ $staff->basic_salary }}"
                                        data-bank-name="{{ $staff->bank_name }}"
                                        data-bank-account-no="{{ $staff->bank_account_no }}"
                                        data-bank-branch="{{ $staff->bank_branch }}"
                                        data-mobile-provider="{{ $staff->mobile_banking_provider }}"
                                        data-mobile-number="{{ $staff->mobile_banking_number }}">
                                        {{ $staff->user->name }} ({{ $staff->designation }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Banking Info Display (Dynamically populated) --}}
                        <div id="banking_info_display" class="alert alert-info d-none mb-3 p-2">
                            <h6 class="alert-heading fw-bold mb-1"><i class="bi bi-bank"></i> ব্যাংকিং তথ্য:</h6>
                            <div id="bank_details_content" class="small mb-1"></div>
                            <div id="mobile_banking_content" class="small"></div>
                        </div>

                        <div class="row">
                            <div class="col-6 mb-3">
                                <label>মাস</label>
                                <select name="month" class="form-select" required>
                                    <option value="{{ date('F') }}">{{ date('F') }}</option>
                                    @foreach(['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] as $m)
                                        <option value="{{ $m }}">{{ $m }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-6 mb-3">
                                <label>বছর</label>
                                <input type="number" name="year" class="form-control" value="{{ date('Y') }}" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label>পেমেন্ট মেথড</label>
                                <select name="payment_mode" class="form-select">
                                    <option value="Cash">নগদ (Cash)</option>
                                    <option value="Bank Transfer">ব্যাংক ট্রান্সফার</option>
                                    <option value="Mobile Banking">মোবাইল ব্যাংকিং</option>
                                    <option value="Cheque">চেক (Cheque)</option>
                                </select>
                            </div>
                            <div class="col-6 mb-3">
                                <label>টাকার পরিমাণ</label>
                                <input type="number" name="amount" id="amount_input"
                                    class="form-control fw-bold text-success" step="0.01" required>
                            </div>
                        </div>
                        <div class="mb-1 text-end">
                            <small class="text-muted">মূল বেতন অটোমেটিক আসবে, আপনি পরিবর্তন করতে পারেন।</small>
                        </div>

                        <div class="mb-3">
                            <label>তারিখ</label>
                            <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label>নোট (Optional)</label>
                            <input type="text" name="note" class="form-control" placeholder="যেমন: বোনাস ৫০০ টাকা সহ">
                        </div>
                    </div>
                    <div class="modal-footer"><button type="submit" class="btn btn-success w-100">পেমেন্ট সম্পন্ন
                            করুন</button></div>
                </div>
            </form>
        </div>
    </div>

    {{-- HIDDEN SALARY SLIPS FOR PRINTING --}}
    <div id="printableArea">
        @foreach($salaries as $salary)
            <div class="salary-slip border-0 p-0 mb-4" id="slip-{{ $salary->id }}" style="font-family: 'Hind Siliguri', sans-serif;">
                <div class="marksheet-content" style="background: white; padding: 20mm; border-radius: 8px; box-shadow: 0 0 20px rgba(0,0,0,0.1); border: 1px solid #ddd; position: relative; overflow: hidden; min-height: 290mm;">
                    
                    {{-- Watermark --}}
                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%) rotate(-30deg); width: 400px; height: 400px; background-image: url('{{ \App\Models\Setting::get('site_logo') ? asset('storage/'.\App\Models\Setting::get('site_logo')) : "" }}'); background-repeat: no-repeat; background-position: center; background-size: contain; opacity: 0.04; z-index: 0;"></div>

                    {{-- Header --}}
                    <div style="display: flex; align-items: center; border-bottom: 2px solid #1a5c2f; padding-bottom: 15px; margin-bottom: 30px; position: relative; z-index: 1;">
                        <div style="width: 80px; height: 80px; margin-right: 20px;">
                            @if(\App\Models\Setting::get('site_logo'))
                                <img src="{{ asset('storage/'.\App\Models\Setting::get('site_logo')) }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                            @else
                                <div style="width: 100%; height: 100%; background: #eee; border-radius: 5px; display: flex; align-items: center; justify-content: center; font-size: 10px;">LOGO</div>
                            @endif
                        </div>
                        <div style="flex-grow: 1; text-align: center;">
                            <div style="font-size: 28px; font-weight: 700; color: #1a5c2f; line-height: 1.2; margin-bottom: 5px;">{{ \App\Models\Setting::get('site_name', 'মাদরাসা ম্যানেজমেন্ট সিস্টেম') }}</div>
                            <div style="font-size: 14px; color: #555;">{{ \App\Models\Setting::get('address', 'ঢাকা, বাংলাদেশ') }}</div>
                            <div style="font-size: 13px; margin-top: 3px;">ফোন: {{ \App\Models\Setting::get('phone', 'N/A') }} | ইমেইল: {{ \App\Models\Setting::get('email', 'N/A') }}</div>
                        </div>
                        <div style="width: 80px;"></div> {{-- Balance --}}
                    </div>

                    <div style="text-align: center; margin-bottom: 40px; position: relative; z-index: 1;">
                        <h2 style="display: inline-block; border-bottom: 2px solid #333; padding-bottom: 5px; font-size: 22px; color: #333; text-transform: uppercase;">বেতন রশিদ (Payslip)</h2>
                        <div style="font-weight: 500; font-size: 16px; margin-top: 5px;">{{ $salary->month }}, {{ $salary->year }}</div>
                    </div>

                    {{-- Info Table --}}
                    <div style="position: relative; z-index: 1; margin-bottom: 40px;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 15px;">
                            <tr>
                                <td style="padding: 10px; border: 1px solid #ddd; width: 30%; background: #f8f9fa; font-weight: 600;">রশিদ নং</td>
                                <td style="padding: 10px; border: 1px solid #ddd; font-weight: 700;">SL-{{ $salary->id }}</td>
                            </tr>
                            <tr>
                                <td style="padding: 10px; border: 1px solid #ddd; background: #f8f9fa; font-weight: 600;">শিক্ষক/কর্মচারীর নাম</td>
                                <td style="padding: 10px; border: 1px solid #ddd; font-size: 17px; font-weight: 600;">{{ $salary->staff->user->name }}</td>
                            </tr>
                            <tr>
                                <td style="padding: 10px; border: 1px solid #ddd; background: #f8f9fa; font-weight: 600;">পদবী</td>
                                <td style="padding: 10px; border: 1px solid #ddd;">{{ $salary->staff->designation }}</td>
                            </tr>
                            <tr>
                                <td style="padding: 10px; border: 1px solid #ddd; background: #f8f9fa; font-weight: 600;">প্রদানের তারিখ</td>
                                <td style="padding: 10px; border: 1px solid #ddd;">{{ \Carbon\Carbon::parse($salary->payment_date)->format('d M, Y') }} @if($salary->payment_mode) ({{ $salary->payment_mode }}) @endif</td>
                            </tr>
                            <tr>
                                <td style="padding: 10px; border: 1px solid #ddd; background: #f8f9fa; font-weight: 600;">বিবরণ</td>
                                <td style="padding: 10px; border: 1px solid #ddd;">{{ $salary->note ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td style="padding: 15px; border: 1px solid #1a5c2f; background: #e8f5e9; font-weight: 700; font-size: 18px;">মোট পরিশোধিত টাকা</td>
                                <td style="padding: 15px; border: 1px solid #1a5c2f; text-align: right; background: #e8f5e9; font-weight: 800; font-size: 20px; color: #1a5c2f;">{{ number_format($salary->amount, 2) }} /-</td>
                            </tr>
                        </table>
                    </div>

                    {{-- Footer/Signatures --}}
                    <div style="display: flex; justify-content: space-between; margin-top: 80px; position: relative; z-index: 1;">
                        <div style="text-align: center; width: 200px;">
                            <div style="height: 60px;"></div>
                            <div style="border-top: 1px solid #333; padding-top: 8px; font-weight: 600; font-size: 14px;">অ্যাকাউন্ট্যান্ট স্বাক্ষর</div>
                        </div>
                        <div style="text-align: center; width: 200px;">
                            <div style="height: 60px;"></div>
                            <div style="border-top: 1px solid #333; padding-top: 8px; font-weight: 600; font-size: 14px;">গ্রহীতার স্বাক্ষর</div>
                        </div>
                        <div style="text-align: center; width: 200px;">
                            @if(\App\Models\Setting::get('principal_signature'))
                                <img src="{{ asset('storage/'.\App\Models\Setting::get('principal_signature')) }}" style="height: 60px; max-width: 150px; object-fit: contain; margin-bottom: 5px;">
                            @else
                                <div style="height: 60px;"></div>
                            @endif
                            <div style="border-top: 1px solid #333; padding-top: 8px; font-weight: 600; font-size: 14px;">প্রিন্সিপাল/মুহতামিম</div>
                        </div>
                    </div>

                    <div style="text-align: center; font-size: 11px; color: #777; margin-top: 50px;">
                        সিস্টেম জেনারেটেড বেতন রশিদ, কোনো ধরনের ঘষামজা গ্রহণযোগ্য নয়।
                    </div>
                </div>
            </div>
        @endforeach
    </div>

@endsection

@push('scripts')
    <script>
        // অটোমেটিক বেসিক স্যালারি এবং ব্যাংকিং তথ্য লোড করার স্ক্রিপ্ট
        document.getElementById('staff_select').addEventListener('change', function () {
            var selectedOption = this.options[this.selectedIndex];

            // 1. Basic Salary
            var salary = selectedOption.getAttribute('data-salary');
            document.getElementById('amount_input').value = salary ? salary : '';

            // 2. Banking Information Display
            var bankName = selectedOption.getAttribute('data-bank-name');
            var bankAccount = selectedOption.getAttribute('data-bank-account-no');
            var bankBranch = selectedOption.getAttribute('data-bank-branch');
            var mobileProvider = selectedOption.getAttribute('data-mobile-provider');
            var mobileNumber = selectedOption.getAttribute('data-mobile-number');

            var infoDiv = document.getElementById('banking_info_display');
            var bankContent = document.getElementById('bank_details_content');
            var mobileContent = document.getElementById('mobile_banking_content');

            var hasBank = bankName || bankAccount;
            var hasMobile = mobileProvider || mobileNumber;

            if (hasBank || hasMobile) {
                infoDiv.classList.remove('d-none');

                if (hasBank) {
                    bankContent.innerHTML = `<strong>Bank:</strong> ${bankName || '-'} | <strong>A/C:</strong> ${bankAccount || '-'} <br> <span class="text-muted">(${bankBranch || 'No Branch Info'})</span>`;
                } else {
                    bankContent.innerHTML = '';
                }

                if (hasMobile) {
                    mobileContent.innerHTML = `<strong>Mobile:</strong> ${mobileProvider || '-'} : ${mobileNumber || '-'}`;
                } else {
                    mobileContent.innerHTML = '';
                }
            } else {
                infoDiv.classList.add('d-none');
                bankContent.innerHTML = '';
                mobileContent.innerHTML = '';
            }
        });

        // স্পেসিফিক স্লিপ প্রিন্ট করার স্ক্রিপ্ট
        function printSlip(id) {
            var printContents = document.getElementById('slip-' + id).innerHTML;
            var originalContents = document.body.innerHTML;

            // বডি ক্লিয়ার করে শুধু স্লিপটি দেখানো
            document.body.innerHTML = `
                <div style="padding: 0; margin: 0;">
                    ${printContents}
                </div>
            `;

            window.print();
            
            // রিলোড করে আগের অবস্থায় ফিরে আসা (ইভেন্ট লিসেনারগুলো পুনরায় চালু করার জন্য)
            location.reload();
        }
    </script>
@endpush