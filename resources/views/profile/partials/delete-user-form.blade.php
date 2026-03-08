<section>
    <div class="mb-3">
        <h6 class="fw-bold text-danger">সতর্কতা!</h6>
        <p class="small text-muted">একবার অ্যাকাউন্ট ডিলিট করলে আর ফিরে পাওয়া যাবে না। আপনার সকল তথ্য মুছে যাবে।</p>
    </div>

    <!-- Button trigger modal -->
    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
        <i class="bi bi-trash"></i> অ্যাকাউন্ট ডিলিট করুন
    </button>

    <!-- Modal -->
    <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title" id="deleteAccountModalLabel">আপনি কি নিশ্চিত?</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>আপনার অ্যাকাউন্ট ডিলিট করার জন্য পাসওয়ার্ড দিন। এই অ্যাকশনটি রিভার্স করা যাবে না।</p>

                        <div class="mb-3">
                            <label for="password" class="form-label visually-hidden">পাসওয়ার্ড</label>
                            <input type="password" name="password" id="password" class="form-control"
                                placeholder="আপনার পাসওয়ার্ড লিখুন" required>
                            @if($errors->userDeletion->has('password'))
                                <div class="text-danger small mt-1">{{ $errors->userDeletion->first('password') }}</div>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">বাতিল</button>
                        <button type="submit" class="btn btn-danger">হ্যাঁ, ডিলিট করুন</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>