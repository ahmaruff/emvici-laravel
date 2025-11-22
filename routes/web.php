<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        "app" => "book app",
        "url" => route("books.index"),
    ]);
});

Route::resource("books", \App\Http\Controllers\BookController::class);
