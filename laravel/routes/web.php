<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\LecturerController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\FeedbackController;

/*
|--------------------------------------------------------------------------
| Web Routes - HỆ THỐNG GỢI Ý ĐỀ TÀI TỐT NGHIỆP BẰNG AI
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// 1. Authentication Routes (PHẦN 1 & 15)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/login/demo', [AuthController::class, 'demoLogin'])->name('login.demo');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
Route::get('/change-password', [AuthController::class, 'showChangePassword'])->name('password.change')->middleware('auth');
Route::post('/change-password', [AuthController::class, 'updatePassword'])->name('password.change.update')->middleware('auth');

// 2. Public / Shared Project Detail & Analysis Routes (PHẦN 13)
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');
Route::post('/projects/{project}/analyze', [ProjectController::class, 'analyze'])->name('projects.analyze')->middleware('auth');

// 3. Student Protected Routes (PHẦN 2, 3, 4, 5, 6, 7, 9, 12)
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [StudentController::class, 'showProfile'])->name('profile');
    Route::post('/profile', [StudentController::class, 'updateProfile'])->name('profile.update');
    
    // AI Recommendations & History
    Route::get('/recommendations', [RecommendationController::class, 'index'])->name('recommendations');
    Route::get('/recommendation-history', [StudentController::class, 'history'])->name('history');
    Route::post('/recommendation-feedback', [FeedbackController::class, 'store'])->name('feedback.store');
    
    // Project Search, Favorites, My Project, Compare & Registrations
    Route::get('/projects', [StudentController::class, 'projects'])->name('projects');
    Route::get('/projects/compare', [StudentController::class, 'compareProjects'])->name('projects.compare');
    Route::get('/my-project', [StudentController::class, 'myProject'])->name('my-project');
    Route::post('/projects/{project}/favorite', [StudentController::class, 'toggleFavorite'])->name('project.favorite');
    Route::get('/favorites', [StudentController::class, 'favorites'])->name('favorites');
    Route::post('/projects/{project}/register', [StudentController::class, 'registerProject'])->name('project.register');
    Route::get('/registrations', [StudentController::class, 'registrations'])->name('registrations');
    Route::post('/registrations/{registration}/cancel', [StudentController::class, 'cancelRegistration'])->name('registration.cancel');

    // Project Change Request
    Route::get('/change-requests', [StudentController::class, 'changeRequests'])->name('change-requests');
    Route::post('/change-requests', [StudentController::class, 'storeChangeRequest'])->name('change-requests.store');

    // Notifications
    Route::get('/notifications', [StudentController::class, 'notifications'])->name('notifications');
});

// 4. Lecturer Protected Routes (PHẦN 8 & 12)
Route::middleware(['auth', 'role:lecturer'])->prefix('lecturer')->name('lecturer.')->group(function () {
    Route::get('/dashboard', [LecturerController::class, 'dashboard'])->name('dashboard');
    Route::get('/projects', [LecturerController::class, 'projects'])->name('projects');
    Route::get('/projects/create', [LecturerController::class, 'createProject'])->name('projects.create');
    Route::post('/projects', [LecturerController::class, 'storeProject'])->name('projects.store');
    
    // AI Top 10 Matching Students for Lecturer's Project
    Route::get('/projects/{project}/students', [LecturerController::class, 'matchStudents'])->name('projects.students');
    
    // Registration Review with Rejection Reason
    Route::get('/registrations', [LecturerController::class, 'registrations'])->name('registrations');
    Route::post('/registrations/{registration}/review', [LecturerController::class, 'reviewRegistration'])->name('registrations.review');
    
    // Project Change Request Review
    Route::get('/change-requests', [LecturerController::class, 'changeRequests'])->name('change-requests');
    Route::post('/change-requests/{changeRequest}/review', [LecturerController::class, 'reviewChangeRequest'])->name('change-requests.review');

    Route::get('/notifications', [LecturerController::class, 'notifications'])->name('notifications');
});

// 5. Admin Protected Routes (PHẦN 10 & 11)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/ai-analytics', [AdminController::class, 'aiAnalytics'])->name('ai.analytics');
    
    // Activity Logs & Demo Reset
    Route::get('/activity-logs', [AdminController::class, 'activityLogs'])->name('activity-logs');
    Route::post('/reset-demo-data', [AdminController::class, 'resetDemoData'])->name('reset-demo-data');

    // User Management Actions
    Route::get('/users', [AdminController::class, 'manageUsers'])->name('users');
    Route::get('/students', [AdminController::class, 'manageStudents'])->name('students');
    Route::get('/lecturers', [AdminController::class, 'manageLecturers'])->name('lecturers');
    Route::post('/users/{user}/toggle-active', [AdminController::class, 'toggleUserActive'])->name('users.toggle-active');
    Route::post('/users/{user}/change-role', [AdminController::class, 'changeUserRole'])->name('users.change-role');
    Route::post('/users/{user}/reset-password', [AdminController::class, 'resetUserPassword'])->name('users.reset-password');

    // Project & Skill Management
    Route::get('/projects', [AdminController::class, 'manageProjects'])->name('projects');
    Route::post('/projects/{project}/toggle-lock', [AdminController::class, 'toggleProjectLock'])->name('projects.toggle-lock');
    Route::delete('/projects/{project}', [AdminController::class, 'deleteProject'])->name('projects.delete');
    Route::get('/skills', [AdminController::class, 'manageSkills'])->name('skills');
    Route::post('/skills', [AdminController::class, 'storeSkill'])->name('skills.store');

    // Verification Test Route
    Route::get('/system-test', [AdminController::class, 'systemTest'])->name('system-test');
});
