<?php


use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;

Route::post('websites/', [WebsiteController::class, 'store']);
Route::get('websites/', [WebsiteController::class, 'index']);
Route::delete('websites/{id}', [WebsiteController::class, 'destroy']);
Route::get('websites-request/', [WebsiteController::class, 'sendRequest']);
