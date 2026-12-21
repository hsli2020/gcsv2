<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Project\ProjectMapController;
use App\Http\Controllers\User\PasswordController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::view('/dashboard/full', 'pages.placeholder', ['section' => 'Dashboard', 'title' => 'Full View'])->name('dashboard.full');
    Route::view('/dashboard/compact', 'pages.placeholder', ['section' => 'Dashboard', 'title' => 'Compact View'])->name('dashboard.compact');
    Route::view('/dashboard/sites/all', 'pages.placeholder', ['section' => 'Dashboard', 'title' => 'All Sites'])->name('dashboard.sites.all');
    Route::view('/dashboard/sites/gm', 'pages.placeholder', ['section' => 'Dashboard', 'title' => 'GM Sites'])->name('dashboard.sites.gm');
    Route::view('/dashboard/sites/rooftop', 'pages.placeholder', ['section' => 'Dashboard', 'title' => 'Rooftop Sites'])->name('dashboard.sites.rooftop');

    Route::view('/project/gmcamera', 'pages.placeholder', ['section' => 'Camera', 'title' => 'GM Camera'])->name('project.gmcamera');
    Route::view('/project/camera/45-progress', 'pages.placeholder', ['section' => 'Camera', 'title' => '45 Progress'])->name('project.camera.45-progress');
    Route::view('/project/camera/1485-lasalle', 'pages.placeholder', ['section' => 'Camera', 'title' => '1485 Lasalle'])->name('project.camera.1485-lasalle');
    Route::view('/project/camera/12035-hwy-17', 'pages.placeholder', ['section' => 'Camera', 'title' => '12035 Hwy17'])->name('project.camera.12035-hwy-17');

    Route::view('/report/daily', 'pages.placeholder', ['section' => 'Report', 'title' => 'Daily Report'])->name('report.daily');
    Route::view('/report/monthly', 'pages.placeholder', ['section' => 'Report', 'title' => 'Monthly Report'])->name('report.monthly');
    Route::view('/report/budget', 'pages.placeholder', ['section' => 'Report', 'title' => 'Monthly Budgets'])->name('report.budget');

    Route::view('/project/export', 'pages.placeholder', ['section' => 'Tools', 'title' => 'Data Exporting'])->name('project.export');
    Route::view('/project/export-daily', 'pages.placeholder', ['section' => 'Tools', 'title' => 'Daily Data Exporting'])->name('project.export-daily');
    Route::view('/project/export-combiner', 'pages.placeholder', ['section' => 'Tools', 'title' => 'Combiner Data Exporting'])->name('project.export-combiner');
    Route::view('/project/compare', 'pages.placeholder', ['section' => 'Tools', 'title' => 'Analytic Tool'])->name('project.compare');
    Route::view('/project/alert', 'pages.placeholder', ['section' => 'Tools', 'title' => 'Smart Alerts'])->name('project.alert');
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
