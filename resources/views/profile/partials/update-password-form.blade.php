<section>
    <div class="alert alert-light border mb-4">
        <small class="text-muted"><i class="bi bi-shield-check"></i> আপনার অ্যাকাউন্ট নিরাপদ রাখতে একটি শক্তিশালী
            পাসওয়ার্ড ব্যবহার করুন।</small>
    </div>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="mb-3">
            <label for="current_password" class="form-label fw-bold">বর্তমান পাসওয়ার্ড</label>
            <input type="password" name="current_password" id="current_password" class="form-control"
                autocomplete="current-password">
            @if($errors->updatePassword->has('current_password'))
                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('current_password') }}</div>
            @endif
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-bold">নতুন পাসওয়ার্ড</label>
            <input type="password" name="password" id="password" class="form-control" autocomplete="new-password">
            @if($errors->updatePassword->has('password'))
                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('password') }}</div>
            @endif
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label fw-bold">পাসওয়ার্ড নিশ্চিত করুন</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control"
                autocomplete="new-password">
            @if($errors->updatePassword->has('password_confirmation'))
                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('password_confirmation') }}</div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-danger px-4">
                <i class="bi bi-key"></i> পাসওয়ার্ড পরিবর্তন করুন
            </button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                    class="mb-0 text-success fw-bold small">
                    <i class="bi bi-check-circle-fill"></i> পাসওয়ার্ড পরিবর্তন হয়েছে
                </p>
            @endif
        </div>
    </form>
</section>