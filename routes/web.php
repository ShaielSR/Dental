<?php

use App\Livewire\AppointmentManager;
use App\Livewire\PatientManager;
use App\Livewire\Reports;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/citas');
Route::get('/citas', AppointmentManager::class)->name('appointments');
Route::get('/pacientes', PatientManager::class)->name('patients');
Route::get('/reportes', Reports::class)->name('reports');
