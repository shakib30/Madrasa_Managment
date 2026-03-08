@extends('layouts.admin')

@section('title', 'পেমেন্ট মেথড')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">নতুন মেথড যোগ করুন</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.payment-methods.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">মেথড নাম</label>
                                <select name="method_name" class="form-select" required>
                                    <option value="Bkash">বিকাশ (Bkash)</option>
                                    <option value="Rocket">রকেট (Rocket)</option>
                                    <option value="Nagad">নগদ (Nagad)</option>
                                    <option value="Bank">ব্যাংক (Bank)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">অ্যাকাউন্ট নম্বর</label>
                                <input type="text" name="account_number" class="form-control" placeholder="017..." required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">অ্যাকাউন্ট টাইপ</label>
                                <select name="account_type" class="form-select" required>
                                    <option value="Personal">পার্সোনাল</option>
                                    <option value="Agent">এজেন্ট</option>
                                    <option value="Merchant">মার্চেন্ট</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Assign To (ব্যবহার এর ক্ষেত্র)</label>
                                <select name="assign_to" class="form-select" required>
                                    <option value="All">All (সব ক্ষেত্রে)</option>
                                    <option value="Admission">Admission (ভর্তি)</option>
                                    <option value="Donation">Donation (দান)</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">নির্দেশনা (Instruction)</label>
                                <textarea name="instruction" class="form-control" rows="2"
                                    placeholder="Ex: Use Ref: Your Name"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">সংরক্ষণ করুন</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">পেমেন্ট মেথড তালিকা</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>মেথড</th>
                                    <th>নম্বর</th>
                                    <th>টাইপ</th>
                                    <th>Assign</th>
                                    <th>স্ট্যাটাস</th>
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($methods as $method)
                                <tr>
                                    <td>
                                        {{ $method->method_name }}
                                        @if($method->instruction)
                                            <div class="small text-muted" style="font-size:0.75em"><i class="bi bi-info-circle"></i> {{ Str::limit($method->instruction, 20) }}</div>
                                        @endif
                                    </td>
                                    <td>{{ $method->account_number }}</td>
                                    <td><span class="badge bg-info">{{ $method->account_type }}</span></td>
                                    <td><span class="badge bg-secondary">{{ $method->assign_to }}</span></td>
                                            <td>
                                                @if($method->is_active)
                                                    <span class="badge bg-success">সক্রিয়</span>
                                                @else
                                                    <span class="badge bg-danger">নিষ্ক্রিয়</span>
                                                @endif
                                            </td>
                                            <td>
                                                <form action="{{ route('admin.payment-methods.toggle', $method->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    <button
                                                        class="btn btn-sm {{ $method->is_active ? 'btn-warning' : 'btn-success' }}">
                                                        {{ $method->is_active ? 'বন্ধ করুন' : 'চালু করুন' }}
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.payment-methods.destroy', $method->id) }}"
                                                    method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection