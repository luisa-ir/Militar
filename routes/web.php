<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultasController; // Agrupado arriba por orden
use App\Http\Controllers\SoldierController;
use App\Http\Controllers\ArmyCorpController;
use App\Http\Controllers\QuarterController;
use App\Http\Controllers\CompanyController;


Route::get('/', function () {
    return  view("welcome");
});

//Rutas de consultas
Route::get('/consulta/servicios', [ConsultasController::class, 'soldadoConServicios']);
Route::get('/consulta/militar', [ConsultasController::class, 'soldadoCompleto']);


Route::get('/soldier/crear', [SoldierController::class, 'create'])->name('soldier.create');
Route::post('/soldier/guardar', [SoldierController::class, 'store'])->name('soldier.store');

//cuerpo militar
Route::get('/armycorp/crear', [ArmyCorpController::class, 'create'])->name('army_corp.create');
Route::post('/armycorp/guardar', [ArmyCorpController::class, 'store'])->name('army_corp.store');

//quarter
Route::get('/quarter/crear', [QuarterController::class, 'create'])->name('quarter.create');
Route::post('/quarter/guardar', [QuarterController::class, 'store'])->name('quarter.store');

//company
Route::get('/company/crear', [CompanyController::class, 'create'])->name('company.create');
Route::post('/company/guardar', [CompanyController::class, 'store'])->name('company.store');


//soldier/crear formulario soldier
//armycorp/crear formulario army_corp
//quarter/crear formulario quarter
//company/crear formulario company
