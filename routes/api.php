<?php


use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;

Route::post('websites/', [WebsiteController::class, 'store']);
