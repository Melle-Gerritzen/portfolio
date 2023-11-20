<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('index');
});
Route::get('index', function () {
    return view('index');
});
Route::get('overmij', function () {
    return view('overmij');
});
Route::get('resume', function () {
    return view('resume');
});
Route::get('portfolio', function () {
    return view('portfolio');
});
Route::get('contact', function () {
    return view('contact');
});
Route::get('indexEng1', function () {
    return view('indexEng1');
});
Route::get('aboutme', function () {
    return view('aboutme');
});
Route::get('resumeeng', function () {
    return view('resumeeng');
});
Route::get('portfolioeng', function () {
    return view('portfolioeng');
});
Route::get('contactEng', function () {
    return view('contactEng');
});
