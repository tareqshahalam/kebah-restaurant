<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/gallery', GalleryController::class)->name('gallery');
Route::get('/search', SearchController::class)->middleware('throttle:60,1')->name('search');
Route::post('/chat', ChatController::class)->middleware('throttle:20,1')->name('chat');
