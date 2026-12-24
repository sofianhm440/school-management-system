<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ParentController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\ClassSectionController;
use App\Http\Controllers\ClassLevelController;
use App\Http\Controllers\StudentAttendanceController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware([
    'auth:sanctum',
    'role:super_admin,admin_sekolah',
])->get('/audit-logs', [AuditLogController::class, 'index']);

Route::middleware([
    'auth:sanctum',
    'role:super_admin,admin_sekolah',
])->apiResource('users', UserController::class);

Route::middleware('auth:sanctum')
    ->apiResource('students', StudentController::class);

Route::middleware('auth:sanctum')
    ->apiResource('teachers', TeacherController::class);

Route::middleware('auth:sanctum')
    ->apiResource('parents', ParentController::class);

Route::middleware('auth:sanctum')
    ->apiResource('academic-years', AcademicYearController::class);

Route::middleware('auth:sanctum')
    ->apiResource('semesters', SemesterController::class);

Route::middleware('auth:sanctum')
    ->apiResource('class-sections', ClassSectionController::class);

Route::middleware('auth:sanctum')
    ->apiResource('class-levels', ClassLevelController::class);

Route::middleware('auth:sanctum')
    ->apiResource('student-attendances', StudentAttendanceController::class);
