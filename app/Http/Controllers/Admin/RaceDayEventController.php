<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRaceDayEventRequest;
use App\Http\Requests\UpdateRaceDayEventRequest;
use App\Models\RaceDayEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RaceDayEventController extends Controller
{
    public function index(): View
    {
        return view('admin.race-day.events.index', [
            'events' => RaceDayEvent::query()->orderBy('sort')->orderBy('starts_at')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.race-day.events.form', ['event' => new RaceDayEvent(['visible' => true, 'sort' => 0])]);
    }

    public function store(StoreRaceDayEventRequest $request): RedirectResponse
    {
        RaceDayEvent::query()->create($request->validated());

        return redirect()->route('admin.race-day.events.index')->with('status', 'Race-day item created.');
    }

    public function edit(RaceDayEvent $event): View
    {
        return view('admin.race-day.events.form', compact('event'));
    }

    public function update(UpdateRaceDayEventRequest $request, RaceDayEvent $event): RedirectResponse
    {
        $event->update($request->validated());

        return redirect()->route('admin.race-day.events.index')->with('status', 'Race-day item updated.');
    }

    public function destroy(RaceDayEvent $event): RedirectResponse
    {
        $event->delete();

        return redirect()->route('admin.race-day.events.index')->with('status', 'Race-day item deleted.');
    }
}
