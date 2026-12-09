<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\Partner;
use App\Models\Race;
use App\Models\Section;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'menu' => MenuItem::where('visible', true)->orderBy('sort')->get(),
            'sections' => Section::all()->keyBy('key'),
            'races' => Race::where('active', true)->orderBy('sort')->get(),
            'partners' => Partner::query()->where('active', true)->orderBy('sort')->orderBy('name')->get(),
        ]);
    }
}
