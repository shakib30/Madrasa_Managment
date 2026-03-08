@extends('layouts.admin')
@section('content')
    <div class="container-fluid">
        <h4 class="mb-4"><i class="bi bi-file-earmark-text text-primary"></i> সার্টিফিকেট জেনারেশন</h4>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <form action="{{ route('admin.certificates.generate') }}" method="POST" target="_blank">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">ছাত্র রেজিস্ট্রেশন আইডি *</label>
                                <input type="text" name="registration_id" class="form-control" required
                                    placeholder="ছাত্রের রেজিস্ট্রেশন আইডি নম্বর">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">সার্টিফিকেটের ধরন *</label>
                                <select name="type" class="form-select" required>
                                    <option value="character">চরিত্র সনদ (Character Certificate)</option>
                                    <option value="transfer">ছাড়পত্র (Transfer Certificate)</option>
                                    <option value="experience">অভিজ্ঞতা সনদ (স্টাফ)</option>
                                    <option value="appreciation">প্রশংসাপত্র</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-printer"></i> সার্টিফিকেট
                                তৈরি করুন</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-light border-0">
                    <div class="card-body">
                        <h5 class="text-primary"><i class="bi bi-info-circle"></i> নির্দেশনা</h5>
                        <ul class="mb-0">
                            <li><strong>চরিত্র সনদ:</strong> ছাত্রের চরিত্র ও আচরণ সম্পর্কে সনদ</li>
                            <li><strong>ছাড়পত্র:</strong> মাদ্রাসা ত্যাগের সময় প্রদেয়</li>
                            <li><strong>অভিজ্ঞতা সনদ:</strong> কর্মচারী/শিক্ষকের জন্য</li>
                            <li><strong>প্রশংসাপত্র:</strong> বিশেষ কৃতিত্বের জন্য</li>
                        </ul>
                        <hr>
                        <p class="text-muted small mb-0"><i class="bi bi-gear"></i> সেটিংস থেকে মাদ্রাসার নাম, লোগো ও
                            অধ্যক্ষের স্বাক্ষর সেট করুন।</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection