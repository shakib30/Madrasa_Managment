<div class="tab-pane fade" id="discipline" role="tabpanel">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="text-primary mb-0">আচরণ ও শৃঙ্খলা রেকর্ড</h5>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>তারিখ</th>
                    <th>ধরন</th>
                    <th>শিরোনাম</th>
                    <th>বিবরণ</th>
                    <th>পদক্ষেপ</th>
                    <th>রেকর্ড করেছেন</th>
                </tr>
            </thead>
            <tbody>
                @forelse($disciplineRecords as $record)
                    @php
                        $badgeClass = match ($record->type) {
                            'reward' => 'success',
                            'warning' => 'warning',
                            'punishment' => 'danger',
                            default => 'secondary'
                        };
                        $typeText = match ($record->type) {
                            'reward' => 'পুরস্কার',
                            'warning' => 'সতর্কতা',
                            'punishment' => 'শাস্তি',
                            'note' => 'নোট',
                            default => ucfirst($record->type)
                        };
                    @endphp
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($record->date)->format('d M, Y') }}</td>
                        <td><span class="badge bg-{{ $badgeClass }}">{{ $typeText }}</span></td>
                        <td class="fw-bold">{{ $record->title }}</td>
                        <td>{{ $record->description }}</td>
                        <td>{{ $record->action_taken ?? '-' }}</td>
                        <td>{{ $record->recorder->name ?? 'Admin' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">কোনো রেকর্ড পাওয়া যায়নি</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>