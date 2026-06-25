<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ResultController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Admin
Route::get('/admin', [AdminController::class, 'login'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login_store'])->name('admin.login.store');

Route::middleware(['admin.auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

    // User
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/admin/users/delete/{id}', [AdminController::class, 'user_delete'])->name('admin.users.delete');

    // Question
    Route::get('/admin/questions', [QuestionController::class, 'index'])->name('admin.questions');
    Route::get('/admin/questions/add', [QuestionController::class, 'create'])->name('admin.questions.add');
    Route::post('/admin/questions/store', [QuestionController::class, 'store'])->name('admin.questions.store');
    Route::get('/admin/questions/edit/{id}', [QuestionController::class, 'edit'])->name('admin.questions.edit');
    Route::post('/admin/questions/update/{id}', [QuestionController::class, 'update'])->name('admin.questions.update');
    Route::get('/admin/questions/delete/{id}', [QuestionController::class, 'delete'])->name('admin.questions.delete');

    // Exam
    Route::get('/admin/exams', [ExamController::class, 'index'])->name('admin.exams');
    Route::get('/admin/exams/add', [ExamController::class, 'create'])->name('admin.exams.add');
    Route::post('/admin/exams/store', [ExamController::class, 'store'])->name('admin.exams.store');
    Route::get('/admin/exams/edit/{id}', [ExamController::class, 'edit'])->name('admin.exams.edit');
    Route::post('/admin/exams/update/{id}', [ExamController::class, 'update'])->name('admin.exams.update');
    Route::get('/admin/exams/delete/{id}', [ExamController::class, 'delete'])->name('admin.exams.delete');

    // Result
    Route::get('/admin/results', [ResultController::class, 'index'])->name('admin.results');
    Route::get('/admin/results/view/{id}', [ResultController::class, 'view'])->name('admin.results.view');

});


// User
Route::get('/', [UserController::class, 'login'])->name('user.login');
Route::post('/login', [UserController::class, 'login_store'])->name('user.login.store');
Route::get('/register', [UserController::class, 'register'])->name('user.register');
Route::post('/register', [UserController::class, 'register_store'])->name('user.register.store');

Route::middleware(['user.auth'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/logout', [UserController::class, 'logout'])->name('user.logout');

    // Exam
    Route::get('/available-exams', [ExamController::class, 'availableExam'])->name('available.exams');
    Route::get('/exam/start/{id}', [ExamController::class, 'start'])->name('exam.start');
    Route::post('/exam/submit/{id}', [ExamController::class, 'submit'])->name('exam.submit');

    // Result
    Route::get('/my-results', [ResultController::class, 'userResults'])->name('user.results');
    Route::get('/my-results/view/{id}', [ResultController::class, 'userResultView'])->name('user.results.view');

    // Profile
    Route::get('/profile', [UserController::class, 'profile'])->name('user.profile');
    Route::post('/profile/update', [UserController::class, 'profile_update'])->name('user.profile.update');
    Route::post('/profile/change-password', [UserController::class, 'change_password_update'])->name('user.password.update');
});