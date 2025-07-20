<?php


use App\Http\Controllers\WebsiteController;
use Illuminate\Support\Facades\Route;

Route::get('websites-request/', [WebsiteController::class, 'sendRequest']);
