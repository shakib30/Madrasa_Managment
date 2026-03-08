@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="bi bi-calendar-week"></i> ক্লাস রুটিন</h3>
        <a href="{{ route('admin.routine.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> নতুন রুটিন যোগ করুন
        </a>
    </div>

    {{-- Filter --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-5">
                    <label class="form-label">ক্লাস নির্বাচন করুন</label>
                    <select name="class_id" class="form-select" onchange="this.form.submit()" required>
                        <option value="">নির্বাচন করুন</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ $selectedClass == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label">সেকশন (ঐচ্ছিক)</label>
                    <select name="section_id" class="form-select" onchange="this.form.submit()">
                        <option value="">সব সেকশন</option>
                        @foreach($sections as $section)
                            <option value="{{ $section->id }}" {{ $selectedSection == $section->id ? 'selected' : '' }}>
                                {{ $section->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    @if($selectedClass)
                        <label class="form-label">&nbsp;</label>
                        <a href="{{ route('admin.routine.print', ['class_id' => $selectedClass, 'section_id' => $selectedSection]) }}" 
                           class="btn btn-success w-100" target="_blank">
                            <i class="bi bi-printer"></i> প্রিন্ট
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    @if($selectedClass && count($routines) > 0)
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>দিন</th>
                                <th>পিরিয়ড</th>
                                <th>সময়</th>
                                <th>বিষয়</th>
                                <th>শিক্ষক</th>
                                <th>রুম</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $day)
                                @if(isset($routines[$day]))
                                    @foreach($routines[$day] as $routine)
                                        <tr>
                                            @if($loop->first)
                                                <td rowspan="{{ count($routines[$day]) }}" class="align-middle fw-bold">
                                                    {{ $day == 'Monday' ? 'সোমবার' : ($day == 'Tuesday' ? 'মঙ্গলবার' : ($day == 'Wednesday' ? 'বুধবার' : ($day == 'Thursday' ? 'বৃহস্পতিবার' : ($day == 'Friday' ? 'শুক্রবার' : 'শনিবার')))) }}
                                                </td>
                                            @endif
                                            <td>{{ $routine->period }}</td>
                                            <td>{{ date('h:i A', strtotime($routine->start_time)) }} - {{ date('h:i A', strtotime($routine->end_time)) }}</td>
                                            <td>{{ $routine->subject->name }}</td>
                                            <td>{{ $routine->teacher->name }}</td>
                                            <td>{{ $routine->room ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @elseif($selectedClass)
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> এই ক্লাসের জন্য কোনো রুটিন পাওয়া যায়নি।
        </div>
    @endif
</div>
@endsection
