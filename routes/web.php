<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LeadController;
use App\Http\Controllers\DealController;
use App\Http\Controllers\ActivityController;

use App\Models\Lead;
use App\Models\Deal;
use App\Models\Activity;

Route::get('/', function () {
    return view('leads.index', ['leads' => Lead::latest()->get()]);
});


Route::resource('leads', LeadController::class);
Route::resource('deals', DealController::class);
Route::resource('activities', ActivityController::class);


