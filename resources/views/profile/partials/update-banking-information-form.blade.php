<section>
    <div class="alert alert-light border mb-4">
        <small class="text-muted"><i class="bi bi-wallet2"></i> আপনার বেতন এবং অন্যান্য সুবিধা পাওয়ার জন্য সঠিক ব্যাংকিং
            তথ্য প্রদান করুন।</small>
    </div>

    <form method="post" action="{{ route('profile.banking.update') }}">
        @csrf
        @method('patch')

        <div class="row g-4">
            {{-- Bank Information --}}
            <div class="col-md-6 border-end">
                <h6 class="align-items-center d-flex fw-bold mb-3 text-secondary border-bottom pb-2">
                    <i class="bi bi-bank2 me-2"></i> ব্যাংক অ্যাকাউন্ট
                </h6>

                <div class="mb-3">
                    <label for="bank_name" class="form-label">ব্যাংকের নাম (Bank Name)</label>
                    <input type="text" id="bank_name" name="bank_name" class="form-control"
                        value="{{ old('bank_name', $user->staff->bank_name ?? '') }}"
                        placeholder="e.g. Islami Bank Bangladesh Ltd.">
                    @error('bank_name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="bank_branch" class="form-label">ব্রাঞ্চের নাম (Branch Name)</label>
                    <input type="text" id="bank_branch" name="bank_branch" class="form-control"
                        value="{{ old('bank_branch', $user->staff->bank_branch ?? '') }}"
                        placeholder="e.g. Motijheel Branch">
                    @error('bank_branch')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="bank_account_no" class="form-label">অ্যাকাউন্ট নম্বর (A/C No)</label>
                    <input type="text" id="bank_account_no" name="bank_account_no" class="form-control font-monospace"
                        value="{{ old('bank_account_no', $user->staff->bank_account_no ?? '') }}"
                        placeholder="2050XXXXXXXXX">
                    @error('bank_account_no')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="bank_account_name" class="form-label">অ্যাকাউন্ট নাম (A/C Holder Name)</label>
                    <input type="text" id="bank_account_name" name="bank_account_name" class="form-control"
                        value="{{ old('bank_account_name', $user->staff->bank_account_name ?? '') }}"
                        placeholder="Full Name as per Bank">
                    @error('bank_account_name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Mobile Banking Information --}}
            <div class="col-md-6">
                <h6 class="align-items-center d-flex fw-bold mb-3 text-secondary border-bottom pb-2">
                    <i class="bi bi-phone me-2"></i> মোবাইল ব্যাংকিং (MFS)
                </h6>

                <div class="mb-3">
                    <label for="mobile_banking_provider" class="form-label">সেবাদাতা (Provider)</label>
                    <select id="mobile_banking_provider" name="mobile_banking_provider" class="form-select">
                        <option value="">নির্বাচন করুন</option>
                        @foreach(['bKash', 'Nagad', 'Rocket', 'Upay', 'Tap', 'SureCash'] as $provider)
                            <option value="{{ $provider }}" {{ (old('mobile_banking_provider', $user->staff->mobile_banking_provider ?? '') == $provider) ? 'selected' : '' }}>
                                {{ $provider }}
                            </option>
                        @endforeach
                    </select>
                    @error('mobile_banking_provider')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="mobile_banking_number" class="form-label">মোবাইল নম্বর</label>
                    <input type="text" id="mobile_banking_number" name="mobile_banking_number"
                        class="form-control font-monospace"
                        value="{{ old('mobile_banking_number', $user->staff->mobile_banking_number ?? '') }}"
                        placeholder="017xxxxxxxx">
                    @error('mobile_banking_number')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-3 mt-4">
            <button type="submit" class="btn btn-success px-4 bg-gradient">
                <i class="bi bi-save2"></i> ব্যাংকিং তথ্য সেভ করুন
            </button>

            @if (session('status') === 'banking-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="mb-0 text-success fw-bold small">
                    <i class="bi bi-check-circle-fill"></i> সফলভাবে সেভ হয়েছে
                </p>
            @endif
        </div>
    </form>
</section>