<?php

use Illuminate\Support\Facades\Route;

Route::get('/', 'App\Http\Controllers\HomeController@index')->name('home.index');
Route::get('/insert-item', 'App\Http\Controllers\ItemController@insertion')->name('item.insert');
Route::get('/list-item', 'App\Http\Controllers\ItemController@list')->name('item.list');
Route::post('/save-item', 'App\Http\Controllers\ItemController@save')->name('item.save');
Route::get('/success-item', 'App\Http\Controllers\ItemController@success')->name('item.success');
Route::get('/show-item/{id}', 'App\Http\Controllers\ItemController@show')->name('item.show');
Route::get('/delete-item/{id}', 'App\Http\Controllers\ItemController@delete')->name('item.delete');
