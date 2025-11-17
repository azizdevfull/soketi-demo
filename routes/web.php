<?php

use App\Events\OrderCreated;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    OrderCreated::dispatch();

    return [
        'status' => 'success',
    ];
});
