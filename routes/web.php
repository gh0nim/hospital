<?php

use App\Events\MyEvent;
use App\Http\Controllers\Dashboard\DoctorController;
use App\Http\Controllers\Dashboard\PatientController;
use App\Http\Controllers\Dashboard\SectionController;
use App\Http\Controllers\Dashboard\ServiceController;
use App\Http\Controllers\Roles\AdminController;
use App\Http\Controllers\Roles\HomeController;
use App\Http\Controllers\Roles\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

Route::prefix(LaravelLocalization::setLocale())
    ->middleware(['auth'])
    ->group(function () {
        Route::get('/welcome', function () {
            return view('welcome');
        })->name('dashboard');

        Route::post('message/create', [UserController::class . 'create'])->name('message.create');
    });


Route::prefix(LaravelLocalization::setLocale())
    ->middleware(['auth:admin'])
    ->group(function () {

        Route::resources([
            'roles' => RoleController::class,
            'admins' => AdminController::class,
            // 'products' => ProductController::class,
        ]);

        Route::get('/home',  [HomeController::class, 'home'])->name('roles_home');



        Route::get('/ajaxFunc/{section_id}', [DoctorController::class, 'ajaxFunc'])->name('ajaxFunc');

        // doctors routes
        Route::get('/doctors', [DoctorController::class, 'index'])->name('doctors.index');
        Route::post('/doctors/edit', [DoctorController::class, 'edit'])->name('doctors.edit');
        Route::post('/doctors/delete', [DoctorController::class, 'delete'])->name('doctors.delete');
        Route::post('/doctors/delete_selected', [DoctorController::class, 'delete_selected'])->name('doctors.delete_selected');
        Route::post('/doctors/create', [DoctorController::class, 'create'])->name('doctors.create');

        // sections routes
        Route::get('/sections', [SectionController::class, 'index'])->name('sections.index');
        Route::get('/section/show/{section_id}', [SectionController::class, 'show'])->name('sections.show');
        Route::post('/sections/edit', [SectionController::class, 'edit'])->name('sections.edit');
        Route::post('/sections/delete', [SectionController::class, 'delete'])->name('sections.delete');
        Route::post('/sections/create', [SectionController::class, 'create'])->name('sections.create');

        // patients routes
        Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
        Route::get('/patients/show/{section_id}', [PatientController::class, 'show'])->name('patients.show');
        Route::post('/patients/edit', [PatientController::class, 'edit'])->name('patients.edit');
        Route::post('/patients/delete', [PatientController::class, 'delete'])->name('patients.delete');
        Route::post('/patients/create', [PatientController::class, 'create'])->name('patients.create');

        // services routes
        Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
        Route::post('/services/edit', [ServiceController::class, 'edit'])->name('services.edit');
        Route::post('/services/delete', [ServiceController::class, 'delete'])->name('services.delete');
        Route::post('/services/create', [ServiceController::class, 'create'])->name('services.create');
    });

// vue test components
Route::prefix(LaravelLocalization::setLocale())
    ->group(function () {
        Route::get('/test', [DoctorController::class, 'test_index'])->name('test_index.test_index');
        Route::get('/test/create_doctor', [DoctorController::class, 'create'])->name('test_index.test_create_doctor');
        Route::get('/test/update_doctor/{id}', [DoctorController::class, 'update'])->name('test_update.test_update_doctor');
    });

require __DIR__ . '/auth.php';
