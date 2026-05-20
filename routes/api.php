<?php

use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\SectionController;
use App\Http\Controllers\Api\PatientController;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

// Route::prefix(LaravelLocalization::setLocale())
    // ->middleware(['SetLocale'])
    // ->group(function () {

        Route::get('/doctors', [DoctorController::class, 'index']);
        Route::post('/doctors/create', [DoctorController::class, 'create']);
        Route::post('/doctors/delete', [DoctorController::class, 'delete']);
        Route::post('/doctors/edit', [DoctorController::class, 'edit']);
        Route::post('/doctors/delete/checked', [DoctorController::class, 'delete_checked']);




        Route::get('/sections', [SectionController::class, 'index']);
        Route::get('/section/show', [SectionController::class, 'show']);

        Route::get('/patients', [PatientController::class, 'index']);


        Route::get('/messages', [EventController::class, 'index']);
        Route::post('/messages', [EventController::class, 'create'])->name('message.create');

    // });
