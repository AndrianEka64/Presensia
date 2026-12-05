<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('beranda');
});
Route::get('/datasiswa', function () {
    return view('contents.datasiswa');
});
Route::get('/izin', function () {
    return view('contents.izin');
});
Route::get('/laporan', function () {
    return view('contents.laporan');
});
Route::get('/pemberitahuan', function () {
    return view('contents.pemberitahuan');
});
Route::get('/laporan', function () {
    return view('contents.laporan');
});
Route::get('/presensi', function () {
    return view('contents.presensi');
});
