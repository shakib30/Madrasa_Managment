@extends('layouts.admin')
@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><i class="bi bi-images text-primary"></i> গ্যালারি</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal"><i
                    class="bi bi-upload"></i> আপলোড</button>
        </div>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button"
        class="btn-close" data-bs-dismiss="alert"></button></div>@endif

        <div class="row g-3">
            @forelse($photos as $photo)
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="{{ asset('storage/' . $photo->image) }}" class="card-img-top"
                            style="height:200px;object-fit:cover;">
                        <div class="card-body py-2">
                            <h6 class="mb-1">{{ $photo->title }}</h6>
                            <small class="text-muted"><i class="bi bi-folder"></i> {{ $photo->album }}</small>
                            @if($photo->is_public)<span class="badge bg-success">পাবলিক</span>@else<span
                            class="badge bg-secondary">প্রাইভেট</span>@endif
                        </div>
                        <div class="card-footer bg-white border-0 py-2">
                            <form action="{{ route('admin.gallery.destroy', $photo->id) }}" method="POST">@csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger w-100"><i class="bi bi-trash"></i> মুছুন</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5"><i class="bi bi-images fs-1"></i>
                    <p>গ্যালারি খালি</p>
                </div>
            @endforelse
        </div>
        @if($photos->hasPages())
        <div class="mt-3">{{ $photos->links() }}</div>@endif
    </div>

    <div class="modal fade" id="uploadModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">@csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">ছবি আপলোড</h5><button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3"><label class="form-label">শিরোনাম *</label><input type="text" name="title"
                                class="form-control" required></div>
                        <div class="mb-3"><label class="form-label">অ্যালবাম</label><input type="text" name="album"
                                class="form-control" value="general" placeholder="যেমন: annual_program"></div>
                        <div class="mb-3"><label class="form-label">ছবি * (সর্বোচ্চ 5MB)</label><input type="file"
                                name="image" class="form-control" accept="image/*" required></div>
                        <div class="mb-3"><label class="form-label">বিবরণ</label><textarea name="description"
                                class="form-control" rows="2"></textarea></div>
                        <div class="form-check"><input type="checkbox" name="is_public" class="form-check-input" checked
                                id="isPublic"><label class="form-check-label" for="isPublic">পাবলিক ওয়েবসাইটে দেখান</label>
                        </div>
                    </div>
                    <div class="modal-footer"><button type="submit" class="btn btn-primary">আপলোড</button></div>
                </div>
            </form>
        </div>
    </div>
@endsection