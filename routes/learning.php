<?php

use App\Http\Controllers\Learning\Admin\AttendanceController;
use App\Http\Controllers\Learning\Admin\CourseContentController;
use App\Http\Controllers\Learning\Admin\CourseController as CourseAdminController;
use App\Http\Controllers\Learning\Admin\TrainerController;
use App\Http\Controllers\Learning\AssignmentController;
use App\Http\Controllers\Learning\CatalogueController;
use App\Http\Controllers\Learning\CertificateController;
use App\Http\Controllers\Learning\EnrollmentController;
use App\Http\Controllers\Learning\LessonController;
use App\Http\Controllers\Learning\QuizController;
use App\Http\Controllers\Learning\ResourceController;
use App\Http\Controllers\Learning\VerifyCertificateController;
use App\Http\Middleware\EnsureCanManageLearning;
use App\Http\Middleware\EnsureCanTrainCourse;
use Illuminate\Support\Facades\Route;

Route::prefix('learning')->name('learning.')->group(function () {
    Route::get('/', [CatalogueController::class, 'index'])->name('catalogue');
    Route::get('/courses/{course:slug}', [CatalogueController::class, 'show'])->name('courses.show');

    Route::get('/verify', [VerifyCertificateController::class, 'create'])->name('verify');
    Route::post('/verify', [VerifyCertificateController::class, 'store'])
        ->middleware('throttle:30,1')
        ->name('verify.store');
    Route::get('/verify/{code}', [VerifyCertificateController::class, 'show'])
        ->where('code', '[A-Za-z0-9\-]+')
        ->name('verify.show');

    Route::middleware('auth')->group(function () {
        Route::post('/courses/{course:slug}/register', [EnrollmentController::class, 'store'])->name('courses.register');
        Route::get('/my', [EnrollmentController::class, 'index'])->name('my');

        Route::get('/learn/{enrollment}', [LessonController::class, 'show'])->name('learn');
        Route::post('/learn/{enrollment}/lessons/{lesson}/complete', [LessonController::class, 'complete'])->name('lessons.complete');
        Route::get('/learn/{enrollment}/resources/{resource}', [ResourceController::class, 'show'])->name('resources.show');

        Route::get('/learn/{enrollment}/quizzes/{quiz}', [QuizController::class, 'show'])->name('quizzes.show');
        Route::post('/learn/{enrollment}/quizzes/{quiz}', [QuizController::class, 'store'])->name('quizzes.store');

        Route::get('/learn/{enrollment}/assignments/{assignment}', [AssignmentController::class, 'show'])->name('assignments.show');
        Route::post('/learn/{enrollment}/assignments/{assignment}', [AssignmentController::class, 'store'])->name('assignments.store');

        Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
        Route::get('/certificates/{certificate}', [CertificateController::class, 'show'])->name('certificates.show');
        Route::get('/certificates/{certificate}/pdf', [CertificateController::class, 'download'])->name('certificates.pdf');

        Route::middleware(EnsureCanTrainCourse::class)->group(function () {
            Route::get('/courses/{course}/attendance', [AttendanceController::class, 'show'])->name('attendance.show');
            Route::post('/courses/{course}/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
        });
        Route::post('/attendance/{session}/records', [AttendanceController::class, 'mark'])->name('attendance.mark');
        Route::post('/submissions/{submission}/grade', [AssignmentController::class, 'grade'])->name('submissions.grade');

        Route::middleware(EnsureCanManageLearning::class)->prefix('admin')->name('admin.')->group(function () {
            Route::get('/courses', [CourseAdminController::class, 'index'])->name('courses.index');
            Route::get('/courses/create', [CourseAdminController::class, 'create'])->name('courses.create');
            Route::post('/courses', [CourseAdminController::class, 'store'])->name('courses.store');
            Route::get('/courses/{course}/edit', [CourseAdminController::class, 'edit'])->name('courses.edit');
            Route::put('/courses/{course}', [CourseAdminController::class, 'update'])->name('courses.update');
            Route::post('/courses/{course}/archive', [CourseAdminController::class, 'archive'])->name('courses.archive');
            Route::post('/courses/{course}/restore', [CourseAdminController::class, 'restore'])->name('courses.restore');

            Route::post('/courses/{course}/lessons', [CourseContentController::class, 'storeLesson'])->name('lessons.store');
            Route::post('/courses/{course}/quizzes', [CourseContentController::class, 'storeQuiz'])->name('quizzes.store');
            Route::post('/quizzes/{quiz}/questions', [CourseContentController::class, 'storeQuestion'])->name('questions.store');
            Route::post('/courses/{course}/assignments', [CourseContentController::class, 'storeAssignment'])->name('assignments.store');
            Route::put('/courses/{course}/trainers', [CourseContentController::class, 'syncTrainers'])->name('courses.trainers');

            Route::get('/trainers', [TrainerController::class, 'index'])->name('trainers.index');
            Route::post('/trainers', [TrainerController::class, 'store'])->name('trainers.store');
            Route::put('/trainers/{trainer}', [TrainerController::class, 'update'])->name('trainers.update');
        });
    });
});
