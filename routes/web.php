<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\ServiceController as ClientServiceController;
use App\Http\Controllers\Client\MasterController as ClientMasterController;
use App\Http\Controllers\Client\ContactController;
use App\Http\Controllers\Client\ProfileController;
use App\Http\Controllers\Client\AppointmentController as ClientAppointmentController; 
use App\Http\Controllers\Master\AppointmentController as MasterAppointmentController;
use App\Http\Controllers\Master\ProfileController as MasterProfileController;
use App\Http\Controllers\Master\DocumentationController as MasterDocumentationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\MasterController as AdminMasterController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ServiceDifficultyController;
use App\Http\Controllers\Admin\IncomeController;


    // CLIENT 

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/services', [ClientServiceController::class, 'index'])->name('services.index');
Route::get('/services/slots', [ClientServiceController::class, 'slots'])->name('services.slots');
Route::get('/services/{service}', [ClientServiceController::class, 'show'])->name('services.show');
Route::post('/services/book', [ClientAppointmentController::class, 'book'])->middleware(['auth', 'client'])->name('services.book');

Route::get('/masters', [ClientMasterController::class, 'index'])->name('masters.index');
Route::get('/contacts', [ContactController::class, 'index'])->name('contacts');


    // AUTH

Route::get('/login', [AuthController::class, 'getLogin'])->name('login');
Route::get('/register', [AuthController::class, 'getRegister'])->name('register');

Route::post('/register', [AuthController::class, 'postRegister'])->name('postRegister');
Route::post('/login', [AuthController::class, 'postLogin'])->name('postLogin');
Route::post('/logout', [AuthController::class, 'postLogout'])->name('postLogout');


    // CLIENT PROFILE

Route::prefix('client-profile')->middleware(['auth', 'client'])->group(function () {
    Route::get('/', [ProfileController::class, 'index'])->name('client.profile.index');
    Route::get('/settings', [ProfileController::class, 'settings'])->name('client.profile.settings');
    Route::patch('/settings', [ProfileController::class, 'updateSettings'])->name('client.profile.updateSettings');
});

    // MASTER PROFILE

Route::prefix('master-profile')->middleware(['auth', 'master'])->group(function () {
    Route::get('/', [MasterProfileController::class, 'index'])->name('master.profile.index');
    Route::get('/settings', [MasterProfileController::class, 'settings'])->name('master.profile.settings');
    Route::patch('/settings', [MasterProfileController::class, 'updateSettings'])->name('master.profile.updateSettings');   
    Route::get('/appointments', [MasterAppointmentController::class, 'index'])->name('master.appointments');
    Route::get('/documentation', [MasterDocumentationController::class, 'index'])->name('master.documentation');
 
    // Действия над записями
    Route::patch('/appointments/{appointment}/confirm',  [MasterAppointmentController::class, 'confirm'])->name('master.appointments.confirm');
    Route::patch('/appointments/{appointment}/complete', [MasterAppointmentController::class, 'complete'])->name('master.appointments.complete');
    Route::patch('/appointments/{appointment}/miss',     [MasterAppointmentController::class, 'miss'])->name('master.appointments.miss');

});

 


    // ADMIN PANEL

Route::prefix('admin')->middleware( 'admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    // USERS
    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('admin.users.create');
    Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::patch('/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');

    // APPOINTMENTS
    Route::get('/appointments', [AdminAppointmentController::class, 'index'])->name('admin.appointments.index');
    Route::get('/appointments/{appointment}', [AdminAppointmentController::class, 'show'])->name('admin.appointments.show');
    Route::delete('/appointments/{appointment}', [AdminAppointmentController::class, 'destroy'])->name('admin.appointments.destroy');

    // SERVICES
    Route::get('/services', [AdminServiceController::class, 'index'])->name('admin.services.index');
    Route::get('/services/create', [AdminServiceController::class, 'create'])->name('admin.services.create');
    Route::post('/services', [AdminServiceController::class, 'store'])->name('admin.services.store');
    Route::get('/services/{service}/edit', [AdminServiceController::class, 'edit'])->name('admin.services.edit');
    Route::patch('/services/{service}', [AdminServiceController::class, 'update'])->name('admin.services.update');
    Route::delete('/services/{service}', [AdminServiceController::class, 'destroy'])->name('admin.services.destroy');

    // MASTERS 
    Route::get('/masters', [AdminMasterController::class, 'index'])->name('admin.masters.index');
    Route::get('/masters/create', [AdminMasterController::class, 'create'])->name('admin.masters.create');
    Route::get('/masters/{master}', [AdminMasterController::class, 'show'])->name('admin.masters.show');
    Route::post('/masters', [AdminMasterController::class, 'store'])->name('admin.masters.store');
    Route::get('/masters/{master}/edit', [AdminMasterController::class, 'edit'])->name('admin.masters.edit');
    Route::patch('/masters/{master}', [AdminMasterController::class, 'update'])->name('admin.masters.update');
    Route::delete('/masters/{master}', [AdminMasterController::class, 'destroy'])->name('admin.masters.destroy');
    // CATEGORIES
    Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('admin.categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('admin.categories.edit');
    Route::patch('/categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

    // SERVICE DIFFICULTIES
    Route::get('/service-difficulties', [ServiceDifficultyController::class, 'index'])->name('admin.service-difficulties.index');
    Route::get('/service-difficulties/create', [ServiceDifficultyController::class, 'create'])->name('admin.service-difficulties.create');
    Route::post('/service-difficulties', [ServiceDifficultyController::class, 'store'])->name('admin.service-difficulties.store');
    Route::get('/service-difficulties/{serviceDifficulty}/edit', [ServiceDifficultyController::class, 'edit'])->name('admin.service-difficulties.edit');
    Route::patch('/service-difficulties/{serviceDifficulty}', [ServiceDifficultyController::class, 'update'])->name('admin.service-difficulties.update');
    Route::delete('/service-difficulties/{serviceDifficulty}', [ServiceDifficultyController::class, 'destroy'])->name('admin.service-difficulties.destroy');

    // INCOME 
    Route::get('/incomes', [IncomeController::class, 'index'])->name('admin.incomes.index');
    Route::get('/incomes/export', [IncomeController::class, 'export'])->name('admin.incomes.export');
});