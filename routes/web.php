<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectMapController;
use App\Http\Controllers\ProjectDetailsController;
use App\Http\Controllers\User\PasswordController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\UserManagementController;
use App\Http\Controllers\DailyReportController;
use App\Http\Controllers\MonthlyReportController;
use App\Http\Controllers\BudgetReportController;
use App\Http\Controllers\SmartAlertController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\ExportDailyController;
use App\Http\Controllers\ExportCombinerController;

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/view/{mode}', [DashboardController::class, 'view'])
        ->whereIn('mode', DashboardController::VALID_MODES)
        ->name('dashboard.view');
    Route::get('/dashboard/sites/{type}', [DashboardController::class, 'sites'])
        ->whereIn('type', DashboardController::VALID_SITES)
        ->name('dashboard.sites');

    Route::view('/project/gmcamera', 'pages.placeholder', ['section' => 'Camera', 'title' => 'GM Camera'])->name('project.gmcamera');
    Route::view('/project/camera/45-progress', 'pages.placeholder', ['section' => 'Camera', 'title' => '45 Progress'])->name('project.camera.45-progress');
    Route::view('/project/camera/1485-lasalle', 'pages.placeholder', ['section' => 'Camera', 'title' => '1485 Lasalle'])->name('project.camera.1485-lasalle');
    Route::view('/project/camera/12035-hwy-17', 'pages.placeholder', ['section' => 'Camera', 'title' => '12035 Hwy17'])->name('project.camera.12035-hwy-17');

    Route::get('/report/daily', [DailyReportController::class, 'index'])->name('report.daily');
    Route::post('/report/daily/download', [DailyReportController::class, 'download'])->name('report.daily.download');

    Route::get('/report/monthly', [MonthlyReportController::class, 'index'])->name('report.monthly');
    Route::post('/report/monthly/download', [MonthlyReportController::class, 'download'])->name('report.monthly.download');

    Route::get('/report/budget', [BudgetReportController::class, 'index'])->name('report.budget');

    Route::get('/project/export', [ExportController::class, 'index'])->name('project.export');
    Route::post('/project/export/download', [ExportController::class, 'download'])->name('project.export.download');

    Route::get('/project/export-daily', [ExportDailyController::class, 'index'])->name('project.export-daily');
    Route::post('/project/export-daily/download', [ExportDailyController::class, 'download'])->name('project.export-daily.download');

    Route::get('/project/export-combiner', [ExportCombinerController::class, 'index'])->name('project.export-combiner');
    Route::post('/project/export-combiner/download', [ExportCombinerController::class, 'download'])->name('project.export-combiner.download');

    Route::view('/project/compare', 'pages.placeholder', ['section' => 'Tools', 'title' => 'Analytic Tool'])->name('project.compare');
    Route::get('/project/details/{project}', [ProjectDetailsController::class, 'index'])
        ->whereNumber('project')
        ->name('project.details');

    Route::get('/project/alert', [SmartAlertController::class, 'index'])->name('project.alert');
    Route::get('/smart-alert', [SmartAlertController::class, 'index'])->name('smart.alert');

    Route::get('/project/map', ProjectMapController::class)->name('project.map');
    Route::view('/project/analysis', 'pages.placeholder', ['section' => 'Tools', 'title' => 'Analysis'])->name('project.analysis');

    Route::view('/project/ottawasnow', 'pages.placeholder', ['section' => 'Others', 'title' => 'Ottawa Snow Project'])->name('project.ottawasnow');

    Route::get('/user/profile', [ProfileController::class, 'edit'])->name('user.profile');
    Route::patch('/user/profile', [ProfileController::class, 'update'])->name('user.profile.update');
    Route::put('/user/password', [PasswordController::class, 'update'])->name('user.password.update');
    Route::view('/user/change-password', 'pages.placeholder', ['section' => 'Profile', 'title' => 'Change Password'])->name('user.change-password');
    Route::middleware('admin')->group(function (): void {
        Route::get('/user/manage', [UserManagementController::class, 'index'])->name('user.manage');
        Route::post('/user/manage', [UserManagementController::class, 'store'])->name('user.manage.store');
        Route::patch('/user/manage/{user}/status', [UserManagementController::class, 'toggleStatus'])->name('user.manage.status');
        Route::patch('/user/manage/{user}/role', [UserManagementController::class, 'toggleRole'])->name('user.manage.role');
        Route::delete('/user/manage/{user}', [UserManagementController::class, 'destroy'])->name('user.manage.destroy');

        Route::view('/project/manage', 'pages.placeholder', ['section' => 'Profile', 'title' => 'Project Management'])
            ->name('project.manage');
    });

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
