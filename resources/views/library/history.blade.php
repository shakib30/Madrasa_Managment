@extends('layouts.admin')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0 text-gray-800">লাইব্রেরি রেকর্ড হিস্ট্রি</h1>
            <a href="{{ route('admin.library.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> ফিরে যান
            </a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header bg-white py-3">
                <form action="{{ route('admin.library.history') }}" method="GET">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label small">কিতাব বা ছাত্র খুঁজুন</label>
                            <input type="text" name="search" class="form-control form-control-sm"
                                placeholder="নাম, রোল বা আইডি..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">ক্লাস</label>
                            <select name="class_id" class="form-select form-select-sm">
                                <option value="">সকল ক্লাস</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                        {{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">সেকশন</label>
                            <select name="section_id" class="form-select form-select-sm">
                                <option value="">সকল সেকশন</option>
                                @foreach($sections as $section)
                                    <option value="{{ $section->id }}" {{ request('section_id') == $section->id ? 'selected' : '' }}>{{ $section->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small">স্ট্যাটাস</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="">সকল স্ট্যাটাস</option>
                                <option value="issued" {{ request('status') == 'issued' ? 'selected' : '' }}>ইস্যুকৃত</option>
                                <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>ফেরত দেওয়া
                                </option>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label class="form-label small">পেইজ রো</label>
                            <select name="per_page" class="form-select form-select-sm">
                                @foreach([10, 20, 30, 50, 100, 500, 1000] as $limit)
                                    <option value="{{ $limit }}" {{ request('per_page', 20) == $limit ? 'selected' : '' }}>
                                        {{ $limit }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <div class="d-flex gap-1">
                                <button type="submit" class="btn btn-sm btn-primary flex-grow-1"><i
                                        class="fas fa-search"></i> খুঁজুন</button>
                                <a href="{{ route('admin.library.history') }}" class="btn btn-sm btn-secondary"><i
                                        class="fas fa-undo"></i></a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>কিতাবের নাম</th>
                                <th>গ্রহীতা</th>
                                <th>ইস্যু তারিখ</th>
                                <th>ফেরত তারিখ (নির্ধারিত)</th>
                                <th>ফেরত তারিখ (বাস্তব)</th>
                                <th>স্ট্যাটাস</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($history as $issue)
                                <tr>
                                    <td>{{ $issue->book->title }}</td>
                                    <td>
                                        @if($issue->student)
                                            <div>{{ $issue->student->name }}</div>
                                            <small class="text-muted">ID: {{ $issue->student->registration_id }} | Roll:
                                                {{ $issue->student->roll_no }}</small>
                                            @if($issue->student->academicClass)
                                                <div class="small">{{ $issue->student->academicClass->name }}
                                                    {{ $issue->student->section ? '(' . $issue->student->section->name . ')' : '' }}</div>
                                            @endif
                                        @elseif($issue->user)
                                            {{ $issue->user->name }} (শিক্ষক/স্টাফ)
                                        @endif
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($issue->issue_date)->format('d M, Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($issue->return_date)->format('d M, Y') }}</td>
                                    <td>
                                        @if($issue->returned_at)
                                            {{ \Carbon\Carbon::parse($issue->returned_at)->format('d M, Y') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if($issue->status == 'issued')
                                            <span class="badge badge-warning">ইস্যুকৃত</span>
                                        @else
                                            <span class="badge badge-success">ফেরত দেওয়া</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">কোনো রেকর্ড পাওয়া যায়নি।</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($history->hasPages())
                    <div class="card-footer bg-white border-top-0 py-4 px-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                            <div class="text-muted small">
                                দেখানো হচ্ছে <strong>{{ $history->firstItem() ?? 0 }}</strong> থেকে
                                <strong>{{ $history->lastItem() ?? 0 }}</strong> সর্বমোট
                                <strong>{{ $history->total() }}</strong> টি রেকর্ডের মধ্যে।
                            </div>
                            <div>
                                {{ $history->appends(request()->query())->links('pagination::bootstrap-5') }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection