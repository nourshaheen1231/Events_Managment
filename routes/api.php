<?php

use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\registrationController;
use App\Http\Controllers\EventController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::group([
    'middleware' => 'api',
    'prefix' => 'auth'

], function ($router) {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::group([
    'middleware' => 'api',
    'prefix' => 'admin'

], function() {
    Route::post('addEvent', [AdminController::class, 'addEvent'])->name('admin.addEvent');
    Route::get('registrationList',[AdminController::class,'registrationList']);
    Route::post('removeUser',[AdminController::class,'removeUser']);
    Route::post('deleteEvent',[AdminController::class,'deleteEvent']);
    Route::post('editEvent',[AdminController::class,'editEvent']);

});

Route::group([
    'middleware' => 'api',
    'prefix' => 'event'

], function() {
    Route::get('showEvents',[EventController::class,'showEvents']);
    Route::get('showEventDetails',[EventController::class,'showEventDetails']);
});

Route::group([
    'middleware' => 'api',
    'prefix' => 'registration'

], function() {
    Route::post('register',[registrationController::class,'register']);
    Route::get('upcomingEvents',[registrationController::class,'upcomingEvents']);
    Route::get('pastEvents',[registrationController::class,'pastEvents']);
    Route::post('cancelregister',[registrationController::class,'cancelregister']);
});