@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <h3 class="mb-4"><i class="bi bi-cash-stack"></i> ফি সংগ্রহ (Fee Collection)</h3>

        {{-- ফর্ম --}}
        <form action="{{ route('admin.fee-collection.store') }}" method="POST" id="feeForm">
            @csrf

            <div class="row">
                {{-- বাম পাশ: ছাত্র নির্বাচন এবং তথ্য --}}
                <div class="col-md-4">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">১. ছাত্র নির্বাচন করুন</div>
                        <div class="card-body">
                            {{-- স্টুডেন্ট সার্চ (Select2) --}}
                            <div class="mb-3">
                                <label class="form-label">ছাত্র খুঁজুন (নাম/রোল)</label>
                                <select name="student_id" id="student_id" class="form-select" required>
                                    <option value="">-- সার্চ করুন --</option>
                                </select>
                            </div>

                            {{-- স্টুডেন্ট ইনফো বক্স (AJAX এর পর দেখাবে) --}}
                            <div id="student_info" class="alert alert-info" style="display: none;">
                                <h5 id="st_name" class="fw-bold"></h5>
                                <p class="mb-1">আইডি: <span id="st_roll"></span></p>
                                <p class="mb-1">ক্লাস: <span id="st_class"></span></p>
                                <p class="mb-0">ক্যাটাগরি: <span id="st_category" class="badge bg-warning text-dark"></span>
                                </p>
                            </div>

                            {{-- Scholarship Alert --}}
                            <div id="scholarship_alert" class="alert alert-success border-success" style="display: none;">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">মাসের নাম</label>
                                <select name="month" class="form-select" required>
                                    <option value="{{ date('F') }}">{{ date('F') }}</option>
                                    @foreach(['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] as $m)
                                        <option value="{{ $m }}">{{ $m }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">বছর</label>
                                <input type="number" name="year" class="form-control" value="{{ date('Y') }}" required>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ডান পাশ: ফি এবং পেমেন্ট --}}
                <div class="col-md-8">
                    <div class="card shadow-sm">
                        <div class="card-header bg-success text-white">২. ফি বিবরণ এবং পেমেন্ট</div>
                        <div class="card-body">

                            {{-- ফি লোডিং স্পিনার --}}
                            <div id="loading_fees" class="text-center py-4" style="display: none;">
                                <div class="spinner-border text-primary" role="status"></div>
                                <p class="mt-2">ফি লোড হচ্ছে...</p>
                            </div>

                            {{-- ফি টেবিল --}}
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle" id="fee_table">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ফি-এর নাম (Head)</th>
                                            <th width="150" class="text-end">টাকার পরিমাণ</th>
                                            <th width="50" class="text-center">নিব?</th>
                                        </tr>
                                    </thead>
                                    <tbody id="fee_list_body">
                                        <tr>
                                            <td colspan="3" class="text-center text-muted py-4">
                                                প্রথমে বাম পাশ থেকে ছাত্র নির্বাচন করুন।
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot class="table-light fw-bold">
                                        <tr>
                                            <td class="text-end">সর্বমোট (Total):</td>
                                            <td class="text-end" id="grand_total">0.00</td>
                                            <td></td>
                                        </tr>
                                        <tr id="discount_row" class="text-success" style="display: none;">
                                            <td class="text-end">মাইনাস (বৃত্তি):</td>
                                            <td class="text-end" id="discount_amount">0.00</td>
                                            <td></td>
                                        </tr>
                                        <tr id="net_payable_row" class="bg-light text-primary" style="display: none;">
                                            <td class="text-end">পরিশোধ করতে হবে (Net):</td>
                                            <td class="text-end fs-5" id="net_payable">0.00</td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            {{-- পেমেন্ট ইনপুট --}}
                            <div class="row mt-4 p-3 bg-light rounded mx-1">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">জমা দেওয়া হচ্ছে (Paid Amount):</label>
                                    <div class="input-group">
                                        <span class="input-group-text">৳</span>
                                        <input type="number" name="paid_amount" id="paid_amount"
                                            class="form-control fs-4 fw-bold text-success" step="0.01" required>
                                    </div>
                                    <small class="text-muted">বকেয়া থাকলে সিস্টেমে থেকে যাবে।</small>
                                </div>
                                <div class="col-md-6 text-end align-self-center">
                                    <button type="submit" class="btn btn-primary btn-lg px-5 shadow">
                                        <i class="bi bi-check-circle"></i> পেমেন্ট নিশ্চিত করুন
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            // ১. Select2 ইনিশিয়ালাইজ করা (AJAX সার্চ সহ)
            $('#student_id').select2({
                theme: "bootstrap-5",
                placeholder: 'নাম বা রোল দিয়ে খুঁজুন',
                allowClear: true,
                ajax: {
                    url: "{{ route('api.search-students') }}", // আপনার তৈরি করা API রুট
                    dataType: 'json',
                    delay: 250,
                    data: function (params) { return { q: params.term }; },
                    processResults: function (data) {
                        return {
                            results: $.map(data, function (item) {
                                return { id: item.id, text: item.name + ' (' + item.roll_no + ')' }
                            })
                        };
                    },
                }
            });

            // ২. ছাত্র সিলেক্ট করলে ফি লোড করা
            $('#student_id').on('change', function () {
                var studentId = $(this).val();

                if (!studentId) {
                    $('#student_info').hide();
                    $('#fee_list_body').html('<tr><td colspan="3" class="text-center text-muted">ছাত্র নির্বাচন করুন।</td></tr>');
                    updateTotal();
                    return;
                }

                // লোডিং দেখানো
                $('#loading_fees').show();
                $('#fee_table').hide();

                $.ajax({
                    url: "{{ url('/api/get-student-fees') }}/" + studentId,
                    type: 'GET',
                    success: function (response) {
                        $('#loading_fees').hide();
                        $('#fee_table').show();

                        // ক. ছাত্রের তথ্য দেখানো
                        var st = response.student;
                        $('#st_name').text(st.name);
                        $('#st_roll').text(st.roll_no);
                        $('#st_class').text(st.academic_class ? st.academic_class.name : 'N/A');
                        $('#st_category').text(st.category_name);
                        $('#student_info').fadeIn();

                        // --- Scholarship Alert Logic ---
                        var scholarship = response.scholarship;
                        window.currentScholarship = scholarship; // Store globally for calculation

                        if (scholarship) {
                            var schMsg = `<strong><i class="bi bi-gift-fill"></i> এই ছাত্রের বৃত্তি চালু আছে!</strong><br>`;
                            if (scholarship.discount_percent > 0) {
                                schMsg += `• ${scholarship.discount_percent}% ছাড় দেওয়া হবে।<br>`;
                            }
                            if (scholarship.discount_amount > 0) {
                                schMsg += `• ${scholarship.discount_amount} টাকা ফিক্সড ছাড়।<br>`;
                            }
                            schMsg += `<small class="text-muted">ফান্ড: ${scholarship.fund_name}</small>`;

                            $('#scholarship_alert').html(schMsg).fadeIn();
                        } else {
                            $('#scholarship_alert').hide();
                            window.currentScholarship = null;
                        }

                        // খ. ফি তালিকা জেনারেট করা
                        var feeHtml = '';
                        var total = 0;

                        if (response.fees.length > 0) {
                            $.each(response.fees, function (key, fee) {
                                var amount = parseFloat(fee.amount);

                                // টাকার অংক ০ হলে দেখাব না (লিল্লাহ বা ফ্রী হলে)
                                if (amount > 0) {
                                    total += amount;
                                    feeHtml += `
                                            <tr>
                                                <td>
                                                    ${fee.fee_category.name}
                                                    <input type="hidden" name="items[${key}][fee_category_id]" value="${fee.fee_category_id}">
                                                </td>
                                                <td>
                                                    <input type="number" name="items[${key}][amount]" class="form-control text-end fee-amount" value="${amount}" step="0.01">
                                                </td>
                                                <td class="text-center">
                                                    <input type="checkbox" class="form-check-input fee-check" checked>
                                                </td>
                                            </tr>
                                        `;
                                }
                            });
                        } else {
                            feeHtml = '<tr><td colspan="3" class="text-center text-danger">এই ক্যাটাগরির জন্য কোনো ফি সেট করা নেই।</td></tr>';
                        }

                        $('#fee_list_body').html(feeHtml);

                        // টোটাল এবং পেমেন্ট ফিল্ড আপডেট
                        updateTotal();
                    },
                    error: function () {
                        alert('ফি লোড করতে সমস্যা হয়েছে।');
                        $('#loading_fees').hide();
                    }
                });
            });

            // ৩. টোটাল ক্যালকুলেশন লজিক
            $(document).on('input change', '.fee-amount, .fee-check', function () {
                updateTotal();
            });

            function updateTotal() {
                var total = 0;
                $('.fee-amount').each(function () {
                    var row = $(this).closest('tr');
                    // চেক করা থাকলে এবং ভ্যালু থাকলে যোগ হবে
                    if (row.find('.fee-check').is(':checked')) {
                        var val = parseFloat($(this).val());
                        if (!isNaN(val)) total += val;
                    }
                });

                // Scholarship Calculation
                var discount = 0;
                if (window.currentScholarship) {
                    if (window.currentScholarship.discount_percent > 0) {
                        discount += (total * (window.currentScholarship.discount_percent / 100));
                    }
                    if (window.currentScholarship.discount_amount > 0) {
                        discount += parseFloat(window.currentScholarship.discount_amount);
                    }
                    // Limit discount to total
                    if (discount > total) discount = total;
                }

                var netPayable = total - discount;

                // UI Update for Discount
                if (discount > 0) {
                    $('#discount_row').show();
                    $('#discount_amount').text('- ' + discount.toFixed(2));
                    $('#net_payable_row').show();
                    $('#net_payable').text(netPayable.toFixed(2));

                    // Visual indication on Paid Amount input
                    $('#paid_amount').val(netPayable.toFixed(2));
                } else {
                    $('#discount_row').hide();
                    $('#net_payable_row').hide();
                    $('#paid_amount').val(total.toFixed(2));
                }

                $('#grand_total').text(total.toFixed(2));
            }

            // ৪. URL এ ছাত্র আইডি থাকলে অটো সিলেক্ট (প্রোফাইল পেজ থেকে আসলে)
            var urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('student_id')) {
                var stId = urlParams.get('student_id');
                // ম্যানুয়ালি অপশন অ্যাড করে ট্রিগার করা (যেহেতু Ajax Select2)
                // এখানে নাম পাওয়া যাবে না, তাই সরাসরি আইডি দিয়ে কল করছি
                var option = new Option("Selected Student", stId, true, true);
                $('#student_id').append(option).trigger('change');
            }
        });
    </script>
@endpush