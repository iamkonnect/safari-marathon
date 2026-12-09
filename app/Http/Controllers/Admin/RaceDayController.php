<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Models\RaceDayEvent;
use Illuminate\View\View;

class RaceDayController extends Controller
{
    public function index(): View
    {
        return view('admin.race-day.index', [
            'eventCount' => RaceDayEvent::query()->count(),
            'activePartnerCount' => Partner::query()->where('active', true)->count(),
        ]);
    }
}
