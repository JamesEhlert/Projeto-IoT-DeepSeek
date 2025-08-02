<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\DeviceConfigController;
use App\Http\Controllers\HumidityHistoryController;
use App\Http\Controllers\MissedSchedulesController;

// Define a página inicial para abrir na tela inicial com botões
Route::get('/', function () {
    return view('home');
})->name('home');

// Rotas para Configuração do Dispositivo
Route::get('/device/config', [DeviceConfigController::class, 'create'])->name('device.config.create');
Route::post('/device/config', [DeviceConfigController::class, 'store'])->name('device.config.store');

// Rotas para Agendamentos
Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');
Route::get('/schedules/create', [ScheduleController::class, 'create'])->name('schedules.create');
Route::post('/schedules', [ScheduleController::class, 'store'])->name('schedules.store');
Route::delete('/schedules/{id}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');

// Rotas para Histórico de Umidade
Route::get('/humidity/history', [HumidityHistoryController::class, 'index'])->name('humidity.history');

// Rotas para Agendamentos Não Executados
Route::get('/missed-schedules', [MissedSchedulesController::class, 'index'])->name('missed.schedules');
Route::delete('/missed-schedules/{id}', [MissedSchedulesController::class, 'destroy'])->name('missed.schedules.destroy');