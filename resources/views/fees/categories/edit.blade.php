@extends('layouts.admin')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h2>ফির ধরন এডিট করুন</h2>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.fee-categories.update', $feeCategory->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            {{-- Fee Category Name --}}
                            <div class="mb-3">
                                <label for="name" class="form-label">ফির নাম <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="name" 
                                       id="name" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       value="{{ old('name', $feeCategory->name) }}" 
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Description --}}
                            <div class="mb-3">
                                <label for="description" class="form-label">বর্ণনা</label>
                                <textarea name="description" 
                                          id="description" 
                                          class="form-control" 
                                          rows="3">{{ old('description', $feeCategory->description) }}</textarea>
                            </div>

                            {{-- Status --}}
                            <div class="mb-3">
                                <label for="status" class="form-label">স্ট্যাটাস</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="1" {{ old('status', $feeCategory->status) == 1 ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ old('status', $feeCategory->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                            
                            <div class="d-flex justify-content-end">
                                <a href="{{ route('admin.fee-categories.index') }}" class="btn btn-secondary me-2">বাতিল</a>
                                <button type="submit" class="btn btn-primary">আপডেট করুন</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection