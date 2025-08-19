<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function insertion(): View
    {
        return view('item.insert');
    }

    public function save(Request $request): RedirectResponse
    {
        $request->validate([
            'quantity' => 'required|numeric|gt:0',
            'price' => 'required|numeric|gt:0',
        ]);

        Item::create($request->only(['quantity', 'price']));

        return redirect()->route('item.success');
    }

    public function success(): View
    {
        return view('item.success');
    }

    public function list(): View
    {
        $items = Item::all();

        return view('item.list')->with('items', $items);
    }

    public function show($id): View
    {
        $item = Item::findOrFail($id);

        return view('item.show')->with('item', $item);
    }

    public function delete($id): RedirectResponse
    {
        $item = Item::findOrFail($id);
        $item->delete();

        return redirect()->route('item.list');
    }
}
