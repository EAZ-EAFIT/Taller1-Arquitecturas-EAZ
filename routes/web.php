<?php

use Illuminate\Support\Facades\Route;

Route::get('/', 'App\Http\Controllers\HomeController@index')->name("home.index");
Route::get('/insertar-item', 'App\Http\Controllers\ItemController@insertion')->name("item.insert");
Route::get('/listar-item', 'App\Http\Controllers\ItemController@list')->name("item.list");