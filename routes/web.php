<?php

use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/test-db', function () {
    DB::connection()->getPdo();
    return "Database connected successfully 🎉";
});