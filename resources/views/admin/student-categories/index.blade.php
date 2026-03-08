@extends('layouts.admin')

@section('title', 'ছাত্র ক্যাটাগরি')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 text-primary"><i class="bi bi-tags-fill me-2"></i>ছাত্র ক্যাটাগরি ব্যবস্থাপনা</h5>
                </div>
                
                <div class="card-body">
                    <!-- Add New Category Form -->
                    <form action="{{ route('admin.student-categories.store') }}" method="POST" class="row g-3 mb-4 align-items-end">
                        @csrf
                        <div class="col-md-9">
                            <label for="name" class="form-label fw-bold">নতুন ক্যাটাগরি নাম</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="উদাহরণ: এতিম / আবাসিক / অনাবাসিক" required>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-plus-circle me-1"></i> যোগ করুন
                            </button>
                        </div>
                    </form>

                    <hr class="text-muted">

                    <!-- Categories List -->
                    <h6 class="fw-bold mb-3 text-secondary">বর্তমান তালিকা</h6>
                    
                    @if($categories->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle border">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 10%">#</th>
                                    <th>ক্যাটাগরির নাম</th>
                                    <th style="width: 20%" class="text-end">অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $key => $category)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td class="fw-medium">{{ $category->name }}</td>
                                    <td class="text-end">
                                        <form action="{{ route('admin.student-categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিত এই ক্যাটাগরি মুছে ফেলতে চান?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i> ডিলিট
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                        <div class="alert alert-info text-center">
                            কোনো ক্যাটাগরি পাওয়া যায়নি। উপরে নতুন ক্যাটাগরি যোগ করুন।
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection