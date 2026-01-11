<?php

use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'active'])->group(function () {

    // Dashboard (Role-based)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Announcements (All users)
    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/announcements/{announcement}', [AnnouncementController::class, 'show'])->name('announcements.show');
    Route::get('/api/announcements/latest', [AnnouncementController::class, 'latest'])->name('announcements.latest');
});

/*
|--------------------------------------------------------------------------
| Admin Routes (Super Admin & School Admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'active', 'role:super_admin,school_admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Users Management
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
        Route::post('users/{user}/toggle-status', [\App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])
            ->name('users.toggle-status');
        Route::post('users/{user}/reset-password', [\App\Http\Controllers\Admin\UserController::class, 'resetPassword'])
            ->name('users.reset-password');

        // Schools Management (Super Admin Only)
        Route::middleware('role:super_admin')->group(function () {
            Route::resource('schools', \App\Http\Controllers\Admin\SchoolController::class);
            Route::post('schools/{school}/toggle-status', [\App\Http\Controllers\Admin\SchoolController::class, 'toggleStatus'])
                ->name('schools.toggle-status');
        });

        // Academic Years Management
        Route::resource('academic-years', \App\Http\Controllers\Admin\AcademicYearController::class);
        Route::post('academic-years/{academicYear}/set-current', [\App\Http\Controllers\Admin\AcademicYearController::class, 'setCurrent'])
            ->name('academic-years.set-current');
        Route::post('terms/{term}/set-current', [\App\Http\Controllers\Admin\AcademicYearController::class, 'setCurrentTerm'])
            ->name('terms.set-current');

        // Classes Management
        Route::resource('classes', \App\Http\Controllers\Admin\ClassController::class);
        Route::get('classes/{class}/students', [\App\Http\Controllers\Admin\ClassController::class, 'students'])
            ->name('classes.students');
        Route::post('classes/{class}/students', [\App\Http\Controllers\Admin\ClassController::class, 'assignStudents'])
            ->name('classes.assign-students');
        Route::delete('classes/{class}/students/{student}', [\App\Http\Controllers\Admin\ClassController::class, 'removeStudent'])
            ->name('classes.remove-student');
        Route::get('classes/{class}/subjects', [\App\Http\Controllers\Admin\ClassController::class, 'subjects'])
            ->name('classes.subjects');
        Route::post('classes/{class}/subjects', [\App\Http\Controllers\Admin\ClassController::class, 'assignSubjects'])
            ->name('classes.assign-subjects');
        Route::delete('classes/{class}/subjects/{classSubject}', [\App\Http\Controllers\Admin\ClassController::class, 'removeSubject'])
            ->name('classes.remove-subject');

        // Subjects Management
        Route::resource('subjects', \App\Http\Controllers\Admin\SubjectController::class);
        Route::post('subjects/seed-core', [\App\Http\Controllers\Admin\SubjectController::class, 'seedCoreSubjects'])
            ->name('subjects.seed-core');

        // Announcements Management
        Route::resource('announcements', \App\Http\Controllers\Admin\AnnouncementController::class);
        Route::post('announcements/{announcement}/publish', [\App\Http\Controllers\Admin\AnnouncementController::class, 'publish'])
            ->name('announcements.publish');
        Route::post('announcements/{announcement}/unpublish', [\App\Http\Controllers\Admin\AnnouncementController::class, 'unpublish'])
            ->name('announcements.unpublish');
        Route::post('announcements/{announcement}/pin', [\App\Http\Controllers\Admin\AnnouncementController::class, 'pin'])
            ->name('announcements.pin');
        Route::post('announcements/{announcement}/unpin', [\App\Http\Controllers\Admin\AnnouncementController::class, 'unpin'])
            ->name('announcements.unpin');
    });

/*
|--------------------------------------------------------------------------
| Teacher Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'active', 'role:teacher'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {

        // Assignments
        Route::resource('assignments', \App\Http\Controllers\Teacher\AssignmentController::class);
        Route::post('assignments/{assignment}/submissions/{submission}/grade', [\App\Http\Controllers\Teacher\AssignmentController::class, 'gradeSubmission'])
            ->name('assignments.grade-submission');

        // Quizzes
        Route::resource('quizzes', \App\Http\Controllers\Teacher\QuizController::class);
        Route::post('quizzes/{quiz}/publish', [\App\Http\Controllers\Teacher\QuizController::class, 'publish'])
            ->name('quizzes.publish');
        Route::post('quizzes/{quiz}/unpublish', [\App\Http\Controllers\Teacher\QuizController::class, 'unpublish'])
            ->name('quizzes.unpublish');
        Route::get('quizzes/{quiz}/questions', [\App\Http\Controllers\Teacher\QuizController::class, 'questions'])
            ->name('quizzes.questions');
        Route::post('quizzes/{quiz}/questions', [\App\Http\Controllers\Teacher\QuizController::class, 'storeQuestion'])
            ->name('quizzes.questions.store');
        Route::put('quizzes/{quiz}/questions/{question}', [\App\Http\Controllers\Teacher\QuizController::class, 'updateQuestion'])
            ->name('quizzes.questions.update');
        Route::delete('quizzes/{quiz}/questions/{question}', [\App\Http\Controllers\Teacher\QuizController::class, 'destroyQuestion'])
            ->name('quizzes.questions.destroy');
        Route::get('quizzes/{quiz}/results', [\App\Http\Controllers\Teacher\QuizController::class, 'results'])
            ->name('quizzes.results');

        // Learning Materials
        Route::resource('materials', \App\Http\Controllers\Teacher\MaterialController::class);
        Route::get('materials/{material}/download', [\App\Http\Controllers\Teacher\MaterialController::class, 'download'])
            ->name('materials.download');
        Route::post('materials/{material}/publish', [\App\Http\Controllers\Teacher\MaterialController::class, 'publish'])
            ->name('materials.publish');
        Route::post('materials/{material}/unpublish', [\App\Http\Controllers\Teacher\MaterialController::class, 'unpublish'])
            ->name('materials.unpublish');

        // Attendance
        Route::get('attendance', [\App\Http\Controllers\Teacher\AttendanceController::class, 'index'])
            ->name('attendance.index');
        Route::post('attendance', [\App\Http\Controllers\Teacher\AttendanceController::class, 'store'])
            ->name('attendance.store');
        Route::get('attendance/report', [\App\Http\Controllers\Teacher\AttendanceController::class, 'report'])
            ->name('attendance.report');
        Route::get('attendance/student/{studentId}', [\App\Http\Controllers\Teacher\AttendanceController::class, 'studentReport'])
            ->name('attendance.student');
        Route::post('attendance/mark-all-present', [\App\Http\Controllers\Teacher\AttendanceController::class, 'markAllPresent'])
            ->name('attendance.mark-all-present');
        Route::get('attendance/export', [\App\Http\Controllers\Teacher\AttendanceController::class, 'export'])
            ->name('attendance.export');

        // Grades
        Route::get('grades', [\App\Http\Controllers\Teacher\GradeController::class, 'index'])
            ->name('grades.index');
        Route::post('grades', [\App\Http\Controllers\Teacher\GradeController::class, 'store'])
            ->name('grades.store');
        Route::get('grades/report', [\App\Http\Controllers\Teacher\GradeController::class, 'report'])
            ->name('grades.report');
        Route::get('grades/student/{studentId}', [\App\Http\Controllers\Teacher\GradeController::class, 'studentGrades'])
            ->name('grades.student');
        Route::get('grades/export', [\App\Http\Controllers\Teacher\GradeController::class, 'export'])
            ->name('grades.export');
    });

/*
|--------------------------------------------------------------------------
| Student Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'active', 'role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {

        // Assignments
        Route::get('assignments', [\App\Http\Controllers\Student\AssignmentController::class, 'index'])
            ->name('assignments.index');
        Route::get('assignments/{assignment}', [\App\Http\Controllers\Student\AssignmentController::class, 'show'])
            ->name('assignments.show');
        Route::post('assignments/{assignment}/submit', [\App\Http\Controllers\Student\AssignmentController::class, 'submit'])
            ->name('assignments.submit');
        Route::get('assignments/{assignment}/download', [\App\Http\Controllers\Student\AssignmentController::class, 'downloadAssignment'])
            ->name('assignments.download');
        Route::get('submissions/{submission}/download', [\App\Http\Controllers\Student\AssignmentController::class, 'downloadSubmission'])
            ->name('submissions.download');

        // Quizzes
        Route::get('quizzes', [\App\Http\Controllers\Student\QuizController::class, 'index'])
            ->name('quizzes.index');
        Route::get('quizzes/{quiz}', [\App\Http\Controllers\Student\QuizController::class, 'show'])
            ->name('quizzes.show');
        Route::post('quizzes/{quiz}/start', [\App\Http\Controllers\Student\QuizController::class, 'start'])
            ->name('quizzes.start');
        Route::get('quizzes/{quiz}/attempt/{attempt}', [\App\Http\Controllers\Student\QuizController::class, 'attempt'])
            ->name('quizzes.attempt');
        Route::post('quizzes/{quiz}/attempt/{attempt}/save', [\App\Http\Controllers\Student\QuizController::class, 'saveAnswer'])
            ->name('quizzes.save-answer');
        Route::post('quizzes/{quiz}/attempt/{attempt}/submit', [\App\Http\Controllers\Student\QuizController::class, 'submit'])
            ->name('quizzes.submit');
        Route::get('quizzes/{quiz}/attempt/{attempt}/result', [\App\Http\Controllers\Student\QuizController::class, 'result'])
            ->name('quizzes.result');

        // Learning Materials
        Route::get('materials', [\App\Http\Controllers\Student\MaterialController::class, 'index'])
            ->name('materials.index');
        Route::get('materials/{material}', [\App\Http\Controllers\Student\MaterialController::class, 'show'])
            ->name('materials.show');
        Route::get('materials/{material}/download', [\App\Http\Controllers\Student\MaterialController::class, 'download'])
            ->name('materials.download');
        Route::get('materials/{material}/stream', [\App\Http\Controllers\Student\MaterialController::class, 'stream'])
            ->name('materials.stream');

        // Grades
        Route::get('grades', [\App\Http\Controllers\Student\GradeController::class, 'index'])
            ->name('grades.index');
        Route::get('grades/term/{termId}', [\App\Http\Controllers\Student\GradeController::class, 'term'])
            ->name('grades.term');
        Route::get('grades/report-card/{termId}', [\App\Http\Controllers\Student\GradeController::class, 'reportCard'])
            ->name('grades.report-card');
        Route::get('grades/report-card/{termId}/download', [\App\Http\Controllers\Student\GradeController::class, 'downloadReportCard'])
            ->name('grades.report-card.download');
        Route::get('grades/progress', [\App\Http\Controllers\Student\GradeController::class, 'progress'])
            ->name('grades.progress');
    });

/*
|--------------------------------------------------------------------------
| Parent Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'active', 'role:parent'])
    ->prefix('parent')
    ->name('parent.')
    ->group(function () {

        // Dashboard
        Route::get('/', [\App\Http\Controllers\Parent\DashboardController::class, 'index'])
            ->name('dashboard');

        // Child Details
        Route::get('child/{student}', [\App\Http\Controllers\Parent\DashboardController::class, 'viewChild'])
            ->name('child');
        Route::get('child/{student}/grades', [\App\Http\Controllers\Parent\DashboardController::class, 'viewGrades'])
            ->name('child.grades');
        Route::get('child/{student}/report-card/{termId}', [\App\Http\Controllers\Parent\DashboardController::class, 'viewReportCard'])
            ->name('child.report-card');
        Route::get('child/{student}/attendance', [\App\Http\Controllers\Parent\DashboardController::class, 'viewAttendance'])
            ->name('child.attendance');
        Route::get('child/{student}/assignments', [\App\Http\Controllers\Parent\DashboardController::class, 'viewAssignments'])
            ->name('child.assignments');
        Route::get('child/{student}/quizzes', [\App\Http\Controllers\Parent\DashboardController::class, 'viewQuizzes'])
            ->name('child.quizzes');
    });

require __DIR__.'/auth.php';
