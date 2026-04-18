<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleController;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware(['validate.token'])->get(
    '/oauth/google/redirect/{context}', // context = signup | settings
    [GoogleController::class, 'redirect']
);

Route::get('/oauth/google/callback', [GoogleController::class, 'callback']);

Route::get('/logs', function () {
    $path = storage_path('logs/laravel.log');

    if (!File::exists($path)) {
        abort(404, "Log file not found.");
    }

    return Response::make(File::get($path), 200, [
        'Content-Type' => 'text/plain',
    ]);
})->withoutMiddleware([\App\Http\Middleware\Authenticate::class]); // 👈 bypass auth
Route::get('/{any}', function () {
    return view('welcome');
})->where('any', '.*');
