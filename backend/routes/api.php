<?php

use Illuminate\Support\Facades\Route;

// Здесь можно оставить только API роуты, если они понадобятся
Route::get('/test', function () {
    return ['message' => 'API works!'];
});
