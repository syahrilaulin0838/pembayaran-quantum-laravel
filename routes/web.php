<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/detail-kelas', function () {
    return view('detail-kelas');
});

Route::get('/pembayaran', function () {
    return view('pembayaran');
});