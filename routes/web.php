<?php

use App\Http\Controllers\AccountsController;
use App\Http\Controllers\AiController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ManagementController;
use App\Http\Controllers\ScannerController;
use App\Http\Controllers\SchoolProfileController;
use App\Http\Controllers\WhatsappController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/backup', [DashboardController::class, 'backupDatabase'])->middleware('role:SUPERADMIN')->name('dashboard.backup');
    Route::post('/dashboard/restore', [DashboardController::class, 'restoreDatabase'])->middleware('role:SUPERADMIN')->name('dashboard.restore');

    Route::get('/scan', [ScannerController::class, 'index'])->name('scan');
    Route::post('/scan/record', [ScannerController::class, 'store'])->name('scan.record');

    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance');
    Route::post('/attendance/status', [AttendanceController::class, 'updateStatus'])->name('attendance.status');
    Route::post('/attendance/holidays', [AttendanceController::class, 'addHoliday'])->name('attendance.holidays.add');
    Route::post('/attendance/holidays/delete', [AttendanceController::class, 'deleteHoliday'])->name('attendance.holidays.delete');
    Route::get('/attendance/export', [AttendanceController::class, 'exportMonthlyReport'])->name('attendance.export');

    Route::get('/manage', [ManagementController::class, 'index'])->middleware('role:SUPERADMIN')->name('management');
    Route::post('/manage/classes', [ManagementController::class, 'storeClass'])->middleware('role:SUPERADMIN')->name('management.classes.store');
    Route::post('/manage/classes/update', [ManagementController::class, 'updateClass'])->middleware('role:SUPERADMIN')->name('management.classes.update');
    Route::post('/manage/classes/delete', [ManagementController::class, 'deleteClass'])->middleware('role:SUPERADMIN')->name('management.classes.delete');
    Route::post('/manage/students', [ManagementController::class, 'storeStudent'])->middleware('role:SUPERADMIN')->name('management.students.store');
    Route::post('/manage/students/update', [ManagementController::class, 'updateStudent'])->middleware('role:SUPERADMIN')->name('management.students.update');
    Route::post('/manage/students/import', [ManagementController::class, 'importStudents'])->middleware('role:SUPERADMIN')->name('management.students.import');
    Route::get('/manage/students/export', [ManagementController::class, 'exportStudents'])->middleware('role:SUPERADMIN')->name('management.students.export');
    Route::post('/manage/teachers', [ManagementController::class, 'storeTeacher'])->middleware('role:SUPERADMIN')->name('management.teachers.store');
    Route::post('/manage/teachers/update', [ManagementController::class, 'updateTeacher'])->middleware('role:SUPERADMIN')->name('management.teachers.update');
    Route::post('/manage/teachers/import', [ManagementController::class, 'importTeachers'])->middleware('role:SUPERADMIN')->name('management.teachers.import');
    Route::get('/manage/teachers/export', [ManagementController::class, 'exportTeachers'])->middleware('role:SUPERADMIN')->name('management.teachers.export');
    Route::post('/manage/members/delete', [ManagementController::class, 'deleteMember'])->middleware('role:SUPERADMIN')->name('management.members.delete');

    Route::get('/accounts', [AccountsController::class, 'index'])->middleware('role:SUPERADMIN')->name('accounts');
    Route::post('/accounts', [AccountsController::class, 'store'])->middleware('role:SUPERADMIN')->name('accounts.store');
    Route::post('/accounts/delete', [AccountsController::class, 'delete'])->middleware('role:SUPERADMIN')->name('accounts.delete');

    Route::get('/profile', [SchoolProfileController::class, 'index'])->name('profile');
    Route::post('/profile', [SchoolProfileController::class, 'update'])->middleware('role:SUPERADMIN')->name('profile.update');

    Route::get('/whatsapp', [WhatsappController::class, 'index'])->middleware('role:SUPERADMIN')->name('whatsapp');
    Route::post('/whatsapp', [WhatsappController::class, 'update'])->middleware('role:SUPERADMIN')->name('whatsapp.update');
    Route::post('/whatsapp/test', [WhatsappController::class, 'test'])->middleware('role:SUPERADMIN')->name('whatsapp.test');

    Route::post('/ai/attendance', [AiController::class, 'attendanceInsight'])->name('ai.attendance');
});
