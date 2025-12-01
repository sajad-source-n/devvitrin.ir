<?php

use Illuminate\Support\Facades\Route;


require __DIR__ . '/client.php';


Route::prefix('admin')->group(function () {
    require __DIR__ . '/admin.php';
});

Route::prefix('seller')->group(function () {
    require __DIR__ . '/seller.php';
});
