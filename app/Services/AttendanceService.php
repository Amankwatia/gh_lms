<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\StudentProfile;
use App\Models\SchoolClass;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * AttendanceService - Handles attendance tracking and reporting
 */
class AttendanceService
{
    /**
     * Record attendance for multiple students.
     */
    public function recordBulkAttendance(
        int $classId,
        Carbon $date,
        array $attendanceData,
        int $recordedBy
    ): void {
        foreach ($attendanceData as $studentId => $status) {
            Attendance::updateOrCreate(
                [
                    'class_id' => $classId,
                    'student_id' => $studentId,
                    'date' => $date,
                ],
                [
                    'status' => $status,
                    'recorded_by' => $recordedBy,
                ]
            );
        }
    }

    /**
     * Get attendance for a class on a specific date.
     */
    public function getClassAttendance(int $classId, Carbon $date): Collection
    {
        return Attendance::with('student.user')
            ->where('class_id', $classId)
            ->whereDate('date', $date)
            ->get();
    }

    /**
     * Get attendance summary for a student.
     */
    public function getStudentAttendanceSummary(
        int $studentId,
        ?Carbon $startDate = null,
        ?Carbon $endDate = null
    ): array {
        $query = Attendance::where('student_id', $studentId);

        if ($startDate && $endDate) {
            $query->whereBetween('date', [$startDate, $endDate]);
        }

        $attendances = $query->get();
        $total = $attendances->count();

        if ($total === 0) {
            return [
                'total_days' => 0,
                'present' => 0,
                'absent' => 0,
                'late' => 0,
                'excused' => 0,
                'attendance_rate' => 0,
            ];
        }

        $present = $attendances->where('status', Attendance::STATUS_PRESENT)->count();
        $late = $attendances->where('status', Attendance::STATUS_LATE)->count();
        $absent = $attendances->where('status', Attendance::STATUS_ABSENT)->count();
        $excused = $attendances->where('status', Attendance::STATUS_EXCUSED)->count();

        // Present + Late counts as attended
        $attended = $present + $late;

        return [
            'total_days' => $total,
            'present' => $present,
            'late' => $late,
            'absent' => $absent,
            'excused' => $excused,
            'attendance_rate' => round(($attended / $total) * 100, 2),
        ];
    }

    /**
     * Get attendance summary for a class.
     */
    public function getClassAttendanceSummary(
        int $classId,
        ?Carbon $startDate = null,
        ?Carbon $endDate = null
    ): array {
        $students = StudentProfile::whereHas('classEnrollments', function ($query) use ($classId) {
            $query->where('class_id', $classId)->active()->currentYear();
        })->with('user')->get();

        $results = [];

        foreach ($students as $student) {
            $query = Attendance::where('student_id', $student->id)
                ->where('class_id', $classId);

            if ($startDate && $endDate) {
                $query->whereBetween('date', [$startDate, $endDate]);
            }

            $attendances = $query->get();
            $total = $attendances->count();

            $present = $attendances->where('status', Attendance::STATUS_PRESENT)->count();
            $late = $attendances->where('status', Attendance::STATUS_LATE)->count();
            $attended = $present + $late;

            $results[] = [
                'student_id' => $student->id,
                'student_name' => $student->user->full_name,
                'total_days' => $total,
                'present' => $present,
                'late' => $late,
                'absent' => $attendances->where('status', Attendance::STATUS_ABSENT)->count(),
                'excused' => $attendances->where('status', Attendance::STATUS_EXCUSED)->count(),
                'attendance_rate' => $total > 0 ? round(($attended / $total) * 100, 2) : 0,
            ];
        }

        return $results;
    }

    /**
     * Get daily attendance statistics for a class.
     */
    public function getDailyStatistics(int $classId, Carbon $date): array
    {
        $attendances = Attendance::where('class_id', $classId)
            ->whereDate('date', $date)
            ->get();

        $total = $attendances->count();

        return [
            'date' => $date->toDateString(),
            'total_students' => $total,
            'present' => $attendances->where('status', Attendance::STATUS_PRESENT)->count(),
            'absent' => $attendances->where('status', Attendance::STATUS_ABSENT)->count(),
            'late' => $attendances->where('status', Attendance::STATUS_LATE)->count(),
            'excused' => $attendances->where('status', Attendance::STATUS_EXCUSED)->count(),
        ];
    }

    /**
     * Get students with low attendance (below threshold).
     */
    public function getLowAttendanceStudents(
        int $classId,
        float $threshold = 75.0,
        ?Carbon $startDate = null,
        ?Carbon $endDate = null
    ): array {
        $summary = $this->getClassAttendanceSummary($classId, $startDate, $endDate);

        return array_filter($summary, function ($student) use ($threshold) {
            return $student['attendance_rate'] < $threshold;
        });
    }

    /**
     * Check if attendance has been recorded for a class on a date.
     */
    public function isAttendanceRecorded(int $classId, Carbon $date): bool
    {
        return Attendance::where('class_id', $classId)
            ->whereDate('date', $date)
            ->exists();
    }
}
