<?php

use App\Http\Controllers\ShuttleVehicleController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/buildings', function () {
    $buildings = DB::table('building')->get();

    return view('buildings', compact('buildings'));
})->name('buildings');

Route::get('/gis', function () {
    return view('gis');
})->name('gis');

Route::get('/bio', function () {
    return view('bio');
})->name('bio');

Route::get('/assignment', function () {
    return view('assignment');
})->name('assignment');

Route::get('/shuttle-vehicles', [ShuttleVehicleController::class, 'index'])->name('shuttle-vehicles.index');
