<?php

use App\Events\OrderCreated;
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    OrderCreated::dispatch();

    return response()->json([
        'message' => 'Hello World',
    ]);
});
Route::get('/test', [TestController::class, 'testPage']);
Route::post('/send-message', [TestController::class, 'sendMessage']);
