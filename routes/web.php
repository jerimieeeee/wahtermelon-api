<?php

use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/logo-image/{path}', function ($path) {
    $filePath = storage_path('app/public/logos/' . $path);

    if (!file_exists($filePath)) {
        abort(404);
    }

    return Response::file($filePath, [
        'Access-Control-Allow-Origin' => '*', // Or specify your frontend URL
        'Content-Type' => mime_content_type($filePath),
    ]);
})->where('path', '.*');
