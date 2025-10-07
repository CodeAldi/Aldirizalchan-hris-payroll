<?php

use App\Http\Controllers\WiraniagaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('layouts.main');
});

Route::controller(WiraniagaController::class)->group(function(){
    Route::get('wiraniaga/master-data','index')->name('wiraniaga.index');
    Route::post('wiraniaga/master-data/store','store')->name('wiraniaga.store');
    Route::get('wiraniaga/gaji','gaji')->name('wiraniaga.gaji');
});
