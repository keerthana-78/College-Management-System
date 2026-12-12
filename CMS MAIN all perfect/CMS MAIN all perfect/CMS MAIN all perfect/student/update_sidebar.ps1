$files = @(
    "student_attendence\student_attendence.html",
    "student_change_password\student_change_password.html",
    "student_dashboard\student_dashboard.html",
    "student_fees\student_fees.html",
    "student_result\student_result.html",
    "student_timetable\student_timetable.html"
)

$replacement = "Change Password
                </a>
                <a href=`"../student_leave_request/student_leave_request.html`" class=`"nav-link`">
                    <svg width=`"20`" height=`"20`" viewBox=`"0 0 24 24`" fill=`"none`" stroke=`"currentColor`" stroke-width=`"2`"
                        stroke-linecap=`"round`" stroke-linejoin=`"round`">
                        <path d=`"M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z`"></path>
                        <polyline points=`"14 2 14 8 20 8`"></polyline>
                        <line x1=`"16`" y1=`"13`" x2=`"8`" y2=`"13`"></line>
                        <line x1=`"16`" y1=`"17`" x2=`"8`" y2=`"17`"></line>
                        <polyline points=`"10 9 9 9 8 9`"></polyline>
                    </svg>
                    Leave Request
                </a>
                <a href=`"../student_complaint/student_complaint.html`" class=`"nav-link`">
                    <svg width=`"20`" height=`"20`" viewBox=`"0 0 24 24`" fill=`"none`" stroke=`"currentColor`" stroke-width=`"2`"
                        stroke-linecap=`"round`" stroke-linejoin=`"round`">
                        <path d=`"M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z`"></path>
                        <line x1=`"12`" y1=`"9`" x2=`"12`" y2=`"13`"></line>
                        <line x1=`"12`" y1=`"17`" x2=`"12.01`" y2=`"17`"></line>
                    </svg>
                    Complaint
                </a>"

foreach ($f in $files) {
    if (Test-Path $f) {
        $content = [IO.File]::ReadAllText((Resolve-Path $f))
        $content = $content -replace '(?s)Change Password\s*</a>', $replacement
        [IO.File]::WriteAllText((Resolve-Path $f), $content)
        Write-Output "Updated $f"
    } else {
        Write-Output "File not found: $f"
    }
}
