<?php

use App\Http\Controllers\DeviceController;
use App\Http\Controllers\PresetController;
use Illuminate\Support\Facades\Route;

Route::controller(DeviceController::class)->prefix('devices')->group(function () {
    Route::get('/', 'index');           
    Route::post('/', 'store');          
    Route::get('/{id}', 'show');        
    Route::put('/{id}', 'update');      
    Route::delete('/{id}', 'destroy');  
});


Route::controller(PresetController::class)->prefix('presets')->group(function () {
    Route::get('/', 'index');           
    Route::post('/', 'store');          
    Route::get('/{id}', 'show');        
    Route::put('/{id}', 'update');      
    Route::delete('/{id}', 'destroy');  
});
