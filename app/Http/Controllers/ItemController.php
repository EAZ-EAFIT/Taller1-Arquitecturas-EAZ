<?php

namespace App\Http\Controllers;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function insertion(): View
        {
            return view('item.insert');
        }

    public function list(): View
        {
            return view('item.list');
        }
}