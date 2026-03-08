<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Progress Report Card - {{ $student->name }}</title>
    <style>
        /* A4 Size Print Setup */
        @page { size: A4; margin: 15mm; }
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            margin: 0; padding: 0;
            background: #fff;
            color: #222;
        }

        /* Border & Layout wrapper */
        .report-wrapper {
            position: relative;
            padding: 20px;
            border: 4px double #1a3c5a;
            min-height: 98%;
            margin: auto;
            max-width: 900px;
            overflow: hidden;
            background-color: white; /* Ensures watermark doesn't blend with body gray in web view */
        }
        
        /* Watermark */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0.08;
            pointer-events: none;
            z-index: 0;
            width: 400px;
        }

        /* Content stays above watermark */
        .content-container { position: relative; z-index: 1; }

        /* Header */
        .header { text-align: center; border-bottom: 2px solid #1a3c5a; padding-bottom: 15px; margin-bottom: 20px; }
        .inst-logo { height: 80px; margin-bottom: 5px; }
        .inst-name { color: #1a3c5a; font-size: 28px; margin: 0; font-weight: bold; text-transform: uppercase; }
        .inst-address { font-size: 14px; color: #555; margin: 5px 0 10px 0; }
        .report-title-box {
            display: inline-block;
            background: #1a3c5a; color: #fff;
            padding: 8px 30px; border-radius: 20px;
            font-size: 18px; font-weight: bold; margin: 5px 0;
            text-transform: uppercase;
        }
        .exam-info { font-size: 16px; font-weight: bold; margin-top: 10px; color: #333; }

        /* Student Profile Grid */
        .profile-table { width: 100%; margin-bottom: 20px; table-layout: fixed; }
        .profile-table td { padding: 4px; font-size: 14px; }
        .profile-table .label { font-weight: bold; width: 35%; color: #1a3c5a; }
        .profile-table .val { width: 65%; border-bottom: 1px dotted #888; color: #000; }
        .profile-table .photo-cell { text-align: right; width: 120px; vertical-align: top; }
        .student-photo { width: 100px; height: 120px; border: 2px solid #ddd; object-fit: cover; }

        /* Marks Table */
        table.marks { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        table.marks th, table.marks td { border: 1px solid #1a3c5a; padding: 8px; text-align: center; }
        table.marks th { background: #eef2f5; color: #1a3c5a; font-weight: bold; }
        table.marks tr:nth-child(even) { background: #fdfdfd; }
        table.marks .text-left { text-align: left; padding-left: 10px; }
        
        /* Grades Coloring */
        .gp-fail { color: #d32f2f; font-weight: bold; }
        .gp-pass { font-weight: bold; }
        .total-row { background: #eef2f5 !important; font-weight: bold; font-size: 15px;}
        .final-result-box {
            margin-top: 10px; padding: 10px; 
            border: 2px dashed #1a3c5a; text-align: center;
            font-size: 18px; font-weight: bold; background: #f8fafc;
        }
        .text-fail { color: #d32f2f; }
        .text-pass { color: #2e7d32; }

        /* Footer Grid (Grading Scale, Remarks, Signatures) */
        .footer-grid { display: flex; justify-content: space-between; margin-top: 25px; gap: 20px; font-size: 13px; }
        
        .grading-scale { width: 30%; }
        .grading-scale table { width: 100%; border-collapse: collapse; font-size: 11px; text-align: center; }
        .grading-scale th, .grading-scale td { border: 1px solid #1a3c5a; padding: 3px; }
        .grading-scale th { background: #eef2f5; color: #1a3c5a; }

        .remarks-box { width: 35%; border: 1px solid #1a3c5a; padding: 10px; border-radius: 4px; min-height: 120px; }
        .remarks-title { font-weight: bold; color: #1a3c5a; margin-bottom: 5px; border-bottom: 1px solid #ddd; padding-bottom: 4px;}
        .signature-area { display: flex; justify-content: space-between; margin-top: 80px; text-align: center; }
        .sig-block { width: 30%; }
        .sig-line { border-top: 1px solid #222; padding-top: 5px; font-size: 14px; font-weight: bold; color: #1a3c5a; }
        
        .no-print { text-align: center; margin-bottom: 20px; padding-top: 20px; }
        
        @media print {
            body { background: white; margin: 0; padding: 0; }
            .report-wrapper { border: 4px double #1a3c5a; margin: 0; padding: 15px; box-shadow: none; max-width: 100%; min-height: 100vh;}
            .no-print { display: none; }
            /* Keep background colors on print */
            * { -webkit-print-color-adjust: exact !important; color-adjust: exact !important; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" style="padding:10px 30px;background:#1a3c5a;color:white;border:none;border-radius:5px;cursor:pointer;font-size:16px;">
            🖨️ Print Report Card
        </button>
        <button onclick="window.close()" style="padding:10px 30px;background:#e74c3c;color:white;border:none;border-radius:5px;cursor:pointer;font-size:16px; margin-left:10px;">
            Close
        </button>
    </div>

    <div class="report-wrapper">
        <!-- Watermark -->
        @if($settings['site_logo'] ?? '')
            <img src="{{ asset('storage/' . $settings['site_logo']) }}" class="watermark" alt="Watermark">
        @endif

        <div class="content-container">
            <!-- Header -->
            <div class="header">
                @if($settings['site_logo'] ?? '')
                    <img src="{{ asset('storage/' . $settings['site_logo']) }}" class="inst-logo" alt="Logo">
                @endif
                <h1 class="inst-name">{{ $settings['site_name'] ?? 'Madrasa Management System' }}</h1>
                <p class="inst-address">{{ $settings['address'] ?? 'Madrasa Address, City, Country' }}</p>
                <div class="report-title-box">Academic Progress Report</div>
                <div class="exam-info">
                    Examination: {{ $exam->name ?? 'N/A' }} | Academic Year: {{ $exam->academic_year ?? 'N/A' }}
                </div>
            </div>

            <!-- Student Profile Overview -->
            <table class="profile-table">
                <tr>
                    <td>
                        <table style="width: 100%;">
                            <tr>
                                <td class="label">Student's Name</td>
                                <td class="val"><strong>{{ $student->name }}</strong></td>
                            </tr>
                            <tr>
                                <td class="label">Registration ID</td>
                                <td class="val">{{ $student->registration_id }}</td>
                            </tr>
                            <tr>
                                <td class="label">Father's Name</td>
                                <td class="val">{{ $student->father_name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td class="label">Mother's Name</td>
                                <td class="val">{{ $student->mother_name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td class="label">Date of Birth</td>
                                <td class="val">{{ optional($student->date_of_birth)->format('d-m-Y') ?? 'N/A' }}</td>
                            </tr>
                        </table>
                    </td>
                    <td>
                        <table style="width: 100%;">
                            <tr>
                                <td class="label">Class</td>
                                <td class="val"><strong>{{ $student->academicClass->name ?? 'N/A' }}</strong></td>
                            </tr>
                            <tr>
                                <td class="label">Section / Group</td>
                                <td class="val">{{ $student->section->name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td class="label">Class Roll No</td>
                                <td class="val"><strong>{{ $student->roll_no }}</strong></td>
                            </tr>
                            <tr>
                                <td class="label">Blood Group</td>
                                <td class="val">{{ $student->blood_group ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td class="label">Attendance</td>
                                <td class="val">{{ $presentDays }} / {{ $totalDays }} Days ({{ $totalDays > 0 ? number_format(($presentDays / $totalDays) * 100, 1) : 0 }}%)</td>
                            </tr>
                        </table>
                    </td>
                    <td class="photo-cell">
                        @if($student->photo)
                            <img src="{{ asset('storage/' . $student->photo) }}" class="student-photo" alt="Photo">
                        @else
                            <div class="student-photo" style="display:flex;align-items:center;justify-content:center;color:#aaa;background:#f9f9f9;font-size:12px;">No Photo</div>
                        @endif
                    </td>
                </tr>
            </table>

            <!-- Marks and Grading Logic -->
            @php 
                $totalFullMarks = 0;
                $totalObtainedMarks = 0;
                $totalGradePoints = 0;
                $subjectCount = 0;
                $hasFailed = false;

                function getGradeAndPoint($obtained, $full) {
                    $pct = $full > 0 ? ($obtained / $full) * 100 : 0;
                    if ($pct >= 80) return ['grade' => 'A+', 'point' => 5.00];
                    if ($pct >= 70) return ['grade' => 'A', 'point' => 4.00];
                    if ($pct >= 60) return ['grade' => 'A-', 'point' => 3.50];
                    if ($pct >= 50) return ['grade' => 'B', 'point' => 3.00];
                    if ($pct >= 40) return ['grade' => 'C', 'point' => 2.00];
                    if ($pct >= 33) return ['grade' => 'D', 'point' => 1.00];
                    return ['grade' => 'F', 'point' => 0.00];
                }
            @endphp
            <table class="marks">
                <thead>
                    <tr>
                        <th>Subject Code</th>
                        <th class="text-left">Name of Subject</th>
                        <th>Full Marks</th>
                        <th>Marks Obtained</th>
                        <th>Letter Grade</th>
                        <th>Grade Point (GP)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($marks as $mark)
                        @php
                            $full = $mark->full_mark ?? 100;
                            $obtained = $mark->obtained_mark ?? 0;
                            
                            $totalFullMarks += $full;
                            $totalObtainedMarks += $obtained;
                            $subjectCount++;
                            
                            $res = getGradeAndPoint($obtained, $full);
                            $totalGradePoints += $res['point'];
                            
                            if ($res['grade'] === 'F') { $hasFailed = true; }
                        @endphp
                        <tr>
                            <td>{{ str_pad($mark->subject->id ?? 0, 3, '0', STR_PAD_LEFT) }}</td>
                            <td class="text-left">{{ $mark->subject->name ?? 'N/A' }}</td>
                            <td>{{ $full }}</td>
                            <td>{{ $obtained }}</td>
                            <td class="gp-{{ $res['grade'] === 'F' ? 'fail' : 'pass' }}">{{ $res['grade'] }}</td>
                            <td class="gp-{{ $res['grade'] === 'F' ? 'fail' : 'pass' }}">{{ number_format($res['point'], 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 20px; color: #777;">No marks data available for this examination.</td>
                        </tr>
                    @endforelse
                    
                    @if($marks->count() > 0)
                        <tr class="total-row">
                            <td colspan="2" class="text-right" style="text-align: right; padding-right:15px;">TOTAL</td>
                            <td>{{ $totalFullMarks }}</td>
                            <td>{{ $totalObtainedMarks }}</td>
                            <td colspan="2"></td>
                        </tr>
                    @endif
                </tbody>
            </table>

            <!-- GPA Calculation & Results Box -->
            @if($marks->count() > 0)
                @php
                    $finalGPA = 0.00;
                    $finalGrade = 'F';
                    $status = 'FAILED';

                    if (!$hasFailed && $subjectCount > 0) {
                        $finalGPA = $totalGradePoints / $subjectCount;
                        $resFinal = getGradeAndPoint($finalGPA * 20, 100); // Inverse map GPA logic roughly (4.0 * 20 = 80 = A)
                        // Precise GPA to Grade mapping
                        if ($finalGPA >= 5.00) $finalGrade = 'A+';
                        elseif ($finalGPA >= 4.00) $finalGrade = 'A';
                        elseif ($finalGPA >= 3.50) $finalGrade = 'A-';
                        elseif ($finalGPA >= 3.00) $finalGrade = 'B';
                        elseif ($finalGPA >= 2.00) $finalGrade = 'C';
                        elseif ($finalGPA >= 1.00) $finalGrade = 'D';
                        $status = 'PASSED';
                    }
                @endphp
                <div class="final-result-box">
                    Overall Result Status: <span class="{{ $status == 'PASSED' ? 'text-pass' : 'text-fail' }}">{{ $status }}</span>
                    &nbsp;&nbsp; | &nbsp;&nbsp;
                    Grade Point Average (GPA): <span class="{{ $status == 'PASSED' ? 'text-pass' : 'text-fail' }}">{{ number_format($finalGPA, 2) }}</span>
                    &nbsp;&nbsp; | &nbsp;&nbsp;
                    Letter Grade: <span class="{{ $status == 'PASSED' ? 'text-pass' : 'text-fail' }}">{{ $finalGrade }}</span>
                </div>
            @endif

            <!-- Lower Grid Sections -->
            <div class="footer-grid">
                <!-- Grading System Info -->
                <div class="grading-scale">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="3">Grading System</th>
                            </tr>
                            <tr>
                                <th>Class Interval (%)</th>
                                <th>Letter Grade</th>
                                <th>Grade Point</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>80 - 100</td><td>A+</td><td>5.00</td></tr>
                            <tr><td>70 - 79</td><td>A</td><td>4.00</td></tr>
                            <tr><td>60 - 69</td><td>A-</td><td>3.50</td></tr>
                            <tr><td>50 - 59</td><td>B</td><td>3.00</td></tr>
                            <tr><td>40 - 49</td><td>C</td><td>2.00</td></tr>
                            <tr><td>33 - 39</td><td>D</td><td>1.00</td></tr>
                            <tr><td>00 - 32</td><td>F</td><td>0.00</td></tr>
                        </tbody>
                    </table>
                </div>

                <!-- Conduct/Behavior -->
                <div class="grading-scale" style="width: 25%;">
                    <table>
                        <thead>
                            <tr><th colspan="2">Co-curricular & Behavior</th></tr>
                        </thead>
                        <tbody style="text-align:left;">
                            <tr><td style="padding-left:10px;">Discipline</td><td></td></tr>
                            <tr><td style="padding-left:10px;">Punctuality</td><td></td></tr>
                            <tr><td style="padding-left:10px;">Cleanliness</td><td></td></tr>
                            <tr><td style="padding-left:10px;">Sports</td><td></td></tr>
                            <tr><td style="padding-left:10px;">Cultural</td><td></td></tr>
                            <tr><td colspan="2" style="font-size:9px; color:#555; text-align:center;">Evaluation: Ex / V.G / G / F / P</td></tr>
                        </tbody>
                    </table>
                </div>

                <!-- Teacher Remarks -->
                <div class="remarks-box">
                    <div class="remarks-title">Principal's / Teacher's Remarks:</div>
                    <!-- Empty space intentionally left for physical handwriting -->
                </div>
            </div>

            <!-- Signatures -->
            <div class="signature-area">
                <div class="sig-block">
                    <div class="sig-line">Class Teacher / Guide</div>
                </div>
                <div class="sig-block">
                    <div class="sig-line">Controller of Exam</div>
                </div>
                <div class="sig-block">
                    @if($settings['principal_signature'] ?? '')
                        <img src="{{ asset('storage/' . $settings['principal_signature']) }}" height="45" style="margin-bottom: -10px;">
                    @else
                        <div style="height: 35px;"></div>
                    @endif
                    <div class="sig-line">Principal / Superintendent</div>
                </div>
            </div>

            <div style="text-align:right; margin-top:20px; font-size:10px; color:#888;">
                Date of Issue: {{ now()->format('d M, Y') }} | System Generated Report
            </div>
        </div>
    </div>
</body>
</html>