<?php

namespace App\Http\Controllers;

use App\Models\Pilot;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PilotController extends Controller
{
    public function index(): View
    {
        $pilots = Pilot::orderBy('nitro', 'asc')->get();
        $viewData = ['pilots' => $pilots];

        return view('pilot.index')->with('viewData', $viewData);
    }

    public function insert(): View
    {
        return view('pilot.insert');
    }

    public function save(Request $request): RedirectResponse
    {
        Pilot::validate($request);
        Pilot::create($request->only(['name', 'origin', 'nitro']));

        return redirect()->route('pilot.index');
    }

    public function statistics(): View
    {
        $countLA = Pilot::where('origin', 'LA')->count();
        $countTokyo = Pilot::where('origin', 'Tokyo')->count();
        $averageNitro = Pilot::avg('nitro');

        $viewData = [
            'countLA' => $countLA,
            'countTokyo' => $countTokyo,
            'averageNitro' => $averageNitro,
        ];

        return view('pilot.statistics')->with('viewData', $viewData);
    }
}
