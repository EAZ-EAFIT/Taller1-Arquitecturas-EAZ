<?php

use Illuminate\Support\Facades\Route;

Route::get('/', 'App\Http\Controllers\HomeController@index')->name('home.index');
Route::get('/item/insert', 'App\Http\Controllers\ItemController@insertion')->name('item.insert');
Route::get('/item/list', 'App\Http\Controllers\ItemController@list')->name('item.list');
Route::post('/item/save', 'App\Http\Controllers\ItemController@save')->name('item.save');
Route::get('/item/success', 'App\Http\Controllers\ItemController@success')->name('item.success');
Route::get('/item/show/{id}', 'App\Http\Controllers\ItemController@show')->name('item.show');
Route::get('/item/delete/{id}', 'App\Http\Controllers\ItemController@delete')->name('item.delete');

Route::get('/pilot/insert', 'App\Http\Controllers\PilotController@insert')->name('pilot.insert');
Route::post('/pilot/save', 'App\Http\Controllers\PilotController@save')->name('pilot.save');
Route::get('/pilot/index', 'App\Http\Controllers\PilotController@index')->name('pilot.index');
Route::get('/pilot/statistics', 'App\Http\Controllers\PilotController@statistics')->name('pilot.statistics');
