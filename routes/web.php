<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PklController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\SkillController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'landing'])->name('landing');
Route::get('/cara-kerja', [PageController::class, 'howItWorks'])->name('how-it-works');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::match(['post', 'put'], '/profil/foto', [ProfileController::class, 'updatePhoto'])->name('profile.photo');

    Route::get('/jurusan', [MajorController::class, 'index'])->name('majors.index');
    Route::get('/jurusan/{major:slug}', [MajorController::class, 'show'])->name('majors.show');
    Route::post('/jurusan/{major}/simpan', [MajorController::class, 'save'])->name('majors.save');
    Route::delete('/jurusan/{major}/simpan', [MajorController::class, 'unsave'])->name('majors.unsave');

    Route::get('/skill', [SkillController::class, 'index'])->name('skills.index');
    Route::post('/skill', [SkillController::class, 'store'])->name('skills.store');
    Route::put('/skill/{skill}', [SkillController::class, 'update'])->name('skills.update');
    Route::delete('/skill/{skill}', [SkillController::class, 'destroy'])->name('skills.destroy');

    Route::get('/portofolio', [PortfolioController::class, 'index'])->name('portfolios.index');
    Route::get('/portofolio/tambah', [PortfolioController::class, 'create'])->name('portfolios.create');
    Route::post('/portofolio', [PortfolioController::class, 'store'])->name('portfolios.store');
    Route::get('/portofolio/{portfolio}/edit', [PortfolioController::class, 'edit'])->name('portfolios.edit');
    Route::put('/portofolio/{portfolio}', [PortfolioController::class, 'update'])->name('portfolios.update');
    Route::delete('/portofolio/{portfolio}', [PortfolioController::class, 'destroy'])->name('portfolios.destroy');

    Route::get('/pkl', [PklController::class, 'index'])->name('pkls.index');
    Route::get('/pkl/{pkl}', [PklController::class, 'show'])->name('pkls.show');
    Route::post('/pkl/{pkl}/daftar', [PklController::class, 'register'])->name('pkls.register');
    Route::get('/pendaftaran', [RegistrationController::class, 'index'])->name('registrations.index');

    Route::get('/karier', [CareerController::class, 'index'])->name('careers.index');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');

    Route::resource('jurusan', Admin\MajorController::class)->except('show')->parameters(['jurusan' => 'major'])->names([
        'index' => 'majors.index',
        'create' => 'majors.create',
        'store' => 'majors.store',
        'edit' => 'majors.edit',
        'update' => 'majors.update',
        'destroy' => 'majors.destroy',
    ]);
    Route::resource('pkl', Admin\PklController::class)->except('show')->parameters(['pkl' => 'pkl'])->names([
        'index' => 'pkls.index',
        'create' => 'pkls.create',
        'store' => 'pkls.store',
        'edit' => 'pkls.edit',
        'update' => 'pkls.update',
        'destroy' => 'pkls.destroy',
    ]);
    Route::resource('karier', Admin\CareerController::class)->except('show')->parameters(['karier' => 'career'])->names([
        'index' => 'careers.index',
        'create' => 'careers.create',
        'store' => 'careers.store',
        'edit' => 'careers.edit',
        'update' => 'careers.update',
        'destroy' => 'careers.destroy',
    ]);

    Route::get('pendaftaran', [Admin\RegistrationController::class, 'index'])->name('registrations.index');
    Route::patch('pendaftaran/{registration}', [Admin\RegistrationController::class, 'update'])->name('registrations.update');
    Route::get('siswa', [Admin\StudentController::class, 'index'])->name('students.index');
});
