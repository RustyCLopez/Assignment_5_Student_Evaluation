<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/evaluation');
Route::get('/evaluation', function () {
    return view('evaluation');
});
